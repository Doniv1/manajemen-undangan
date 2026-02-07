<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    public function index()
    {
        // Hide Admin 1 (Super Admin) from list
        $users = User::with('invitation')->where('id', '!=', 1)->latest()->paginate(10);
        return view('admin.user.index', compact('users'));
    }

    public function create()
    {
        return view('admin.user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:admin,user'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        if ($request->role === 'user') {
            // Create default invitation
            $user->invitations()->create([
                'groom_name' => 'Mempelai Pria',
                'bride_name' => 'Mempelai Wanita',
                'status' => 'published', // Publish by default so link works immediately
            ]);
        }

        return redirect()->route('admin.user.index')
            ->with('success', "User {$user->name} berhasil ditambahkan!");
    }

    public function edit(User $user)
    {
        if ($user->id === 1) {
            return redirect()->back()->with('error', 'Tidak dapat mengedit Super Admin.');
        }
        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        if ($user->id === 1) {
            return redirect()->back()->with('error', 'Tidak dapat mengubah Super Admin.');
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'role' => ['required', 'in:admin,user'],
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ]);

        if ($request->filled('password')) {
            $request->validate([
                'password' => ['confirmed', Rules\Password::defaults()],
            ]);
            $user->update([
                'password' => Hash::make($request->password),
            ]);
        }

        return redirect()->route('admin.user.index')
            ->with('success', "User {$user->name} berhasil diperbarui!");
    }

    public function destroy(User $user)
    {
        if ($user->id === 1) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus Super Admin.');
        }

        $user->delete();

        return redirect()->route('admin.user.index')
            ->with('success', 'User berhasil dihapus!');
    }
}
