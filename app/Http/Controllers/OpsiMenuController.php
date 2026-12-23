<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\OpsiMenu;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class OpsiMenuController extends Controller
{
    public function index()
    {
        $opsi = OpsiMenu::with('menu')->get();
        $menu = Menu::all();
        return view('daftar.opsi_menu', compact('opsi', 'menu'));
    }

    private function aturan(): array
    {
        return [
            'id_menu'        => 'required|exists:menu,id_menu',
            'nama_opsi'      => 'required',
            'tambahan_harga' => 'required|integer|min:0',
        ];
    }

    public function store(Request $request)
    {
        OpsiMenu::create($request->validate($this->aturan()));
        return redirect()->route('opsi.index')->with('sukses', 'Opsi menu berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        OpsiMenu::findOrFail($id)->update($request->validate($this->aturan()));
        return redirect()->route('opsi.index')->with('sukses', 'Opsi menu berhasil diubah.');
    }

    public function destroy(int $id)
    {
        try {
            OpsiMenu::destroy($id);
        } catch (QueryException $e) {
            return redirect()->route('opsi.index')
                ->with('gagal', 'Opsi tidak bisa dihapus karena sudah dipakai di data order.');
        }
        return redirect()->route('opsi.index')->with('sukses', 'Opsi menu berhasil dihapus.');
    }
}