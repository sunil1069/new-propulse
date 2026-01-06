@extends('layouts.vertical', ['title' => 'Account Settings', 'subTitle' => 'Payments'])

@section('title','Manage Payments')

@section('content')
<div class="profileSettingTitle">
    <h5>Manage Payments</h5>
    <p>Keep track of the cards and payment methods saved to your account.</p>
</div>

@if(session('status'))
    <div class="alert alert-success mt-3">{{ session('status') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger mt-3">
        <ul class="mb-0">
            @foreach($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mt-4">

    @if($methods->isEmpty())
        <div class="boxBorder p-4 text-center">
            <p class="mb-2">You don’t have any saved payment methods yet.</p>
            {{-- This should link to a page / modal where you run Stripe SetupIntent --}}
            <a href="#"
               class="btn btn-dark">
                Add payment method
            </a>
        </div>
    @else
        {{-- List of methods --}}
        <div class="boxBorder p-0">
            <div class="list-group list-group-flush">

                @foreach($methods as $method)
                    <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <div class="d-flex align-items-center">
                            {{-- Fake card icon – you can swap with real brand icons --}}
                            <div class="me-3 cardIcon">
                                <span class="fw-bold">
                                    {{ strtoupper(substr($method->brand ?? 'Card',0,1)) }}
                                </span>
                            </div>

                            <div>
                                <div class="fw-semibold">
                                    {{ ucfirst($method->brand ?? 'Card') }}
                                    ending in {{ $method->last4 ?? '••••' }}
                                </div>
                                <div class="small text-muted">
                                    Expires {{ sprintf('%02d', $method->exp_month) }}/{{ $method->exp_year }}
                                    @if($method->is_default)
                                        · <span class="badge bg-success">Default</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            {{-- Set default --}}
                            @unless($method->is_default)
                                <form action="{{ route('account.payments.manage.set-default',$method) }}"
                                      method="POST">
                                    @csrf
                                    <button class="btn btn-outline-secondary btn-sm" type="submit">
                                        Make default
                                    </button>
                                </form>
                            @endunless

                            {{-- Delete --}}
                            <form action="{{ route('account.payments.manage.destroy',$method) }}"
                                  method="POST"
                                  onsubmit="return confirm('Remove this payment method?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm" type="submit">
                                    Remove
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>

        <div class="mt-3">
            <a href="#" class="btn btn-dark">
                Add another payment method
            </a>
            <a href="{{ route('account.payments.edit') }}" class="btn btn-link ms-2">
                Back to Payments settings
            </a>
        </div>
    @endif

</div>

@endsection
