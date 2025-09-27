<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\RegisterRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginRequest;

class AuthController extends Controller
{
    public function register()
    {
        return view('Auth.register');
    }

    public function postRegister( RegisterRequest $request)
    {
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->get('password')),
        ]);
        return redirect()->route('login')->with('success', 'Registration successful. Please login.');

    }
    public function login()
    {
        return view('Auth.login');
    }
        public function postLogin(LoginRequest $request)
    {
        
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/home')->with('success', 'Logged in successfully');
        }
        return back()->withErrors([
            'email' => 'invalid credentials',
        ])->withInput();
    }        

        public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/home')->with('success', 'Logged out successfully')    ;
    }
    public function home()
    {
        return view('Auth.home');
    }

}
