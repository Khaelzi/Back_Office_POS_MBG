@extends('layout.admin_layout')

@section('judul', 'Opsi Menu')

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-sky-900">Opsi Menu</h1>
        <button type="button" onclick="document.getElementById('modal-tambah').showModal()"
                class="rounded-lg bg-orange-500 px-4 py-2.5 text-sm font-semibold text-white">+ Tambah Data</button>
    </div>

    <div class="mb-4 max-w-md">
        <input type="text" placeholder="Cari data..." data-cari="#tabel-opsi"
               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
    </div>

    <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table id="tabel-opsi" class="w-full text-left text-sm">
            <thead>
                <tr class="bg-sky-50 text-xs font-semibold uppercase text-sky-900">
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Menu</th>
                    <th class="px-4 py-3">Nama Opsi</th>
                    <th class="px-4 py-3">Tambahan Harga</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($opsi as $o)
                    <tr class="border-t border-slate-100">
                        <td class="px-4 py-3">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3">{{ $o->menu->nama_menu ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $o->nama_opsi }}</td>
                        <td class="px-4 py-3">Rp {{ number_format($o->tambahan_harga, 0, ',', '.') }}</td>
                        <td class="flex gap-2 px-4 py-3">
                            <button type="button" onclick="document.getElementById('edit-{{ $o->id_opsi }}').showModal()"
                                    class="rounded-lg bg-amber-100 px-3 py-1.5 text-xs font-semibold text-amber-700">Edit</button>
                            <form action="{{ route('opsi.destroy', $o->id_opsi) }}" method="POST"
                                  onsubmit="return confirm('Hapus opsi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-700">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-3 text-slate-500">Belum ada data opsi menu.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <dialog id="modal-tambah" class="m-auto w-[95%] max-w-lg rounded-2xl p-6 shadow-2xl backdrop:bg-black/50">
        <div class="mb-4 flex items-center justify-between border-b pb-3">
            <h2 class="text-lg font-bold text-sky-900">Tambah Opsi Menu</h2>
            <button type="button" onclick="this.closest('dialog').close()" class="text-xl">✕</button>
        </div>
        <form action="{{ route('opsi.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="mb-1 block text-sm font-medium text-slate-700">Menu</label>
                <select name="id_menu" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">-- Pilih menu --</option>
                    @foreach ($menu as $m)
                        <option value="{{ $m->id_menu }}">{{ $m->nama_menu }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="mb-1 block text-sm font-medium text-slate-700">Nama Opsi (misal: Pedas, Extra Keju)</label>
                <input type="text" name="nama_opsi" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="mb-3">
                <label class="mb-1 block text-sm font-medium text-slate-700">Tambahan Harga</label>
                <input type="number" name="tambahan_harga" min="0" value="0" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="rounded-lg bg-cyan-700 px-4 py-2.5 text-sm font-semibold text-white">SIMPAN</button>
                <button type="reset" class="rounded-lg bg-slate-400 px-4 py-2.5 text-sm font-semibold text-white">RESET</button>
            </div>
        </form>
    </dialog>

    @foreach ($opsi as $o)
        <dialog id="edit-{{ $o->id_opsi }}" class="m-auto w-[95%] max-w-lg rounded-2xl p-6 shadow-2xl backdrop:bg-black/50">
            <div class="mb-4 flex items-center justify-between border-b pb-3">
                <h2 class="text-lg font-bold text-sky-900">Edit Opsi Menu</h2>
                <button type="button" onclick="this.closest('dialog').close()" class="text-xl">✕</button>
            </div>
            <form action="{{ route('opsi.update', $o->id_opsi) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="mb-1 block text-sm font-medium text-slate-700">Menu</label>
                    <select name="id_menu" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach ($menu as $m)
                            <option value="{{ $m->id_menu }}" @selected($o->id_menu == $m->id_menu)>{{ $m->nama_menu }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="mb-1 block text-sm font-medium text-slate-700">Nama Opsi</label>
                    <input type="text" name="nama_opsi" value="{{ $o->nama_opsi }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="mb-3">
                    <label class="mb-1 block text-sm font-medium text-slate-700">Tambahan Harga</label>
                    <input type="number" name="tambahan_harga" min="0" value="{{ $o->tambahan_harga }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <button type="submit" class="rounded-lg bg-cyan-700 px-4 py-2.5 text-sm font-semibold text-white">SIMPAN PERUBAHAN</button>
            </form>
        </dialog>
    @endforeach
@endsection