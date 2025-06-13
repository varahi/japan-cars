<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class ProfileController extends Controller
{
    private const PUBLIC_IMAGE_PATH = 'avatars';

    public function __construct(
        private ImageUploadService $imageUploadService,
    ) {
    }

    public function edit()
    {
        $user = Auth::user(); // Get current user
        return view('admin.users.profile', compact('user'));
    }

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

        return redirect()->route('profile.edit')->with('success', __('messages.profile_updated_successfully'));
    }

}
