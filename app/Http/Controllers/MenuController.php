<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MenuController extends Controller
{
    private function authorizeAdmin(): void
    {
        abort_unless(Auth::user()?->isAdmin(), 403);
    }

    public function index()
    {
        $categories = Kategori::with('menus')->get();

        if ($categories->isEmpty()) {
            $categories = collect([
                (object)[
                    'nama_kategori' => 'Espresso Creations',
                    'menus' => collect(),
                ],
                (object)[
                    'nama_kategori' => 'Signature Cupcakes',
                    'menus' => collect(),
                ],
                (object)[
                    'nama_kategori' => 'Brunch Toasts',
                    'menus' => collect(),
                ],
            ]);
        }

        return view('menu', compact('categories'));
    }

    public function adminIndex()
    {
        $this->authorizeAdmin();

        $menus = Menu::with('kategori')->latest()->get();

        return view('admin.menu.index', compact('menus'));
    }

    public function create()
    {
        $this->authorizeAdmin();

        $categories = Kategori::all();
        return view('admin.menu.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'nama_menu' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|integer|min:0',
            'kategori_id' => 'required|exists:kategori,id',
            'gambar' => 'required|url',
        ]);

        Menu::create($request->only(['nama_menu', 'deskripsi', 'harga', 'kategori_id', 'gambar']));

        return redirect()->route('admin.menu.index')->with('success', 'Menu item created.');
    }

    public function edit(Menu $menu)
    {
        $this->authorizeAdmin();

        $categories = Kategori::all();
        return view('admin.menu.edit', compact('menu', 'categories'));
    }

    public function update(Request $request, Menu $menu)
    {
        $this->authorizeAdmin();
        $request->validate([
            'nama_menu' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|integer|min:0',
            'kategori_id' => 'required|exists:kategori,id',
            'gambar' => 'required|url',
        ]);

        $menu->update($request->only(['nama_menu', 'deskripsi', 'harga', 'kategori_id', 'gambar']));

        return redirect()->route('admin.menu.index')->with('success', 'Menu item updated.');
    }

    public function destroy(Menu $menu)
    {
        $this->authorizeAdmin();

        $menu->delete();
        return redirect()->route('admin.menu.index')->with('success', 'Menu item deleted.');
    }
}
