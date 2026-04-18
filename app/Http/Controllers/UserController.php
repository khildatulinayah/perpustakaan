<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $query = User::where('role', '!=', 'perpustakawan');

        if ($role = request('role')) {
            if (in_array($role, ['guru','siswa'])) {
                $query->where('role', $role);
            }
        }

        if ($search = request('search')) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(10)->withQueryString();
        
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:guru,siswa',
            'nis' => 'nullable|string|unique:users,nis',
            'teacher_code' => 'nullable|string|unique:users,teacher_code',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'nis' => $request->nis,
            'teacher_code' => $request->teacher_code,
        ]);

        return redirect()->route('perpustakawan.users.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function show(User $user)
    {
        $user->load('borrowings.book');
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:guru,siswa',
            'password' => 'nullable|string|min:8|confirmed',
            'nis' => 'nullable|string|unique:users,nis,' . $user->id,
            'teacher_code' => 'nullable|string|unique:users,teacher_code,' . $user->id,
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'nis' => $request->nis,
            'teacher_code' => $request->teacher_code,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        return redirect()->route('perpustakawan.users.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        // Prevent deleting perpustakawan
        if ($user->role === 'perpustakawan') {
            return redirect()->route('perpustakawan.users.index')
                ->with('error', 'Tidak dapat menghapus akun perpustakawan.');
        }

        $user->delete();

        return redirect()->route('perpustakawan.users.index')
            ->with('success', 'User berhasil dihapus.');
    }
}