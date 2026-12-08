<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SANJOG 2.0 APAR Domain Service
 * Encapsulates Annual Performance Assessment Report (APAR) scoring algorithms,
 * weight calculations, grading tiers, and approval state transitions.
 */
class AparService {

    protected $CI;

    public function __construct() {
        if (function_exists('get_instance')) {
            $this->CI =& get_instance();
            if (isset($this->CI->load)) {
                $this->CI->load->database();
            }
        }
    }

    /**
     * Compute weighted numerical grade for Group B / Group C (DEO, Clerk, MTS) appraisals.
     *
     * @param array $workOutput Array of scores (1-10) for work output attributes (weight: 40%)
     * @param array $personalAttributes Array of scores (1-10) for personal attributes (weight: 30%)
     * @param array $functionalCompetence Array of scores (1-10) for functional skills (weight: 30%)
     * @return array ['overall_score' => float, 'benchmark_grade' => string, 'breakdown' => array]
     */
    public function computeAparGrade(array $workOutput, array $personalAttributes, array $functionalCompetence) {
        $avgOutput     = !empty($workOutput) ? (array_sum($workOutput) / count($workOutput)) : 0.0;
        $avgAttributes = !empty($personalAttributes) ? (array_sum($personalAttributes) / count($personalAttributes)) : 0.0;
        $avgCompetence = !empty($functionalCompetence) ? (array_sum($functionalCompetence) / count($functionalCompetence)) : 0.0;

        // Weights: 40% Work Output, 30% Personal Attributes, 30% Functional Competence
        $weightedOutput     = $avgOutput * 0.40;
        $weightedAttributes = $avgAttributes * 0.30;
        $weightedCompetence = $avgCompetence * 0.30;

        $overallScore = round($weightedOutput + $weightedAttributes + $weightedCompetence, 2);
        $overallScore = min(10.00, max(0.00, $overallScore));

        return [
            'overall_score'     => $overallScore,
            'benchmark_grade'   => $this->getBenchmarkGrade($overallScore),
            'breakdown'         => [
                'work_output_avg'        => round($avgOutput, 2),
                'work_output_weighted'   => round($weightedOutput, 2),
                'attributes_avg'         => round($avgAttributes, 2),
                'attributes_weighted'    => round($weightedAttributes, 2),
                'competence_avg'         => round($avgCompetence, 2),
                'competence_weighted'    => round($weightedCompetence, 2),
            ]
        ];
    }

    /**
     * Determine qualitative benchmark classification based on CAG standards.
     *
     * @param float $score 0.0 to 10.0
     * @return string
     */
    public function getBenchmarkGrade($score) {
        if ($score >= 8.0) {
            return 'Outstanding';
        } elseif ($score >= 6.0) {
            return 'Very Good';
        } elseif ($score >= 4.0) {
            return 'Good';
        } elseif ($score >= 2.0) {
            return 'Fair';
        } else {
            return 'Poor';
        }
    }

    /**
     * Transition APAR booklet status across Reporting and Reviewing stages.
     *
     * @param int $aparId
     * @param string $stage 'self_appraisal' | 'reporting' | 'reviewing' | 'accepting'
     * @param array $payload
     * @return array
     */
    public function updateAparStage($aparId, $stage, array $payload) {
        $now = date('Y-m-d H:i:s');
        $data = ['updated_at' => $now];

        switch ($stage) {
            case 'self_appraisal':
                $data['self_appraisal_submitted'] = 1;
                $data['self_appraisal_date'] = $now;
                $data['status'] = 'Submitted to Reporting Officer';
                break;

            case 'reporting':
                $data['rep_officer_score'] = $payload['overall_score'] ?? 0;
                $data['rep_officer_grade'] = $payload['benchmark_grade'] ?? '';
                $data['rep_officer_remarks'] = $payload['remarks'] ?? '';
                $data['rep_officer_date'] = $now;
                $data['status'] = 'Submitted to Reviewing Officer';
                break;

            case 'reviewing':
                $data['rev_officer_score'] = $payload['overall_score'] ?? 0;
                $data['rev_officer_grade'] = $payload['benchmark_grade'] ?? '';
                $data['rev_officer_remarks'] = $payload['remarks'] ?? '';
                $data['rev_officer_date'] = $now;
                $data['status'] = 'Completed';
                break;

            default:
                return ['success' => false, 'error' => "Invalid APAR stage '{$stage}'."];
        }

        $this->CI->db->where('id', $aparId)->update('apar_records', $data);
        return ['success' => true, 'status' => $data['status']];
    }
}
