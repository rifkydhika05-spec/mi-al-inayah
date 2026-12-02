<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class AuthController extends Controller
{
    public function loginForm() { return view('admin.login'); }

    public function login(Request $request)
    {
        $data = $request->validate(['identity' => 'required|string', 'password' => 'required|string']);
        $user = User::where('email', $data['identity'])->orWhere('name', $data['identity'])->first();
        if ($user && $user->locked_until && now()->lessThan($user->locked_until)) {
            return back()->withErrors(['identity' => 'Login gagal atau akun terkunci sementara.'])->onlyInput('identity');
        }
        if (!$user || !$user->active || !Hash::check($data['password'], $user->password)) {
            if ($user) {
                $failed = $user->failed_attempts + 1;
                $user->forceFill(['failed_attempts' => $failed, 'locked_until' => $failed >= 5 ? now()->addMinutes(15) : null])->save();
            }
            School::log('login_failed', 'Percobaan login gagal');
            return back()->withErrors(['identity' => 'Login gagal atau akun terkunci sementara.'])->onlyInput('identity');
        }
        $user->forceFill(['failed_attempts' => 0, 'locked_until' => null])->save();
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        School::log('login', 'Pengguna masuk');
        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request)
    {
        School::log('logout', 'Pengguna keluar');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    public function forgotForm() { return view('admin.forgot'); }

    public function forgot(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        if (config('mail.default') === 'log' || config('mail.default') === 'array') {
            return back()->with('notice', 'Reset melalui email belum tersedia. Hubungi administrator sekolah.');
        }
        $status = Password::sendResetLink($request->only('email'));
        return back()->with('notice', 'Jika alamat terdaftar, tautan reset akan dikirim.')
            ->with('reset_link_sent', $status === Password::RESET_LINK_SENT);
    }

    public function resetForm(string $token) { return view('admin.reset', compact('token')); }

    public function reset(Request $request)
    {
        $request->validate(['token' => 'required', 'email' => 'required|email',
            'password' => 'required|confirmed|min:8|regex:/[A-Za-z]/|regex:/[0-9]/']);
        $status = Password::reset($request->only('email', 'password', 'password_confirmation', 'token'), function ($user, $password) {
            $user->forceFill(['password' => Hash::make($password), 'remember_token' => null])->save();
        });
        return $status === Password::PASSWORD_RESET ? redirect()->route('admin.login')->with('success', 'Kata sandi diperbarui.') : back()->withErrors(['email' => 'Tautan tidak valid atau kedaluwarsa.']);
    }
}
