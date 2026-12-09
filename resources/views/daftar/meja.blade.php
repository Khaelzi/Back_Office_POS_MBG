@extends('layout.admin_layout')

@section('judul', 'Meja')

@section('content')
    <h1 class="mb-4 text-2xl font-bold text-sky-900">Meja</h1>

    <img src="{{ asset('assets/img/meja.png') }}" alt="Meja"
         class="h-auto w-full rounded-2xl shadow ring-1 ring-slate-200">
@endsection