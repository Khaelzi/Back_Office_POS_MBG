@props(['name', 'label', 'required' => true])
<div class="mb-3">
    <label for="{{ $name }}" class="mb-1 block text-sm font-medium text-slate-700">{{ $label }}</label>
    <select id="{{ $name }}" name="{{ $name }}" @required($required) {{ $attributes }}>
        {{ $slot }}
    </select>
</div>
