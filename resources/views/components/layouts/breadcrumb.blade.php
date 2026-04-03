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

                {{-- الكود الصغير يظهر فقط عند الحوم (Hover) أو بشكل خافت --}}
                <span class="opacity-40 group-hover:opacity-100 transition-opacity text-[10px] font-mono">
                    {{ explode('_', $item->code)[$loop->index] }}
                </span>

                {{-- الاسم المترجم --}}
                <span>{{ $item->name }}</span>
            </a>
        </div>
    @endforeach
</div>
