<div class="drawer-side z-[100]">
    <label for="my-drawer-4" class="drawer-overlay"></label>
    <div class="flex min-h-full flex-col bg-secondary text-secondary-content w-72 shadow-2xl border-r border-secondary-content/10">

        <div class="p-6 border-b border-secondary-content/10 text-center">
            @if($currentUnit)
                @php
                    $uName = is_string($currentUnit['name']) ? json_decode($currentUnit['name'], true) : $currentUnit['name'];
                    $uDisplayName = $uName[app()->getLocale()] ?? ($uName['en'] ?? $currentUnit['code']);
                @endphp
                <span class="text-xl font-black uppercase tracking-widest text-primary-content">{{ $uDisplayName }}</span>
            @else
                <span class="text-2xl font-black uppercase tracking-tighter">PAL<span class="text-primary italic">ERP</span></span>
            @endif
        </div>

        <ul class="menu w-full grow px-3 py-4 gap-2">
            <li>
                <a href="/dashboard" class="flex items-center gap-4 py-3 hover:bg-secondary-content/10 rounded-xl transition-all">
                    <x-heroicon-o-home class="size-6 text-primary-content" />
                    <span class="font-bold">الرئيسية</span>
                </a>
            </li>

            @foreach($menuItems as $item)
                @php
                    $itemNameArr = is_string($item['name']) ? json_decode($item['name'], true) : $item['name'];
                    $itemName = $itemNameArr[app()->getLocale()] ?? ($itemNameArr['en'] ?? $item['code']);

                    $icon = str_replace('heroicon-', '', $item['icon'] ?? 'o-folder');
                    if (!str_starts_with($icon, 'o-') && !str_starts_with($icon, 's-')) $icon = 'o-' . $icon;
                    $url = url('/' . strtolower(str_replace('_', '/', $item['code'])));
                @endphp
                <li>
                    <a href="{{ $url }}" class="flex items-center gap-4 py-3 hover:bg-secondary-content/10 rounded-xl transition-all {{ request()->is(trim($url, '/').'*') ? 'bg-primary/20 shadow-inner' : '' }}">
                        <x-dynamic-component :component="'heroicon-' . $icon" class="size-6 text-primary-content" />
                        <span class="font-medium">{{ $itemName }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</div>
