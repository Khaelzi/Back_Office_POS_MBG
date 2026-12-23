@extends('layout.admin_layout')

@section('judul', 'Supplier')

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-sky-900">Supplier</h1>
        <button type="button" onclick="document.getElementById('modal-tambah').showModal()"
                class="rounded-lg bg-orange-500 px-4 py-2.5 text-sm font-semibold text-white">+ Tambah Data</button>
    </div>

    <div class="mb-4 max-w-md">
        <input type="text" placeholder="Cari data..." data-cari="#tabel-supplier"
               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
    </div>

    <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table id="tabel-supplier" class="w-full text-left text-sm">
            <thead>
                <tr class="bg-sky-50 text-xs font-semibold uppercase text-sky-900">
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Nama Supplier</th>
                    <th class="px-4 py-3">Kontak</th>
                    <th class="px-4 py-3">Alamat</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($supplier as $s)
                    <tr class="border-t border-slate-100">
                        <td class="px-4 py-3">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3">{{ $s->nama_supplier }}</td>
                        <td class="px-4 py-3">{{ $s->contact ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $s->alamat ?? '-' }}</td>
                        <td class="flex gap-2 px-4 py-3">
                            <button type="button" onclick="document.getElementById('edit-{{ $s->id_supplier }}').showModal()"
                                    class="rounded-lg bg-amber-100 px-3 py-1.5 text-xs font-semibold text-amber-700">Edit</button>
                            <form action="{{ route('supplier.destroy', $s->id_supplier) }}" method="POST"
                                  onsubmit="return confirm('Hapus supplier ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-700">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-3 text-slate-500">Belum ada data supplier.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <dialog id="modal-tambah" class="m-auto w-[95%] max-w-lg rounded-2xl p-6 shadow-2xl backdrop:bg-black/50">
        <div class="mb-4 flex items-center justify-between border-b pb-3">
            <h2 class="text-lg font-bold text-sky-900">Tambah Supplier</h2>
            <button type="button" onclick="this.closest('dialog').close()" class="text-xl">✕</button>
        </div>
        <form action="{{ route('supplier.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="mb-1 block text-sm font-medium text-slate-700">Nama Supplier</label>
                <input type="text" name="nama_supplier" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="mb-3">
                <label class="mb-1 block text-sm font-medium text-slate-700">Kontak</label>
                <input type="text" name="contact" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="mb-3">
                <label class="mb-1 block text-sm font-medium text-slate-700">Alamat</label>
                <textarea name="alamat" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="rounded-lg bg-cyan-700 px-4 py-2.5 text-sm font-semibold text-white">SIMPAN</button>
                <button type="reset" class="rounded-lg bg-slate-400 px-4 py-2.5 text-sm font-semibold text-white">RESET</button>
            </div>
        </form>
    </dialog>

    @foreach ($supplier as $s)
        <dialog id="edit-{{ $s->id_supplier }}" class="m-auto w-[95%] max-w-lg rounded-2xl p-6 shadow-2xl backdrop:bg-black/50">
            <div class="mb-4 flex items-center justify-between border-b pb-3">
                <h2 class="text-lg font-bold text-sky-900">Edit Supplier</h2>
                <button type="button" onclick="this.closest('dialog').close()" class="text-xl">✕</button>
            </div>
            <form action="{{ route('supplier.update', $s->id_supplier) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="mb-1 block text-sm font-medium text-slate-700">Nama Supplier</label>
                    <input type="text" name="nama_supplier" value="{{ $s->nama_supplier }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="mb-3">
                    <label class="mb-1 block text-sm font-medium text-slate-700">Kontak</label>
                    <input type="text" name="contact" value="{{ $s->contact }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="mb-3">
                    <label class="mb-1 block text-sm font-medium text-slate-700">Alamat</label>
                    <textarea name="alamat" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ $s->alamat }}</textarea>
                </div>
                <button type="submit" class="rounded-lg bg-cyan-700 px-4 py-2.5 text-sm font-semibold text-white">SIMPAN PERUBAHAN</button>
            </form>
        </dialog>
    @endforeach
@endsection