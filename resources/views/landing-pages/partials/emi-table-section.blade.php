<div class="table-responsive">
    <table class="table table-bordered table-hover table-striped align-middle text-center">
        <thead class="table-dark">
            <tr>
                <th>Year</th>
                <th>Principal (A)</th>
                <th>Interest (B)</th>
                <th>Total Payment (A + B)</th>
                <th>Balance</th>
                <th>Loan Paid To Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($schedule as $year => $data)
                <tr class="table-primary fw-bold">
                    <td>+ {{ $year }}</td>
                    <td> {{ number_format($data['year_total']['principal']) }}</td>
                    <td> {{ number_format($data['year_total']['interest']) }}</td>
                    <td> {{ number_format($data['year_total']['total_payment']) }}</td>
                    <td> {{ number_format($data['year_total']['balance']) }}</td>
                    <td>{{ $data['year_total']['loan_paid_percent'] }}%</td>
                </tr>

                @foreach($data['months'] as $month)
                    <tr>
                        <td>{{ $month['month'] }}</td>
                        <td> {{ number_format($month['principal']) }}</td>
                        <td> {{ number_format($month['interest']) }}</td>
                        <td> {{ number_format($month['total_payment']) }}</td>
                        <td> {{ number_format($month['balance']) }}</td>
                        <td>{{ $month['loan_paid_percent'] }}%</td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>
</div>
