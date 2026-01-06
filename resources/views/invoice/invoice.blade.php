<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Booking Invoice</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .invoice-box {
            width: 100%;
            padding: 25px 35px;
            border: 1px solid #eee;
            line-height: 1.5;
        }

        .header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 2px solid #444;
        }

        .header h1 {
            margin: 0;
            font-size: 26px;
            letter-spacing: 1px;
            color: #444;
        }

        .section-title {
            margin-top: 30px;
            font-size: 16px;
            font-weight: bold;
            border-bottom: 1px solid #ddd;
            padding-bottom: 6px;
            color: #444;
        }

        table {
            width: 100%;
            margin-top: 10px;
            border-collapse: collapse;
        }

        table td {
            padding: 6px 0;
            vertical-align: top;
        }

        .summary-table td {
            border-bottom: 1px solid #eee;
            padding: 8px 4px;
        }

        .summary-table .total {
            font-weight: bold;
            font-size: 15px;
            border-top: 2px solid #444;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #888;
        }
    </style>
</head>

<body>
    <div class="invoice-box">

        <!-- Header -->
        <div class="header">
            <h1>Booking Invoice</h1>
            <p>Generated on: {{ \Carbon\Carbon::now()->format('d M Y') }}</p>
        </div>

        <!-- Booking Details -->
        <div class="section-title">Booking Details</div>
        <table>
            <tr>
                <td><strong>Property</strong></td>
                <td>{{ $booking->property->title }}</td>
            </tr>
            <tr>
                <td><strong>Booking Code </strong></td>
                <td>{{ $booking->code }}</td>
            </tr>
            <tr>
                <td><strong>Guest</strong></td>
                <td>{{ $booking->guest->full_name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td><strong>Check-in</strong></td>
                <td>{{ \Carbon\Carbon::parse($booking->checkin_date)->format('d M Y') }}</td>
            </tr>
            <tr>
                <td><strong>Check-out</strong></td>
                <td>{{ \Carbon\Carbon::parse($booking->checkout_date)->format('d M Y') }}</td>
            </tr>
            <tr>
                <td><strong>Total Nights</strong></td>
                <td>{{ $booking->nights }} Nights</td>
            </tr>
            <tr>
                <td><strong>Guests</strong></td>
                <td>{{ $booking->guests }} Adults</td>
            </tr>
        </table>

        <!-- Payment Summary -->
        <div class="section-title">Payment Summary</div>
        <table class="summary-table">
            
        @if($is_extend)
            <!-- EXTENSION PAYMENT ONLY -->
            <tr>
                <td>Extended Stay ({{ $extensionNights }} night{{ $extensionNights > 1 ? 's' : '' }})</td>
                <td>¥ {{ number_format($extensionAmount) }}</td>
            </tr>

            <tr class="total">
                <td><strong>Total Paid</strong></td>
                <td><strong>¥ {{ number_format($extensionAmount) }}</strong></td>
            </tr>

              @else
            <!-- NORMAL BOOKING PRICE -->
                            <tr>
                    <td>Base Price ({{ $booking->nights }} nights)</td>
                    <td>¥ {{ number_format($booking->subtotal_cents / 100, 2) }}</td>
                </tr>

                        @if($booking->extra_guest_fee_cents > 0)
                <tr>
                    <td>Extra Guest Fee</td>
                    <td>¥ {{ number_format($booking->extra_guest_fee_cents / 100, 2) }}</td>
                </tr>
                @endif
            <tr>
                <td>Taxes</td>
                <td>¥ {{ number_format($taxes ?? (($booking->subtotal_cents + $booking->extra_guest_fee_cents) / 100 * 0.045), 2) }}</td>
            </tr>
                        <tr class="total">
                <td>Total Paid</td>
                <td><strong>¥ {{ number_format($booking->total_cents / 100, 2) }}</strong></td>
            </tr>
                    @endif
        </table>

        <!-- Footer -->
        <div class="footer">
            Thank you for booking with us.  
            <br>For any questions, please contact support.
        </div>

    </div>
</body>
</html>
