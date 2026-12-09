@props(['route', 'label', 'icon'])
<li>
    @if (Route::has($route))
        <a href="{{ route($route) }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm text-white hover:bg-cyan-700 {{ request()->routeIs($route) ? 'bg-cyan-700' : '' }}">
            <span>{{ $icon }}</span>
            <span>{{ $label }}</span>
        </a>
    @else
        {{-- Route modul ini masih mati (belum dihidupkan oleh pemiliknya) --}}
        <span class="flex cursor-not-allowed items-center gap-3 px-3 py-2 text-sm text-slate-500">
            <span>{{ $icon }}</span>
            <span>{{ $label }} (segera)</span>
        </span>
    @endif
</li>
