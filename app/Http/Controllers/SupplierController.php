<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $supplier = Supplier::all();
        return view('daftar.supplier', compact('supplier'));
    }

    private function aturan(): array
    {
        return [
            'nama_supplier' => 'required',
            'contact'       => 'nullable',
            'alamat'        => 'nullable',
        ];
    }

    public function store(Request $request)
    {
        Supplier::create($request->validate($this->aturan()));
        return redirect()->route('supplier.index')->with('sukses', 'Supplier berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        Supplier::findOrFail($id)->update($request->validate($this->aturan()));
        return redirect()->route('supplier.index')->with('sukses', 'Supplier berhasil diubah.');
    }

    public function destroy(int $id)
    {
        try {
            Supplier::destroy($id);
        } catch (QueryException $e) {
            return redirect()->route('supplier.index')
                ->with('gagal', 'Supplier tidak bisa dihapus karena sudah dipakai di data stok masuk.');
        }
        return redirect()->route('supplier.index')->with('sukses', 'Supplier berhasil dihapus.');
    }
}
