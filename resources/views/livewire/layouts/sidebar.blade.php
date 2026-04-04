{{-- إضافة معرف ثابت للسايد بار لضمان استمراريته --}}
<div class="drawer-side z-[100] overflow-hidden" id="main-sidebar" wire:persist="sidebar-menu">
    <label for="my-drawer-4" class="drawer-overlay"></label>
    <div class="flex min-h-full flex-col bg-secondary text-secondary-content transition-all duration-300 overflow-hidden is-drawer-close:w-20 is-drawer-open:w-72">

        <ul class="menu w-full grow px-3 py-4 gap-2">
            {{-- استخدام hover لبدء تحميل الصفحة بمجرد مرور الماوس --}}
            <li>
                <a href="/dashboard" wire:navigate.hover class="flex items-center gap-4 py-3 whitespace-nowrap hover:bg-secondary-content/10 rounded-xl transition-all">
                    <x-heroicon-o-home class="size-6 shrink-0 text-primary-content" />
                    <span class="is-drawer-close:invisible is-drawer-close:opacity-0 transition-all duration-200 font-medium">Dashboard</span>
                </a>
            </li>

            @foreach($menuItems as $item)
                @php
                    $iconName = str_replace(['heroicon-', 'o-'], '', $item['icon'] ?? 'folder');
                    $iconName = str_replace(['magnifying-glascircle', 'bar3-bottom-left'], ['magnifying-glass-circle', 'bars-3-bottom-left'], $iconName);
                    $itemUrl = "/" . strtolower(str_replace('_', '/', $item['code']));
                @endphp
                <li>
                    {{-- الميزة السحرية: wire:navigate.hover --}}
                    <a href="{{ $itemUrl }}" wire:navigate.hover class="flex items-center gap-4 py-3 whitespace-nowrap hover:bg-secondary-content/10 rounded-xl transition-all">
                        <x-dynamic-component :component="'heroicon-o-' . $iconName" class="size-6 shrink-0 text-primary-content" />
                        <span class="is-drawer-close:invisible is-drawer-close:opacity-0 transition-all duration-200 font-medium">{{ $item['name'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</div>
