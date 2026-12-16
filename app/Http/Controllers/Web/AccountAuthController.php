<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AccountAuthController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        $this->rememberReturnUrl($request);

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email hoặc mật khẩu không chính xác.']);
        }

        $request->session()->regenerate();

        $returnUrl = $this->pullReturnUrl($request);

        return redirect()->intended($returnUrl);
    }

    public function showRegister(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        $this->rememberReturnUrl($request);

        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:80'],
            'email' => ['required', 'email', 'max:160', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Vui lòng nhập tên hiển thị.',
            'email.unique' => 'Email này đã được đăng ký tài khoản.',
            'password.min' => 'Mật khẩu cần tối thiểu 6 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
        ]);

        $user = new User();
        $user->name = $validated['name'];
        $user->email = strtolower(trim($validated['email']));
        $user->password = Hash::make($validated['password']);
        $user->is_admin = false;
        $user->role = 'player';
        $user->save();

        Auth::login($user);
        $request->session()->regenerate();

        $returnUrl = $this->pullReturnUrl($request);

        return redirect()->intended($returnUrl);
    }

    private function rememberReturnUrl(Request $request): void
    {
        $referer = (string) $request->headers->get('referer', '');
        if ($referer === '') {
            return;
        }

        $parsed = parse_url($referer);
        $host = $parsed['host'] ?? null;
        if ($host !== null && strcasecmp($host, $request->getHost()) !== 0) {
            return;
        }

        $path = $parsed['path'] ?? '/';
        $blockedPaths = ['/login', '/register', '/logout', '/admin/login'];
        if (in_array($path, $blockedPaths, true)) {
            return;
        }

        $query = isset($parsed['query']) ? '?' . $parsed['query'] : '';
        $request->session()->put('auth.return_url', $path . $query);
    }

    private function pullReturnUrl(Request $request): string
    {
        $url = (string) $request->session()->pull('auth.return_url', route('home'));

        return str_starts_with($url, '/') || str_starts_with($url, url('/'))
            ? $url
            : route('home');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
