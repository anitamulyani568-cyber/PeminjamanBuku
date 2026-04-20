<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')
            ->latest()
            ->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:' . User::ROLE_USER . ',' . User::ROLE_ADMIN],
            'phone' => ['nullable', 'string', 'max:16', 'unique:users'],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'phone' => $data['phone'] ?? null,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User anggota berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:' . User::ROLE_USER . ',' . User::ROLE_ADMIN],
            'phone' => ['nullable', 'string', 'max:16', 'unique:users,phone,' . $user->id],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil diperbarui.');
    }

    public function show(User $user)
    {
        $user->loadCount(['borrowings as total_borrowings']);
        $user->load(['borrowings' => function ($query) {
            $query->with('book')->latest()->take(5);
        }]);

        return view('admin.users.show', compact('user'));
    }

    public function destroy(User $user)
    {
        if ($user->borrowings()->whereIn('status', ['pending', 'borrowed'])->exists()) {
            return back()->with('error', 'User memiliki peminjaman aktif. Selesaikan dulu.');
        }

        $user->borrowings()->delete();
        $user->delete();

        return back()->with('success', 'User berhasil dihapus.');
    }
}

