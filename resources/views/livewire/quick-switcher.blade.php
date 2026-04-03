<div x-data="{
        open: false,
        selectedIndex: 0,
        get max() { return $refs.resultsList ? $refs.resultsList.querySelectorAll('.search-item').length : 0 }
     }"
     @keydown.window.cmd.k.prevent="open = true"
     @keydown.window.ctrl.k.prevent="open = true"
     @keydown.escape.window="open = false; $wire.set('query', '')"
     @keydown.down.prevent="if(open) { selectedIndex = (selectedIndex + 1) % (max || 1); $nextTick(() => $refs.resultsList.querySelectorAll('.search-item')[selectedIndex].scrollIntoView({ block: 'nearest' })) }"
     @keydown.up.prevent="if(open) { selectedIndex = (selectedIndex - 1 + max) % (max || 1); $nextTick(() => $refs.resultsList.querySelectorAll('.search-item')[selectedIndex].scrollIntoView({ block: 'nearest' })) }"
     @keydown.enter.prevent="if(open && max > 0) { $refs.resultsList.querySelectorAll('.search-item')[selectedIndex].click() }">

    <div x-show="open" x-transition.opacity class="fixed inset-0 z-[999] bg-base-300/60 backdrop-blur-sm flex items-start justify-center pt-[10vh]">

        <div @click.away="open = false" class="bg-base-100 w-full max-w-xl rounded-2xl shadow-2xl border border-base-content/10 overflow-hidden mx-4 flex flex-col">

            <div class="relative flex items-center p-4 border-b border-base-200 flex-none">
                <x-heroicon-o-magnifying-glass class="size-5 text-base-content/40 absolute left-6" />
                <input type="text"
                       wire:model.live.debounce.250ms="query"
                       @input="selectedIndex = 0"
                       class="input input-ghost w-full pl-12 focus:outline-none text-lg"
                       placeholder="Search modules..."
                       x-init="$watch('open', value => value && setTimeout(() => $el.focus(), 50))">
            </div>

            <div class="max-h-[400px] overflow-y-auto p-2 custom-scrollbar" x-ref="resultsList">
                @forelse($results as $index => $module)
                    <a href="/{{ strtolower(str_replace('_', '/', $module->code)) }}"
                       @click="open = false"
                       :class="{ 'bg-primary text-primary-content shadow-lg': selectedIndex === {{ $index }}, 'hover:bg-base-200': selectedIndex !== {{ $index }} }"
                       class="search-item flex items-center justify-between p-3 mb-1 rounded-xl transition-all group border border-transparent outline-none">

                        <div class="flex items-center gap-3">
                            <div :class="selectedIndex === {{ $index }} ? 'bg-primary-focus text-white' : 'bg-base-200'" class="p-2 rounded-lg transition-colors">
                                <x-heroicon-o-command-line class="size-5 opacity-80" />
                            </div>
                            <div class="flex flex-col text-left">
                                <span class="font-bold text-sm">{{ $module->getTranslation('name', 'en') }}</span>
                                <span class="text-[10px] opacity-60 font-mono uppercase tracking-tighter">{{ $module->getTranslation('description', 'en') ?? 'Module' }}</span>
                            </div>
                        </div>

                        <div :class="selectedIndex === {{ $index }} ? 'border-primary-content text-primary-content' : 'border-base-content/20 text-base-content/50'"
                             class="badge badge-outline font-mono text-[10px] px-2 py-3">
                            {{ $module->code }}
                        </div>
                    </a>
                @empty
                    <div class="p-12 text-center">
                        <p class="text-sm opacity-30 italic font-bold tracking-widest uppercase">No Modules Found</p>
                    </div>
                @endforelse
            </div>

            <div class="p-3 bg-base-200/50 border-t border-base-200 text-[10px] flex justify-between px-6 opacity-50 uppercase font-bold tracking-widest flex-none">
                <div class="flex gap-4">
                    <span>↑↓ Navigate</span>
                    <span>↵ Select</span>
                </div>
                <span>ESC Close</span>
            </div>
        </div>
    </div>
</div>

<style>
    /* تحسين شكل السكرول بار ليكون أنيقاً */
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: rgba(0, 0, 0, 0.1);
        border-radius: 10px;
    }
    .custom-scrollbar:hover::-webkit-scrollbar-thumb {
        background: rgba(0, 0, 0, 0.2);
    }
</style>
