<?php

namespace App\Http\Controllers;

use App\Models\CustomerReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class CustomerReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reviews = CustomerReview::all()->map(function ($review) {
            if ($review->photo) {
                $review->photo = asset('storage/' . $review->photo);
            }
            return $review;
        });

        return Inertia::render('Admin/CustomerReviews/Index', [
            'customer_reviews' => $reviews,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Admin/CustomerReviews/Index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'text' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('customer-reviews', 'public');
        }

        CustomerReview::create($validated);

        return redirect()->route('admin.customer_reviews')->with('success', 'Review created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(CustomerReview $customerReview)
    {
        if ($customerReview->photo) {
            $customerReview->photo = asset('storage/' . $customerReview->photo);
        }
        return $customerReview;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CustomerReview $customerReview)
    {
        return Inertia::render('Admin/CustomerReviews/Index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CustomerReview $customerReview)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'text' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($customerReview->photo) {
                Storage::disk('public')->delete($customerReview->photo);
            }
            $validated['photo'] = $request->file('photo')->store('customer-reviews', 'public');
        }

        $customerReview->update($validated);

        return redirect()->route('admin.customer_reviews')->with('success', 'Review updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CustomerReview $customerReview)
    {
        if ($customerReview->photo) {
            Storage::disk('public')->delete($customerReview->photo);
        }

        $customerReview->delete();

        return redirect()->route('admin.customer_reviews')->with('success', 'Review deleted successfully.');
    }
}
