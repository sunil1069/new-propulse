<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Carbon\Carbon;

class EarningsExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'Host Name',
            'Booking Code',
            'Property Title',
            'Transaction Date',
            'Amount (¥)'
        ];
    }

    public function map($row): array
    {
        return [
            $row->host_name,
            $row->booking_code,
            $row->property_title,
            Carbon::parse($row->created_at)->format('Y-m-d'),
            $row->amount_cents / 100,
        ];
    }
}

