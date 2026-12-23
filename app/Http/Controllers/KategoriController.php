<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::all();
        return view('daftar.kategori_menu', compact('kategori'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['nama_kategori' => 'required']);
        Kategori::create($data);

        return redirect()->route('kategori.index')->with('sukses', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate(['nama_kategori' => 'required']);
        Kategori::findOrFail($id)->update($data);

        return redirect()->route('kategori.index')->with('sukses', 'Kategori berhasil diubah.');
    }

    public function destroy(int $id)
    {
        try {
            Kategori::destroy($id);
        } catch (QueryException $e) {
            return redirect()->route('kategori.index')
                ->with('gagal', 'Kategori tidak bisa dihapus karena masih dipakai oleh menu.');
        }

        return redirect()->route('kategori.index')->with('sukses', 'Kategori berhasil dihapus.');
    }
}