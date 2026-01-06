<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; }
        th { background: #f2f2f2; }
        h2 { margin-bottom: 5px; }
    </style>
</head>
<body>

<h2>Earnings Report – {{ $month }}/{{ $year }}</h2>

<p><strong>Total Earnings:</strong> ¥ {{ number_format($total, 2) }}</p>

<table>
    <thead>
        <tr>
            <th>Host Name</th>
            <th>Booking Code</th>
            <th>Property Title</th>
            <th>Date</th>
            <th>Amount (¥)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($transactions as $txn)
        <tr>
            <td>{{ $txn->host_name }}</td>
            <td>{{ $txn->booking_code }}</td>
            <td>{{ $txn->property_title }}</td>
            <td>{{ \Carbon\Carbon::parse($txn->created_at)->format('Y-m-d') }}</td>
            <td>{{ number_format($txn->amount_cents / 100, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
