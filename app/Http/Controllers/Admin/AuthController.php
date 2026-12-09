<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('admin.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = User::query()
            ->where('username', trim($credentials['username']))
            ->first();

        $authenticated = false;
        if ($user) {
            $stored = (string) $user->password;
            $plain = $credentials['password'];

            if (strlen($stored) === 32 && ctype_xdigit($stored)) {
                if (hash_equals(strtolower($stored), md5($plain))) {
                    $authenticated = true;
                    $user->password = Hash::make($plain);
                    $user->save();
                }
            } elseif (Hash::check($plain, $stored)) {
                $authenticated = true;
            }
        }

        if (! $authenticated) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['login' => 'Username atau password salah!']);
        }

        Auth::guard('admin')->login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('admin')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
