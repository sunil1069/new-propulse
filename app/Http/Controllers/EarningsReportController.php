<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\EarningsExport;
use Dompdf\Dompdf;


class EarningsReportController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $currencySymbol = '¥';

        $monthlyReports = DB::table('transactions')
            ->selectRaw('
                YEAR(transactions.created_at) as year,
                MONTH(transactions.created_at) as month,
                SUM(transactions.amount_cents) as total_amount_cents,
                COUNT(transactions.id) as total_bookings
            ')
            ->join('bookings', 'bookings.id', '=', 'transactions.booking_id')
            ->join('properties', 'properties.id', '=', 'bookings.property_id')
            ->where('properties.user_id', $user->id) // USER FILTER
            ->where('transactions.direction', 'inflow')
            ->where('transactions.status', 'succeeded')
            ->whereBetween('transactions.created_at', [
                now()->subMonths(12),
                now()
            ])
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get()
            ->map(function ($row) {
                $row->month_name = Carbon::create()
                    ->month($row->month)
                    ->format('F');

                $row->total_amount = $row->total_amount_cents / 100;
                return $row;
            });

           // dd($monthlyReports);die;

        return view('reports.earnings', compact(
            'monthlyReports',
            'currencySymbol'
        ));
    }


    public function export(Request $request)
    {
        $user = Auth::user();

        $month = $request->month;
        $year  = $request->year;
        $type  = $request->type; // csv | excel | pdf

        $transactions = DB::table('transactions')
            ->join('bookings', 'bookings.id', '=', 'transactions.booking_id')
            ->join('properties', 'properties.id', '=', 'bookings.property_id')
            ->join('users', 'users.id', '=', 'properties.user_id')
            ->where('properties.user_id', $user->id)
            ->where('transactions.direction', 'inflow')
            ->where('transactions.status', 'succeeded')
            ->whereYear('transactions.created_at', $year)
            ->whereMonth('transactions.created_at', $month)
            ->select(
                'users.name as host_name',
                'bookings.code as booking_code',
                'properties.title as property_title',
                'transactions.created_at',
                'transactions.amount_cents'
            )
            ->orderBy('transactions.created_at')
            ->get();


        if ($type === 'csv') {
            return $this->exportCSV($transactions, $month, $year);
        }

        if ($type === 'excel') {
            return $this->exportExcel($transactions, $month, $year);
        }

        if ($type === 'pdf') {
            return $this->exportPDF($transactions, $month, $year);
        }

        abort(404);
    }

    private function exportExcel($transactions, $month, $year)
    {
        return Excel::download(
            new EarningsExport($transactions),
            "earnings_{$month}_{$year}.xlsx"
        );
    }



    private function exportCSV($transactions, $month, $year)
    {
        $fileName = "earnings_{$month}_{$year}.csv";

        return new StreamedResponse(function () use ($transactions) {
            $handle = fopen('php://output', 'w');

            // HEADINGS
            fputcsv($handle, [
                'Host Name',
                'Booking Code',
                'Property Title',
                'Transaction Date',
                'Amount (¥)'
            ]);

            foreach ($transactions as $txn) {
                fputcsv($handle, [
                    $txn->host_name,
                    $txn->booking_code,
                    $txn->property_title,
                    Carbon::parse($txn->created_at)->format('Y-m-d'),
                    $txn->amount_cents / 100
                ]);
            }

            fclose($handle);
        }, 200, [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename={$fileName}",
        ]);
    }



    private function exportPDF($transactions, $month, $year)
    {
        require_once app_path('Libraries/dompdf/autoload.inc.php');

        $total = $transactions->sum('amount_cents') / 100;

        $html = view('reports.pdf.earningsPdf', [
            'transactions' => $transactions,
            'month'        => $month,
            'year'         => $year,
            'total'        => $total,
        ])->render();

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait'); // or landscape
        $dompdf->render();

        return $dompdf->stream("earnings_{$month}_{$year}.pdf");
    }



}
