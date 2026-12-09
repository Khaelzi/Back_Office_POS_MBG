<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seafood MBG - Back Office</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" type="image/png" href="{{ asset('assets/img/logo.jpg') }}">
</head>
<body class="relative flex min-h-screen items-center justify-center overflow-hidden bg-sky-950 p-4">
    {{-- Video latar (hanya gambar, tanpa suara) --}}
    <video autoplay muted loop playsinline class="absolute inset-0 -z-10 h-full w-full object-cover">
        <source src="{{ asset('assets/video/masak.mp4') }}" type="video/mp4">
    </video>

    {{-- Video suara (tidak terlihat). Ganti file suara.mp4 untuk mengganti suaranya --}}
    <video id="suara" loop hidden>
        <source src="{{ asset('assets/video/ratatuli.mp4') }}" type="video/mp4">
    </video>

    <div class="flex w-full max-w-3xl overflow-hidden rounded-2xl bg-white shadow-2xl">
        <div class="hidden w-1/2 flex-col items-center justify-center bg-sky-900 p-8 text-center text-white md:flex">
            <div class="text-7xl">🦞🦐🦑</div>
            <h2 class="mt-4 text-2xl font-bold">Seafood MBG</h2>
            <p class="mt-2 text-sm text-cyan-100">Segar dari laut, rapi di pembukuan.</p>
        </div>
        <div class="w-full p-8 md:w-1/2">
            <h1 class="mb-6 text-center text-2xl font-bold text-sky-900">Login Back Office</h1>

            @if (session('gagal') || $errors->any())
                <p class="mb-3 rounded bg-red-100 px-3 py-2 text-sm text-red-700">{{ session('gagal') ?? $errors->first() }}</p>
            @endif

            <form action="{{ route('login.proses') }}" method="POST">
                @csrf
                <x-form.input name="username" label="Username" />
                <x-form.input name="password" label="Password" type="password" />
                <div class="flex gap-2">
                    <x-form.button label="LOGIN" />
                    <x-form.button label="BATAL" type="reset" color="bg-slate-400" />
                </div>
            </form>
            <p class="mt-4 text-xs text-slate-500">Akun contoh: admin / admin123</p>
        </div>
    </div>

    <button id="tombol" type="button" class="fixed bottom-4 right-4 cursor-pointer rounded-lg bg-white/90 px-3 py-1.5 text-sm font-semibold shadow">🔇 Nyalakan Suara</button>
    <script>
        // Browser melarang suara otomatis, jadi suara dinyalakan lewat tombol
        const suara = document.getElementById('suara');
        const tombol = document.getElementById('tombol');
        tombol.onclick = () => {
            if (suara.paused) { suara.play(); tombol.textContent = '🔊 Matikan Suara'; }
            else { suara.pause(); tombol.textContent = '🔇 Nyalakan Suara'; }
        };
    </script>
</body>
</html>