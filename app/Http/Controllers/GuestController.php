<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function home(Request $request)
    {
        $search = $request->input('search');

        $menus = Menu::with(['kategori', 'images'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_menu', 'like', '%' . $search . '%')
                      ->orWhereHas('kategori', function ($kq) use ($search) {
                          $kq->where('nama_kategori', 'like', '%' . $search . '%');
                      });
                });
            })
            ->latest('created_at')
            ->paginate(6);

        return view('guest.dashboard', compact('menus'));
    }

    public function loginForm()
    {
        return view('guest.login');
    }

    public function loginProcess(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        if ($username && $password && $username === $password) {
            return redirect()->route('admin.dashboard')->with('success', 'Berhasil Login!');
        }

        return redirect()->back()->with('error', 'Username dan Password tidak cocok!');
    }

    public function registerForm()
    {
        return view('guest.register');
    }
}