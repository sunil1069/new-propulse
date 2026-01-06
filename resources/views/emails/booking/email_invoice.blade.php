<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Booking Confirmation</title>
</head>

<body style="margin:0; padding:0; font-family: Arial, sans-serif; background:#f5f5f5;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f7f7f7; padding:30px 0;">
  <tr>
    <td align="center">

      <!-- Main wrapper -->
      <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; padding:30px; border-radius:8px; font-family:Arial, sans-serif;">

        <!-- Success Tick -->
        <tr>
          <td align="center">
            <img src="{{ asset('assets/images/tick.png') }}" width="80" style="margin-bottom:15px;">
            <h2 style="margin:0; font-size:22px;">Booking Confirmed</h2>
            <p style="margin:5px 0 20px; font-size:15px; color:#555;">
              You've secured your stay at {{ $booking->property->title }}!
            </p>
          </td>
        </tr>

        <!-- Booking Details -->
        <tr>
          <td>
            <h3 style="border-bottom:1px solid #eee; padding-bottom:8px;">Booking Details</h3>
          </td>
        </tr>

        <tr>
          <td style="padding:15px 0;">
            <table width="100%" cellpadding="0" cellspacing="0">
              <tr>
                <!-- Image -->
                <td width="150">
                  @php $coverImage = $booking->propertyGallery->where('type','cover')->first(); @endphp
                  <img src="{{ asset('storage/' . $coverImage->images) }}"
                       width="120"
                       style="border-radius:6px;">
                </td>

                <!-- Text -->
                <td>
                  <p style="margin:0; font-size:14px; color:#999;">Small House Interior</p>
                  <h3 style="margin:5px 0; font-size:18px;">{{ $booking->property->title }}</h3>

                  <p style="margin:0; font-size:14px; color:#444;">
                    {{ $booking->property->city }}, {{ $booking->property->country }}
                  </p>
                </td>
              </tr>
            </table>
          </td>
        </tr>

        <!-- Check-in / Check-out -->
        <tr>
          <td style="padding-top:10px;">
            <table width="100%" cellpadding="0" cellspacing="0">
              <tr>
                <td width="33%" style="padding:10px;">
                  <p style="margin:0; color:#666; font-size:13px;">Check-in</p>
                  <strong>{{ \Carbon\Carbon::parse($booking->checkin_date)->format('d M Y') }}</strong>
                </td>

                <td width="33%" style="padding:10px;">
                  <p style="margin:0; color:#666; font-size:13px;">Check-out</p>
                  <strong>{{ \Carbon\Carbon::parse($booking->checkout_date)->format('d M Y') }}</strong>
                </td>

                <td width="33%" style="padding:10px;">
                  <p style="margin:0; color:#666; font-size:13px;">Guests</p>
                  <strong>{{ $booking->guests }} Adult</strong>
                </td>
              </tr>
            </table>
          </td>
        </tr>

        <!-- Cancellation -->
        <tr>
          <td style="padding:15px; background:#fff6f6; border:1px solid #ffdede; border-radius:6px;">
            <strong style="color:#D21F1F;">Cancellation:</strong>
            <span style="color:#555;">
              Free before {{ $cancelDateMonth }}.
              <a href="#" style="color:#D21F1F;">Full Policy</a>
            </span>
          </td>
        </tr>

        <!-- Payment Section -->
        <tr>
          <td style="padding-top:30px;">
            <h3 style="border-bottom:1px solid #eee; padding-bottom:8px;">Payment Summary</h3>
          </td>
        </tr>

        @if($is_extend)

        <tr><td style="padding:8px 0;">Extend Day Price ({{ $extraNights }} days): <strong>¥ {{ $total }}</strong></td></tr>
        <tr><td style="padding:8px 0;">Taxes: <strong>¥ {{ $extensionTaxes }}</strong></td></tr>
        <tr><td style="padding:8px 0; font-size:16px;">Total Paid: <strong>¥ {{ $extensionTotal }}</strong></td></tr>

        @else

        <tr><td style="padding:8px 0;">Best Price ({{ $booking->nights }} days): <strong>¥ {{ $subtotal }}</strong></td></tr>

        @if($booking->extra_guest_fee_cents > 0)
      <tr><td style="padding:8px 0;">Extra Guest Fee: <strong>¥ {{ $extraGuestFee }}</strong></td></tr>
        @endif

        <tr><td style="padding:8px 0;">Taxes: <strong>¥ {{ $tax }}</strong></strong></td></tr>

        <tr>
          <td style="padding:8px 0; font-size:16px;">
            Total Paid:
             <strong>¥ {{ $total }}</strong>
          </td>
        </tr>

        @endif

        <!-- Invoice Button -->
        <tr>
          <td align="center" style="padding:20px 0;">
            @if($is_extend)
              <a href="{{ route('download.invoice', $booking->id) }}?extension_amount={{ $extensionAmount }}&extension_nights={{ $extraNights }}"
                 style="background:#D21F1F; color:#fff; padding:12px 25px; border-radius:6px; text-decoration:none;">
                Download Extend Payment Invoice
              </a>
            @else
              <a href="{{ route('download.invoice', $booking->id) }}"
                 style="background:#D21F1F; color:#fff; padding:12px 25px; border-radius:6px; text-decoration:none;">
                 Download Receipt
              </a>
            @endif
          </td>
        </tr>

        <!-- What's Next -->
        <tr>
          <td style="padding-top:25px;">
            <h3 style="border-bottom:1px solid #eee; padding-bottom:8px;">What's Next?</h3>
          </td>
        </tr>

        <tr>
          <td>
            <table width="100%">
              <tr><td style="padding:8px 0;">✔ Check your email for confirmation & host contact</td></tr>
              <tr><td style="padding:8px 0;">✔ Add to Google Calendar</td></tr>
              <tr><td style="padding:8px 0;">✔ Message your Host</td></tr>
              <tr><td style="padding:8px 0;">✔ Explore Kyoto Guide</td></tr>
            </table>
          </td>
        </tr>

      </table>

    </td>
  </tr>
</table>

</body>
</html>
