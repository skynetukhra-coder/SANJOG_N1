<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SANJOG 2.0 Leave Domain Service
 * Encapsulates leave calculation rules, 3-tier recommendation/sanction hierarchies,
 * joining report processing, and balance deductions.
 */
class LeaveService {

    protected $CI;

    public function __construct() {
        if (function_exists('get_instance')) {
            $this->CI =& get_instance();
            if (isset($this->CI->load)) {
                $this->CI->load->database();
                if (!isset($this->CI->emp_model)) {
                    $this->CI->load->model('emp_model');
                }
            }
        }
    }

    /**
     * Supported Leave Types in CAG of India / WB A&E
     */
    const TYPE_CL        = 'CL';        // Casual Leave
    const TYPE_RH        = 'RH';        // Restricted Holiday
    const TYPE_EL        = 'EL';        // Earned Leave
    const TYPE_HPL       = 'HPL';       // Half Pay Leave
    const TYPE_COMMUTED  = 'COMMUTED';  // Commuted Leave (on Medical Certificate)
    const TYPE_CCL       = 'CCL';       // Child Care Leave
    const TYPE_MATERNITY = 'MATERNITY'; // Maternity Leave
    const TYPE_PATERNITY = 'PATERNITY'; // Paternity Leave
    const TYPE_SPECIAL   = 'SCL';       // Special Casual Leave

    /**
     * Calculate number of leave days between two dates.
     *
     * @param string $fromDate Y-m-d format
     * @param string $toDate Y-m-d format
     * @param string $leaveType Leave type code
     * @param bool $isHalfDay Whether half day applies (e.g. for CL)
     * @return float Number of leave days
     */
    public function calculateDays($fromDate, $toDate, $leaveType = self::TYPE_EL, $isHalfDay = false) {
        $start = new DateTime($fromDate);
        $end = new DateTime($toDate);

        if ($start > $end) {
            return 0.0;
        }

        if ($isHalfDay && $fromDate === $toDate) {
            return 0.5;
        }

        $interval = $start->diff($end);
        $totalDays = (int)$interval->format('%a') + 1;

        // Note: For CL/RH, intervening Sundays and gazetted holidays do not count as leave.
        // For EL/HPL, intervening holidays and Sundays count towards the leave period.
        return (float)$totalDays;
    }

    /**
     * Verify whether an employee has adequate balance for the requested leave.
     *
     * @param int $empId Employee ID
     * @param string $leaveType Leave Type
     * @param float $daysRequested Days requested
     * @param int $year Calendar / financial year
     * @return array ['allowed' => bool, 'current_balance' => float, 'message' => string]
     */
    public function verifyBalance($empId, $leaveType, $daysRequested, $year = null) {
        if ($year === null) {
            $year = (int)date('Y');
        }

        $balance = $this->getAvailableBalance($empId, $leaveType, $year);

        if ($balance < $daysRequested) {
            return [
                'allowed' => false,
                'current_balance' => $balance,
                'message' => "Insufficient {$leaveType} balance. Requested: {$daysRequested}, Available: {$balance}."
            ];
        }

        return [
            'allowed' => true,
            'current_balance' => $balance,
            'message' => 'Balance verified.'
        ];
    }

    /**
     * Retrieve available balance for an employee.
     *
     * @param int $empId
     * @param string $leaveType
     * @param int $year
     * @return float
     */
    public function getAvailableBalance($empId, $leaveType, $year = null) {
        if (isset($this->CI->db)) {
            $row = $this->CI->db->select('*')
                ->from('employee_leaves')
                ->where('leave_kind', 'CURRENT_BALANCE')
                ->where('empid', $empId)
                ->where('leave_type', strtoupper($leaveType))
                ->get()
                ->row_array();

            if (!empty($row) && isset($row['leave_cb'])) {
                return (float)$row['leave_cb'];
            }
        }

        // Standard CAG / Central Government defaults if initial balance unseeded
        $type = strtoupper($leaveType);
        if ($type === self::TYPE_CL) return 14.0;
        if ($type === self::TYPE_RH) return 2.0;
        if ($type === self::TYPE_EL) return 30.0;
        if ($type === self::TYPE_HPL) return 20.0;
        return 0.0;
    }

