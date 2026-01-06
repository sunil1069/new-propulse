<?php

namespace App\Notifications;

use App\Models\Booking\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BookingStatusNotification extends Notification
{
    use Queueable;

    public function __construct(
        protected Booking $booking,
        protected string $event,
        protected ?string $message = null
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'booking_id'     => $this->booking->id,
            'property_id'    => $this->booking->property_id,
            'property_title' => $this->booking->property?->title,
            'status'         => $this->booking->status,
            'event'          => $this->event,
            'message'        => $this->message ?? $this->defaultMessage(),
        ];
    }

    protected function defaultMessage(): string
    {
        return match ($this->event) {
            'request'          => 'New booking request received.',
            'pending_payment'  => 'Booking requires payment completion.',
            'confirmed'        => 'Booking confirmed.',
            'accepted'         => 'Booking accepted by host.',
            'declined'         => 'Booking declined.',
            'canceled'         => 'Booking cancelled.',
            'payment_received' => 'Payment received for booking.',
            default            => 'Booking updated.',
        };
    }
}
