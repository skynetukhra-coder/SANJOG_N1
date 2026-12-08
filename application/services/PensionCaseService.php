<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SANJOG 2.0 Pension Domain Service
 * Encapsulates retirement pension calculations, DCRG (Death-cum-Retirement Gratuity),
 * commutation valuation formulas, and PPO case lifecycle transitions.
 */
class PensionCaseService {

    protected $CI;

    public function __construct() {
        if (function_exists('get_instance')) {
            $this->CI =& get_instance();
            if (isset($this->CI->load)) {
                $this->CI->load->database();
                if (!isset($this->CI->pension_model)) {
                    $this->CI->load->model('pension_model');
                }
            }
        }
    }

    /**
     * Compute Basic Pension based on 7th Central Pay Commission / WB State Rules.
     *
     * @param float $lastPayDrawn Last basic pay drawn (or average of last 10 months)
     * @param int $qualifyingYears Qualifying service in completed years (max 33, full pension at 20+ yrs)
     * @param float $daRate Dearness Allowance percentage
     * @return array
     */
    public function computeBasicPension($lastPayDrawn, $qualifyingYears = 33, $daRate = 0.0) {
        $lastPay = (float)$lastPayDrawn;
        
        // Full pension = 50% of Last Basic Pay
        $basicPension = round($lastPay * 0.50, 2);
        
        // Minimum pension floor (7th CPC standard: Rs. 9,000/-)
        $basicPension = max(9000.00, $basicPension);

        $daAmount = round($basicPension * ($daRate / 100.0), 2);
        $totalMonthlyPension = round($basicPension + $daAmount, 2);

        return [
            'last_pay_drawn'       => $lastPay,
            'qualifying_years'     => $qualifyingYears,
            'basic_pension'        => $basicPension,
            'da_rate'              => $daRate,
            'da_amount'            => $daAmount,
            'total_monthly_pension'=> $totalMonthlyPension
        ];
    }

    /**
     * Compute Death-cum-Retirement Gratuity (DCRG).
     * Formula: (Last Emoluments * Qualifying Half-Yearly Periods) / 4, capped at Rs. 20,00,000.
     *
     * @param float $lastPayDrawn Basic Pay + DA
     * @param int $qualifyingYears Completed years of qualifying service
     * @param int $qualifyingMonths Completed additional months (>= 3 months = 1 half-year)
     * @return array
     */
    public function computeGratuity($lastPayDrawn, $qualifyingYears, $qualifyingMonths = 0) {
        $emoluments = (float)$lastPayDrawn;
        $halfYears = ($qualifyingYears * 2);
        if ($qualifyingMonths >= 9) {
            $halfYears += 2;
        } elseif ($qualifyingMonths >= 3) {
            $halfYears += 1;
        }

        // Maximum 66 half-years (33 years)
        $halfYears = min(66, $halfYears);

        $gratuity = round(($emoluments * $halfYears) / 4.0, 2);
        // Ceiling under 7th CPC: Rs. 20 Lakhs
        $cappedGratuity = min(2000000.00, $gratuity);

        return [
            'emoluments'            => $emoluments,
            'qualifying_half_years' => $halfYears,
            'computed_gratuity'     => $gratuity,
            'sanctioned_gratuity'   => $cappedGratuity,
            'is_capped'             => ($gratuity > 2000000.00)
        ];
    }

    /**
     * Compute Commutation Value of Pension (CVP).
     * Formula: Commuted Amount * 12 * Commutation Factor (based on age on next birthday).
     *
     * @param float $basicPension Monthly basic pension
     * @param int $ageNextBirthday Age on next birthday (e.g. 61 for retirement at 60)
     * @param float $commutePercent Percentage to commute (max 40%)
     * @return array
     */
    public function computeCommutation($basicPension, $ageNextBirthday, $commutePercent = 40.0) {
        $commutePercent = min(40.0, max(0.0, (float)$commutePercent));
        $commutedPortion = round($basicPension * ($commutePercent / 100.0), 2);
        $residualPension = round($basicPension - $commutedPortion, 2);

        // Standard 7th CPC Commutation Factor Table (sample ages 55-65)
        $factorTable = [
            55 => 8.596, 56 => 8.512, 57 => 8.423, 58 => 8.329, 59 => 8.229,
            60 => 8.124, 61 => 8.013, 62 => 7.896, 63 => 7.772, 64 => 7.641,
            65 => 7.503, 66 => 7.359, 67 => 7.207, 68 => 7.047, 69 => 6.879,
            70 => 6.702
        ];

        $factor = isset($factorTable[$ageNextBirthday]) ? $factorTable[$ageNextBirthday] : 8.194;
        $lumpSumValue = round($commutedPortion * 12.0 * $factor, 2);

        return [
            'basic_pension'     => $basicPension,
            'commute_percent'   => $commutePercent,
            'commuted_portion'  => $commutedPortion,
            'residual_pension'  => $residualPension,
            'age_next_birthday' => $ageNextBirthday,
            'commutation_factor'=> $factor,
            'lump_sum_value'    => $lumpSumValue
        ];
    }
}
