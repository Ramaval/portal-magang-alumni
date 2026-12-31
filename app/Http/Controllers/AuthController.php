<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau password salah.']);
        }

        $request->session()->regenerate();

        return $this->redirectByRole($request->user()->role);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'role' => ['required', 'in:pelamar,perusahaan'],
            'nama_perusahaan' => ['required_if:role,perusahaan', 'nullable', 'string', 'max:150'],
            'bidang' => ['required_if:role,perusahaan', 'nullable', 'string', 'max:100'],
            'nim' => ['nullable', 'string', 'max:30', 'unique:pelamars,nim'],
            'program_studi' => ['required_if:role,pelamar', 'nullable', 'string', 'max:100'],
            'status' => ['required_if:role,pelamar', 'nullable', 'in:mahasiswa,alumni'],
        ]);

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
            ]);

            if ($validated['role'] === 'perusahaan') {
                DB::table('perusahaan')->insert([
                    'user_id' => $user->id,
                    'nama' => $validated['nama_perusahaan'],
                    'bidang' => $validated['bidang'] ?? null,
                    'terverifikasi' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                DB::table('pelamars')->insert([
                    'user_id' => $user->id,
                    'nim' => $validated['nim'] ?? null,
                    'program_studi' => $validated['program_studi'],
                    'status' => $validated['status'] ?? 'mahasiswa',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectByRole($user->role);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function redirectByRole(string $role)
    {
        return match ($role) {
            'admin' => redirect()->intended(route('admin.dashboard')),
            'perusahaan' => redirect()->intended(route('perusahaan.dashboard')),
            default => redirect()->intended(route('lowongan.index')),
        };
    }
}
