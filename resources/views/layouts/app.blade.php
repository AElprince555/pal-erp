<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="palestine" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title ?? 'PalERP' }}</title>

        {{-- الخطوط --}}
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@200;300;400;500;700;800;900&display=swap" rel="stylesheet">

        <style>
            [x-cloak] { display: none !important; }
            .font-arabic { font-family: 'Tajawal', sans-serif !important; }
            .animate-fade-in-up { animation: fadeInUp 0.4s ease-out forwards; }
            @keyframes fadeInUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
            body { -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; }
        </style>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-base-100 antialiased text-base-content overflow-x-hidden {{ app()->getLocale() == 'ar' ? 'font-arabic' : 'font-sans' }}">

        {{-- Drawer Container --}}
        <div class="drawer">
            <input id="my-drawer-4" type="checkbox" class="drawer-toggle" />

            <div class="drawer-content flex flex-col bg-base-100 min-h-screen">
                {{-- Navigation --}}
                <div wire:persist="top-navigation">
                    <x-layouts.nav />
                </div>

                {{-- Breadcrumbs --}}
                @if(!empty($breadcrumbItems))
                    <x-layouts.breadcrumb :breadcrumb-items="$breadcrumbItems"/>
                @endif

                {{-- Main Content --}}
                <main class="p-4 lg:p-8">
                    {{ $slot }}
                </main>
            </div>

            {{-- Sidebar Component --}}
            @if(!($hideSidebar ?? false))
                @livewire('layouts.sidebar')
            @endif
        </div>

        <livewire:quick-switcher />
    </body>
</html>
