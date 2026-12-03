<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        // Ambil input filter dari URL (default: semua)
        $roleFilter = $request->query('role', 'semua');

        $query = User::latest();

        // Kalau filternya bukan 'semua', terapkan filter role
        if ($roleFilter !== 'semua') {
            $query->where('role', $roleFilter);
        }

        $users = $query->get();
        return view('dlh.users.index', compact('users', 'roleFilter'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'role' => 'required|in:masyarakat,dlh,supir', // 🔥 Tambah masyarakat
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return back()->with('success', 'User berhasil ditambahkan!');
    }

       public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:masyarakat,dlh,supir',
        ]);

        $user->update(['role' => $request->role]);
        return back()->with('success', 'Role berhasil diubah!');
    }
}