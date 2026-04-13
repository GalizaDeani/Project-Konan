<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class KelolaPenggunaController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();
        return view('admin.kelola_pengguna.index', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'nip'      => 'required|string|unique:users,nip',
            'username' => 'required|string|unique:users,username',
            'email'    => 'nullable|email|unique:users,email',
            'password' => 'required|min:6',
            'role'     => 'required|in:admin,user'
        ], [
            'nip.unique' => 'NIP ini sudah terdaftar di sistem.',
            'username.unique' => 'Username ini sudah dipakai pengguna lain.'
        ]);

        User::create([
            'name'     => $request->name,
            'nip'      => $request->nip,
            'username' => $request->username,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role
        ]);

        return back()->with('success', 'Pengguna berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:255',
            'nip'      => 'required|string|unique:users,nip,' . $user->id,
            'username' => 'required|string|unique:users,username,' . $user->id,
            'email'    => 'nullable|email|unique:users,email,' . $user->id,
            'role'     => 'required|in:admin,user',
            'password' => 'nullable|min:6',
        ], [
            'nip.unique' => 'NIP ini sudah terdaftar di sistem.',
            'username.unique' => 'Username ini sudah dipakai pengguna lain.'
        ]);

        $data = [
            'name'     => $request->name,
            'nip'      => $request->nip,
            'username' => $request->username,
            'email'    => $request->email,
            'role'     => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return back()->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        if (Auth::id() == $id) {
            return back()->withErrors(['error' => 'Anda tidak bisa menghapus akun sendiri!']);
        }

        User::destroy($id);
        return back()->with('success', 'User berhasil dihapus');
    }
}