@php
    $hideSidebar = $hideSidebar ?? false;
    $breadcrumbItems = $breadcrumbItems ?? [];
@endphp
    <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="palestine">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{$title ?? 'PalERP'}}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <style>
            [x-cloak] { display: none !important; }
            .animate-fade-in-up {
                animation: fadeInUp 0.4s ease-out forwards;
            }
            @keyframes fadeInUp {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }
            /* تحسين شكل الانتقال عند استخدام wire:navigate */
            .livewire-transitioning {
                opacity: 0.5;
                transition: opacity 0.2s ease-in-out;
            }

            /* منع ظهور السكرول بار أثناء التحميل */
            body.loading {
                overflow: hidden;
            }
        </style>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-base-100 font-sans antialiased text-base-content overflow-x-hidden">
        <div class="drawer {{ $hideSidebar ? '' : 'lg:drawer-open' }}">
            <input id="my-drawer-4" type="checkbox" class="drawer-toggle" />

            <div class="drawer-content flex flex-col bg-base-100 min-h-screen">
                <div wire:persist="top-navigation">
                    <x-layouts.nav />
                </div>

                @if(!empty($breadcrumbItems))
                    <x-layouts.breadcrumb :breadcrumb-items="$breadcrumbItems"/>
                @endif

                <x-layouts.main>
                    {{$slot}}
                </x-layouts.main>
            </div>

            @if(!$hideSidebar)
                @livewire('layouts.sidebar')
            @endif
        </div>
    </body>
</html>
