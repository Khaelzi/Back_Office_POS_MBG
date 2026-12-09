<nav class="flex items-center justify-between bg-sky-900 px-6 py-4 text-white shadow-md">
    <a href="{{ route('dashboard') }}" class="text-lg font-bold">
        <span class="flex items-center gap-3">
        <img src="{{ asset('assets/img/logo.jpg') }}" alt="Logo Seafood MBG"
            class="h-10 w-10 rounded-full object-cover">
            <span>Seafood MBG - @yield('judul', 'Admin Panel')</span>
            </span>
    </a>
    
    <div class="flex items-center gap-4">
        <span class="text-sm">Petugas Gudang (gudang)</span>

        <!-- Tombol Keluar dengan Form POST dan CSRF Token -->
        <form action="{{ route('logout') }}" method="POST" class="inline m-0">
    @csrf
    <button type="submit" class="rounded-lg bg-orange-500 px-4 py-2 text-sm font-semibold text-white shadow transition hover:bg-orange-600 cursor-pointer">Keluar</button>
</form>
    </div>
</nav>