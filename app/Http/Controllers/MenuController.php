<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Kategori;
use App\Models\MenuImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::with(['kategori', 'images'])->latest()->paginate(10);
        return view('admin.menu.index', compact('menus'));
    }

    public function create()
    {
        $categories = Kategori::all();
        return view('admin.menu.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_menu'   => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori,id',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|numeric|min:0',
            'deskripsi'   => 'nullable|string',
            'images'      => 'nullable|array',
            'images.*'    => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $menu = Menu::create($request->only([
            'kategori_id',
            'nama_menu',
            'harga',
            'stok',
            'deskripsi',
        ]));

        // Upload multiple file
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('menu_images', 'public');
                MenuImage::create([
                    'menu_id'    => $menu->id_menu,
                    'image_path' => $path,
                ]);
            }
        }

        return redirect()->route('menu.index')->with('success', 'Data Menu berhasil ditambahkan!');
    }

    public function edit(Menu $menu)
    {
        $menu->load('images');
        $categories = Kategori::all();
        return view('admin.menu.edit', compact('menu', 'categories'));
    }

    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'nama_menu'   => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori,id',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|numeric|min:0',
            'deskripsi'   => 'nullable|string',
            'images'      => 'nullable|array',
            'images.*'    => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $menu->update($request->only([
            'kategori_id',
            'nama_menu',
            'harga',
            'stok',
            'deskripsi',
        ]));

        // Tambah gambar baru jika admin mengupload
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('menu_images', 'public');
                MenuImage::create([
                    'menu_id'    => $menu->id_menu,
                    'image_path' => $path,
                ]);
            }
        }

        return redirect()->route('menu.index')->with('success', 'Data Menu berhasil diperbarui!');
    }

    public function destroy(Menu $menu)
    {
        // Hapus semua file fisik gambar menu di storage
        foreach ($menu->images as $img) {
            Storage::disk('public')->delete($img->image_path);
        }

        $menu->delete();
        return redirect()->route('menu.index')->with('success', 'Data Menu berhasil dihapus!');
    }
}