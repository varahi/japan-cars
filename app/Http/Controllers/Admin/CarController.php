<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Car;
use App\Models\StageList;
use App\Services\AttachImageService;
use App\Services\CarService;
use App\Services\ImageUploadService;
use App\Services\SeoService;
use App\Services\ValidationService;
use App\Services\YandexCloudService;
use Illuminate\Http\Request;

class CarController extends Controller
{
    private const PUBLIC_IMAGE_PATH = 'cars';

    public function __construct(
        private SeoService $seoService,
        private ImageUploadService $imageUploadService,
        private readonly ValidationService $validationService,
        private readonly CarService $carService,
        private readonly AttachImageService $attachImageService,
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
        $bookings = Booking::all();
        $action = 'create';
        return view('admin.cars.create', compact(
            'car',
            'bookings',
            'action'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->getValidatedForStore($request);
        $validated = $this->validationService->transformHiddenField($validated);
        $validatedFiles =  $this->carService->uploadYandexFiles($request);
        $validated = array_merge($validated, $validatedFiles);

        // Upload image
        if ($request->hasFile('image')) {
            $validated['image'] = $this->imageUploadService->uploadImage($request, new Car(), self::PUBLIC_IMAGE_PATH, 'image');
            //$validated['image'] = $this->yandexCloudService->uploadYandexCloudFile($request, 'image');
        }

        //$car = Car::create($request->all());
        $car = Car::create($validated);

        // Attachment images
        $this->attachImageService->updateImages($request, $car);

        // Update booking relations
        $this->relatedBookingsUpdate($car, $validated);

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
        $bookings = Booking::all();
        $images = $car->images;
        $action = 'edit';
        $selectedCategories = $car->bookings->pluck('id')->toArray();
        return view('admin.cars.edit', compact(
            'car',
            'bookings',
            'selectedCategories',
            'images',
            'action'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Car $car)
    {

        $validated = $this->getValidatedForUpdate($request, $car);
        $validated = $this->validationService->transformHiddenField($validated);
        $validatedFiles =  $this->carService->uploadYandexFiles($request);

        // Upload and delete "sbkts" and "epts" on yandex cloud
        $this->carService->deleteYandexFiles($request, $car);
        $validated = array_merge($validated, $validatedFiles);

        // Main image
        if ($request->has('delete_image') && $request->delete_image == '1') {
            if ($car->image) {
                $this->imageUploadService::deleteImage($car->image);
                $car->image = null;
            }
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $this->imageUploadService->uploadImage($request, $car, self::PUBLIC_IMAGE_PATH, 'image');
            //$validated['image'] = $this->yandexCloudService->uploadYandexCloudFile($request, 'image');
        }

        // Attachment images
        $this->attachImageService->updateImages($request, $car);

        //$car->update($request->all());
        $car->update($validated);

        // Update booking relations
        $this->relatedBookingsUpdate($car, $validated);

        // Seo update
        $this->seoService->updateSeo($request, $car);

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

    private function relatedBookingsUpdate(Car $car, array $validated)
    {

        if(!empty($validated['bookings'])) {
            $car->bookings()->sync($validated['bookings']);
        } else {
            $car->bookings()->detach();
        }
    }

    private function getBaseValidationRules(): array
    {
        return [
            //'title' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'vin_number' => 'nullable|string|max:255',
            'lot_number' => 'nullable|string|max:255',
            'ship' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'purchase_date' => 'nullable|date',
            'loading_date' => 'nullable|date',
            'unloading_date' => 'nullable|date',
            'auction' => 'nullable|string|max:255',
            'broker' => 'nullable|string|max:255',
            'price' => 'nullable|string|max:255',
            'price_currency' => 'nullable|string|max:255',
            'transport_type' => 'nullable|string|max:255',
            'bookings' => 'nullable|array',
            'bookings.*' => 'exists:bookings,id',
            'position' => 'required|integer',
            'is_hidden' => 'nullable|in:yes,no',
            'sbkts' => 'nullable|file|mimes:pdf,doc,docx,jpg,zip,rar|max:20000',
            'epts' => 'nullable|file|mimes:pdf,doc,docx,jpg,zip,rar|max:20000',
            'invoice' => 'nullable|file|mimes:pdf,doc,docx,jpg,zip,rar|max:20000',
        ];
    }

    private function getValidatedForUpdate(Request $request, Car $car): array
    {
        return $request->validate(array_merge(
            $this->getBaseValidationRules(),
            [
                //'slug' => 'required|string|unique:cars,slug,' . $car->id,
            ]
        ));
    }

    private function getValidatedForStore(Request $request): array
    {
        return $request->validate(array_merge(
            $this->getBaseValidationRules(),
            [
                //'slug' => 'required|string|unique:cars,slug',
            ]
        ));
    }

}
