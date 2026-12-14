<div class="flex flex-col bg-sky-950 md:w-64 md:shrink-0">
<aside id="sidebar" class="fixed top-14 bottom-0 left-0 z-40 flex w-64 -translate-x-full flex-col overflow-y-auto bg-sky-950 px-3 py-4 transition-transform md:static md:flex-1 md:translate-x-0 md:overflow-visible" aria-label="Sidebar">
    <ul class="space-y-1 font-medium">
        <x-sidebar.single-link route="dashboard" label="Dashboard" icon="🏠" />

        <li class="px-2 pt-3 text-xs uppercase text-cyan-400">Master Data</li>
        <x-sidebar.single-link route="bahan_makanan.index" label="Bahan Makanan" icon="🦐" />
        <x-sidebar.single-link route="supplier.index" label="Supplier" icon="🚚" />
        <x-sidebar.single-link route="kategori.index" label="Kategori Menu" icon="🗂️" />
        <x-sidebar.single-link route="menu.index" label="Menu" icon="🦀" />
        <x-sidebar.single-link route="opsi.index" label="Opsi Menu" icon="🌶️" />
        <x-sidebar.single-link route="resep.index" label="Resep" icon="📖" />
        <x-sidebar.single-link route="promo.index" label="Promo" icon="🏷️" />
        <x-sidebar.single-link route="meja.index" label="Meja" icon="🪑" />
        @if (session('role') === 'admin')
            <x-sidebar.single-link route="user.index" label="Pengguna" icon="👤" />
        @endif

        <li class="px-2 pt-3 text-xs uppercase text-cyan-400">Transaksi</li>
        <x-sidebar.single-link route="stok_masuk.index" label="Stok Masuk" icon="📥" />
        <x-sidebar.single-link route="stok_keluar.index" label="Stok Keluar" icon="📤" />
        <x-sidebar.single-link route="order.index" label="Order" icon="🧾" />
        <x-sidebar.single-link route="biaya.index" label="Biaya Operasional" icon="💡" />

        <li class="px-2 pt-3 text-xs uppercase text-cyan-400">Laporan</li>
        <x-sidebar.single-link route="laporan" label="Laporan Laba/Rugi" icon="📊" />
    </ul>
    {{-- Banner foto (memanjang mengisi ruang kosong) + video --}}
    <div class="flex flex-1 flex-col gap-3 pt-6">
        <div class="relative min-h-48 flex-1 overflow-hidden rounded-xl bg-gradient-to-br from-cyan-700 to-teal-500 shadow">
            <img src="{{ asset('assets/img/4makan.jpg') }}" alt="Seafood MBG"
                 class="absolute inset-0 h-full w-full object-cover" onerror="this.remove()">
            <div class="absolute inset-0 flex items-end bg-black/30 p-3">
                <p class="text-sm font-semibold text-white">Segar dari laut 🦞</p>
            </div>
        </div>

        <video autoplay muted loop playsinline class="aspect-[4/3] w-full shrink-0 rounded-xl object-cover shadow">
            <source src="{{ asset('assets/video/masak.mp4') }}" type="video/mp4">
        </video>
    </div>
</aside>
</div>