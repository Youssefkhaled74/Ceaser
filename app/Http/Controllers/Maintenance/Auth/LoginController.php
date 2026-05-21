<?php

namespace App\Http\Controllers\Maintenance\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest:maintenance')->except('logout');
    }

    public function showLoginForm()
    {
        return view('maintenance.auth.login'); 
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::guard('maintenance')->attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            return redirect()->route('maintenance.dashboard');

            // ولو عايز تخليه يروح للمكان اللي كان رايح له قبل كده لو موجود، استخدم السطر ده بدلاً:
            // return redirect()->intended(route('maintenance.dashboard'));
        }

        return back()->withErrors([
            'email' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.',
        ])->withInput($request->only('email', 'remember'));
    }

    public function logout(Request $request)
    {
        Auth::guard('maintenance')->logout();

        //$request->session()->invalidate();
        //$request->session()->regenerateToken();

        return redirect()->route('maintenance.login');
    }
}
