<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\User;

class LoginController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('username', $request->username)->first();

        if (!$user) {
            return back()->with('error', 'Username tidak ditemukan.');
        }

        // Login manual (sementara tanpa bcrypt)
        if ($request->password != $user->password) {
            return back()->with('error', 'Password salah.');
        }

        Session::put('login', true);
        Session::put('id_user', $user->id_user);
        Session::put('fullname', $user->fullname);
        Session::put('role', $user->role);

        return redirect('/dashboard');
    }

    public function logout(Request $request)
    {
        Session::flush();

        return redirect('/login');
    }
}
