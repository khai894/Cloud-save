<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->is_admin) {
            return redirect()->route('admin.index');
        }

        $this->ensureDefaultAdminExists();

        return view('admin-login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $this->ensureDefaultAdminExists();

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email hoặc mật khẩu quản trị không chính xác.']);
        }

        if (! Auth::user()->is_admin) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Tài khoản này không có quyền quản trị viên.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.index'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function ensureDefaultAdminExists(): void
    {
        if (User::where('is_admin', true)->exists()) {
            return;
        }

        $email = (string) config('crown_of_ash.admin_email', 'admin@crownofash.local');
        $password = (string) config('crown_of_ash.admin_password', 'admin123456');

        $admin = User::firstOrNew(['email' => $email]);
        if (! $admin->exists) {
            $admin->name = 'Crown of Ash Admin';
            $admin->password = Hash::make($password);
        }
        $admin->is_admin = true;
        $admin->save();
    }
}
