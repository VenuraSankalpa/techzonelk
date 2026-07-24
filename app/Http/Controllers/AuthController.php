<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

//Inheritance use
class AuthController extends Controller
{
    
    public function showRegister()
    {
        if (url()->previous() !== url('/login') && url()->previous() !== url('/register')) {
            session(['url.intended' => url()->previous()]);
        }
        return view('auth.register');
    }

    
    public function register(Request $request)
    {
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|digits:10', 
            'address' => 'required|string|max:500', 
            'password' => 'required|string|min:8|confirmed', 
        ], [
            'email.unique' => 'This email is already registered!',
            'phone.digits' => 'Phone number must be exactly 10 digits!',
            'password.min' => 'Password must be at least 8 characters long!',
            'password.confirmed' => 'Passwords do not match!'
        ]);

        
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'password' => Hash::make($request->password),//Abstraction use
            'role' => 'customer', 
            'email_verified_at' => now() 
        ]);

        
        Auth::login($user); //Abstraction use

        
        return redirect()->intended('/')->with('register_success', 'Registered Successfully!');
    }

    
    public function showLogin()
    {
        if (url()->previous() !== url('/login') && url()->previous() !== url('/register')) {
            session(['url.intended' => url()->previous()]);
        }
        return view('auth.login');
    }

    
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            //Polymorphism use
            if (Auth::user()->role === 'admin') {
                return redirect()->intended('/admin/dashboard')->with('login_success', 'Welcome Admin!');
            }
            return redirect()->intended('/')->with('login_success', 'Logged in Successfully!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Logged out successfully');
    }
}
