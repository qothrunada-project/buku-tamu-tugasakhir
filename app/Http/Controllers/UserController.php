<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $user = User::all();
        return view('backend.v_user.index', compact('user'));
    }

    public function create()
    {
        return view('backend.v_user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'username' => 'required|unique:users,username',
            'hp' => 'required',

            // Validasi Password
            'password' => [
                'required',
                'min:12',
                'regex:/[A-Z]/',      // huruf besar
                'regex:/[a-z]/',      // huruf kecil
                'regex:/[0-9]/',      // angka
                'regex:/[^A-Za-z0-9]/' // simbol
            ],

            // Konfirmasi password
            'password_confirmation' => 'required|same:password',

            'role' => 'required',
            'status' => 'required'
        ], [
            'username.unique' => 'Username sudah digunakan, silakan pakai yang lain.',
            'password.min' => 'Password minimal 12 karakter.',
            'password.regex' => 'Password harus mengandung huruf besar, huruf kecil, angka, dan simbol.',
            'password_confirmation.same' => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'hp' => $request->hp,
            'password' => bcrypt($request->password),
            'role' => $request->role,
            'status' => $request->status,
        ]);

        return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('backend.v_user.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'nama'      => 'required|string|max:100',
            'username'  => 'required|string|max:100|unique:users,username,' . $user->id,
            'hp'        => 'nullable|string|max:20',
            'role'      => 'required|string',
            'status'    => 'required|string',
            'password'  => [
                'nullable',
                'string',
                'min:12',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]+$/'
            ],
        ], [
            'password.min'   => 'Password minimal harus 12 karakter.',
            'password.regex' => 'Password harus mengandung huruf besar, huruf kecil, angka, dan karakter spesial.',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('user.index')->with('success', 'User berhasil diperbarui.');
    }


    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('user.index')->with('success', 'User berhasil dihapus.');
    }
}
