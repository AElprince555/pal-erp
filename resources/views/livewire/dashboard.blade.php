<div class="space-y-10 pb-10">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4 border-b border-base-200 pb-6">
        <div>
            <h1 class="text-4xl font-black tracking-tighter text-base-content uppercase">
                Enterprise <span class="text-primary italic">Portal</span>
            </h1>
            <p class="text-base-content/60 mt-2 text-lg">Welcome back, Admin. Select a module to begin or review your pending tasks.</p>
        </div>
        <div class="text-right hidden md:block">
            <p class="text-sm font-bold text-base-content/40 uppercase tracking-widest">{{ now()->format('l') }}</p>
            <p class="text-2xl font-mono text-base-content/80">{{ now()->format('d M Y') }}</p>
        </div>
    </div>

    <div>
        <h2 class="text-xl font-bold mb-6 flex items-center gap-2">
            <x-heroicon-o-squares-2x2 class="size-6 text-primary" />
            Core Modules
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            {{-- 1. General Settings --}}
            <a href="/gen" class="group card bg-base-100 border border-base-200 shadow-sm hover:shadow-xl hover:border-primary/50 transition-all duration-300 hover:-translate-y-1 cursor-pointer">
                <div class="card-body p-6 items-center text-center">
                    <div class="p-4 rounded-full bg-base-200 text-base-content/70 group-hover:bg-primary group-hover:text-primary-content transition-colors">
                        <x-heroicon-o-cog-6-tooth class="size-10" />
                    </div>
                    <h3 class="card-title mt-4 text-lg group-hover:text-primary transition-colors">General Settings</h3>
                    <p class="text-xs text-base-content/50 mt-2">System, Users & Security</p>
                </div>
            </a>

            {{-- 2. CRM --}}
            <a href="/crm" class="group card bg-base-100 border border-base-200 shadow-sm hover:shadow-xl hover:border-primary/50 transition-all duration-300 hover:-translate-y-1 cursor-pointer">
                <div class="card-body p-6 items-center text-center">
                    <div class="p-4 rounded-full bg-base-200 text-base-content/70 group-hover:bg-primary group-hover:text-primary-content transition-colors">
                        <x-heroicon-o-identification class="size-10" />
                    </div>
                    <h3 class="card-title mt-4 text-lg group-hover:text-primary transition-colors">CRM</h3>
                    <p class="text-xs text-base-content/50 mt-2">Leads, Opportunities & Clients</p>
                </div>
            </a>

            {{-- 3. Finance --}}
            <a href="/fin" class="group card bg-base-100 border border-base-200 shadow-sm hover:shadow-xl hover:border-primary/50 transition-all duration-300 hover:-translate-y-1 cursor-pointer">
                <div class="card-body p-6 items-center text-center">
                    <div class="p-4 rounded-full bg-base-200 text-base-content/70 group-hover:bg-primary group-hover:text-primary-content transition-colors">
                        <x-heroicon-o-banknotes class="size-10" />
                    </div>
                    <h3 class="card-title mt-4 text-lg group-hover:text-primary transition-colors">Financials</h3>
                    <p class="text-xs text-base-content/50 mt-2">GL, Payables & Receivables</p>
                </div>
            </a>

            {{-- 4. HR --}}
            <a href="/hr" class="group card bg-base-100 border border-base-200 shadow-sm hover:shadow-xl hover:border-primary/50 transition-all duration-300 hover:-translate-y-1 cursor-pointer">
                <div class="card-body p-6 items-center text-center">
                    <div class="p-4 rounded-full bg-base-200 text-base-content/70 group-hover:bg-primary group-hover:text-primary-content transition-colors">
                        <x-heroicon-o-users class="size-10" />
                    </div>
                    <h3 class="card-title mt-4 text-lg group-hover:text-primary transition-colors">Human Resources</h3>
                    <p class="text-xs text-base-content/50 mt-2">Payroll, Attendance & Employees</p>
                </div>
            </a>

            {{-- 5. Projects --}}
            <a href="/proj" class="group card bg-base-100 border border-base-200 shadow-sm hover:shadow-xl hover:border-primary/50 transition-all duration-300 hover:-translate-y-1 cursor-pointer">
                <div class="card-body p-6 items-center text-center">
                    <div class="p-4 rounded-full bg-base-200 text-base-content/70 group-hover:bg-primary group-hover:text-primary-content transition-colors">
                        <x-heroicon-o-briefcase class="size-10" />
                    </div>
                    <h3 class="card-title mt-4 text-lg group-hover:text-primary transition-colors">Projects</h3>
                    <p class="text-xs text-base-content/50 mt-2">Planning, Tasks & Costing</p>
                </div>
            </a>

            {{-- 6. Inventory --}}
            <a href="/inv" class="group card bg-base-100 border border-base-200 shadow-sm hover:shadow-xl hover:border-primary/50 transition-all duration-300 hover:-translate-y-1 cursor-pointer">
                <div class="card-body p-6 items-center text-center">
                    <div class="p-4 rounded-full bg-base-200 text-base-content/70 group-hover:bg-primary group-hover:text-primary-content transition-colors">
                        <x-heroicon-o-archive-box class="size-10" />
                    </div>
                    <h3 class="card-title mt-4 text-lg group-hover:text-primary transition-colors">Inventory</h3>
                    <p class="text-xs text-base-content/50 mt-2">Stock, Warehouses & Valuation</p>
                </div>
            </a>

            {{-- 7. Sales --}}
            <a href="/sal" class="group card bg-base-100 border border-base-200 shadow-sm hover:shadow-xl hover:border-primary/50 transition-all duration-300 hover:-translate-y-1 cursor-pointer">
                <div class="card-body p-6 items-center text-center">
                    <div class="p-4 rounded-full bg-base-200 text-base-content/70 group-hover:bg-primary group-hover:text-primary-content transition-colors">
                        <x-heroicon-o-shopping-cart class="size-10" />
                    </div>
                    <h3 class="card-title mt-4 text-lg group-hover:text-primary transition-colors">Sales</h3>
                    <p class="text-xs text-base-content/50 mt-2">Orders, Quotes & Invoicing</p>
                </div>
            </a>

            {{-- 8. Purchasing --}}
            <a href="/pur" class="group card bg-base-100 border border-base-200 shadow-sm hover:shadow-xl hover:border-primary/50 transition-all duration-300 hover:-translate-y-1 cursor-pointer">
                <div class="card-body p-6 items-center text-center">
                    <div class="p-4 rounded-full bg-base-200 text-base-content/70 group-hover:bg-primary group-hover:text-primary-content transition-colors">
                        <x-heroicon-o-shopping-bag class="size-10" />
                    </div>
                    <h3 class="card-title mt-4 text-lg group-hover:text-primary transition-colors">Purchasing</h3>
                    <p class="text-xs text-base-content/50 mt-2">Vendors, RFQs & POs</p>
                </div>
            </a>
        </div>
    </div>

    <div class="divider opacity-30"></div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="col-span-1 space-y-4">
            <h2 class="text-lg font-bold flex items-center gap-2">
                <x-heroicon-o-bell-alert class="size-5 text-primary" />
                Action Required
            </h2>

            <div class="flex flex-col gap-3">
                <div class="group p-4 rounded-2xl bg-base-100 border border-base-200 flex gap-4 items-start hover:border-primary/50 hover:shadow-md transition-all duration-300 cursor-pointer">
                    <div class="mt-1 text-warning group-hover:text-primary transition-colors"><x-heroicon-o-clock class="size-6" /></div>
                    <div>
                        <h4 class="font-bold text-sm text-base-content group-hover:text-primary transition-colors">3 Purchase Orders Delayed</h4>
                        <p class="text-xs text-base-content/60 mt-1">Vendors are waiting for approval.</p>
                    </div>
                </div>

                <div class="group p-4 rounded-2xl bg-base-100 border border-base-200 flex gap-4 items-start hover:border-primary/50 hover:shadow-md transition-all duration-300 cursor-pointer">
                    <div class="mt-1 text-error group-hover:text-primary transition-colors"><x-heroicon-o-exclamation-circle class="size-6" /></div>
                    <div>
                        <h4 class="font-bold text-sm text-base-content group-hover:text-primary transition-colors">Low Stock Alert</h4>
                        <p class="text-xs text-base-content/60 mt-1">Item "Raw Material A" is below minimum.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-span-1 lg:col-span-2 space-y-4">
            <div class="flex justify-between items-center">
                <h2 class="text-lg font-bold flex items-center gap-2">
                    <x-heroicon-o-presentation-chart-line class="size-5 text-primary" />
                    Company Overview
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="group card bg-base-100 border border-base-200 hover:border-primary/50 hover:shadow-md transition-all duration-300 cursor-pointer h-64 flex flex-col justify-center items-center text-center p-6">
                    <x-heroicon-o-chart-pie class="size-16 text-base-content/10 mb-4 group-hover:text-primary/40 transition-colors" />
                    <h3 class="font-bold text-base-content/60 group-hover:text-primary transition-colors">Revenue vs Expenses</h3>
                </div>

                <div class="group card bg-base-100 border border-base-200 hover:border-primary/50 hover:shadow-md transition-all duration-300 cursor-pointer h-64 flex flex-col justify-center items-center text-center p-6">
                    <x-heroicon-o-chart-bar class="size-16 text-base-content/10 mb-4 group-hover:text-primary/40 transition-colors" />
                    <h3 class="font-bold text-base-content/60 group-hover:text-primary transition-colors">Monthly Sales Pipeline</h3>
                </div>
            </div>
        </div>
    </div>
</div>
