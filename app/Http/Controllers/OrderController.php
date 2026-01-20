<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // Tampilkan halaman order
    public function index()
    {
        $menus = DB::table('menus')->get()->map(function($menu) {
            $menu->price = (int)$menu->price;
            return $menu;
        });
        return view('order.index', ['menus' => $menus]);
    }

    // Process order
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'customer_address' => 'required_without_session:customer_id|string',
            'items' => 'required|json',
            'total_price' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $items = json_decode($request->items, true);
        
        if (empty($items)) {
            return back()->with('error', 'Keranjang belanja kosong!');
        }

        // Generate order number
        $orderNumber = 'ORD-' . date('Ymd') . '-' . str_pad(
            DB::table('orders')->whereDate('created_at', today())->count() + 1,
            3,
            '0',
            STR_PAD_LEFT
        );

        // Get customer ID if logged in
        $customerId = session('customer_id') ?? null;

        // Create order
        $orderId = DB::table('orders')->insertGetId([
            'customer_id' => $customerId,
            'order_number' => $orderNumber,
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'customer_address' => $request->customer_address ?? (DB::table('customers')->where('id', $customerId)->value('address') ?? ''),
            'items' => json_encode($items),
            'total_price' => $request->total_price,
            'notes' => $request->notes,
            'status' => 'pending',
            'payment_method' => 'manual',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return view('order.success', [
            'order_number' => $orderNumber,
            'customer_name' => $request->customer_name,
            'total_price' => $request->total_price,
            'items' => $items,
        ]);
    }

    // Track order
    public function track($orderNumber)
    {
        $order = DB::table('orders')->where('order_number', $orderNumber)->first();

        if (!$order) {
            return redirect('/order')->with('error', 'Order tidak ditemukan!');
        }

        $order->items = json_decode($order->items, true);

        return view('order.track', ['order' => $order]);
    }
}
