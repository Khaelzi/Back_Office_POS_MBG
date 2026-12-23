<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Menu;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menu = Menu::with('kategori')->get();
        $kategori = Kategori::all();
        return view('daftar.menu', compact('menu', 'kategori'));
    }

    private function aturan(): array
    {
        return [
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'nama_menu'   => 'required',
            'harga'       => 'required|integer|min:0',
            'status'      => 'required|in:tersedia,habis',
        ];
    }

    public function store(Request $request)
    {
        Menu::create($request->validate($this->aturan()));

        return redirect()->route('menu.index')->with('sukses', 'Menu berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        Menu::findOrFail($id)->update($request->validate($this->aturan()));

        return redirect()->route('menu.index')->with('sukses', 'Menu berhasil diubah.');
    }

    public function destroy(int $id)
    {
        try {
            Menu::destroy($id);
        } catch (QueryException $e) {
            return redirect()->route('menu.index')
                ->with('gagal', 'Menu tidak bisa dihapus karena sudah dipakai di data lain.');
        }

        return redirect()->route('menu.index')->with('sukses', 'Menu berhasil dihapus.');
    }
}
