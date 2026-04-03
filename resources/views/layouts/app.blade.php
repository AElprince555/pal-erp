<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="palestine">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{$title ?? 'PalERP'}}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-base-100 font-sans antialiased text-base-content overflow-x-hidden">
        <div class="drawer lg:drawer-open">
            <input id="my-drawer-4" type="checkbox" class="drawer-toggle" />
            <div class="drawer-content flex flex-col bg-base-100">
                <x-layouts.nav />
                @isset($breadcrumbItems)
                    <x-layouts.breadcrumb :breadcrumb-items="$breadcrumbItems"/>
                @endisset
                <x-layouts.main>
                    {{$slot}}
                </x-layouts.main>
            </div>
            <x-layouts.sidebar />
        </div>
        <livewire:quick-switcher />
    </body>
</html>
