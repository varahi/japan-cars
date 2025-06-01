<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Services\SeoService;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public const PUBLIC_IMAGE_FOLDER = 'public';

    public function __construct(
        private SeoService $seoService,
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cars = Car::all();
        return view('admin.cars.index', compact('cars'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $car = new Car();
        return view('admin.cars.create', compact('car'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'slug' => 'required|string|unique:news,slug',
        ]);

        $car = Car::create($request->all());

        // Seo update
        $this->seoService->updateSeo($request, $car);

        return redirect()->route('admin.cars.index')->with('success', __('messages.car_created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Car $car)
    {
        return view('admin.cars.show', compact('car'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Car $car)
    {
        return view('admin.cars.edit', compact('car'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Car $car)
    {
        $request->validate([
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'slug' => 'required|string|unique:news,slug',
        ]);

        $car->update($request->all());

        return redirect()->route('admin.cars.index')->with('success', __('messages.car_updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Car $car)
    {
        $car->delete();
        return redirect()->route('admin.cars.index')->with('success', __('messages.car_deleted'));
    }
}
