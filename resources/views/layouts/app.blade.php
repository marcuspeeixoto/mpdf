<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'e-Cidade'))</title>

    {{-- CSS Principal --}}
    <link href="{{ asset('public/css/app.css') }}" rel="stylesheet">

    {{-- Bibliotecas externas --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">

    @stack('styles')
</head>
<body class="body-default no-menu">

<main class="container mt-4" id="app_main_container">
    @include('layouts.flash-messages')
    @yield('content')
</main>

{{-- Scripts principais --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/pt.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- Scripts locais --}}
<script src="{{ asset('public/js/autocomplete.js') }}"></script>
<script src="{{ asset('public/js/ajax-tabs.js') }}"></script>
<script src="{{ asset('public/js/ajax-forms.js') }}"></script>
<script src="{{ asset('public/js/modal-list-open.js') }}"></script>

@stack('scripts')
</body>
</html>
