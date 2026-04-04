<?php

namespace App\Livewire;

use App\Models\Module;
use Livewire\Component;

class ModuleExplorer extends Component
{
    public $path;
    public $currentUnit;
    public $breadcrumbItems = [];
    public $items = [];

    public function mount($path): void
    {
        $this->path = $path;
        $fullCode = strtoupper(str_replace('/', '_', $path));

        $this->currentUnit = Module::where('code', $fullCode)->first();
        if (!$this->currentUnit) abort(404);

        // 1. بناء مسار التنقل (Breadcrumbs)
        $breadcrumbs = explode('_', $this->currentUnit->code);
        $codeToSearch = "";

        foreach ($breadcrumbs as $breadcrumb) {
            $codeToSearch .= ($codeToSearch == "" ? "" : "_") . $breadcrumb;
            $item = Module::where('code', $codeToSearch)->select('code', 'name', 'icon', 'type')->first();
            if ($item) {
                $this->breadcrumbItems[] = $item;
            }
        }

        // 2. جلب الأبناء (فقط إذا كان الموديول folder أو mix)
        if (in_array($this->currentUnit->type, ['folder', 'mix'])) {
            $this->items = Module::where('parent_id', $this->currentUnit->id)
                ->orderBy('sort_order')
                ->get();
        }
    }

    public function render()
    {
        // إذا كان النوع application، نخفي السايد بار ليعمل التطبيق بعرض الشاشة الكامل
        $hideSidebar = strtolower(trim($this->currentUnit->type ?? '')) === 'app';
        return view('livewire.module-explorer')
            ->layout('layouts.app', [
                'hideSidebar' => $hideSidebar,
                'breadcrumbItems' => $this->breadcrumbItems
            ]);
    }
}
