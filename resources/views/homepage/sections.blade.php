@extends('layouts.vertical', ['title' => 'Homepage Content', 'subTitle' => 'Landing Page'])

@section('content')
<div class="row">
    <div class="col-12">
        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</div>

@php
    $hero = $sections['hero'] ?? [];
    $highlights = $sections['highlights'] ?? [];
    $signature = $sections['signature_villas'] ?? [];
    $beyond = $sections['beyond'] ?? [];
    $spotlight = $sections['spotlight'] ?? [];
    $localStays = $sections['local_stays'] ?? [];
    $testimonials = $sections['testimonials'] ?? [];
@endphp

<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title mb-0">Hero & Search</h4>
                    <small class="text-muted">Control the banner headline and search labels.</small>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('homepage.sections.update') }}">
                    @csrf
                    <input type="hidden" name="section" value="hero">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title', $hero['title'] ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Subtitle</label>
                            <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', $hero['subtitle'] ?? '') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Where placeholder</label>
                            <input type="text" name="search[where_placeholder]" class="form-control" value="{{ old('search.where_placeholder', data_get($hero, 'search.where_placeholder')) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Check-in placeholder</label>
                            <input type="text" name="search[check_in_placeholder]" class="form-control" value="{{ old('search.check_in_placeholder', data_get($hero, 'search.check_in_placeholder')) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Check-out placeholder</label>
                            <input type="text" name="search[check_out_placeholder]" class="form-control" value="{{ old('search.check_out_placeholder', data_get($hero, 'search.check_out_placeholder')) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Guests placeholder</label>
                            <input type="text" name="search[guests_placeholder]" class="form-control" value="{{ old('search.guests_placeholder', data_get($hero, 'search.guests_placeholder')) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Search button label</label>
                            <input type="text" name="search[submit_label]" class="form-control" value="{{ old('search.submit_label', data_get($hero, 'search.submit_label')) }}">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Search action URL</label>
                            <input type="text" name="search[action]" class="form-control" value="{{ old('search.action', data_get($hero, 'search.action')) }}">
                        </div>
                    </div>
                    <div class="mt-4 text-end">
                        <button class="btn btn-primary" type="submit">Save hero section</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title mb-0">Property Highlights</h4>
                    <small class="text-muted">Manage the three feature cards that appear beneath the banner.</small>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('homepage.sections.update') }}">
                    @csrf
                    <input type="hidden" name="section" value="highlights">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title', $highlights['title'] ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Subtitle</label>
                            <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', $highlights['subtitle'] ?? '') }}">
                        </div>
                    </div>
                    <hr class="my-4">
                    <div class="row g-4">
                        @foreach(data_get($highlights, 'items', []) as $index => $item)
                            <div class="col-lg-4">
                                <div class="border rounded p-3 h-100">
                                    <h6 class="mb-3">Card {{ $index + 1 }}</h6>
                                    <div class="mb-3">
                                        <label class="form-label">Title</label>
                                        <input type="text" name="items[{{ $index }}][title]" class="form-control" value="{{ old("items.{$index}.title", data_get($item, 'title')) }}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Location</label>
                                        <input type="text" name="items[{{ $index }}][location]" class="form-control" value="{{ old("items.{$index}.location", data_get($item, 'location')) }}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea name="items[{{ $index }}][description]" class="form-control" rows="3">{{ old("items.{$index}.description", data_get($item, 'description')) }}</textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Image path / URL</label>
                                        <input type="text" name="items[{{ $index }}][image]" class="form-control" value="{{ old("items.{$index}.image", data_get($item, 'image')) }}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Rating</label>
                                        <input type="text" name="items[{{ $index }}][rating]" class="form-control" value="{{ old("items.{$index}.rating", data_get($item, 'rating')) }}">
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label">Link</label>
                                        <input type="text" name="items[{{ $index }}][link]" class="form-control" value="{{ old("items.{$index}.link", data_get($item, 'link')) }}">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4 text-end">
                        <button class="btn btn-primary" type="submit">Save property highlights</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title mb-0">Signature Villas</h4>
                    <small class="text-muted">Edit the signature villa showcase and call-to-action.</small>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('homepage.sections.update') }}">
                    @csrf
                    <input type="hidden" name="section" value="signature_villas">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title', $signature['title'] ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Subtitle</label>
                            <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', $signature['subtitle'] ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">CTA Label</label>
                            <input type="text" name="cta[label]" class="form-control" value="{{ old('cta.label', data_get($signature, 'cta.label')) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">CTA Link</label>
                            <input type="text" name="cta[link]" class="form-control" value="{{ old('cta.link', data_get($signature, 'cta.link')) }}">
                        </div>
                    </div>
                    <hr class="my-4">
                    <div class="row g-4">
                        @foreach(data_get($signature, 'items', []) as $index => $item)
                            <div class="col-lg-6">
                                <div class="border rounded p-3 h-100">
                                    <h6 class="mb-3">Villa {{ $index + 1 }}</h6>
                                    <div class="mb-3">
                                        <label class="form-label">Title</label>
                                        <input type="text" name="items[{{ $index }}][title]" class="form-control" value="{{ old("items.{$index}.title", data_get($item, 'title')) }}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Location</label>
                                        <input type="text" name="items[{{ $index }}][location]" class="form-control" value="{{ old("items.{$index}.location", data_get($item, 'location')) }}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea name="items[{{ $index }}][description]" class="form-control" rows="3">{{ old("items.{$index}.description", data_get($item, 'description')) }}</textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Price</label>
                                        <input type="text" name="items[{{ $index }}][price]" class="form-control" value="{{ old("items.{$index}.price", data_get($item, 'price')) }}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Image path / URL</label>
                                        <input type="text" name="items[{{ $index }}][image]" class="form-control" value="{{ old("items.{$index}.image", data_get($item, 'image')) }}">
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label">Link</label>
                                        <input type="text" name="items[{{ $index }}][link]" class="form-control" value="{{ old("items.{$index}.link", data_get($item, 'link')) }}">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4 text-end">
                        <button class="btn btn-primary" type="submit">Save signature villas</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title mb-0">Beyond Section</h4>
                    <small class="text-muted">Update the “We go beyond” messaging and bullets.</small>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('homepage.sections.update') }}">
                    @csrf
                    <input type="hidden" name="section" value="beyond">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title', $beyond['title'] ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Subtitle</label>
                            <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', $beyond['subtitle'] ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Bottom title</label>
                            <input type="text" name="subheading_title" class="form-control" value="{{ old('subheading_title', data_get($beyond, 'subheading_title')) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Bottom description</label>
                            <input type="text" name="subheading_text" class="form-control" value="{{ old('subheading_text', data_get($beyond, 'subheading_text')) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">CTA Label</label>
                            <input type="text" name="cta[label]" class="form-control" value="{{ old('cta.label', data_get($beyond, 'cta.label')) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">CTA Link</label>
                            <input type="text" name="cta[link]" class="form-control" value="{{ old('cta.link', data_get($beyond, 'cta.link')) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Image path / URL</label>
                            <input type="text" name="image" class="form-control" value="{{ old('image', $beyond['image'] ?? '') }}">
                        </div>
                    </div>
                    <hr class="my-4">
                    <div class="row g-4">
                        @foreach(data_get($beyond, 'features', []) as $index => $feature)
                            <div class="col-lg-4">
                                <div class="border rounded p-3 h-100">
                                    <h6 class="mb-3">Bullet {{ $index + 1 }}</h6>
                                    <div class="mb-3">
                                        <label class="form-label">Title</label>
                                        <input type="text" name="features[{{ $index }}][title]" class="form-control" value="{{ old("features.{$index}.title", data_get($feature, 'title')) }}">
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label">Description</label>
                                        <textarea name="features[{{ $index }}][description]" class="form-control" rows="3">{{ old("features.{$index}.description", data_get($feature, 'description')) }}</textarea>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4 text-end">
                        <button class="btn btn-primary" type="submit">Save beyond section</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title mb-0">Seasonal Spotlight</h4>
                    <small class="text-muted">Control the seasonal spotlight cards.</small>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('homepage.sections.update') }}">
                    @csrf
                    <input type="hidden" name="section" value="spotlight">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title', $spotlight['title'] ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Subtitle</label>
                            <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', $spotlight['subtitle'] ?? '') }}">
                        </div>
                    </div>
                    <hr class="my-4">
                    <div class="row g-4">
                        @foreach(data_get($spotlight, 'items', []) as $index => $item)
                            <div class="col-lg-6">
                                <div class="border rounded p-3 h-100">
                                    <h6 class="mb-3">Spotlight {{ $index + 1 }}</h6>
                                    <div class="mb-3">
                                        <label class="form-label">Title</label>
                                        <input type="text" name="items[{{ $index }}][title]" class="form-control" value="{{ old("items.{$index}.title", data_get($item, 'title')) }}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Location</label>
                                        <input type="text" name="items[{{ $index }}][location]" class="form-control" value="{{ old("items.{$index}.location", data_get($item, 'location')) }}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea name="items[{{ $index }}][description]" class="form-control" rows="3">{{ old("items.{$index}.description", data_get($item, 'description')) }}</textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Price</label>
                                        <input type="text" name="items[{{ $index }}][price]" class="form-control" value="{{ old("items.{$index}.price", data_get($item, 'price')) }}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Image path / URL</label>
                                        <input type="text" name="items[{{ $index }}][image]" class="form-control" value="{{ old("items.{$index}.image", data_get($item, 'image')) }}">
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label">Link</label>
                                        <input type="text" name="items[{{ $index }}][link]" class="form-control" value="{{ old("items.{$index}.link", data_get($item, 'link')) }}">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4 text-end">
                        <button class="btn btn-primary" type="submit">Save spotlight</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title mb-0">Local Stay Collection</h4>
                    <small class="text-muted">Curate the “Stay with locals” carousel.</small>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('homepage.sections.update') }}">
                    @csrf
                    <input type="hidden" name="section" value="local_stays">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title', $localStays['title'] ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Subtitle</label>
                            <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', $localStays['subtitle'] ?? '') }}">
                        </div>
                    </div>
                    <hr class="my-4">
                    <div class="row g-4">
                        @foreach(data_get($localStays, 'items', []) as $index => $item)
                            <div class="col-lg-4">
                                <div class="border rounded p-3 h-100">
                                    <h6 class="mb-3">Stay {{ $index + 1 }}</h6>
                                    <div class="mb-3">
                                        <label class="form-label">Title</label>
                                        <input type="text" name="items[{{ $index }}][title]" class="form-control" value="{{ old("items.{$index}.title", data_get($item, 'title')) }}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea name="items[{{ $index }}][description]" class="form-control" rows="3">{{ old("items.{$index}.description", data_get($item, 'description')) }}</textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Price</label>
                                        <input type="text" name="items[{{ $index }}][price]" class="form-control" value="{{ old("items.{$index}.price", data_get($item, 'price')) }}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Image path / URL</label>
                                        <input type="text" name="items[{{ $index }}][image]" class="form-control" value="{{ old("items.{$index}.image", data_get($item, 'image')) }}">
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label">Link</label>
                                        <input type="text" name="items[{{ $index }}][link]" class="form-control" value="{{ old("items.{$index}.link", data_get($item, 'link')) }}">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4 text-end">
                        <button class="btn btn-primary" type="submit">Save local stays</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title mb-0">Guest Testimonials</h4>
                    <small class="text-muted">Maintain the testimonial grid.</small>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('homepage.sections.update') }}">
                    @csrf
                    <input type="hidden" name="section" value="testimonials">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title', $testimonials['title'] ?? '') }}">
                        </div>
                    </div>
                    <hr class="my-4">
                    <div class="row g-4">
                        @foreach(data_get($testimonials, 'items', []) as $index => $item)
                            <div class="col-lg-4">
                                <div class="border rounded p-3 h-100">
                                    <h6 class="mb-3">Testimonial {{ $index + 1 }}</h6>
                                    <div class="mb-3">
                                        <label class="form-label">Headline</label>
                                        <input type="text" name="items[{{ $index }}][headline]" class="form-control" value="{{ old("items.{$index}.headline", data_get($item, 'headline')) }}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Rating (1-5)</label>
                                        <input type="number" min="1" max="5" name="items[{{ $index }}][rating]" class="form-control" value="{{ old("items.{$index}.rating", data_get($item, 'rating')) }}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Quote</label>
                                        <textarea name="items[{{ $index }}][quote]" class="form-control" rows="3">{{ old("items.{$index}.quote", data_get($item, 'quote')) }}</textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Guest name</label>
                                        <input type="text" name="items[{{ $index }}][guest_name]" class="form-control" value="{{ old("items.{$index}.guest_name", data_get($item, 'guest_name')) }}">
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label">Avatar path / URL</label>
                                        <input type="text" name="items[{{ $index }}][avatar]" class="form-control" value="{{ old("items.{$index}.avatar", data_get($item, 'avatar')) }}">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4 text-end">
                        <button class="btn btn-primary" type="submit">Save testimonials</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
