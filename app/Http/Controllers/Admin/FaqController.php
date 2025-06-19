<?php

namespace App\Http\Controllers\Admin;

use App\Models\Faq;
use App\Services\ValidationService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FaqController extends Controller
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
        $faqs = Faq::all();
        return view('admin.faqs.index', compact('faqs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $faq = new Faq();
        return view('admin.faqs.create', compact('faq'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = $this->getBaseValidationRules();
        $validatedData = $request->validate($rules);
        $validatedData = $this->validationService->transformHiddenField($validatedData);

        Faq::create($validatedData);

        return redirect()->route('admin.faqs.index')->with('success', __('messages.created_successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Faq $faq)
    {
        return view('admin.faqs.show', compact('faq'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Faq $faq)
    {
        return view('admin.faqs.edit', compact('faq'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Faq $faq)
    {
        $rules = $this->getBaseValidationRules();
        $validatedData = $request->validate($rules);
        $validatedData = $this->validationService->transformHiddenField($validatedData);

        $faq->update($validatedData);

        return redirect()->route('admin.faqs.index')->with('success', __('messages.updated_successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Faq $faq)
    {
        $faq->delete();
        return redirect()->route('admin.faqs.index')->with('success', __('messages.deleted_successfully'));
    }

    private function getBaseValidationRules(): array
    {
        return [
            'question' => 'required|string|max:255',
            'answer' => 'nullable|string',
            'position' => 'required|integer',
            'is_hidden' => 'nullable|in:yes,no',
        ];
    }
}
