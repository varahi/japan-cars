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
    private const PUBLIC_IMAGE_PATH = 'avatars';

    private const DOCUMETS_IMAGE_PATH = 'documents';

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
        $validated = $this->getValidatedForStore($request); // Validation

        // Avatar file
        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $this->imageUploadService->uploadImage($request, new User(), self::PUBLIC_IMAGE_PATH, 'avatar');
        }

        // Agreement file
        if ($request->hasFile('agreement')) {
            $validated['agreement'] = $this->imageUploadService->uploadImage($request, new User(), self::DOCUMETS_IMAGE_PATH, 'agreement');
        }

        // Receipt file
        if ($request->hasFile('receipt')) {
            $validated['receipt'] = $this->imageUploadService->uploadImage($request, new User(), self::DOCUMETS_IMAGE_PATH, 'receipt');
        }

        $user = User::create($validated);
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
        $userRole = $user->roles()->first();
        $userRole = $userRole->name;

        return view('admin.users.edit', compact('user', 'roles', 'userRole'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $validated = $this->getValidatedForUpdate($request); // Validation and update

        if ($request->has('delete_avatar') && $request->delete_avatar == '1') {
            if ($user->avatar) {
                $this->imageUploadService::deleteImage($user->avatar);
                $user->avatar = null;
            }
        }

        // Avatar file
        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $this->imageUploadService->uploadImage($request, new User(), self::PUBLIC_IMAGE_PATH, 'avatar');
        }

        // Agreement file
        if ($request->hasFile('agreement')) {
            $validated['agreement'] = $this->imageUploadService->uploadImage($request, new User(), self::DOCUMETS_IMAGE_PATH, 'agreement');
        }
        if ($request->has('delete_agreement') && $request->delete_agreement == '1') {
            if ($user->agreement) {
                $this->imageUploadService::deleteImage($user->agreement);
                $user->agreement = null;
            }
        }

        // Receipt file
        if ($request->hasFile('receipt')) {
            $validated['receipt'] = $this->imageUploadService->uploadImage($request, new User(), self::DOCUMETS_IMAGE_PATH, 'receipt');
        }
        if ($request->has('delete_receipt') && $request->delete_receipt == '1') {
            if ($user->receipt) {
                $this->imageUploadService::deleteImage($user->receipt);
                $user->receipt = null;
            }
        }

        if (!empty($request->password)) {
            $user->password = bcrypt($request->password); // Hash new pass
        }

        $user->syncRoles($request->roles); // update user roles
        $user->update($validated);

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
            'phone' => 'nullable|string|max:255',
            'deposit' => 'nullable|string|max:255',
            'agreement' => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048',
            'receipt' => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048',
            'avatar' => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048',
        ];
    }

    private function getValidatedForUpdate(Request $request): array
    {
        return $request->validate(array_merge(
            $this->getBaseValidationRules(),
            [
                'roles' => 'required|array', // Make sure the roles come as an array
                'roles.*' => 'exists:roles,name', // Checking for the existence of a role
                'password' => 'nullable|string|min:8|confirmed',
            ]
        ));
    }

    private function getValidatedForStore(Request $request): array
    {
        return $request->validate(array_merge(
            $this->getBaseValidationRules(),
            [
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|confirmed|min:8',
            ]
        ));
    }
}
