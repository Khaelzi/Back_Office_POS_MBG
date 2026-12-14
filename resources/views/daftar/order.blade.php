@extends('layout.admin_layout')

@section('judul', 'Order')

@section('content')
    <h1 class="mb-4 text-2xl font-bold text-sky-900">Order</h1>

    <img src="{{ asset('assets/img/order.png') }}" alt="Order"
         class="h-auto w-full rounded-2xl shadow ring-1 ring-slate-200">
@endsection
