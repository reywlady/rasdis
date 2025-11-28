<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'usname' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('usname', $credentials['usname'])->first();

        if ($user && $user->uspwd === $credentials['password']) {
            Auth::login($user);
            $request->session()->regenerate();
            
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'usname' => 'Credenciales incorrectas.',
        ]);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'usname' => 'required|unique:users,usname|max:15',
            'usemail' => 'required|email|unique:users,usemail|max:45',
            'uslevel' => 'required|in:1,2',
            'uspwd' => 'required|max:15',
        ]);

        User::create([
            'usname' => $request->usname,
            'usemail' => $request->usemail,
            'uslevel' => $request->uslevel,
            'uspwd' => $request->uspwd,
        ]);

        return redirect('/login')->with('success', 'Usuario registrado exitosamente.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Fin de sesión.');
    }
}