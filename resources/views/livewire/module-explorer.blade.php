<div class="space-y-8 animate-fade-in-up">
    <div class="border-b border-base-200 pb-4 flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
        <div>
            <h1 class="text-3xl font-black tracking-tight text-base-content flex items-center gap-3">
                @php
                    $mainIcon = $currentUnit->icon ?? 'o-squares-2x2';
                    $mainIcon = str_replace('heroicon-', '', $mainIcon);
                    if (!str_starts_with($mainIcon, 'o-') && !str_starts_with($mainIcon, 's-')) $mainIcon = 'o-' . $mainIcon;
                @endphp
                <div class="p-2 bg-primary/10 rounded-lg text-primary">
                    <x-dynamic-component :component="'heroicon-' . $mainIcon" class="size-8" />
                </div>
                {{ $currentUnit->name ?? $currentUnit->code }}
            </h1>
            <p class="text-base-content/60 mt-2">{{ $currentUnit->description ?? 'Overview and quick actions for this module.' }}</p>
        </div>

        <span class="badge badge-outline {{ strtolower(trim($currentUnit->type ?? '')) === 'app' ? 'badge-primary' : 'badge-ghost' }} uppercase tracking-widest text-xs font-bold px-3 py-3">
            Type: {{ $currentUnit->type }}
        </span>
    </div>

    @if(in_array(strtolower(trim($currentUnit->type ?? '')), ['folder', 'mix']))
        <div class="space-y-6">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="card bg-base-100 shadow-sm border border-base-200 hover:border-primary/30 transition-colors">
                    <div class="card-body p-5 flex flex-row items-center gap-4">
                        <div class="p-3 bg-primary/10 rounded-xl text-primary"><x-heroicon-o-document-text class="size-6" /></div>
                        <div>
                            <p class="text-xs text-base-content/50 uppercase font-bold tracking-wider">Total Records</p>
                            <p class="text-2xl font-black">1,284</p>
                        </div>
                    </div>
                </div>
                <div class="card bg-base-100 shadow-sm border border-base-200 hover:border-warning/30 transition-colors">
                    <div class="card-body p-5 flex flex-row items-center gap-4">
                        <div class="p-3 bg-warning/10 rounded-xl text-warning"><x-heroicon-o-clock class="size-6" /></div>
                        <div>
                            <p class="text-xs text-base-content/50 uppercase font-bold tracking-wider">Pending Tasks</p>
                            <p class="text-2xl font-black">14</p>
                        </div>
                    </div>
                </div>
                <div class="card bg-base-100 shadow-sm border border-base-200 hover:border-success/30 transition-colors">
                    <div class="card-body p-5 flex flex-row items-center gap-4">
                        <div class="p-3 bg-success/10 rounded-xl text-success"><x-heroicon-o-check-circle class="size-6" /></div>
                        <div>
                            <p class="text-xs text-base-content/50 uppercase font-bold tracking-wider">Processed</p>
                            <p class="text-2xl font-black">892</p>
                        </div>
                    </div>
                </div>
                <div class="card bg-base-100 shadow-sm border border-base-200 hover:border-info/30 transition-colors">
                    <div class="card-body p-5 flex flex-row items-center gap-4">
                        <div class="p-3 bg-info/10 rounded-xl text-info"><x-heroicon-o-users class="size-6" /></div>
                        <div>
                            <p class="text-xs text-base-content/50 uppercase font-bold tracking-wider">Active Users</p>
                            <p class="text-2xl font-black">5</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <div class="col-span-1 lg:col-span-2 card bg-base-100 shadow-sm border border-base-200 p-6">
                    <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                        <x-heroicon-o-bolt class="size-5 text-warning" />
                        Quick Actions
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <button class="btn btn-outline border-base-300 justify-start text-left h-auto py-4 hover:border-primary hover:bg-primary/5 hover:text-primary transition-all">
                            <x-heroicon-o-plus-circle class="size-6 opacity-70" />
                            <div>
                                <div class="font-bold">Create New Record</div>
                                <div class="text-xs opacity-50 font-normal">Add a new entry to this module</div>
                            </div>
                        </button>
                        <button class="btn btn-outline border-base-300 justify-start text-left h-auto py-4 hover:border-secondary hover:bg-secondary/5 hover:text-secondary transition-all">
                            <x-heroicon-o-document-chart-bar class="size-6 opacity-70" />
                            <div>
                                <div class="font-bold">Generate Report</div>
                                <div class="text-xs opacity-50 font-normal">Export module summary to PDF/Excel</div>
                            </div>
                        </button>
                        <button class="btn btn-outline border-base-300 justify-start text-left h-auto py-4 hover:border-info hover:bg-info/5 hover:text-info transition-all">
                            <x-heroicon-o-arrow-path class="size-6 opacity-70" />
                            <div>
                                <div class="font-bold">Sync Data</div>
                                <div class="text-xs opacity-50 font-normal">Refresh indices and calculations</div>
                            </div>
                        </button>
                        <button class="btn btn-outline border-base-300 justify-start text-left h-auto py-4 hover:border-base-content hover:bg-base-200 transition-all">
                            <x-heroicon-o-cog-8-tooth class="size-6 opacity-70" />
                            <div>
                                <div class="font-bold">Module Settings</div>
                                <div class="text-xs opacity-50 font-normal">Configure workflow and permissions</div>
                            </div>
                        </button>
                    </div>
                </div>

                <div class="col-span-1 card bg-base-100 shadow-sm border border-base-200 p-6">
                    <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                        <x-heroicon-o-list-bullet class="size-5 text-info" />
                        Recent Activity
                    </h3>
                    <ul class="steps steps-vertical text-sm">
                        <li class="step step-primary"><span class="text-left">System sync completed <br><span class="text-xs text-base-content/50">10 mins ago</span></span></li>
                        <li class="step step-primary"><span class="text-left">New record added by Admin <br><span class="text-xs text-base-content/50">1 hour ago</span></span></li>
                        <li class="step"><span class="text-left text-base-content/70">Report exported to Excel <br><span class="text-xs text-base-content/40">Yesterday</span></span></li>
                        <li class="step"><span class="text-left text-base-content/70">Weekly backup finished <br><span class="text-xs text-base-content/40">2 days ago</span></span></li>
                    </ul>
                </div>

            </div>
        </div>
    @else
        <div class="card bg-base-100 border border-base-200 shadow-sm min-h-[60vh] flex flex-col justify-center items-center text-center p-10 relative overflow-hidden">
            <div class="absolute -top-24 -right-24 w-64 h-64 bg-primary/5 rounded-full blur-3xl pointer-events-none"></div>

            <div class="p-6 bg-primary/10 rounded-full text-primary mb-6 animate-pulse">
                <x-heroicon-o-cpu-chip class="size-16" />
            </div>

            <h2 class="text-2xl font-black mb-2">Application Interface Area</h2>
            <p class="text-base-content/60 max-w-md">
                You have reached the <strong class="text-primary">{{ $currentUnit->name ?? $currentUnit->code }}</strong> app.
                The sidebar has been hidden to give you a full-width workspace for data grids and entry forms.
            </p>

            <div class="mt-8 flex gap-4">
                <button class="btn btn-primary shadow-sm hover:-translate-y-0.5 transition-transform">Create New Record</button>
                <button class="btn btn-outline hover:-translate-y-0.5 transition-transform">View Reports</button>
            </div>
        </div>
    @endif
</div>
