<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Tampilkan form register
    public function showRegister()
    {
        if (session('customer_id')) {
            return redirect('/customer/profile');
        }
        return view('customer.register');
    }

    // Proses register
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:customers',
            'phone' => 'required|string',
            'address' => 'required|string',
            'password' => 'required|min:6|confirmed',
        ]);

        $customer = Customer::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'password' => Hash::make($request->password),
        ]);

        // Set session
        session(['customer_id' => $customer->id]);
        session(['customer_name' => $customer->name]);
        session(['customer_email' => $customer->email]);

        return redirect('/customer/profile')->with('success', 'Akun berhasil dibuat!');
    }

    // Tampilkan form login
    public function showLogin()
    {
        if (session('customer_id')) {
            return redirect('/customer/profile');
        }
        return view('customer.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $customer = Customer::where('email', $request->email)->first();

        if ($customer && Hash::check($request->password, $customer->password)) {
            // Set session
            session(['customer_id' => $customer->id]);
            session(['customer_name' => $customer->name]);
            session(['customer_email' => $customer->email]);

            return redirect('/customer/profile')->with('success', 'Login berhasil!');
        }

        return back()->with('error', 'Email atau password salah!');
    }

    // Logout
    public function logout()
    {
        session()->forget(['customer_id', 'customer_name', 'customer_email']);
        return redirect('/')->with('success', 'Logout berhasil!');
    }
}
