<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SANJOG 2.0 GPF Statement Domain Service
 * Encapsulates GPF account ledger calculations (Parts 1-4),
 * monthly progressive totals, interest computation, and balance reconciliation.
 */
class GpfStatementService {

    protected $CI;

    public function __construct() {
        if (function_exists('get_instance')) {
            $this->CI =& get_instance();
            if (isset($this->CI->load)) {
                $this->CI->load->database();
                if (!isset($this->CI->gpf_model)) {
                    $this->CI->load->model('gpf_model');
                }
            }
        }
    }

    /**
     * Compute compound interest on monthly GPF running balance.
     *
     * @param float $openingBalance Opening balance as of April 1st
     * @param array $monthlyDeposits Array of 12 month deposits [4 => ..., 5 => ..., ..., 3 => ...]
     * @param array $monthlyWithdrawals Array of 12 month debits [4 => ..., ..., 3 => ...]
     * @param float $annualInterestRate Annual GPF interest rate (e.g. 7.1 for 7.1%)
     * @return array ['interest' => float, 'closing_balance' => float, 'monthly_balances' => array]
     */
    public function calculateAnnualInterest($openingBalance, array $monthlyDeposits, array $monthlyWithdrawals, $annualInterestRate = 7.1) {
        $runningBalance = (float)$openingBalance;
        $monthlyBalances = [];
        $sumOfMonthlyBalances = 0.0;

        // Financial year order: 4 (Apr), 5 (May), ..., 12 (Dec), 1 (Jan), 2 (Feb), 3 (Mar)
        $monthOrder = [4, 5, 6, 7, 8, 9, 10, 11, 12, 1, 2, 3];

        foreach ($monthOrder as $m) {
            $deposit = isset($monthlyDeposits[$m]) ? (float)$monthlyDeposits[$m] : 0.0;
            $debit   = isset($monthlyWithdrawals[$m]) ? (float)$monthlyWithdrawals[$m] : 0.0;

            $runningBalance += ($deposit - $debit);
            $runningBalance = max(0.0, $runningBalance);

            $monthlyBalances[$m] = $runningBalance;
            $sumOfMonthlyBalances += $runningBalance;
        }

        // Standard Indian Government GPF Formula: (Sum of Monthly Products * Rate) / (12 * 100)
        $interest = round(($sumOfMonthlyBalances * $annualInterestRate) / 1200.0, 2);
        $totalDeposits = array_sum($monthlyDeposits);
        $totalDebits = array_sum($monthlyWithdrawals);
        $closingBalance = round($openingBalance + $totalDeposits + $interest - $totalDebits, 2);

        return [
            'opening_balance'          => round($openingBalance, 2),
            'total_deposits'           => round($totalDeposits, 2),
            'total_debits'             => round($totalDebits, 2),
            'interest'                 => $interest,
            'closing_balance'          => $closingBalance,
            'sum_of_monthly_balances'  => round($sumOfMonthlyBalances, 2),
            'monthly_running_balances' => $monthlyBalances
        ];
    }

    /**
     * Compile complete 4-part GPF statement package for a subscriber.
     *
     * @param string $series Account series (e.g. 'MIS', 'AGR')
     * @param string $acCode Account number
     * @param string $finYear Financial year string (e.g. '2023-03-31')
     * @return array ['part_1' => ..., 'part_2' => ..., 'part_3' => ..., 'part_4' => ..., 'valid' => bool]
     */
    public function compileFullStatement($series, $acCode, $finYear) {
        $part1 = $this->CI->gpf_model->get_subscribers_part_1($acCode, $series, $finYear);
        $part2 = $this->CI->gpf_model->get_subscribers_part_2($acCode, $series, $finYear);
        $part3 = $this->CI->gpf_model->get_subscribers_part_3($acCode, $series, $finYear);
        $part4 = $this->CI->gpf_model->get_subscribers_part_4($acCode, $series, $finYear);

        $hasData = !empty($part1) || !empty($part2) || !empty($part3) || !empty($part4);

        return [
            'series'   => strtoupper($series),
            'ac_code'  => $acCode,
            'fin_year' => $finYear,
            'part_1'   => $part1,
            'part_2'   => $part2,
            'part_3'   => $part3,
            'part_4'   => $part4,
            'valid'    => $hasData
        ];
    }
}
