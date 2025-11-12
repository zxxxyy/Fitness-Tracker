<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

use App\Models\User;

use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    Public function showRegister() {
        return view('register');
    }

    public function register(Request $request) {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email| unique:users',
            'password' => 'required|min:8|confirmed',
        ]);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
    Hash::make($request->password),
        ]);

        Auth::login($user);
        return redirect('/login')->with('success', 'Akun berhasil dibuat!');
    }  

    public function showLogin(){
        return view('login');
    }

    public function login(Request $request){
        $credentials =
        $request->only('email', 'password');

        if (Auth::attempt($credentials)){
            $request->session()->regenerate();
            return redirect('/dasboard');
        }
        return back()->withErrors([
            'email' => 'Email atau Password salah' ,
        ]);
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();

$request-session()-regenerateToken();
        return redirect('/login');
    }
}