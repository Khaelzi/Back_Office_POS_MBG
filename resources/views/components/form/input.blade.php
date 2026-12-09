@props(['name', 'label', 'type' => 'text', 'value' => '', 'required' => true])
<div class="mb-3">
    <label for="{{ $name }}" class="mb-1 block text-sm font-medium text-slate-700">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
           value="{{ $type === 'password' ? '' : old($name, $value) }}"
           @if ($type === 'number') step="any" min="0" @endif
           @required($required)>
</div>
