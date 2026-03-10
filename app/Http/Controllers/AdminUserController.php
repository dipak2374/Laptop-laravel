<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminUserController extends Controller
{
    public function index()
    {
        $perPage = 5;
        $users = User::orderBy('id', 'asc')->paginate($perPage);
        return view('Admin.user', compact('users'));
    }

    public function create()
    {
        return view('Admin.create_user');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|unique:users,phone',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|string',
            'status' => 'nullable|in:active,inactive',
        ]);

        // handle avatar upload
        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $data['avatar'] = $path;
        }

        $data['password'] = Hash::make($data['password']);
        // default status
        if (empty($data['status'])) {
            $data['status'] = 'active';
        }
        User::create($data);

        return redirect()->route('Admin.user')->with('success', 'User created successfully');
    }

    public function show(User $user)
    {
        return view('Admin.show_user', compact('user'));
    }

    public function edit(User $user)
    {
        return view('Admin.edit_user', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|unique:users,phone,' . $user->id,
            'role' => 'required|string',
            'status' => 'nullable|in:active,inactive',
        ]);

        // handle avatar replacement
        if ($request->hasFile('avatar')) {
            // delete old avatar if exists
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        if ($request->filled('password')) {
            $request->validate(['password' => 'nullable|string|min:6|confirmed']);
            $data['password'] = Hash::make($request->password);
        }

        // ensure status is set (default to active)
        if (!array_key_exists('status', $data) || empty($data['status'])) {
            $data['status'] = $user->status ?? 'active';
        }

        $user->update($data);

        return redirect()->route('Admin.user')->with('success', 'User updated successfully');
    }

    public function destroy(User $user)
    {
        // remove avatar file
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }
        $user->delete();
        return redirect()->route('Admin.user')->with('success', 'User deleted successfully');
    }
}
