<?php
namespace App\Helpers;

class LoanHelper
{
    public static function calculateEMI($principal, $annualRate, $loanTenureYears)
	{
		$monthlyRate = $annualRate / (12 * 100); // Convert annual % to monthly decimal
		$numberOfMonths = $loanTenureYears * 12;

		// Handle 0% interest
		if ($monthlyRate == 0) {
			return round($principal / $numberOfMonths, 2);
		}

		// EMI formula
		$emi = ($principal * $monthlyRate * pow(1 + $monthlyRate, $numberOfMonths)) /
			   (pow(1 + $monthlyRate, $numberOfMonths) - 1);

		return round($emi, 2);
	}

	public static function generateMonthlyLoanSchedule($principal, $annualRate, $loanTenureYears)
	{
		$monthlyRate = $annualRate / (12 * 100);
		$totalMonths = $loanTenureYears * 12;
		$emi = self::calculateEMI($principal, $annualRate, $loanTenureYears);

		$schedule = [];
		$balance = $principal;
		$paidToDate = 0;

		for ($month = 1; $month <= $totalMonths; $month++) {
			
			$interest = $monthlyRate == 0 ? 0 : $balance * $monthlyRate;
			$principalComponent = $emi - $interest;

			$balance -= $principalComponent;
			$paidToDate += $principalComponent;

			$year = now()->year + floor(($month - 1) / 12);
			$monthName = \Carbon\Carbon::create()->month(($month - 1) % 12 + 1)->format('M');

			if (!isset($schedule[$year])) {
				$schedule[$year] = [
					'year_total' => [
						'principal' => 0,
						'interest' => 0,
						'total_payment' => 0,
						'balance' => 0,
						'loan_paid_percent' => 0,
					],
					'months' => []
				];
			}
 
			$schedule[$year]['months'][] = [
				'month' => $monthName,
				'principal' => round($principalComponent),
				'interest' => round($interest),
				'total_payment' => round($emi),
				'balance' => round(max($balance, 0)),
				'loan_paid_percent' => round(($paidToDate / $principal) * 100, 2),
			];

			// Update yearly totals
			$schedule[$year]['year_total']['principal'] += $principalComponent;
			$schedule[$year]['year_total']['interest'] += $interest;
			$schedule[$year]['year_total']['total_payment'] += $emi;
			$schedule[$year]['year_total']['balance'] = round(max($balance, 0));
			$schedule[$year]['year_total']['loan_paid_percent'] = round(($paidToDate / $principal) * 100, 2);
		}

		return $schedule;
	}


}


