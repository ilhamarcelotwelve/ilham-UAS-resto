<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Get sales data
        $totalSales = DB::table('sales')->sum('total_amount') ?? 0;
        $totalOrders = DB::table('orders')->count();
        $totalMenus = DB::table('menus')->count();
        
        // Get low stok items (menggunakan nama kolom yang benar)
        $lowStok = DB::table('menus')
            ->where('stok', '<', 20)
            ->get();

        // Get sales by category dari sales table
        $salesByCategory = DB::table('sales')
            ->join('menus', 'sales.menu_id', '=', 'menus.id')
            ->selectRaw('menus.category, COUNT(*) as total, SUM(sales.total_amount) as amount')
            ->groupBy('menus.category')
            ->get();

        // Get daily sales for chart (last 7 days)
        $dailySales = DB::table('sales')
            ->selectRaw('DATE(created_at) as date, SUM(total_amount) as amount')
            ->where('created_at', '>=', now()->subDays(7))
            ->groupByRaw('DATE(created_at)')
            ->orderByRaw('DATE(created_at)')
            ->get();

        // Get top selling items dari sales table
        $topItems = DB::table('sales')
            ->join('menus', 'sales.menu_id', '=', 'menus.id')
            ->selectRaw('menus.name, SUM(sales.quantity) as sold, SUM(sales.total_amount) as revenue')
            ->groupByRaw('sales.menu_id, menus.name')
            ->orderByDesc('sold')
            ->limit(5)
            ->get();

        // Get monthly sales
        $monthlySales = DB::table('sales')
            ->selectRaw("strftime('%m', created_at) as month, SUM(total_amount) as amount")
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupByRaw("strftime('%m', created_at)")
            ->orderByRaw("strftime('%m', created_at)")
            ->get();

        return view('admin.dashboard', [
            'totalSales' => $totalSales ?? 0,
            'totalOrders' => $totalOrders,
            'totalMenus' => $totalMenus,
            'lowStok' => $lowStok,
            'salesByCategory' => $salesByCategory,
            'dailySales' => $dailySales,
            'topItems' => $topItems,
            'monthlySales' => $monthlySales,
        ]);
    }

    public function analytics()
    {
        // Get stock data for all menus
        $stockData = DB::table('menus')
            ->select('name', 'stok', 'category')
            ->orderBy('stok')
            ->get();

        // Get sales by menu
        $salesByMenu = DB::table('sales')
            ->join('menus', 'sales.menu_id', '=', 'menus.id')
            ->selectRaw('menus.name, SUM(sales.quantity) as total_sold, SUM(sales.total_amount) as total_revenue')
            ->groupByRaw('sales.menu_id, menus.name')
            ->orderByDesc('total_sold')
            ->get();

        // Get top 10 best sellers
        $topSellers = DB::table('sales')
            ->join('menus', 'sales.menu_id', '=', 'menus.id')
            ->selectRaw('menus.name, SUM(sales.quantity) as sold')
            ->groupByRaw('sales.menu_id, menus.name')
            ->orderByDesc('sold')
            ->limit(10)
            ->get();

        // Get category distribution
        $categoryDistribution = DB::table('sales')
            ->join('menus', 'sales.menu_id', '=', 'menus.id')
            ->selectRaw('menus.category, SUM(sales.quantity) as total')
            ->groupBy('menus.category')
            ->get();

        // Get low stock items
        $lowStock = DB::table('menus')
            ->where('stok', '<', 20)
            ->orderBy('stok')
            ->get();

        return view('admin.analytics', [
            'stockData' => $stockData,
            'salesByMenu' => $salesByMenu,
            'topSellers' => $topSellers,
            'categoryDistribution' => $categoryDistribution,
            'lowStock' => $lowStock,
        ]);
    }
}
