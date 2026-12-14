@extends('layout.admin_layout')

@section('judul', 'Bahan Makanan')

@section('content')
    <h1 class="mb-4 text-2xl font-bold text-sky-900">Bahan Makanan</h1>

    <img src="{{ asset('assets/img/bahan_makanan.png') }}" alt="Bahan Makanan"
         class="h-auto w-full rounded-2xl shadow ring-1 ring-slate-200">
@endsection
