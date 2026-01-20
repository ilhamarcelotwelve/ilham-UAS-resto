<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MenuController extends Controller
{
    // List semua menu
    public function index()
    {
        $menus = DB::table('menus')->orderBy('category')->get();
        return view('admin.menu.index', ['menus' => $menus]);
    }

    // Form tambah menu
    public function create()
    {
        return view('admin.menu.create');
    }

    // Simpan menu baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stok' => 'required|numeric|min:0',
        ]);

        DB::table('menus')->insert([
            'name' => $request->name,
            'category' => $request->category,
            'description' => $request->description,
            'price' => $request->price,
            'stok' => $request->stok,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('/admin/menu')->with('success', 'Menu berhasil ditambahkan!');
    }

    // Form edit menu
    public function edit($id)
    {
        $menu = DB::table('menus')->where('id', $id)->first();
        if (!$menu) {
            return redirect('/admin/menu')->with('error', 'Menu tidak ditemukan!');
        }
        return view('admin.menu.edit', ['menu' => $menu]);
    }

    // Update menu
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stok' => 'required|numeric|min:0',
        ]);

        DB::table('menus')
            ->where('id', $id)
            ->update([
                'name' => $request->name,
                'category' => $request->category,
                'description' => $request->description,
                'price' => $request->price,
                'stok' => $request->stok,
                'updated_at' => now(),
            ]);

        return redirect('/admin/menu')->with('success', 'Menu berhasil diupdate!');
    }

    // Hapus menu
    public function destroy($id)
    {
        DB::table('menus')->where('id', $id)->delete();
        return redirect('/admin/menu')->with('success', 'Menu berhasil dihapus!');
    }

    // Update stok
    public function updateStok(Request $request, $id)
    {
        $request->validate([
            'stok' => 'required|numeric|min:0',
        ]);

        DB::table('menus')
            ->where('id', $id)
            ->update([
                'stok' => $request->stok,
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Stok berhasil diupdate!');
    }
}
