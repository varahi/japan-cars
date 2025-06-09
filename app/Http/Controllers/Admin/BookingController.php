<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Car;
use App\Models\User;
use App\Services\ImageUploadService;
use App\Services\YandexCloudService;
use Illuminate\Http\Request;
use App\Enums\EntityType;

class BookingController extends Controller
{
    private const PUBLIC_IMAGE_PATH = 'bookings';

    public function __construct(
        private ImageUploadService $imageUploadService,
        private readonly YandexCloudService $yandexCloudService
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bookings = Booking::orderBy('id', 'desc')->paginate(20);
        return view('admin.bookings.index', compact('bookings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $booking = new Booking();
        $users = User::role('user')->paginate(9999);
        return view('admin.bookings.create', compact('booking', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());

        $validated = $this->getValidatedForStore($request);
        $validated['glonass_button'] = $validated['glonass_button'] === 'yes' ? 1 : ($validated['glonass_button'] === 'no' ? 0 : null);
        $validatedFiles = $this->imageUploader($request);
        $validated = array_merge($validated, $validatedFiles);

        Booking::create($validated);

        return redirect()->route('admin.bookings.index')->with('success', __('messages.created_successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Booking $booking)
    {
        return view('admin.bookings.show', compact('booking'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Booking $booking)
    {
        $users = User::role('user')->paginate(9999);
        $selectedUser = $booking->user;

        return view('admin.bookings.edit', compact('booking', 'users', 'selectedUser'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Booking $booking)
    {
        $validated = $this->getValidatedForUpdate($request);
        $validated['glonass_button'] = $validated['glonass_button'] === 'yes' ? 1 : ($validated['glonass_button'] === 'no' ? 0 : null);
        $validatedFiles = $this->imageUploader($request);
        $validated = array_merge($validated, $validatedFiles);

        $booking->update($validated);

        return redirect()->route('admin.bookings.index')->with('success', __('messages.updated_successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('admin.bookings.index')->with('success', __('messages.deleted_successfully'));
    }

    private function imageUploader(Request $request): array
    {
        $validated = [];

        if ($request->hasFile('documents_scans')) {
            //$validated['documents_scans'] = $this->imageUploadService->uploadImage($request, new Car(), self::PUBLIC_IMAGE_PATH, 'documents_scans');
            $validated['documents_scans'] = $this->yandexCloudService->uploadYandexCloudFile($request, 'documents_scans');
        }

        if ($request->hasFile('broker_agreement')) {
            //$validated['broker_agreement'] = $this->imageUploadService->uploadImage($request, new Car(), self::PUBLIC_IMAGE_PATH, 'broker_agreement');
            $validated['broker_agreement'] = $this->yandexCloudService->uploadYandexCloudFile($request, 'broker_agreement');
        }

        if ($request->hasFile('passport')) {
            //$validated['passport'] = $this->imageUploadService->uploadImage($request, new Car(), self::PUBLIC_IMAGE_PATH, 'passport');
            $validated['passport'] = $this->yandexCloudService->uploadYandexCloudFile($request, 'passport');
        }

        if ($request->hasFile('inn')) {
            //$validated['inn'] = $this->imageUploadService->uploadImage($request, new Car(), self::PUBLIC_IMAGE_PATH, 'inn');
            $validated['inn'] = $this->yandexCloudService->uploadYandexCloudFile($request, 'inn');
        }

        if ($request->hasFile('invoice_payment')) {
            //$validated['invoice_payment'] = $this->imageUploadService->uploadImage($request, new Car(), self::PUBLIC_IMAGE_PATH, 'invoice_payment');
            $validated['invoice_payment'] = $this->yandexCloudService->uploadYandexCloudFile($request, 'invoice_payment');
        }

        if ($request->hasFile('payment_receipt')) {
            //$validated['payment_receipt'] = $this->imageUploadService->uploadImage($request, new Car(), self::PUBLIC_IMAGE_PATH, 'payment_receipt');
            $validated['payment_receip'] = $this->yandexCloudService->uploadYandexCloudFile($request, 'payment_receip');
        }

        if ($request->hasFile('signed_agreement')) {
            //$validated['signed_agreement'] = $this->imageUploadService->uploadImage($request, new Car(), self::PUBLIC_IMAGE_PATH, 'signed_agreement');
            $validated['signed_agreement'] = $this->yandexCloudService->uploadYandexCloudFile($request, 'signed_agreement');
        }

        return $validated;
    }

    private function getBaseValidationRules(): array
    {
        return [
            'date' => 'required|date',
            'documents_scans' => 'nullable|file', //  скан документов для таможенного оформления
            'broker_agreement' => 'nullable|file', // договор с брокером
            'passport' => 'nullable|file', //  паспорт
            //'inn' => 'required|string|max:255', // inn
            'inn' => 'nullable|file', // ИНН
            'invoice_payment' => 'nullable|file', // инвойс на оплату
            'payment_receipt' => 'nullable|file', // скан квитанция об оплате
            'signed_agreement' => 'nullable|file', // подписанный договор с брокером
            'glonass_button' => 'nullable|in:yes,no', // Кнопка глонасс – да/нет
            //'logistics_information' => 'nullable|string', // Доп. Логистическая информация
            // 'agreement' => 'nullable|file', // ??
        ];
    }

    private function getValidatedForUpdate(Request $request): array
    {
        return $request->validate(array_merge(
            $this->getBaseValidationRules(),
            [
                // вид оформления: физик или юрик
                'registration_type' => 'required|in:' . implode(',', array_column(EntityType::cases(), 'value')),
            ]
        ));
    }

    private function getValidatedForStore(Request $request): array
    {
        return $request->validate(array_merge(
            $this->getBaseValidationRules(),
            [
                'registration_type' => 'required|in:' . implode(',', array_column(EntityType::cases(), 'value')),
                'user_id' => 'required|exists:users,id',
            ]
        ));
    }
}
