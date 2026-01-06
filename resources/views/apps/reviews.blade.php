@extends('layouts.vertical', ['title' => 'Reviews', 'subTitle' => 'Real Estate'])

@section('content')
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center border-bottom">
                    <div>
                        <h4 class="card-title">All Reviews</h4>
                        <p class="text-muted mb-0">Feedback left on your listings.</p>
                    </div>
                    <div class="dropdown">
                        <a href="#" class="dropdown-toggle btn btn-sm btn-outline-light rounded"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Filter
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a href="#" class="dropdown-item disabled">(filters coming soon)</a>
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle text-nowrap table-hover mb-0">
                            <thead class="bg-light-subtle">
                                <tr>
                                    <th style="width: 20px;">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" disabled>
                                            <label class="form-check-label"></label>
                                        </div>
                                    </th>
                                    <th>Properties Photo &amp; Name</th>
                                    <th>Date</th>
                                    <th>Customer Name</th>
                                    <th>Property Address</th>
                                    <th>Rating</th>
                                    <th class="w-25">Review</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($reviews as $review)
                                    @php
                                        $property = $review->property;
                                        $galleryImage = optional($property?->propertyGallery->first())->images;
                                        $imageUrl = $galleryImage ? asset($galleryImage) : asset('images/properties/p-1.jpg');
                                        $reviewer = $review->customer->full_name ?? $review->user->name ?? 'Guest';
                                        $status = strtolower($review->status ?? 'pending');
                                        $statusClasses = match($status) {
                                            'published', 'approved' => ['badge' => 'bg-success-subtle text-success', 'label' => 'Published'],
                                            'rejected', 'declined' => ['badge' => 'bg-danger-subtle text-danger', 'label' => ucfirst($status)],
                                            default => ['badge' => 'bg-warning-subtle text-warning', 'label' => ucfirst($status)],
                                        };
                                        $date = $review->review_date
                                            ? \Carbon\Carbon::parse($review->review_date)->format('d/m/Y')
                                            : optional($review->created_at)->format('d/m/Y');
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" id="review-{{ $review->id }}" disabled>
                                                <label class="form-check-label" for="review-{{ $review->id }}">&nbsp;</label>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div>
                                                    <img src="{{ $imageUrl }}" alt=""
                                                        class="avatar-md rounded border border-light border-3">
                                                </div>
                                                <div>
                                                    <div class="text-dark fw-medium fs-15">
                                                        {{ $property?->title ?? 'Listing' }}
                                                    </div>
                                                    @if($property?->address1)
                                                        <div class="text-muted small">{{ $property->address1 }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $date }}</td>
                                        <td>{{ $reviewer }}</td>
                                        <td>{{ $property?->address1 ?? '—' }}</td>
                                        <td>{{ number_format($review->rating, 1) }}/5</td>
                                        <td>
                                            <ul class="d-flex text-warning m-0 fs-5 list-unstyled">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <li>
                                                        <i class="{{ $i <= $review->rating ? 'ri-star-fill' : 'ri-star-line' }}"></i>
                                                    </li>
                                                @endfor
                                            </ul>
                                            @if(!empty($review->liked_aspects))
                                                <p class="my-1 text-dark fw-semibold">What they liked</p>
                                                <p class="text-wrap mb-0">{{ implode(', ', (array) $review->liked_aspects) }}</p>
                                            @endif
                                            <p class="text-wrap mb-0 mt-1">{{ \Illuminate\Support\Str::limit($review->review_text, 160) }}</p>
                                        </td>
                                        <td>
                                            <span class="badge {{ $statusClasses['badge'] }} py-1 px-2 fs-12">
                                                {{ $statusClasses['label'] }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="#" class="btn btn-light btn-sm" title="View"><i
                                                        class="iconoir-eye fs-18"></i></a>
                                                <a href="#" class="btn btn-soft-primary btn-sm" title="Edit"><i
                                                        class="iconoir-edit-pencil  fs-18"></i></a>
                                                <a href="#" class="btn btn-soft-danger btn-sm" title="Delete"><i
                                                        class="iconoir-trash fs-18"></i></a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-4">
                                            No reviews found for your listings yet.
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>
                    <!-- end table-responsive -->
                </div>
                <div class="card-footer">
                    @if(method_exists($reviews, 'links'))
                        <div class="d-flex justify-content-end">
                            {{ $reviews->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
@endsection
