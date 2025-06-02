<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\UserCreated;
use App\Models\User;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public const PUBLIC_IMAGE_FOLDER = 'public';

    public function __construct(
        private ImageUploadService $imageUploadService,
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //$users = User::paginate(15); // get users with pagination
        $users = User::role('user')->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Display a listing of the resource.
     */
    public function admins()
    {
        //$users = User::paginate(15); // get users with pagination
        $users = User::role('admin')->paginate(15);
        return view('admin.users.admins', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation
        $validated = $this->getValidatedForStore($request);

        // @ToDo: use serive
        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', self::PUBLIC_IMAGE_FOLDER);
            $validated['avatar'] = $path;
        }

        // Create user
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'avatar' => $validated['avatar'] ?? null,
        ]);

        // Set default role for user
        $user->assignRole('user');

        // Send email
        Mail::to($user->email)->send(new UserCreated($user, $validated['password']));

        return redirect()->route('admin.users.index')->with('success', __('messages.user_created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $roles = Role::all();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        // Validation and update
        $validated = $this->getValidatedForUpdate($request);

        if ($request->hasFile('avatar')) {
            // Remove old avatar
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Upload new avatar
            $path = $request->file('avatar')->store('avatars', self::PUBLIC_IMAGE_FOLDER);
            $validated['avatar'] = $path;
        }

        $user->syncRoles($request->roles); // update user roles
        $user->update([
            'name' => $validated['name'],
            'avatar' => $validated['avatar'] ?? $user->avatar, // if there is no avatar, leave the old one
        ]);

        return redirect()->route('admin.users.index')->with('success', __('messages.user_updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', __('messages.user_deleted'));
    }

    private function getBaseValidationRules(): array
    {
        return [
            'name' => 'required|string|max:255',
            //'email' => 'required|email|unique:users,email',
            'avatar' => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048',
            'roles' => 'required|array', // Make sure the roles come as an array
            'roles.*' => 'exists:roles,name', // Checking for the existence of a role
        ];
    }

    private function getValidatedForUpdate(Request $request): array
    {
        return $request->validate($this->getBaseValidationRules());
    }

    private function getValidatedForStore(Request $request): array
    {
        return $request->validate(array_merge(
            $this->getBaseValidationRules(),
            [
                'password' => 'required|string|confirmed|min:8',
            ]
        ));
    }
}
