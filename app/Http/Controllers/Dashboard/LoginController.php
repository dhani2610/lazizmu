<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function __construct()
    {
        if (session()->has('user_role')) {
            $role = session('user_role');
            
            if ($role === 'admin') {
                redirect()->route('admin.dashboard')->send();
            } elseif ($role === 'donatur') {
                redirect()->route('donatur.dashboard')->send();
            } elseif ($role === 'affiliator') {
                redirect()->route('admin.dashboard')->send();
            }
        }
    }
    public function index()
    {
        return view('dashboard.login.index');
    }
    public function checkLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            session()->put('user_id', Auth::id());
            session()->put('user_name', Auth::user()->name);
            session()->put('user_email', Auth::user()->email);
            session()->put('user_phone', Auth::user()->phone);
            session()->put('user_role', Auth::user()->role);
            if (Auth::user()->role == 'admin') {
                return redirect()->intended('/admin/dashboard');
            } else if (Auth::user()->role == 'donatur') {
                return redirect()->intended('/donatur/dashboard');
            } else if (Auth::user()->role == 'affiliator') {
                return redirect()->intended('/admin/dashboard');
            } else if (Auth::user()->role == 'masyarakat' || Auth::user()->role == 'operator ambulance') {
                return redirect()->intended('/admin/dashboard');
            }
        }
        return redirect('/login')->withErrors([
            'email' => 'Periksa kembali email anda',
            'password' => 'Periksa kembali password anda',
        ]);
    }
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'You have been logged out.');
    }
    public function daftar()
    {
        return view('dashboard.login.daftar');
    }
    public function register(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|numeric',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|string',
        ]);

        User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'password' => Hash::make($request->input('password')),
            'role' => $request->input('role'),
        ]);

        return redirect('/login')->with('success', 'Registration successful. Please login.');
    }
}
