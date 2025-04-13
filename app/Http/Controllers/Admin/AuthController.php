<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::guard('admin')->check()) {
            return redirect(url('admin/dashboard'));
        }
        return view('admin.auth.index');
    }
    public function logout()
    {
        auth()->logout();
        return redirect(url(''));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('admin')->attempt($credentials, $request->remember)) {
            return redirect()->intended('admin/dashboard')->with('success', __('admin.Login successful'));
        }

        return redirect(url('admin/login'))->withErrors([
            'email' => __('admin.The provided credentials do not match our records.'),
        ])->withInput($request->only('email', 'remember'));
    }

    public function loginPage()
    {
        return view('admin.auth.index');
    }

    public function registerPage()
    {
        return view('admin.auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect(url('admin/login'))->with('success', __('admin.Admin registered successfully'));
    }
}
