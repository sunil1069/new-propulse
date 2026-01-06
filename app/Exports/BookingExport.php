<?php

namespace App\Exports;

use App\Models\Booking\Booking;
use App\Models\Customer;
use App\Models\Property as Listing;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BookingExport implements FromCollection, WithHeadings, ShouldAutoSize, WithMapping
{
    protected $bookingId;

    public function __construct($bookingId)
    {
        $this->bookingId = $bookingId;
    }

    public function collection()
    {
        return Booking::with(['guest', 'property'])
        ->where('id', $this->bookingId)
        ->get();
        // guest = customer
        // property = property model
    }

    public function headings(): array
    {
        return [
            'Booking Code',
            'Customer Name',
            'Customer Email',
            'Property ID',
            'Request Type',
            'Status',
            'Payment Status',
            'Cancel Policy',
            'Check-In',
            'Check-Out',
            'Nights',
            'Guests',
            'Currency',
            'Subtotal',
            'Cleaning Fee',
            'Tax',
            'Platform Fee',
            'Host Fee',
            'Security Deposit',
            'Discount',
            'Total Amount',
            'Deposit Due',
            'Balance Due',
            'Balance Due At',
            'Created At',
        ];
    }

    public function map($booking): array
    {
        return [
            $booking->code,
            optional($booking->guest)->full_name,
            optional($booking->guest)->email_address,
            $booking->property_id,
            $booking->request_type,
            $booking->status,
            $booking->payment_status,
            $booking->cancel_policy,
            $booking->checkin_date,
            $booking->checkout_date,
            $booking->nights,
            $booking->guests,
            $booking->currency,
            $booking->subtotal_cents,
            $booking->cleaning_fee_cents,
            $booking->tax_cents,
            $booking->platform_fee_cents,
            $booking->host_fee_cents,
            $booking->security_deposit_cents,
            $booking->discount_cents,
            $booking->total_cents,
            $booking->deposit_due_cents,
            $booking->balance_due_cents,
            $booking->balance_due_at,
            $booking->created_at ? $booking->created_at->format('Y-m-d H:i:s') : null,
        ];
    }
}
