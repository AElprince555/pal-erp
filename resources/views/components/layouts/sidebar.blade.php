<div class="drawer-side z-[100] overflow-hidden">
    <label for="my-drawer-4" class="drawer-overlay"></label>

    <div class="flex min-h-full flex-col bg-secondary text-secondary-content transition-all duration-300 overflow-hidden is-drawer-close:w-20 is-drawer-open:w-72">

        <div class="p-6 border-b border-secondary-content/10 whitespace-nowrap overflow-hidden text-center">
            <span class="text-2xl font-black tracking-widest is-drawer-close:hidden">PAL<span class="text-primary italic">SYSTEM</span></span>
            <span class="text-primary-content font-bold is-drawer-open:hidden text-2xl">P</span>
        </div>

        <ul class="menu w-full grow px-3 py-4 gap-2">
            <li>
                <button class="flex items-center gap-4 py-3 whitespace-nowrap hover:bg-secondary-content/10 rounded-xl is-drawer-close:tooltip is-drawer-close:tooltip-right transition-all" data-tip="Dashboard">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="2" fill="none" stroke="currentColor" class="size-6 shrink-0 text-primary-content"><path d="M4 4h6v8h-6z"/><path d="M4 16h6v4h-6z"/><path d="M14 12h6v8h-6z"/><path d="M14 4h6v4h-6z"/></svg>
                    <span class="is-drawer-close:invisible is-drawer-close:opacity-0 transition-all duration-200 font-medium">Dashboard</span>
                </button>
            </li>

            <li>
                <button class="flex items-center gap-4 py-3 whitespace-nowrap hover:bg-secondary-content/10 rounded-xl is-drawer-close:tooltip is-drawer-close:tooltip-right transition-all" data-tip="Finance">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="2" fill="none" stroke="currentColor" class="size-6 shrink-0 text-primary-content"><path d="M17 8v-3a1 1 0 0 0 -1 -1h-10a2 2 0 0 0 0 4h12a1 1 0 0 1 1 1v3m0 4v3a1 1 0 0 1 -1 1h-12a2 2 0 0 1 -2 -2v-12"/><path d="M20 12v4h-4a2 2 0 0 1 0 -4h4"/></svg>
                    <span class="is-drawer-close:invisible is-drawer-close:opacity-0 transition-all duration-200 font-medium">Financials</span>
                </button>
            </li>

            <li class="mt-auto">
                <button class="flex items-center gap-4 py-3 text-accent hover:bg-accent/10 rounded-xl whitespace-nowrap overflow-hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="2" fill="none" stroke="currentColor" class="size-6 shrink-0"><path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2"/><path d="M9 12h12l-3 -3"/><path d="M18 15l3 -3"/></svg>
                    <span class="is-drawer-close:hidden transition-all duration-200 font-bold">Logout</span>
                </button>
            </li>
        </ul>
    </div>
</div>
