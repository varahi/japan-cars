<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\City;
use App\Models\StageList;
use App\Models\User;
use App\Services\BookingFileService;
use App\Services\BookingService;
use Illuminate\Http\Request;
use App\Enums\EntityType;

class BookingController extends Controller
{
    public function __construct(
        private BookingService $bookingService,
        private BookingFileService $bookingFileService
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
        //$stageLists = StageList::all();
        //$stageLists = StageList::orderBy('position', 'asc')->get();
        $stageLists = StageList::where('is_hidden', 0)->orderBy('position', 'asc')->get();
        $stages = $booking->stages;
        $selectedUser = $booking->user;
        $cities = City::where('is_hidden', 0)->orderBy('title', 'asc')->get();

        return view('admin.bookings.create', compact(
            'booking',
            'users',
            'stageLists',
            'selectedUser',
            'stages',
            'cities'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->getValidatedForStore($request);
        //$validated['glonass_button'] = $validated['glonass_button'] === 'yes' ? 1 : ($validated['glonass_button'] === 'no' ? 0 : null);
        $glonassValue = $request->input('glonass_button', 'no');
        $validated['glonass_button'] = $glonassValue === 'yes' ? 1 : 0;
        $validatedFiles = $this->bookingFileService->uploadFiles($request);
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
        $stageLists = StageList::where('is_hidden', 0)->orderBy('position', 'asc')->get();
        $stages = $booking->stages;
        $selectedUser = $booking->user;
        $cities = City::where('is_hidden', 0)->orderBy('title', 'asc')->get();

        return view('admin.bookings.edit', compact(
            'booking',
            'users',
            'selectedUser',
            'stageLists',
            'stages',
            'cities'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Booking $booking)
    {
        $validated = $this->getValidatedForUpdate($request);

        //dd($request->has('glonass_button'));
        //$validated['glonass_button'] = $validated['glonass_button'] === 'yes' ? 1 : ($validated['glonass_button'] === 'no' ? 0 : null);

        $glonassValue = $request->input('glonass_button', 'no');
        $validated['glonass_button'] = $glonassValue === 'yes' ? 1 : 0;

        $validatedFiles =  $this->bookingFileService->uploadFiles($request);
        $this->bookingFileService->deleteFiles($request, $booking);
        $validated = array_merge($validated, $validatedFiles);
        $booking->update($validated);

        // Update Stages
        $this->bookingService->updateStages($request, $booking);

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

    private function getBaseValidationRules(): array
    {
        return [
            'date' => 'required|date',
            'documents_scans' => 'nullable|file', //  скан документов для таможенного оформления
            'broker_agreement' => 'nullable|file', // договор с брокером
            'delivery_contract' => 'nullable|file',
            'passport_1' => 'nullable|file', //  паспорт
            'passport_2' => 'nullable|file',
            'passport_3' => 'nullable|file',
            'passport_4' => 'nullable|file',
            //'inn' => 'required|string|max:255', // inn
            'inn' => 'nullable|file', // ИНН
            'invoice_payment' => 'nullable|file', // инвойс на оплату
            'payment_receipt' => 'nullable|file', // скан квитанция об оплате
            'invoice_receipt' => 'nullable|file',
            'signed_agreement' => 'nullable|file', // подписанный договор с брокером
            'bank_agreement' => 'nullable|file',
            'statement' => 'nullable|file',
            'additional_1' => 'nullable|file',
            'additional_2' => 'nullable|file',
            'additional_3' => 'nullable|file',
            'glonass_button' => 'nullable|in:yes,no', // Кнопка глонасс – да/нет
            //'logistics_information' => 'nullable|string', // Доп. Логистическая информация
            // 'agreement' => 'nullable|file', // ??
            'direction' => 'nullable|string',
            'shipping_cost' => 'nullable|string',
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
