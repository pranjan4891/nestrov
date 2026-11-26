<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // Show all reviews + Add/Edit form in the same view
    public function index(Request $request)
    {
        $reviews = Review::latest()->get();

        // Check if editing
        $editReview = null;
        if ($request->has('edit')) {
            $editReview = Review::find($request->edit);
        }

        return view('admin.reviews', compact('reviews', 'editReview'));
    }
    public function show($id)
{
    $review = Review::findOrFail($id);
    return view('reviews.show', compact('review'));
}


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'message' => 'required',
            'rating' => 'required|numeric|min:0|max:5',
            'avatar' => 'nullable|image',
        ]);

        $data = $request->only('name', 'message', 'rating');

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('reviews', 'public');
        }

        Review::create($data);

        return redirect()->route('admin.reviews.index')->with('success', 'Review added successfully');
    }

    public function edit($id)
    {
        // Redirect to index with query parameter for edit
        return redirect()->route('admin.reviews.index', ['edit' => $id]);
    }

    public function update(Request $request, $id)
    {
        $review = Review::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'message' => 'required',
            'rating' => 'required|numeric|min:0|max:5',
            'avatar' => 'nullable|image',
        ]);

        $data = $request->only('name', 'message', 'rating');

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('reviews', 'public');
        }

        $review->update($data);

        return redirect()->route('admin.reviews.index')->with('success', 'Review updated successfully');
    }

    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        $review->delete();

        return redirect()->route('admin.reviews.index')->with('success', 'Review deleted successfully');
    }
}
