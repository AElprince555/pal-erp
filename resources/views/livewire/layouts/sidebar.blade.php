<div class="drawer-side z-[100] overflow-hidden">
    <label for="my-drawer-4" class="drawer-overlay"></label>

    <div class="flex min-h-full flex-col bg-secondary text-secondary-content transition-all duration-300 overflow-hidden is-drawer-close:w-20 is-drawer-open:w-72">

        <div class="p-6 border-b border-secondary-content/10 whitespace-nowrap overflow-hidden text-center">
            @if($currentUnit)
                <span class="text-xl font-black tracking-widest is-drawer-close:hidden uppercase">{{ $currentUnit->name['en'] ?? 'MODULE' }}</span>
                <span class="text-primary-content font-bold is-drawer-open:hidden text-2xl">{{ substr($currentUnit->name['en'] ?? 'M', 0, 1) }}</span>
            @else
                <span class="text-2xl font-black tracking-widest is-drawer-close:hidden">PAL<span class="text-primary italic">ERP</span></span>
                <span class="text-primary-content font-bold is-drawer-open:hidden text-2xl">P</span>
            @endif
        </div>

        <ul class="menu w-full grow px-3 py-4 gap-2">
            <li>
                <a href="/dashboard" class="flex items-center gap-4 py-3 whitespace-nowrap hover:bg-secondary-content/10 rounded-xl is-drawer-close:tooltip is-drawer-close:tooltip-right transition-all" data-tip="Dashboard">
                    <x-heroicon-o-home class="size-6 shrink-0 text-primary-content" />
                    <span class="is-drawer-close:invisible is-drawer-close:opacity-0 transition-all duration-200 font-medium">Dashboard</span>
                </a>
            </li>

            @if(count($menuItems) > 0)
                <div class="divider before:bg-secondary-content/20 after:bg-secondary-content/20 opacity-50 my-2 text-xs opacity-40">Menu</div>
            @endif

            @foreach($menuItems as $item)
                @php
                    // معالجة الأيقونة بنفس الطريقة الآمنة
                    $iconName = isset($item->icon) && !empty($item->icon) ? $item->icon : 'o-folder';
                    $iconName = str_replace('heroicon-', '', $iconName);
                    if (!str_starts_with($iconName, 'o-') && !str_starts_with($iconName, 's-')) {
                        $iconName = 'o-' . $iconName;
                    }

                    // تحويل الكود لرابط (مثال: FIN_GL_JRN -> /fin/gl/jrn)
                    $itemUrl = "/" . strtolower(str_replace('_', '/', $item->code));
                @endphp

                <li>
                    <a href="{{ $itemUrl }}" class="flex items-center gap-4 py-3 whitespace-nowrap hover:bg-secondary-content/10 rounded-xl is-drawer-close:tooltip is-drawer-close:tooltip-right transition-all" data-tip="{{ $item->name['en'] ?? 'Item' }}">
                        <x-dynamic-component :component="'heroicon-' . $iconName" class="size-6 shrink-0 text-primary-content" />
                        <span class="is-drawer-close:invisible is-drawer-close:opacity-0 transition-all duration-200 font-medium">
                            {{ $item->name }}
                        </span>
                    </a>
                </li>
            @endforeach

            <li class="mt-auto">
                <button class="flex items-center gap-4 py-3 text-accent hover:bg-accent/10 rounded-xl whitespace-nowrap overflow-hidden">
                    <x-heroicon-o-arrow-left-on-rectangle class="size-6 shrink-0" />
                    <span class="is-drawer-close:hidden transition-all duration-200 font-bold">Logout</span>
                </button>
            </li>
        </ul>
    </div>
</div>
