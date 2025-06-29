<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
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
        return view('site.profile.profile', [
            'user' => $request->user(),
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
}
