<div class="drawer-side z-[100] {{ app()->getLocale() == 'ar' ? 'font-arabic' : '' }}">
    <label for="my-drawer-4" aria-label="close sidebar" class="drawer-overlay"></label>

    <div class="flex min-h-full flex-col bg-secondary text-secondary-content w-80 shadow-2xl transition-transform duration-300 ease-in-out border-e border-white/5">

        {{-- Sidebar Header --}}
        <div class="p-8 flex items-center justify-center border-b border-white/5 bg-black/10">
            <span class="text-2xl font-black tracking-tighter italic text-primary-content uppercase">PAL<span class="text-primary">ERP</span></span>
        </div>

        {{-- القائمة --}}
        <ul class="menu w-full grow px-4 py-8 gap-3">
            <li>
                <a href="/dashboard" wire:navigate.hover
                   class="flex items-center gap-4 py-4 px-5 hover:bg-white/10 rounded-2xl transition-all {{ app()->getLocale() == 'ar' ? 'flex-row-reverse text-right' : '' }}">
                    <x-heroicon-o-home class="size-6 shrink-0 opacity-50" />
                    <span class="font-bold uppercase tracking-widest text-[11px]">{{ __('app_root::global.dashboard') }}</span>
                </a>
            </li>

            <div class="h-px bg-white/5 my-3 mx-6 opacity-20"></div>

            @foreach($menuItems as $item)
                @php
                    $isActive = request()->is(trim($item['url'], '/'));
                    $iconName = str_replace(['heroicon-', 'o-'], '', $item['icon'] ?? 'folder');
                @endphp

                <li wire:key="sidebar-v32-{{ $item['code'] }}">
                    <a href="{{ $item['url'] }}"
                       wire:navigate.hover
                       class="flex items-center gap-4 py-4 px-5 hover:bg-white/10 rounded-[1.5rem] transition-all
                       {{ app()->getLocale() == 'ar' ? 'flex-row-reverse text-right' : '' }}
                       {{ $isActive ? 'bg-primary text-white shadow-lg shadow-primary/30' : 'opacity-70' }}">

                        <x-dynamic-component :component="'heroicon-o-' . $iconName" class="size-6 shrink-0 {{ $isActive ? 'animate-pulse' : '' }}" />

                        <span class="font-bold uppercase tracking-widest text-[11px] whitespace-nowrap">
                            {{ $item['name'] }}
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>

        {{-- Footer --}}
        <div class="p-6 text-center border-t border-white/5">
            <p class="text-[9px] font-black opacity-20 uppercase tracking-[0.4em] italic leading-none">PalERP Core Engine</p>
        </div>
    </div>
</div>
