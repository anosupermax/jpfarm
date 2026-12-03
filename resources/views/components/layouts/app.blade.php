@props([
    'title' => null,
    'description' => 'JP-Ubuntu Integrated Farms Ltd is a Nigerian integrated farm growing crops, raising livestock and adding value from our base in Abuja. Feeding Africa is possible.',
])

@php
    $pageTitle = $title
        ? $title.' — '.config('farm.name')
        : config('farm.name').' — Feeding Africa is possible';
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $pageTitle }}</title>
        <meta name="description" content="{{ $description }}">
        <link rel="canonical" href="{{ url()->current() }}">

        <meta property="og:type" content="website">
        <meta property="og:site_name" content="{{ config('farm.name') }}">
        <meta property="og:title" content="{{ $pageTitle }}">
        <meta property="og:description" content="{{ $description }}">
        <meta property="og:image" content="{{ asset('assets/images/logo.png') }}">
        <meta name="twitter:card" content="summary_large_image">

        <link rel="icon" type="image/png" href="{{ asset('assets/images/logo.png') }}">

        <noscript>
            <style>
                .reveal { opacity: 1 !important; transform: none !important; }
            </style>
        </noscript>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-cream-50 font-sans text-ink-700 antialiased">
        <a class="skip-link" href="#main">Skip to content</a>

        <x-site-header />

        <main id="main">
            {{ $slot }}
        </main>

        <x-site-footer />

        <x-whatsapp-button />
    </body>
</html>
