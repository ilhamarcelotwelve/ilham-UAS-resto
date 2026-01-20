<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    // Tampilkan form login
    public function showLogin()
    {
        return view('admin.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $admin = DB::table('admins')
            ->where('username', $request->username)
            ->first();

        if ($admin && password_verify($request->password, $admin->password)) {
            // Set session
            session(['admin_id' => $admin->id]);
            session(['admin_username' => $admin->username]);

            return redirect('/admin/dashboard')->with('success', 'Login berhasil!');
        }

        return back()->with('error', 'Username atau password salah!');
    }

    // Logout
    public function logout()
    {
        session()->forget(['admin_id', 'admin_name', 'admin_username']);
        return redirect('/admin/login')->with('success', 'Logout berhasil!');
    }
}
