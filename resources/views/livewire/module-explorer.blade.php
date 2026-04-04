<div class="space-y-8 animate-fade-in-up relative">

    {{-- 1. الحل الأول: مؤشر تحميل احترافي (يظهر فقط عند جلب البيانات) --}}
    <div wire:loading.delay class="absolute inset-0 z-[50] bg-base-100/40 backdrop-blur-[1px] flex items-center justify-center rounded-[2rem]">
        <div class="flex flex-col items-center gap-3 p-6 bg-base-100 shadow-xl border border-base-200 rounded-2xl">
            <span class="loading loading-spinner loading-lg text-primary"></span>
            <span class="text-xs font-black tracking-widest uppercase text-primary animate-pulse">Syncing Data...</span>
        </div>
    </div>

    {{-- Header Section --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-base-100 p-6 rounded-[2rem] border border-base-200 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 p-4 opacity-5 pointer-events-none">
            @php
                $hIcon = str_replace(['heroicon-', 'o-'], '', $currentUnit->icon ?? 'squares-2x2');
                $hIcon = str_replace(['magnifying-glascircle', 'bar3-bottom-left'], ['magnifying-glass-circle', 'bars-3-bottom-left'], $hIcon);
            @endphp
            <x-dynamic-component :component="'heroicon-o-' . $hIcon" class="size-32" />
        </div>

        <div class="relative z-10">
            <h1 class="text-4xl font-black tracking-tighter text-base-content flex items-center gap-4">
                <div class="p-3 bg-primary/10 rounded-2xl text-primary shadow-inner">
                    <x-dynamic-component :component="'heroicon-o-' . $hIcon" class="size-10" />
                </div>
                {{ $currentUnit->name }}
            </h1>
            <p class="text-base-content/50 mt-2 font-medium ml-1">{{ $currentUnit->description }}</p>
        </div>

        <div class="flex gap-2 relative z-10">
             <span class="badge badge-primary badge-lg gap-2 p-4 font-bold uppercase tracking-widest text-xs">
                {{-- نقطة تنبض تشير إلى أن النظام متصل ومستعد --}}
                <span class="relative flex h-2 w-2">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2 w-2 bg-white"></span>
                </span>
                Live Module
             </span>
        </div>
    </div>

    {{-- Dashboard Content --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- Left: Quick Actions --}}
        <div class="lg:col-span-1 space-y-4">
            <div class="flex justify-between items-center px-2">
                <h3 class="text-xl font-black uppercase tracking-widest text-base-content/30 flex items-center gap-2">
                    <x-heroicon-o-cursor-arrow-ripple class="size-5" />
                    Quick Actions
                </h3>
                {{-- مؤشر صغير بجانب العنوان عند التحميل --}}
                <span wire:loading class="loading loading-ring loading-xs text-primary"></span>
            </div>

            {{-- داخل قائمة Quick Actions في ملف module-explorer.blade.php --}}
            <div class="flex flex-col gap-2">
                @foreach($items as $item)
                    @php
                        $itemUrl = "/" . strtolower(str_replace('_', '/', $item->code));
                    @endphp

                    {{-- إضافة .hover هنا تجعل Livewire يسحب بيانات الصفحة التالية فور وقوف الماوس عليها --}}
                    <a href="{{ $itemUrl }}"
                       wire:navigate.hover
                       class="group flex items-center justify-between p-4 bg-base-100 hover:bg-primary hover:text-primary-content border border-base-200 rounded-2xl transition-all duration-300">

                        <div class="flex items-center gap-4">
                            <span class="font-bold tracking-tight">{{ $item->name }}</span>
                        </div>
                        <x-heroicon-o-chevron-right class="size-5 opacity-0 group-hover:opacity-100 transition-all" />
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Right: Activity Feed --}}
        <div class="lg:col-span-2 bg-base-100 rounded-[2rem] border border-base-200 shadow-sm p-8 relative">
            <h3 class="text-xl font-black uppercase tracking-widest text-base-content/30 mb-8 flex items-center gap-2">
                <x-heroicon-o-bolt class="size-5" />
                Module Health
            </h3>

            <div class="flex flex-col gap-6">
                <div class="flex gap-4 p-4 bg-success/5 rounded-2xl border border-success/10">
                    <div class="size-10 rounded-full bg-success/10 text-success flex items-center justify-center shrink-0">
                        <x-heroicon-o-check-circle class="size-6" />
                    </div>
                    <div>
                        <p class="font-bold uppercase tracking-tight text-success">Optimized Rendering</p>
                        <p class="text-xs opacity-60">This module is using the latest cache-v21 logic for maximum speed.</p>
                    </div>
                </div>

                <div class="flex gap-4 p-4 bg-info/5 rounded-2xl border border-info/10">
                    <div class="size-10 rounded-full bg-info/10 text-info flex items-center justify-center shrink-0">
                        <x-heroicon-o-information-circle class="size-6" />
                    </div>
                    <div>
                        <p class="font-bold uppercase tracking-tight text-info">Live Navigation</p>
                        <p class="text-xs opacity-60 font-medium">Internal links are pre-fetched to ensure a zero-lag experience.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
