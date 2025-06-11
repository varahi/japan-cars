<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StageList;
use App\Services\StandardSortingService;
use App\Services\ValidationService;
use Illuminate\Http\Request;

class StageListController extends Controller
{
    public function __construct(
        private readonly ValidationService $validationService,
        private readonly StandardSortingService $sortingService,
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sort = $request->input('sort', 'position'); // Default sorting is by position
        $direction = $request->input('direction', 'asc');

        $query = StageList::query();
        $sortedQuery = $this->sortingService->sort($query, $sort, $direction);
        $stages = $sortedQuery->paginate(999);

        //$stages = StageList::all();
        return view('admin.stages_list.index', compact('stages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $stages_list = new StageList();
        $stages = StageList::all();
        return view('admin.stages_list.create', compact('stages', 'stages_list'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = $this->getBaseValidationRules();
        $validatedData = $request->validate($rules);
        $validatedData = $this->validationService->transformHiddenField($validatedData);
        StageList::create($validatedData);

        return redirect()->route('admin.stages-list.index')->with('success', __('City created successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(StageList $stages_list)
    {
        return view('admin.stages_list.show', compact('stages_list'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StageList $stages_list)
    {
        return view('admin.stages_list.edit', compact('stages_list'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StageList $stages_list)
    {
        $rules = $this->getBaseValidationRules();
        $validatedData = $request->validate($rules);
        $validatedData = $this->validationService->transformHiddenField($validatedData);

        $stages_list->update($validatedData);

        return redirect()->route('admin.stages-list.index')->with('success', __('messages.updated_successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StageList $stages_list)
    {
        $stages_list->delete();

        return redirect()->route('admin.stages-list.index')->with('success', __('messages.deleted_successfully'));
    }

    private function getBaseValidationRules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'position' => 'required|integer',
            'is_hidden' => 'nullable|in:yes,no',
        ];
    }
}
