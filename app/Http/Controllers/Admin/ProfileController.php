<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class ProfileController extends Controller
{
    public string $name;

    public function setName($name)
    {
        $this->name = $name;
    }

    public function edit()
    {
        $user = Auth::user(); // Get current user
        return view('admin.users.settings', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        // Валидация данных
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Update profile
        $user->name = $request->name;
        $user->email = $request->email;

        if (!empty($request->password)) {
            $user->password = bcrypt($request->password); // Хешируем новый пароль
        }

        $user->save(); // Сохраняем изменения

        return redirect()->route('profile.edit')->with('success', 'Profile updated successfully.');
    }

}
