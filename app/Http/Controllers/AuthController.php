<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

   public function register(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6',
        'role' => 'required|in:admin,kasir'
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => $request->password, 
        'role' => $request->role
    ]);

    return redirect('/login')->with('success', 'Register berhasil');
}

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();
if ($user && $user->password === $request->password) {

    session([
        'user_id' => $user->id,
        'user_name' => $user->name,
        'user_role' => $user->role
    ]);

    if ($user->role == 'admin') {
        return redirect('/barang'); 
    } else {
        return redirect('/kasir/dashboard');
    }
}

        return back()->with('error', 'Email atau password salah');
    }

    

    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }
}