<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class ProfileController extends Controller
{
    private const PUBLIC_IMAGE_PATH = 'avatars';

    private const DOCUMETS_IMAGE_PATH = 'documents';

    public function __construct(
        private ImageUploadService $imageUploadService,
    ) {
    }

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $roles = Role::all();
        return view('site.profile.edit', [
            'user' => $request->user(),
            'roles' => $roles,
        ]);
    }


    /**
     * Display the user's profile form.
     */
    public function profile(Request $request): View
    {
        $user = Auth::user();
        $bookings = Booking::with('user')
            ->where('user_id', $user->id)
            //->where('status', 0)
            ->get();

        return view('site.profile.profile', [
            'user' => $request->user(),
            'bookings' => $bookings,
        ]);
    }

    /**
     * Display the user's profile form.
     */
    public function changePassword(Request $request): View
    {
        return view('site.profile.change_password', [
            'user' => $request->user(),
        ]);
    }

    public function updatePassword(Request $request)
    {

        $user = Auth::user();

        // Valid data
        $validated = Validator::make($request->all(), [
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($validated->fails()) {
            return redirect()->back()->withErrors($validated)->withInput();
            //return back()->withErrors('status', 'Пароли не совпадают');
            //return back()->with('status', 'Пароли не совпадают');
        }

        if (!empty($request->password)) {
            $user->password = bcrypt($request->password); // Hash new pass
        }

        $user->save(); // Save changes

        return redirect()->route('profile.edit')->with('success', __('messages.profile_updated_successfully'));
    }

    public function messages()
    {
        return [
            'password.confirmed' => 'Ваши пароли не совпадают.', // Кастомное сообщение
            'password.min' => 'Пароль должен содержать минимум 8 символов.', // Кастомное сообщение
        ];
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // Valid data
        $validated = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'avatar' => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048',
        ]);

        if ($validated->fails()) {
            return redirect()->back()->withErrors($validated)->withInput();
        }

        // Update profile
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->city = $request->city;

        if ($request->hasFile('avatar')) {
            $user->avatar = $this->imageUploadService->uploadImage($request, new User(), self::PUBLIC_IMAGE_PATH, 'avatar');
        }

        if (!empty($request->password)) {
            $user->password = bcrypt($request->password); // Hash new pass
        }

        if ($request->has('delete_avatar') && $request->delete_avatar == '1') {
            if ($user->avatar) {
                $this->imageUploadService::deleteImage($user->avatar);
                $user->avatar = null;
            }
        }

        if ($request->hasFile('avatar')) {
            $this->imageUploadService->uploadImage($request, $user, self::PUBLIC_IMAGE_PATH, 'avatar');
        }

        $user->save(); // Save changes

        return Redirect::route('profile.profile')->with('success', __('messages.profile_updated'));
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {

        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/login')->with('success', __('messages.profile_deleted_successfully'));
    }

    public function uploadAgreement(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'agreement' => 'nullable|file|mimes:pdf,doc,docx,jpg,zip,rar|max:40960',
            //'delete_agreement' => 'nullable|boolean',
        ]);

        if ($request->hasFile('agreement')) {
            $validated['agreement'] = $this->imageUploadService->uploadImage($request, new User(), self::DOCUMETS_IMAGE_PATH, 'agreement');
        }
        if ($request->has('delete_agreement') && $request->delete_agreement == '1') {
            if ($user->agreement) {
                $this->imageUploadService::deleteImage($user->agreement);
                $user->agreement = null;
            }
        }
        $user->update($validated);

        return redirect()->route('profile.profile')->with('success', __('messages.agreement_updated'));
    }

    public function uploadReceipt(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'receipt' => 'nullable|file|mimes:pdf,doc,docx,jpg,zip,rar|max:40960',
        ]);

        if ($request->hasFile('receipt')) {
            $validated['receipt'] = $this->imageUploadService->uploadImage($request, new User(), self::DOCUMETS_IMAGE_PATH, 'receipt');
        }
        if ($request->has('delete_receipt') && $request->delete_receipt == '1') {
            if ($user->receipt) {
                $this->imageUploadService::deleteImage($user->receipt);
                $user->receipt = null;
            }
        }

        $user->update($validated);

        return redirect()->route('profile.profile')->with('success', __('messages.receipt_updated'));
    }
}
