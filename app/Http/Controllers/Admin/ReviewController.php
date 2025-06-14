<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Services\ValidationService;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function __construct(
        private readonly ValidationService $validationService
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reviews = Review::all();
        return view('admin.reviews.index', compact('reviews'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $review = new Review();
        $reviews = Review::all();
        return view('admin.reviews.create', compact('review', 'reviews'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->getValidatedForStore($request);
        $validated = $this->validationService->transformHiddenField($validated);

        Review::create($validated);

        return redirect()->route('admin.reviews.index')->with('success', __('messages.created_successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Review $review)
    {
        return view('admin.reviews.show', compact('review'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Review $review)
    {
        return view('admin.reviews.edit', compact('review'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Review $review)
    {
        $validated = $this->getValidatedForUpdate($request, $review);
        $validated = $this->validationService->transformHiddenField($validated);

        $review->update($validated);

        return redirect()->route('admin.reviews.index')->with('success', __('messages.updated_successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Review $review)
    {
        $review->delete();
        return redirect()->route('admin.reviews.index')->with('success', __('messages.deleted_successfully'));
    }

    private function getBaseValidationRules(): array
    {
        return [
            'author' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048',
            'city' => 'nullable|string',
            'car' => 'nullable|string',
            'date' => 'nullable|date',
            'description' => 'nullable|string',
            'position' => 'required|integer',
            'is_hidden' => 'nullable|in:yes,no',
        ];
    }

    private function getValidatedForUpdate(Request $request, Review $review): array
    {
        return $request->validate(array_merge(
            $this->getBaseValidationRules(),
            [
                'slug' => 'required|string|unique:reviews,slug,' . $review->id,
            ]
        ));
    }


    private function getValidatedForStore(Request $request): array
    {
        return $request->validate(array_merge(
            $this->getBaseValidationRules(),
            [
                'slug' => 'required|string|unique:reviews,slug',
            ]
        ));
    }

}
