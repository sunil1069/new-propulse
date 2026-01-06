            <div class="row">
			@foreach($properties as $property)
                <div class="col-lg-4 col-md-6">
                    <div class="card overflow-hidden listGridCard">
                        <div class="position-relative listGridImg">
                            <img src="{{@$property->image_url}}" alt="" class="img-fluid rounded-top">
                            <span class="position-absolute top-0 start-0 p-1">
                                <button type="button"
                                    class="btn btn-warning avatar-sm d-inline-flex align-items-center justify-content-center fs-20 rounded text-light"><iconify-icon
                                        icon="solar:bookmark-broken"></iconify-icon></button>
                            </span>
                            <span class="position-absolute top-0 end-0 p-1">
                                <span class="badge bg-success text-white fs-13">For {{@$property->propertyListingType->name}}</span>
                            </span>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar bg-light rounded">
                                    <iconify-icon icon="solar:home-bold-duotone"
                                        class="fs-24 text-primary avatar-title"></iconify-icon>
                                </div>
                                <div>
                                    <a href="{{ route('properties.show', $property->id) }}" class="text-dark fw-medium fs-16">{{@$property->title}}</a>
                                    <p class="text-muted mb-0">{{@$property->location}}</p>
                                </div>
                            </div>
                            <div class="row mt-2 g-2">
                                <div class="col-lg-4 col-4">
                                    <span class="badge bg-light-subtle text-muted border fs-12">
                                        <span class="fs-16"><iconify-icon icon="solar:bed-broken"
                                                class="align-middle"></iconify-icon></span>
                                        {{@$property->bedrooms}} Beds
                                    </span>
                                </div>
                                <div class="col-lg-4 col-4">
                                    <span class="badge bg-light-subtle text-muted border fs-12">
                                        <span class="fs-16"><iconify-icon icon="solar:bath-broken"
                                                class="align-middle"></iconify-icon></span>
                                        {{@$property->bathrooms}} Bath
                                    </span>
                                </div>
                                <div class="col-lg-4 col-4">
                                    <span class="badge bg-light-subtle text-muted border fs-12">
                                        <span class="fs-16"><iconify-icon icon="solar:scale-broken"
                                                class="align-middle"></iconify-icon></span>
                                        {{@$property->area}}ft
                                    </span>
                                </div>
                                <div class="col-lg-4 col-4">
                                    <span class="badge bg-light-subtle text-muted border fs-12">
                                        <span class="fs-16"><iconify-icon icon="solar:double-alt-arrow-up-broken"
                                                class="align-middle"></iconify-icon></span>
                                        {{@$property->floor_unit_no}} Floor
                                    </span>
                                </div>
                            </div>

                        </div>
                        <div
                            class="card-footer bg-light-subtle d-flex justify-content-between align-items-center border-top">
							
                            <div>
                                <a href="#!" class="link-primary fw-medium">More Inquiry <i
                                        class='ri-arrow-right-line align-middle'></i></a>
                            </div>
                        </div>
                    </div>
                </div>
               @endforeach
             
            </div>

            <div class="border-top pt-3">
                        {{ $properties->links('pagination::bootstrap-5') }}
            </div>