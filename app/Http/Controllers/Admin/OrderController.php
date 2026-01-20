<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // List semua order
    public function index()
    {
        $orders = DB::table('orders')
            ->orderByDesc('created_at')
            ->get();

        // Decode items
        foreach ($orders as $order) {
            $order->items = json_decode($order->items, true);
        }

        return view('admin.order.index', ['orders' => $orders]);
    }

    // Detail order
    public function show($id)
    {
        $order = DB::table('orders')->where('id', $id)->first();

        if (!$order) {
            return redirect('/admin/order')->with('error', 'Order tidak ditemukan!');
        }

        $order->items = json_decode($order->items, true);

        return view('admin.order.show', ['order' => $order]);
    }

    // Update status
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,preparing,completed,canceled',
        ]);

        DB::table('orders')
            ->where('id', $id)
            ->update([
                'status' => $request->status,
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Status order berhasil diupdate!');
    }

    // Delete order
    public function destroy($id)
    {
        DB::table('orders')->where('id', $id)->delete();
        return redirect('/admin/order')->with('success', 'Order berhasil dihapus!');
    }

    // Get stats for dashboard
    public static function getStats()
    {
        $pending = DB::table('orders')->where('status', 'pending')->count();
        $preparing = DB::table('orders')->where('status', 'preparing')->count();
        $completed = DB::table('orders')->where('status', 'completed')->count();
        $canceled = DB::table('orders')->where('status', 'canceled')->count();

        return [
            'pending' => $pending,
            'preparing' => $preparing,
            'completed' => $completed,
            'canceled' => $canceled,
            'total' => $pending + $preparing + $completed + $canceled,
        ];
    }
}
