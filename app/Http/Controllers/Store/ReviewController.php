<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReviewRequest;
use App\Models\Product;

class ReviewController extends Controller
{
    public function store(StoreReviewRequest $request, Product $product)
    {
        abort_unless($product->is_active, 404);
        $client = $request->user('client');
        abort_unless($client->canReview($product), 403);

        $review = $product->reviews()->firstOrCreate(
            ['client_id' => $client->id],
            $request->validated(),
        );

        return back()->with('review_status', $review->wasRecentlyCreated
            ? 'Tu reseña se publicó.'
            : 'Ya publicaste una reseña para este producto.');
    }
}
