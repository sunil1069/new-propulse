
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle table-centered mb-0">
                    <thead class="bg-light-subtle">
                        <tr>
                            <th>SNo</th>
                            <th>Name</th>
                            <th>Date</th>
                            <th>Paid Out</th>
                            <th>Payment Method</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                      <tbody>
                        @forelse($transactions as $txn)
                        <tr>
                            <td>{{ $transactions->firstItem() + $loop->index }}</td>
                            <td>{{ optional($txn->booking->property->user)->name ?? '-' }}</td>
                            <td>{{ $txn->created_at->format('d/m/Y') }}</td>
                            <td>
                                <strong>{{ $currencySymbol }} {{ number_format($txn->amount_cents / 100, 0) }}</strong>
                            </td>
                            <td>{{ ucfirst($txn->provider ?? '-') }}</td>
                            <td>
                                <span class="badge badge-{{ $txn->status === 'succeeded' ? 'green' : 'warning' }}">
                                    {{ ucfirst($txn->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="tableActionWrap">
                                    <button class="table-iconBtn"><i class="icon-eye1"></i></button>

                                    <div class="dropdown">
                                      <button class="table-iconBtn dropdown-toggle" type="button"  data-bs-toggle="dropdown" aria-expanded="false"><i class="icon-v-dots"></i></button>
                                      <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                        <li><a class="dropdown-item" href="#">Action</a></li>
                                        <li><a class="dropdown-item" href="#">Another action</a></li>
                                        <li><a class="dropdown-item" href="#">Something else here</a></li>
                                      </ul>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                No transactions found
                            </td>
                        </tr>
                        @endforelse
                        </tbody>

                </table>
            </div>
        </div>
        <div class="card-footer">
            <div class="listingPaageiWrap d-flex justify-content-between align-items-center">

                <div class="totlaPages">
                    Showing
                    {{ $transactions->firstItem() ?? 0 }}
                    to
                    {{ $transactions->lastItem() ?? 0 }}
                    of
                    {{ $transactions->total() }}
                    entries
                </div>

                <div>
                    {{ $transactions->links('pagination::bootstrap-5') }}
                </div>

            </div>
        </div>