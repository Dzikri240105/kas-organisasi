<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Route;

class RegisteredUserController extends Controller
{
    /**
     * Show the registration view.
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        /**
         * ===============================
         * JIKA ADMIN MENAMBAHKAN ANGGOTA
         * ===============================
         */
        if (Auth::check()) {
            return redirect()->route('anggota.index')
                ->with('success', 'Anggota berhasil ditambahkan');
        }

        /**
         * ===============================
         * REGISTRASI NORMAL (USER SENDIRI)
         * ===============================
         */
        Auth::login($user);

        return redirect()->route('dashboard');
    }
}
