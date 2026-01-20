<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class ProfileController extends Controller
{
    // Check if customer is logged in
    protected function checkLogin()
    {
        if (!session('customer_id')) {
            return redirect('/customer/login')->with('error', 'Silakan login terlebih dahulu!');
        }
        return null;
    }

    // Tampilkan profil
    public function show()
    {
        $redirect = $this->checkLogin();
        if ($redirect) return $redirect;

        $customer = Customer::find(session('customer_id'));

        return view('customer.profile', [
            'customer' => $customer,
        ]);
    }

    // Tampilkan form edit profil
    public function edit()
    {
        $redirect = $this->checkLogin();
        if ($redirect) return $redirect;

        $customer = Customer::find(session('customer_id'));

        return view('customer.edit-profile', [
            'customer' => $customer,
        ]);
    }

    // Update profil
    public function update(Request $request)
    {
        $redirect = $this->checkLogin();
        if ($redirect) return $redirect;

        $customer = Customer::find(session('customer_id'));

        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:customers,email,' . $customer->id,
            'phone' => 'required|string',
            'address' => 'required|string',
        ]);

        $customer->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        // Update session
        session(['customer_name' => $customer->name]);
        session(['customer_email' => $customer->email]);

        return redirect('/customer/profile')->with('success', 'Profil berhasil diupdate!');
    }

    // Tampilkan form ganti password
    public function showChangePassword()
    {
        $redirect = $this->checkLogin();
        if ($redirect) return $redirect;

        return view('customer.change-password');
    }

    // Update password
    public function changePassword(Request $request)
    {
        $redirect = $this->checkLogin();
        if ($redirect) return $redirect;

        $customer = Customer::find(session('customer_id'));

        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        if (!Hash::check($request->old_password, $customer->password)) {
            return back()->with('error', 'Password lama tidak sesuai!');
        }

        $customer->update([
            'password' => Hash::make($request->new_password),
        ]);

        return back()->with('success', 'Password berhasil diubah!');
    }

    // Tampilkan order history
    public function orderHistory()
    {
        $redirect = $this->checkLogin();
        if ($redirect) return $redirect;

        $customer = Customer::find(session('customer_id'));
        $orders = DB::table('orders')
            ->where('customer_id', $customer->id)
            ->orderByDesc('created_at')
            ->get();

        // Convert created_at to Carbon instance
        $orders = $orders->map(function($order) {
            $order->created_at = Carbon::parse($order->created_at);
            $order->updated_at = Carbon::parse($order->updated_at);
            return $order;
        });

        return view('customer.order-history', [
            'customer' => $customer,
            'orders' => $orders,
        ]);
    }

    // Tampilkan detail order
    public function orderDetail($id)
    {
        $redirect = $this->checkLogin();
        if ($redirect) return $redirect;

        $customer = Customer::find(session('customer_id'));
        $order = DB::table('orders')
            ->where('id', $id)
            ->where('customer_id', $customer->id)
            ->first();

        if (!$order) {
            return back()->with('error', 'Order tidak ditemukan!');
        }

        // Convert created_at to Carbon instance
        $order->created_at = Carbon::parse($order->created_at);
        $order->updated_at = Carbon::parse($order->updated_at);

        return view('customer.order-detail', [
            'customer' => $customer,
            'order' => $order,
        ]);
    }
}
