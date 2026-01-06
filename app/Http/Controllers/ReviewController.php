<?php
namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $reviews = Review::with(['property.propertyGallery', 'customer', 'booking'])
            ->whereHas('property', fn ($q) => $q->where('user_id', $user->id))
            ->latest('review_date')
            ->latest('created_at')
            ->paginate(15);

        return view('apps.reviews', compact('reviews'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'rating'          => 'required|integer|min:1|max:5',
            'review_text'     => 'required|string|max:2000',
            'liked_aspects'   => 'nullable|array',
            'liked_aspects.*' => 'string',
            'images.*'        => 'nullable|image|mimes:jpeg,png|max:2048',
            'booking_id'      => 'nullable|integer',
            'property_id'     => 'required|integer|exists:properties,id',
            'is_name_public'  => 'required|boolean',
        ]);

        $customerId = auth('customer')->id();
        $userId     = auth()->id();

        if (! $customerId && ! $userId) {
            abort(403, 'You must be logged in to leave a review.');
        }

        $review = new Review();
        $review->property_id    = $data['property_id'];
        $review->customer_id    = $customerId;
        $review->user_id        = $customerId ? null : $userId;
        $review->booking_id    = $data['booking_id'] ?? null;
        $review->rating        = $data['rating'];
        $review->review_text   = $data['review_text'];
        $review->review_date   = now()->toDateString();
        $review->status        = 'published';
        $review->liked_aspects = $data['liked_aspects'] ?? [];
        $review->is_name_public = $request->boolean('is_name_public');

        // handle up to 2 images
        if ($request->hasFile('images')) {
            $paths = [];

            foreach ($request->file('images') as $index => $file) {
                if ($index > 1) break; // max 2
                $paths[$index] = $file->store('review-images', 'public');
            }

            $review->image_1_path = $paths[0] ?? null;
            $review->image_2_path = $paths[1] ?? null;
        }

        $review->save();

        return back()->with('success', 'Thanks for your feedback!');
    }
}
