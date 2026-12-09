<div class="space-y-6">

<style>
    /* ===== BANNER GESER ===== */
    .banner { position: relative; overflow: hidden; border-radius: 18px; box-shadow: 0 4px 14px rgba(0,0,0,.18); }
    .banner input { display: none; }
    .banner .track { display: flex; transition: transform .6s cubic-bezier(.65,.05,.36,1); }

    .banner .slide { position: relative; flex: 0 0 100%; background: #0c4a6e; }
    .banner .slide img { display: block; width: 100%; height: auto; }

    #s1:checked ~ .track { transform: translateX(0); }
    #s2:checked ~ .track { transform: translateX(-100%); }
    #s3:checked ~ .track { transform: translateX(-200%); }

    /* Tombol panah: bulat, efek kaca */
    .banner .panah { position: absolute; top: 50%; transform: translateY(-50%); z-index: 5; display: none; width: 46px; height: 46px; align-items: center; justify-content: center; color: #fff; cursor: pointer; border-radius: 50%; background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.45); backdrop-filter: blur(6px); transition: background .2s, color .2s, transform .2s; }
    .banner .panah svg { width: 22px; height: 22px; fill: none; stroke: currentColor; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round; }
    .banner .panah:hover { background: #fff; color: #0c4a6e; transform: translateY(-50%) scale(1.1); }
    .banner .panah.kiri { left: 16px; }
    .banner .panah.kanan { right: 16px; }
    #s1:checked ~ .p1, #s2:checked ~ .p2, #s3:checked ~ .p3 { display: flex; }

    /* Titik penunjuk: pil yang memanjang saat aktif */
    .banner .titik { position: absolute; bottom: 16px; left: 50%; transform: translateX(-50%); display: flex; gap: 8px; z-index: 5; }
    .banner .titik label { width: 10px; height: 10px; border-radius: 999px; background: rgba(255,255,255,.55); cursor: pointer; transition: width .3s, background .3s; }
    #s1:checked ~ .titik label[for="s1"], #s2:checked ~ .titik label[for="s2"], #s3:checked ~ .titik label[for="s3"] { width: 28px; background: #fff; }

    @media (max-width: 767px) {
        .banner .panah { width: 38px; height: 38px; }
    }

    /* ===== KARTU MENU BERFOTO ===== */
    .foto { background-size: cover; background-position: center; background-repeat: no-repeat; transition: transform .4s; }
    .menu-kartu:hover .foto { transform: scale(1.05); }
</style>

    <!-- ===== BANNER GESER ===== -->
    <div class="banner">
        <input type="radio" name="banner" id="s1" checked>
        <input type="radio" name="banner" id="s2">
        <input type="radio" name="banner" id="s3">

        <div class="track">
            <div class="slide"><img src="/assets/img/3makan.jpg" alt="Seafood segar"></div>
            <div class="slide"><img src="/assets/img/5makan.jpg" alt="Menu andalan"></div>
            <div class="slide"><img src="/assets/img/6makan.jpg" alt="Stok dan laporan"></div>
        </div>

        <!-- Panah: tiap slide punya pasangan panahnya sendiri -->
        <label for="s3" class="panah kiri p1"><svg viewBox="0 0 24 24"><path d="M15 6l-6 6 6 6"/></svg></label>
        <label for="s2" class="panah kanan p1"><svg viewBox="0 0 24 24"><path d="M9 6l6 6-6 6"/></svg></label>
        <label for="s1" class="panah kiri p2"><svg viewBox="0 0 24 24"><path d="M15 6l-6 6 6 6"/></svg></label>
        <label for="s3" class="panah kanan p2"><svg viewBox="0 0 24 24"><path d="M9 6l6 6-6 6"/></svg></label>
        <label for="s2" class="panah kiri p3"><svg viewBox="0 0 24 24"><path d="M15 6l-6 6 6 6"/></svg></label>
        <label for="s1" class="panah kanan p3"><svg viewBox="0 0 24 24"><path d="M9 6l6 6-6 6"/></svg></label>

        <div class="titik">
            <label for="s1"></label>
            <label for="s2"></label>
            <label for="s3"></label>
        </div>
    </div>

    <!-- ===== SAMBUTAN ===== -->
    <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-gradient-to-r from-sky-900 to-teal-500 p-6 text-white">
        <div>
            <h1 class="text-2xl font-bold">Selamat datang, Administrator</h1>
            <p class="mt-1 text-sm text-cyan-100">Back office Restoran Seafood MBG. Segar dari laut, rapi di pembukuan.</p>
        </div>
        <div class="text-6xl">🦞🦐🦑</div>
    </div>

    <!-- ===== MENU ANDALAN ===== -->
    <div>
        <h2 class="mb-3 text-lg font-bold text-slate-800">Menu Andalan</h2>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

            <div class="menu-kartu overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
                <div class="overflow-hidden">
                    <div class="foto aspect-[4/3]" style="background-image: url('/assets/img/udang.jpg'), linear-gradient(135deg, #0c4a6e, #0891b2);"></div>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-slate-800">Udang Goreng Mentega</h3>
                    <p class="mt-1 text-sm text-slate-500">Renyah di luar, gurih mentega di dalam.</p>
                </div>
            </div>

            <div class="menu-kartu overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
                <div class="overflow-hidden">
                    <div class="foto aspect-[4/3]" style="background-image: url('/assets/img/kepiting.jpg'), linear-gradient(135deg, #9a3412, #ef4444);"></div>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-slate-800">Kepiting Saus Padang</h3>
                    <p class="mt-1 text-sm text-slate-500">Daging tebal dengan saus pedas khas.</p>
                </div>
            </div>

            <div class="menu-kartu overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
                <div class="overflow-hidden">
                    <div class="foto aspect-[4/3]" style="background-image: url('/assets/img/cumi.jpg'), linear-gradient(135deg, #0f766e, #10b981);"></div>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-slate-800">Cumi Goreng Tepung</h3>
                    <p class="mt-1 text-sm text-slate-500">Empuk dan garing, cocok untuk berbagi.</p>
                </div>
            </div>

            <div class="menu-kartu overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
                <div class="overflow-hidden">
                    <div class="foto aspect-[4/3]" style="background-image: url('/assets/img/kakap.jpg'), linear-gradient(135deg, #854d0e, #f59e0b);"></div>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-slate-800">Kakap Bakar</h3>
                    <p class="mt-1 text-sm text-slate-500">Dibakar dengan bumbu rica harum.</p>
                </div>
            </div>

        </div>
    </div>

    <!-- ===== AKSES CEPAT ===== -->
    <div>
        <h2 class="mb-3 text-lg font-bold text-slate-800">Akses Cepat</h2>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">

            <!-- Menu yang sudah aktif: berupa link -->
            <a href="/kategori" class="flex items-center gap-4 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-0.5 hover:shadow-md">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-sky-100 text-2xl">🗂️</span>
                <span>
                    <span class="block font-semibold text-slate-800">Kategori Menu</span>
                    <span class="block text-sm text-slate-500">Kelompok menu restoran</span>
                </span>
            </a>

            <a href="/biaya" class="flex items-center gap-4 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-0.5 hover:shadow-md">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-sky-100 text-2xl">💡</span>
                <span>
                    <span class="block font-semibold text-slate-800">Biaya Operasional</span>
                    <span class="block text-sm text-slate-500">Pengeluaran harian restoran</span>
                </span>
            </a>

            <!-- Menu yang belum aktif: abu-abu. Kalau sudah jadi, ganti <div> jadi <a href="/alamat"> -->
            <div class="flex cursor-not-allowed items-center gap-4 rounded-2xl bg-slate-100 p-5 opacity-60 ring-1 ring-slate-200">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-200 text-2xl">🧾</span>
                <span>
                    <span class="block font-semibold text-slate-600">Order</span>
                    <span class="block text-sm text-slate-500">Segera tersedia</span>
                </span>
            </div>

            <div class="flex cursor-not-allowed items-center gap-4 rounded-2xl bg-slate-100 p-5 opacity-60 ring-1 ring-slate-200">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-200 text-2xl">📥</span>
                <span>
                    <span class="block font-semibold text-slate-600">Stok Masuk</span>
                    <span class="block text-sm text-slate-500">Segera tersedia</span>
                </span>
            </div>

            <div class="flex cursor-not-allowed items-center gap-4 rounded-2xl bg-slate-100 p-5 opacity-60 ring-1 ring-slate-200">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-200 text-2xl">📤</span>
                <span>
                    <span class="block font-semibold text-slate-600">Stok Keluar</span>
                    <span class="block text-sm text-slate-500">Segera tersedia</span>
                </span>
            </div>

            <div class="flex cursor-not-allowed items-center gap-4 rounded-2xl bg-slate-100 p-5 opacity-60 ring-1 ring-slate-200">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-200 text-2xl">📊</span>
                <span>
                    <span class="block font-semibold text-slate-600">Laporan</span>
                    <span class="block text-sm text-slate-500">Segera tersedia</span>
                </span>
            </div>

        </div>
    </div>

</div>