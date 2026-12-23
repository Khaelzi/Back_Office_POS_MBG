@extends('layout.admin_layout')

@section('judul', 'Menu')

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-sky-900">Menu</h1>
        <button type="button" onclick="document.getElementById('modal-tambah').showModal()"
                class="rounded-lg bg-orange-500 px-4 py-2.5 text-sm font-semibold text-white">+ Tambah Data</button>
    </div>

    <div class="mb-4 max-w-md">
        <input type="text" placeholder="Cari data..." data-cari="#tabel-menu"
               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
    </div>

    <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table id="tabel-menu" class="w-full text-left text-sm">
            <thead>
                <tr class="bg-sky-50 text-xs font-semibold uppercase text-sky-900">
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Nama Menu</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Harga</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($menu as $m)
                    <tr class="border-t border-slate-100">
                        <td class="px-4 py-3">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3">{{ $m->nama_menu }}</td>
                        <td class="px-4 py-3">{{ $m->kategori->nama_kategori ?? '-' }}</td>
                        <td class="px-4 py-3">Rp {{ number_format($m->harga, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ ucfirst($m->status) }}</td>
                        <td class="flex gap-2 px-4 py-3">
                            <button type="button" onclick="document.getElementById('edit-{{ $m->id_menu }}').showModal()"
                                    class="rounded-lg bg-amber-100 px-3 py-1.5 text-xs font-semibold text-amber-700">Edit</button>
                            <form action="{{ route('menu.destroy', $m->id_menu) }}" method="POST"
                                  onsubmit="return confirm('Hapus menu ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-700">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-3 text-slate-500">Belum ada data menu.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- ===== MODAL TAMBAH ===== --}}
    <dialog id="modal-tambah" class="m-auto w-[95%] max-w-lg rounded-2xl p-6 shadow-2xl backdrop:bg-black/50">
        <div class="mb-4 flex items-center justify-between border-b pb-3">
            <h2 class="text-lg font-bold text-sky-900">Tambah Menu</h2>
            <button type="button" onclick="this.closest('dialog').close()" class="text-xl">✕</button>
        </div>
        <form action="{{ route('menu.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="mb-1 block text-sm font-medium text-slate-700">Kategori</label>
                <select name="id_kategori" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">-- Pilih kategori --</option>
                    @foreach ($kategori as $k)
                        <option value="{{ $k->id_kategori }}">{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="mb-1 block text-sm font-medium text-slate-700">Nama Menu</label>
                <input type="text" name="nama_menu" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="mb-3">
                <label class="mb-1 block text-sm font-medium text-slate-700">Harga</label>
                <input type="number" name="harga" min="0" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="mb-3">
                <label class="mb-1 block text-sm font-medium text-slate-700">Status</label>
                <select name="status" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="tersedia">Tersedia</option>
                    <option value="habis">Habis</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="rounded-lg bg-cyan-700 px-4 py-2.5 text-sm font-semibold text-white">SIMPAN</button>
                <button type="reset" class="rounded-lg bg-slate-400 px-4 py-2.5 text-sm font-semibold text-white">RESET</button>
            </div>
        </form>
    </dialog>

    {{-- ===== MODAL EDIT (satu per baris) ===== --}}
    @foreach ($menu as $m)
        <dialog id="edit-{{ $m->id_menu }}" class="m-auto w-[95%] max-w-lg rounded-2xl p-6 shadow-2xl backdrop:bg-black/50">
            <div class="mb-4 flex items-center justify-between border-b pb-3">
                <h2 class="text-lg font-bold text-sky-900">Edit Menu</h2>
                <button type="button" onclick="this.closest('dialog').close()" class="text-xl">✕</button>
            </div>
            <form action="{{ route('menu.update', $m->id_menu) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="mb-1 block text-sm font-medium text-slate-700">Kategori</label>
                    <select name="id_kategori" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach ($kategori as $k)
                            <option value="{{ $k->id_kategori }}" @selected($m->id_kategori == $k->id_kategori)>{{ $k->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="mb-1 block text-sm font-medium text-slate-700">Nama Menu</label>
                    <input type="text" name="nama_menu" value="{{ $m->nama_menu }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="mb-3">
                    <label class="mb-1 block text-sm font-medium text-slate-700">Harga</label>
                    <input type="number" name="harga" min="0" value="{{ $m->harga }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="mb-3">
                    <label class="mb-1 block text-sm font-medium text-slate-700">Status</label>
                    <select name="status" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="tersedia" @selected($m->status === 'tersedia')>Tersedia</option>
                        <option value="habis" @selected($m->status === 'habis')>Habis</option>
                    </select>
                </div>
                <button type="submit" class="rounded-lg bg-cyan-700 px-4 py-2.5 text-sm font-semibold text-white">SIMPAN PERUBAHAN</button>
            </form>
        </dialog>
    @endforeach
@endsection