    /**
     * Transition 3-tier leave application workflow:
     * Section Check -> Branch Officer Recommendation -> Sanctioning Authority Sanction.
     *
     * @param int $applicationId
     * @param string $action 'sectcheck' | 'recommend' | 'sanction' | 'reject' | 'hold'
     * @param int $officerId
     * @param string $remarks
     * @return array
     */
    public function transitionApplication($applicationId, $action, $officerId, $remarks = '') {
        $app = $this->CI->db->get_where('leave_applications', ['id' => $applicationId])->row_array();
        if (!$app) {
            return ['success' => false, 'error' => 'Application not found.'];
        }

        $now = date('Y-m-d H:i:s');
        $update = [];

        switch ($action) {
            case 'sectcheck':
                $update['sect_chk_status'] = 'Checked';
                $update['sect_chk_by'] = $officerId;
                $update['sect_chk_date'] = $now;
                $update['sect_chk_remarks'] = $remarks;
                $update['status'] = 'Pending Recommendation';
                break;

            case 'recommend':
                $update['rec_status'] = 'Recommended';
                $update['rec_by'] = $officerId;
                $update['rec_date'] = $now;
                $update['rec_remarks'] = $remarks;
                $update['status'] = 'Pending Sanction';
                break;

            case 'sanction':
                $update['sanction_status'] = 'Sanctioned';
                $update['sanction_by'] = $officerId;
                $update['sanction_date'] = $now;
                $update['sanction_remarks'] = $remarks;
                $update['status'] = 'Sanctioned';
                // Trigger balance deduction upon final sanction
                $this->deductBalance($app['empid'], $app['leave_type'], $app['no_of_days']);
                break;

            case 'reject':
                $update['status'] = 'Rejected';
                $update['rejection_by'] = $officerId;
                $update['rejection_date'] = $now;
                $update['rejection_remarks'] = $remarks;
                break;

            case 'hold':
                $update['status'] = 'On Hold';
                $update['hold_remarks'] = $remarks;
                break;

            default:
                return ['success' => false, 'error' => "Unknown action '{$action}'."];
        }

        $this->CI->db->where('id', $applicationId)->update('leave_applications', $update);
        return ['success' => true, 'status' => $update['status'] ?? 'Updated'];
    }

    /**
     * Deduct sanctioned leave days from the employee's active balance.
     */
    protected function deductBalance($empId, $leaveType, $days) {
        $year = (int)date('Y');
        $field = strtolower($leaveType) . '_balance';
        $table = in_array(strtoupper($leaveType), [self::TYPE_CL, self::TYPE_RH]) 
            ? 'leave_balances_clrh' 
            : 'leave_balances';

        $this->CI->db->set($field, "GREATEST(0, {$field} - " . floatval($days) . ")", false)
            ->where('empid', $empId)
            ->where('year', $year)
            ->update($table);
    }

    /**
     * Process joining report submission after returning from sanctioned leave.
     *
     * @param int $applicationId
     * @param int $empId
     * @param string $joiningDate Y-m-d
     * @param string $session 'FN' (Forenoon) | 'AN' (Afternoon)
     * @param string $remarks
     * @return array
     */
    public function submitJoiningReport($applicationId, $empId, $joiningDate, $session = 'FN', $remarks = '') {
        $app = $this->CI->db->get_where('leave_applications', [
            'id' => $applicationId,
            'empid' => $empId,
            'status' => 'Sanctioned'
        ])->row_array();

        if (!$app) {
            return ['success' => false, 'error' => 'Sanctioned application not found for joining.'];
        }

        $data = [
            'leave_app_id'   => $applicationId,
            'empid'          => $empId,
            'joining_date'   => $joiningDate,
            'session'        => $session,
            'remarks'        => $remarks,
            'submitted_date' => date('Y-m-d H:i:s'),
            'status'         => 'Submitted'
        ];

        $this->CI->db->insert('leave_joining_reports', $data);
        $this->CI->db->where('id', $applicationId)->update('leave_applications', [
            'joining_status' => 'Submitted'
        ]);

        return ['success' => true, 'report_id' => $this->CI->db->insert_id()];
    }
}
