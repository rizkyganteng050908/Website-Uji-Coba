<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'Username' => 'required',
            'Password' => 'required',
        ]);

        $user = User::where('Username', $request->Username)->first();

        if ($user) {
            $passwordValid = Hash::isHashed($user->Password)
                ? Hash::check($request->Password, $user->Password)
                : $request->Password === $user->Password;

            if ($passwordValid) {
                Auth::login($user);

                if (strtolower($user->Role) === 'admin' || strtolower($user->Role) === 'pemilik') {
                    return redirect()->route('dashboard');
                }
                return redirect()->route('transaksi.index');
            }
        }

        return back()->with('error', 'Username atau Password salah!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}