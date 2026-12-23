<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seafood MBG</title>
    <script src="https://cdn.jsdelivr.net/npm/@@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="icon" type="image/png" href="{{ asset('assets/img/logo.jpg') }}">
    <style>
    button,
    [type="submit"],
    [type="reset"],
    [type="button"],
    select,
    summary,
    label[for] {
        cursor: pointer;
    }

    button:disabled {
        cursor: not-allowed;
    }
</style>
</head>
<body>
       <x-navbar></x-navbar>
    <div class="flex min-h-screen">
        <x-sidebar></x-sidebar>
        <div class="min-w-0 flex-1 p-4">
            <!-- CONTENT START -->
<!-- CONTENT START -->
@if ($__env->hasSection('content'))
    @yield('content')
@else
    @include('components.dahsboard')
@endif
<!-- CONTENT END -->
            <!-- CONTENT END -->
        </div>
    </div>
</body>
</html>