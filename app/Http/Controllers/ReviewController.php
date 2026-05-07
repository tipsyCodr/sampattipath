<?php

namespace App\Http\Controllers;
use App\Models\CustomerReview;
use Inertia\Inertia;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function list()
    {
        $reviews = CustomerReview::all()->map(function ($review) {
            if ($review->photo) {
                $review->photo = asset('storage/' . $review->photo);
            }
            return $review;
        });

        return Inertia::render('Reviews', [
            'reviews' => $reviews,
        ]);
    }
}
