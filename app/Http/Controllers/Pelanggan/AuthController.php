<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('pelanggan.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'kode_pelanggan' => ['required', 'string', 'max:20'],
            'no_ktp' => ['required', 'string', 'max:30'],
        ], [
            'kode_pelanggan.required' => 'Kode pelanggan wajib diisi.',
            'no_ktp.required' => 'Nomor KTP wajib diisi.',
        ]);

        $pelanggan = Pelanggan::query()
            ->where('kode_pelanggan', trim($credentials['kode_pelanggan']))
            ->where('no_ktp', trim($credentials['no_ktp']))
            ->first();

        if (! $pelanggan) {
            return back()
                ->withInput($request->only('kode_pelanggan'))
                ->withErrors(['login' => 'Kode pelanggan atau No. KTP tidak sesuai.']);
        }

        Auth::guard('pelanggan')->login($pelanggan);
        $request->session()->regenerate();

        return redirect()->intended(route('pelanggan.beranda'));
    }

    public function showRegister(): View
    {
        return view('pelanggan.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $request->merge([
            'kode_pelanggan' => strtoupper(trim((string) $request->input('kode_pelanggan'))),
            'no_telepon' => trim((string) $request->input('no_telepon')),
            'no_ktp' => trim((string) $request->input('no_ktp')),
        ]);

        $validated = $request->validate([
            'kode_pelanggan' => ['required', 'string', 'max:20', 'unique:pelanggan,kode_pelanggan'],
            'nama_pelanggan' => ['required', 'string', 'max:100'],
            'no_telepon' => ['required', 'string', 'max:25', 'unique:pelanggan,no_telepon'],
            'alamat' => ['required', 'string'],
            'no_ktp' => ['required', 'string', 'max:30', 'unique:pelanggan,no_ktp'],
        ], [
            'kode_pelanggan.unique' => 'Kode pelanggan sudah terdaftar.',
            'no_telepon.unique' => 'Nomor telepon sudah terdaftar.',
            'no_ktp.unique' => 'Nomor KTP sudah terdaftar.',
        ]);

        $pelanggan = Pelanggan::create([
            'kode_pelanggan' => trim($validated['kode_pelanggan']),
            'nama_pelanggan' => trim($validated['nama_pelanggan']),
            'no_telepon' => trim($validated['no_telepon']),
            'alamat' => trim($validated['alamat']),
            'no_ktp' => trim($validated['no_ktp']),
        ]);

        Auth::guard('pelanggan')->login($pelanggan);
        $request->session()->regenerate();

        return redirect()->route('pelanggan.beranda');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('pelanggan')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('pelanggan.beranda');
    }
}
