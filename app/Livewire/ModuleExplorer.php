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

    public function mount($path): void
    {
        $this->path = $path;
        $fullCode = strtoupper(str_replace('/', '_', $path));
        $locale = app()->getLocale();

        // 1. جلب الموديول الحالي كمصفوفة لتجنب خطأ Incomplete Object
        // نستخدم نسخة مفتاح جديدة v23 لضمان مسح أي بيانات مكسورة قديمة
        $unitData = Cache::remember("mod_v23_{$fullCode}_{$locale}", 86400, function () use ($fullCode) {
            $m = Module::where('code', $fullCode)->first();
            if (!$m) return null;

            // نخزن البيانات الأساسية فقط كمصفوفة بسيطة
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

        // نحول المصفوفة لـ Object بسيط (stdClass) ليعمل سهم الـ Blade (->) بشكل طبيعي
        $this->currentUnit = (object) $unitData;

        // 2. بناء الـ Breadcrumbs باستخدام الدالة الموحدة
        $this->breadcrumbItems = Module::getBreadcrumbsByCode($fullCode);

        // 3. جلب الأبناء (Items) وتخزينهم كمصفوفات ثم تحويلهم لـ Objects
        if (in_array(strtolower(trim($this->currentUnit->type)), ['folder', 'mix'])) {
            $parentId = $this->currentUnit->id;

            $itemsArray = Cache::remember("items_v23_{$parentId}_{$locale}", 86400, function () use ($parentId) {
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

            // تحويل مصفوفة الأبناء إلى كائنات بسيطة
            $this->items = collect($itemsArray)->map(fn($i) => (object) $i)->all();
        }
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
