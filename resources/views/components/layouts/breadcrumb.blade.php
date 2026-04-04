@props(['$breadcrumbItems'=>null])
<div class="flex items-center flex-wrap gap-2 py-4 px-2">
    <a href="/dashboard"
       class="btn btn-ghost btn-sm btn-circle hover:bg-primary/10 hover:text-primary transition-all">
        <x-heroicon-o-home class="size-4" />
    </a>

    @foreach($breadcrumbItems as $item)
        {{-- الفاصل بين العناصر --}}
        <div class="text-base-content/20 font-thin">/</div>

        {{-- عنصر المسار بتصميم الـ Badge/Pill --}}
        <div class="group relative">
            <a href="/{{ strtolower(str_replace('_', '/', $item->code)) }}"
               class="flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-bold tracking-widest uppercase transition-all
               {{ $loop->last
                  ? 'bg-primary/10 text-primary border border-primary/20 cursor-default'
                  : 'text-base-content/60 hover:bg-base-200 hover:text-base-content border border-transparent'
               }}">

                {{-- عرض الأيقونة بدلاً من الكود --}}
                @php
                    // التأكد من وجود الأيقونة، وإذا لم تكن موجودة نستخدم أيقونة افتراضية
                    $iconName = isset($item->icon) && !empty($item->icon)
                        ? $item->icon
                        : 'o-folder'; // أيقونة افتراضية

                    // إزالة 'heroicon-' لو كانت موجودة بالغلط في الداتابيز
                    $iconName = str_replace('heroicon-', '', $iconName);

                    // إضافة 'o-' لو مش موجودة
                    if (!str_starts_with($iconName, 'o-') && !str_starts_with($iconName, 's-')) {
                        $iconName = 'o-' . $iconName;
                    }
                @endphp

                {{-- استدعاء الأيقونة ديناميكياً --}}
                <x-dynamic-component
                    :component="'heroicon-' . $iconName"
                    class="size-4 opacity-50 group-hover:opacity-100 transition-opacity"
                />

                {{-- الاسم المترجم --}}
                <span>{{ $item->name }}</span>
            </a>
        </div>
    @endforeach
</div>
