<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Services\ValidationService;
use Illuminate\Http\Request;

class CityController extends Controller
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
        $cities = City::all();
        return view('admin.cities.index', compact('cities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $city = new City();
        $cities = City::all();
        return view('admin.cities.create', compact('city', 'cities'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->getValidatedForStore($request);
        $validated = $this->validationService->transformHiddenField($validated);

        City::create($validated);

        return redirect()->route('admin.cities.index')->with('success', __('messages.created_successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(City $city)
    {
        return view('admin.cities.show', compact('city'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(City $city)
    {
        return view('admin.cities.edit', compact('city'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, City $city)
    {
        $validated = $this->getValidatedForUpdate($request, $city);
        $validated = $this->validationService->transformHiddenField($validated);

        $city->update($validated);

        return redirect()->route('admin.cities.index')->with('success', __('messages.updated_successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(City $city)
    {
        $city->delete();
        return redirect()->route('admin.cities.index')->with('success', __('messages.deleted_successfully'));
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

    private function getValidatedForUpdate(Request $request, City $city): array
    {
        return $request->validate(array_merge(
            $this->getBaseValidationRules(),
            [
                'slug' => 'required|string|unique:cities,slug,' . $city->id,
            ]
        ));
    }

    private function getValidatedForStore(Request $request): array
    {
        return $request->validate(array_merge(
            $this->getBaseValidationRules(),
            [
                'slug' => 'required|string|unique:cities,slug',
            ]
        ));
    }
}
