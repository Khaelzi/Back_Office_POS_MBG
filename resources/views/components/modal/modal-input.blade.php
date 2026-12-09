@props(['label', 'title'])
<button type="button" onclick="document.getElementById('modal-input').showModal()"
        class="rounded-lg bg-orange-500 px-4 py-2.5 text-sm font-semibold text-white">+ {{ $label }}</button>

<dialog id="modal-input" class="m-auto w-[95%] max-w-lg rounded-2xl p-6 shadow-2xl backdrop:bg-black/50">
    <div class="mb-4 flex items-center justify-between">
        <h2 class="text-lg font-bold text-sky-900">{{ $title }}</h2>
        <button type="button" onclick="this.closest('dialog').close()" class="text-xl">✕</button>
    </div>
    {{-- data-demo: belum menyimpan ke database --}}
    <form action="#" method="POST" data-demo>
        @csrf
        {{ $slot }}
        <div class="flex gap-2">
            <x-form.button label="SIMPAN" />
            <x-form.button label="RESET" type="reset" color="bg-slate-400" />
        </div>
    </form>
</dialog>
