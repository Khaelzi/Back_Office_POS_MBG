@extends('layout.admin_layout')

@section('judul', 'Kategori Menu')

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-sky-900">Kategori Menu</h1>
        <button type="button" onclick="document.getElementById('modal-tambah').showModal()"
                class="rounded-lg bg-orange-500 px-4 py-2.5 text-sm font-semibold text-white">+ Tambah Data</button>
    </div>

    <div class="mb-4 max-w-md">
        <input type="text" placeholder="Cari data..." data-cari="#tabel-kategori"
               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
    </div>

    <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table id="tabel-kategori" class="w-full text-left text-sm">
            <thead>
                <tr class="bg-sky-50 text-xs font-semibold uppercase text-sky-900">
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Nama Kategori</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kategori as $k)
                    <tr class="border-t border-slate-100">
                        <td class="px-4 py-3">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3">{{ $k->nama_kategori }}</td>
                        <td class="flex gap-2 px-4 py-3">
                            <button type="button" onclick="document.getElementById('edit-{{ $k->id_kategori }}').showModal()"
                                    class="rounded-lg bg-amber-100 px-3 py-1.5 text-xs font-semibold text-amber-700">Edit</button>
                            <form action="{{ route('kategori.destroy', $k->id_kategori) }}" method="POST"
                                  onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-700">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-4 py-3 text-slate-500">Belum ada data kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <dialog id="modal-tambah" class="m-auto w-[95%] max-w-lg rounded-2xl p-6 shadow-2xl backdrop:bg-black/50">
        <div class="mb-4 flex items-center justify-between border-b pb-3">
            <h2 class="text-lg font-bold text-sky-900">Tambah Kategori</h2>
            <button type="button" onclick="this.closest('dialog').close()" class="text-xl">✕</button>
        </div>
        <form action="{{ route('kategori.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="mb-1 block text-sm font-medium text-slate-700">Nama Kategori</label>
                <input type="text" name="nama_kategori" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="rounded-lg bg-cyan-700 px-4 py-2.5 text-sm font-semibold text-white">SIMPAN</button>
                <button type="reset" class="rounded-lg bg-slate-400 px-4 py-2.5 text-sm font-semibold text-white">RESET</button>
            </div>
        </form>
    </dialog>

    @foreach ($kategori as $k)
        <dialog id="edit-{{ $k->id_kategori }}" class="m-auto w-[95%] max-w-lg rounded-2xl p-6 shadow-2xl backdrop:bg-black/50">
            <div class="mb-4 flex items-center justify-between border-b pb-3">
                <h2 class="text-lg font-bold text-sky-900">Edit Kategori</h2>
                <button type="button" onclick="this.closest('dialog').close()" class="text-xl">✕</button>
            </div>
            <form action="{{ route('kategori.update', $k->id_kategori) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="mb-1 block text-sm font-medium text-slate-700">Nama Kategori</label>
                    <input type="text" name="nama_kategori" value="{{ $k->nama_kategori }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <button type="submit" class="rounded-lg bg-cyan-700 px-4 py-2.5 text-sm font-semibold text-white">SIMPAN PERUBAHAN</button>
            </form>
        </dialog>
    @endforeach
@endsection

