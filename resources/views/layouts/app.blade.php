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

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-base-100 font-sans antialiased text-base-content overflow-x-hidden">
        {{-- النقطة دي مهمة: الكلاس lg:drawer-open لازم يختفي لو hideSidebar بـ true --}}
        <div class="drawer {{ $hideSidebar ? '' : 'lg:drawer-open' }}">
            <input id="my-drawer-4" type="checkbox" class="drawer-toggle" />

            <div class="drawer-content flex flex-col bg-base-100 min-h-screen">
                <x-layouts.nav />

                {{-- تمرير الـ Breadcrumbs للـ component بتاعها --}}
                @if(!empty($breadcrumbItems))
                    <x-layouts.breadcrumb :breadcrumb-items="$breadcrumbItems"/>
                @endif

                <x-layouts.main>
                    {{$slot}}
                </x-layouts.main>
            </div>
            {{-- استدعاء السايد بار كـ Livewire --}}
            @if(!$hideSidebar)
                <livewire:layouts.sidebar />
            @endif
        </div>
        <livewire:quick-switcher />
    </body>
</html>
