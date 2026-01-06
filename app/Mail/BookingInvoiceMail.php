<?php

namespace App\Mail;

use App\Models\Booking\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BookingInvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;
    public $cancelDateMonth;
    public $is_extend;
    public $extensionAmount;
    public $extensionTaxes;
    public $extensionTotal;
    public $extraNights;

    public function __construct(
        Booking $booking,
        $cancelDateMonth = null,
        $is_extend = false,
        $extensionAmount = null,
        $extensionTaxes = null,
        $extensionTotal = null,
        $extraNights = null
    ) {
        $this->booking         = $booking;
        $this->cancelDateMonth = $cancelDateMonth;
        $this->is_extend       = $is_extend;
        $this->extensionAmount = $extensionAmount;
        $this->extensionTaxes  = $extensionTaxes;
        $this->extensionTotal  = $extensionTotal;
        $this->extraNights     = $extraNights;
    }

    public function build()
    {
        $subtotal = $this->booking->subtotal_cents / 100;
        $extraGuestFee = $this->booking->extra_guest_fee_cents / 100;
        $cleaningFee = $this->booking->cleaning_fee_cents / 100;
        $tax = $this->booking->tax_cents / 100;
        $total = $this->booking->total_cents / 100;

        return $this->subject('Your Booking Invoice')
            ->view('emails.booking.email_invoice')
            ->attachData(
                app(\App\Http\Controllers\CheckoutController::class)
                    ->generateInvoicePdf($this->booking, null, null),
                'invoice-' . $this->booking->id . '.pdf',
                ['mime' => 'application/pdf']
            )
            ->with([
                'booking'        => $this->booking,
                'cancelDateMonth'=> $this->cancelDateMonth,
                'is_extend'      => $this->is_extend,
                'extensionAmount'=> $this->extensionAmount,
                'extensionTaxes' => $this->extensionTaxes,
                'extensionTotal' => $this->extensionTotal,
                'extraNights'    => $this->extraNights,

                'subtotal'       => number_format($subtotal, 2),
                'extraGuestFee'  => number_format($extraGuestFee, 2),
                'cleaningFee'    => number_format($cleaningFee, 2),
                'tax'            => number_format($tax, 2),
                'total'          => number_format($total, 2),
            ]);
    }
}

