<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Booking List</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #333;
        }

        h2 {
            text-align: center;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
        }

        th {
            background: #f2f2f2;
        }
    </style>
</head>

<body>

<h2>Booking List</h2>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Guests</th>
            <th>Listing</th>
            <th>Booked Date</th>
            <th>Check-In</th>
            <th>Check-Out</th>
            <th>Code</th>
            <th>Status</th>
            <th>Payment (¥)</th>
        </tr>
    </thead>

    <tbody>
        @foreach($bookings as $index => $booking)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $booking->guest->full_name ?? '-' }}</td>
                <td>{{ $booking->guests }}</td>
                <td>{{ $booking->property->title ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($booking->created_at)->format('d/m/Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($booking->checkin_date)->format('d/m/Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($booking->checkout_date)->format('d/m/Y') }}</td>
                <td>{{ $booking->code }}</td>
                <td>{{ $booking->status }}</td>
                <td>{{ number_format($booking->subtotal_cents / 100, 2) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
