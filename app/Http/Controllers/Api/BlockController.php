<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\CarbonImmutable as Carbon;
use Carbon\CarbonPeriod;
use App\Models\Booking\AvailabilityBlock;
use App\Models\Listing;
use App\Http\Controllers\Controller;
class BlockController extends Controller
{
/**
* POST /availability/blocks
* body: { listing_id, start_date, end_date, reason:\"maintenance|personal|sync\", note? }
*/
public function store(Request $request)
{
   // echo '<pre>';print_r($request->all());die;
    $v = $request->validate([
    'listing_id' => ['required','integer','exists:listings,id'],
    'start_date' => ['required','date'],
    'end_date' => ['required','date','after:start_date'], // exclusive end
    'reason' => ['required','in:maintenance,personal,sync,system'],
    'note' => ['nullable','string','max:255'],
    ]);

    $start = Carbon::parse($v['start_date'])->startOfDay();
    $end = Carbon::parse($v['end_date'])->startOfDay();

    // Guard: prevent overlap with existing blocks
    $overlap = AvailabilityBlock::where('listing_id', $v['listing_id'])
    ->where('start_date', '<', $end->toDateString())
    ->where('end_date', '>', $start->toDateString())
    ->exists();
    if ($overlap) {
    return response()->json(['message' => 'Overlapping block exists for these dates'], 409);
    }

    $block = AvailabilityBlock::create([
    'listing_id' => $v['listing_id'],
    'start_date' => $start->toDateString(),
    'end_date' => $end->toDateString(),
    'reason' => $v['reason'],
    'note' => $v['note'] ?? null,
    'source' => 'system',
    ]);

    return response()->json($block, 201);
    }

/**
* DELETE /availability/blocks/{block}
*/
public function destroy(AvailabilityBlock $block)
{
   
$block->delete();
return response()->json(['deleted' => true]);
}
}
