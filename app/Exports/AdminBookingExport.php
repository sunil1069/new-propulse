<?php

namespace App\Exports;

use App\Models\Booking\Booking;
use App\Models\Property as Listing;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\CarbonImmutable as Carbon;

class AdminBookingExport implements FromCollection, WithHeadings, ShouldAutoSize, WithMapping
{
    protected $bookings;

    public function __construct($bookings)
    {
        $this->bookings = $bookings;
    }

    public function collection()
    {
        return $this->bookings;
    }

    public function headings(): array
    {
        return [
            'Booking Code',
            'Customer Name',
            'Guest',
            'Listing',
            'Status',
            'Check-In',
            'Check-Out',
            'Payment',
            'Booking Date',
          
        ];
    }

    public function map($booking): array
    {
       return [
            $booking->code,
            $booking->guest ? $booking->guest->full_name : '-',
            $booking->guests,
            $booking->property ? $booking->property->title : '-', 
            $booking->status,
            \Carbon\Carbon::parse($booking->checkin_date)->format('d/m/Y'),
            \Carbon\Carbon::parse($booking->checkout_date)->format('d/m/Y'),
            number_format($booking->subtotal_cents / 100, 2),
            \Carbon\Carbon::parse($booking->created_at)->format('d/m/Y H:i'),
        ];
    }
}
