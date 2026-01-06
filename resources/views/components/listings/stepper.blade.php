@props([
  // current highlighted step (1..6)
  'current' => 1,
  // last completed/allowed step (controls which steps are clickable)
  'max' => 1,
  // property id to carry in the querystring
  'propertyId' => null,
])

@php
  $steps = [
    1 => ['title' => 'Step 1', 'subtitle' => 'Property details',      'route' => 'listings.create.step1'],
    2 => ['title' => 'Step 2', 'subtitle' => 'Confirm your address',   'route' => 'listings.create.step2'],
    3 => ['title' => 'Step 3', 'subtitle' => 'Property Features',      'route' => 'listings.create.step3'],
    4 => ['title' => 'Step 4', 'subtitle' => 'Price & Discounts',      'route' => 'listings.create.step4'],
    5 => ['title' => 'Step 5', 'subtitle' => 'Additional Information', 'route' => 'listings.create.step5'],
    6 => ['title' => 'Step 6', 'subtitle' => 'Finish & Publish',       'route' => 'listings.create.step6'],
  ];
@endphp

<div id="stepper" class="stepsWrap user-select-none">
  @foreach ($steps as $num => $step)
    @php
      $state =
        $num === (int) $current ? 'current' :
        ($num < (int) $current ? 'completed' : 'upcoming');

      $clickable = $num <= (int) $max; // only allow jumping to steps user has unlocked
      $href = route($step['route'], array_filter(['property_id' => $propertyId]));
    @endphp

    <a
      data-step="{{ $num }}"
      href="{{ $clickable ? $href : 'javascript:void(0)' }}"
      class="stepsBlock {{ $state }} {{ $clickable ? '' : 'disabled pointer-events-none opacity-50' }}"
      aria-current="{{ $state === 'current' ? 'step' : 'false' }}"
      @unless($clickable) aria-disabled="true" @endunless
    >
      <div class="icon">
        <span class="icon-circle-tick"></span>
      </div>
      <div class="cont">
        <h5>{{ $step['title'] }}</h5>
        <p>{{ $step['subtitle'] }}</p>
      </div>
    </a>
  @endforeach
</div>
