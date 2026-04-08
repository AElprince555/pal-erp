<?php
namespace App\Livewire;

use App\Models\Module;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class ModuleExplorer extends Component
{
    public $path;
    public $currentUnit;
    public $breadcrumbItems = [];
    public $items = [];

    public function mount($path = null): void
    {
        // 1. جلب المسار الحالي وتحويله لكود للبحث
        $this->path = $path ?? request()->path();
        $cleanPath = trim($this->path, '/');
        $fullCode = strtoupper(str_replace('/', '-', $cleanPath));
        $locale = app()->getLocale();

        // 2. جلب الموديول الحالي (Current Unit)
        $unitData = Cache::remember("mod_v27_{$fullCode}_{$locale}", 86400, function () use ($fullCode) {
            $m = Module::where('code', $fullCode)->first();
            if (!$m) return null;
            return [
                'id' => $m->id,
                'code' => $m->code,
                'name' => (string) $m->name,
                'description' => (string) $m->description,
                'icon' => $m->icon,
                'type' => $m->type
            ];
        });

        if (!$unitData) abort(404);
        $this->currentUnit = (object) $unitData;

        // 3. بناء الـ Breadcrumbs
        $this->breadcrumbItems = Module::getBreadcrumbsByCode($fullCode);

        // 4. جلب الأبناء (Quick Actions) - هنا محتوى الفولدر
        $parentId = $this->currentUnit->id;
        $itemsArray = Cache::remember("items_v27_{$parentId}_{$locale}", 86400, function () use ($parentId) {
            return Module::where('parent_id', $parentId)
                ->where('is_active', true)
                ->select(['id', 'code', 'name', 'icon', 'type', 'description'])
                ->orderBy('sort_order')
                ->get()
                ->map(fn($m) => [
                    'id' => $m->id,
                    'code' => $m->code,
                    'name' => (string) $m->name,
                    'icon' => $m->icon,
                    'type' => $m->type,
                    'description' => (string) $m->description
                ])->toArray();
        });

        $this->items = collect($itemsArray)->map(fn($i) => (object) $i)->all();
    }

    public function render()
    {
        $hideSidebar = strtolower(trim($this->currentUnit->type ?? '')) === 'app';

        return view('livewire.module-explorer')->layout('layouts.app', [
            'hideSidebar' => $hideSidebar,
            'breadcrumbItems' => $this->breadcrumbItems,
            'currentUnit' => $this->currentUnit
        ]);
    }
}
