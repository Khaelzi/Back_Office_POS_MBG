@props(['label', 'type' => 'submit', 'color' => 'bg-cyan-700'])
<button type="{{ $type }}" class="rounded-lg px-4 py-2.5 text-sm font-semibold text-white {{ $color }}">{{ $label }}</button>
