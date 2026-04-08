<div class="p-8 bg-base-200/40 min-h-screen {{ app()->getLocale() == 'ar' ? 'font-arabic' : 'font-sans' }}"
     dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}"
     wire:key="countries-module-v1">

    @php
        $locale = app()->getLocale();
        $isRtl = $locale == 'ar';
    @endphp

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap');
        .font-arabic { font-family: 'Cairo', sans-serif !important; }
        .pg-active { background-color: #10b981 !important; color: white !important; box-shadow: 0 4px 10px rgba(16, 185, 129, 0.25); border: none !important; }
        .pg-btn:hover:not(:disabled) { background-color: #f0fdf4 !important; color: #059669 !important; border-color: #10b981 !important; }
    </style>

    {{-- الهيدر --}}
    <div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-8 px-4">
        <div class="space-y-1 text-start">
            <div class="uppercase tracking-[0.4em] text-[9px] font-black text-primary/30 italic">
                {{ $currentUnit->description ?? '' }}
            </div>
            <h1 class="text-3xl font-light tracking-tight text-base-content flex items-center gap-4">
                <span class="w-1.5 h-9 bg-primary rounded-full shadow-[0_0_20px_rgba(var(--p),0.3)]"></span>
                <span class="opacity-90">{{ $currentUnit->name ?? 'الدول' }}</span>
            </h1>
        </div>

        {{-- السيرش --}}
        <div class="form-control group w-full md:w-80 relative">
            <div class="relative flex items-center h-12">
                <input wire:model.live.debounce.300ms="search" type="text"
                       placeholder="{{ __('app_root::global.search') }}"
                       class="input input-bordered bg-base-100 w-full rounded-2xl text-xs shadow-sm border-base-300/50 focus:border-primary transition-all duration-300
                       {{ $isRtl ? 'pr-12 pl-4 text-right' : 'pl-12 pr-4 text-left' }}" />
                <div class="absolute inset-y-0 {{ $isRtl ? 'right-4' : 'left-4' }} flex items-center pointer-events-none opacity-20 group-focus-within:text-primary">
                    <x-heroicon-o-magnifying-glass class="size-5" />
                </div>
            </div>
        </div>
    </div>

    {{-- الجدول --}}
    <div class="card bg-base-100 shadow-sm border border-base-300/20 overflow-hidden rounded-[2.5rem] mb-6">
        <div class="overflow-x-auto">
            <table class="table w-full border-separate border-spacing-0">
                <thead>
                    <tr class="bg-base-200/40 text-base-content/40 border-b border-base-200 text-[10px] uppercase tracking-widest">
                        <th class="py-7 px-10 text-start">{{ __('general::general.country_name') }}</th>
                        <th class="py-7 px-6 text-start">{{ __('general::general.region') }}</th>
                        <th class="py-7 px-6 text-center italic">ISO</th>
                        <th class="py-7 px-10 text-center">{{ __('app_root::global.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="text-sm font-medium italic">
                    @forelse($countries as $country)
                        <tr wire:key="row-{{ $country->id }}" class="hover:bg-primary/[0.02] transition-colors group">
                            <td class="py-5 px-10">{{ $country->name }}</td>
                            <td class="py-5 px-6">
                                <div class="flex flex-col text-start leading-tight">
                                    <span class="text-xs opacity-50">{{ $country->region }}</span>
                                    <span class="text-[9px] text-primary/30 font-black uppercase">{{ $country->subregion }}</span>
                                </div>
                            </td>
                            <td class="py-5 px-6 text-center opacity-40">{{ $country->iso2 }}</td>
                            <td class="py-5 px-10 text-center">
                                <div class="flex justify-center gap-2 opacity-0 group-hover:opacity-100 transition-all">
                                    <button type="button" class="btn btn-ghost btn-square btn-xs text-primary"><x-heroicon-o-pencil-square class="size-4" /></button>
                                    <button type="button" class="btn btn-ghost btn-square btn-xs text-error"><x-heroicon-o-trash class="size-4" /></button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-40 text-center opacity-20 italic">لا توجد نتائج</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- الباجينيشن --}}
    <div class="flex justify-between items-center px-6 pb-12">
        <div class="text-[10px] font-black uppercase tracking-[0.3em] opacity-20 italic">
            TOTAL: {{ $countries->total() }}
        </div>

        @if($countries->hasPages())
            <div class="inline-flex items-center bg-white border border-base-300 shadow-sm rounded-2xl p-1.5" dir="ltr">
                <button type="button" wire:click="previousPage" class="pg-btn h-9 px-4 rounded-xl text-[10px] font-black {{ $countries->onFirstPage() ? 'opacity-10' : '' }}">
                    <x-heroicon-o-chevron-left class="size-4" />
                </button>
                <div class="mx-1 h-9 w-10 flex items-center justify-center rounded-xl pg-active text-xs font-black">{{ $countries->currentPage() }}</div>
                <button type="button" wire:click="nextPage" class="pg-btn h-9 px-4 rounded-xl text-[10px] font-black {{ !$countries->hasMorePages() ? 'opacity-10' : '' }}">
                    <x-heroicon-o-chevron-right class="size-4" />
                </button>
            </div>
        @endif
    </div>
</div>
