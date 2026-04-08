<div class="space-y-8 animate-fade-in-up relative px-2 {{ app()->getLocale() == 'ar' ? 'font-arabic' : 'font-sans' }}" wire:key="explorer-{{ $currentUnit->id }}">

    @php $isRtl = app()->getLocale() == 'ar'; @endphp

    {{-- Header Section --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-8 bg-base-100 p-10 rounded-[3rem] border border-base-200 shadow-sm relative overflow-hidden group">
        @php
            $hIconName = str_replace(['heroicon-', 'o-', 's-'], '', $currentUnit->icon ?? 'squares-2x2');
        @endphp
        <div class="absolute top-[-20%] {{ $isRtl ? 'left-[-5%]' : 'right-[-5%]' }} opacity-[0.03] pointer-events-none group-hover:scale-110 transition-transform duration-1000">
            <x-dynamic-component :component="'heroicon-o-' . $hIconName" class="size-64" />
        </div>
        <div class="relative z-10 flex flex-col md:flex-row items-center gap-8 text-center md:text-start">
            <div class="p-6 bg-primary/5 rounded-[2rem] text-primary shadow-inner group-hover:rotate-12 transition-transform duration-500">
                <x-dynamic-component :component="'heroicon-o-' . $hIconName" class="size-14" />
            </div>
            <div>
                <h1 class="text-5xl font-black tracking-tighter text-base-content italic uppercase {{ $isRtl ? 'tracking-normal' : '' }}">
                    {{ $currentUnit->name }}
                </h1>
                <p class="text-base-content/40 mt-3 font-medium text-lg max-w-md">{{ $currentUnit->description }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        {{-- Quick Actions --}}
        <div class="lg:col-span-1 space-y-6">
            <h3 class="text-xs font-black uppercase tracking-[0.4em] text-base-content/20 px-4 flex items-center gap-3">
                <x-heroicon-o-cursor-arrow-ripple class="size-4" />
                {{ __('app_root::global.quick_actions') }}
            </h3>
            <div class="flex flex-col gap-3">
                @forelse($items as $item)
                    @php
                        $itemObj = (object) $item;
                        $itemUrl = url('/') . '/' . strtolower(str_replace(['-', '_'], '/', $itemObj->code));
                        $itemIcon = str_replace(['heroicon-', 'o-'], '', $itemObj->icon ?? 'chevron-right');
                    @endphp
                    <a href="{{ $itemUrl }}" wire:navigate.hover class="group relative flex items-center justify-between p-5 bg-base-100 hover:bg-primary border border-base-200 rounded-[1.5rem] transition-all duration-500 hover:-translate-y-1">
                        <div class="flex items-center gap-5">
                            <div class="size-10 rounded-xl bg-base-200 group-hover:bg-white/20 flex items-center justify-center transition-colors">
                                <x-dynamic-component :component="'heroicon-o-' . $itemIcon" class="size-5 group-hover:text-white" />
                            </div>
                            <div class="flex flex-col text-start">
                                <span class="font-black text-sm uppercase tracking-tight group-hover:text-white transition-colors italic {{ $isRtl ? 'tracking-normal' : '' }}">
                                    {{ $itemObj->name }}
                                </span>
                                <span class="text-[9px] font-medium opacity-30 group-hover:opacity-60 group-hover:text-white uppercase tracking-widest italic transition-colors">
                                    {{ __('app_root::global.launch_module') }}
                                </span>
                            </div>
                        </div>
                        <x-dynamic-component :component="$isRtl ? 'heroicon-o-arrow-up-left' : 'heroicon-o-arrow-up-right'" class="size-4 opacity-0 group-hover:opacity-100 transition-all group-hover:text-white" />
                    </a>
                @empty
                    <div class="p-10 text-center opacity-20 italic text-xs border-2 border-dashed border-base-300 rounded-[2rem]">
                        {{ __('app_root::global.no_results') }}
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Technical Health --}}
        <div class="lg:col-span-2 bg-base-100 rounded-[3rem] border border-base-200 p-10 relative overflow-hidden">
            <h3 class="text-[10px] font-black uppercase tracking-[0.4em] text-base-content/20 mb-10 flex items-center gap-3">
                <x-heroicon-o-bolt class="size-4" />
                {{ __('app_root::global.technical_health') }}
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Optimized Engine --}}
                <div class="flex flex-col gap-4 p-8 bg-emerald-50/30 rounded-[2.5rem] border border-emerald-100/50 group hover:bg-emerald-500 transition-all duration-500">
                    <div class="size-12 rounded-2xl bg-white text-emerald-500 flex items-center justify-center shadow-sm">
                        <x-heroicon-o-check-circle class="size-7" />
                    </div>
                    <div class="text-start">
                        <p class="font-black uppercase tracking-widest text-[11px] text-emerald-600 group-hover:text-white">{{ __('app_root::global.optimized_engine') }}</p>
                        <p class="text-[10px] opacity-60 mt-2 leading-relaxed group-hover:text-white/80">{{ __('app_root::global.rendering_speed_msg') }}</p>
                    </div>
                </div>
                {{-- Live Prefetch --}}
                <div class="flex flex-col gap-4 p-8 bg-blue-50/30 rounded-[2.5rem] border border-blue-100/50 group hover:bg-blue-500 transition-all duration-500">
                    <div class="size-12 rounded-2xl bg-white text-blue-500 flex items-center justify-center shadow-sm">
                        <x-heroicon-o-information-circle class="size-7" />
                    </div>
                    <div class="text-start">
                        <p class="font-black uppercase tracking-widest text-[11px] text-blue-600 group-hover:text-white">{{ __('app_root::global.live_prefetch') }}</p>
                        <p class="text-[10px] opacity-60 mt-2 leading-relaxed group-hover:text-white/80">{{ __('app_root::global.prefetch_msg') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
