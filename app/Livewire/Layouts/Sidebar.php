<?php

namespace App\Livewire\Layouts;

use App\Models\Module;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class Sidebar extends Component
{
    public $menuItems = [];
    public $currentUnit = null; // سيتحول لمصفوفة أو Object بسيط

    public function mount()
    {
        $path = request()->path();
        $locale = app()->getLocale();

        if ($path && $path !== 'dashboard') {
            $fullCode = strtoupper(str_replace('/', '_', $path));

            // 1. جلب الموديول الحالي وتخزينه كمصفوفة (Array) لمنع خطأ Incomplete Object
            $unitData = Cache::remember("side_unit_arr_{$fullCode}_{$locale}", 86400, function () use ($fullCode) {
                $m = Module::where('code', $fullCode)->first();
                return $m ? [
                    'id'   => $m->id,
                    'name' => $m->name, // الـ Accessor في الموديل هيحوله لنص تلقائياً
                    'code' => $m->code
                ] : null;
            });

            if ($unitData) {
                // تحويله لـ Object بسيط فقط لأغراض العرض في الـ Blade بالسهم ->
                $this->currentUnit = (object) $unitData;
                $unitId = $unitData['id'];

                // 2. جلب المنيو الفرعية (Arrays)
                $cacheKey = "sidebar_menu_v18_{$unitId}_{$locale}";
                $this->menuItems = Cache::remember($cacheKey, 86400, function () use ($unitId) {
                    return Module::where('parent_id', $unitId)
                        ->where('is_active', true)
                        ->orderBy('sort_order')
                        ->select(['id', 'code', 'name', 'icon'])
                        ->get()
                        ->map(function ($m) {
                            return [
                                'code' => $m->code,
                                'icon' => $m->icon,
                                'name' => $m->name, // نص مترجم جاهز
                            ];
                        })->toArray();
                });
            }
        }
    }

    public function render()
    {
        return view('livewire.layouts.sidebar');
    }
}
