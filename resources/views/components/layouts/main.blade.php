<main class="p-6 bg-base-200 min-h-screen">
    {{--                    <x-breadcrumbs>--}}
    {{--                        <li><span class="text-primary font-bold">DASHBOARD</span></li>--}}
    {{--                    </x-breadcrumbs>--}}

    <div class="bg-base-100 border border-base-300 rounded-[2.5rem] p-8 shadow-sm text-base-content relative overflow-hidden">
        <div class="absolute top-0 left-0 right-0 h-1 bg-primary/10"></div>
        {{$slot}}
    </div>
</main>
