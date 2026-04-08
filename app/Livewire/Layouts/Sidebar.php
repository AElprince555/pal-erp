<?php

namespace App\Livewire\Layouts;

use App\Models\Module;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class Sidebar extends Component
{
    public function render()
    {
        $path = request()->path();
        $locale = app()->getLocale();
        $cleanPath = trim($path, '/');

        // استخراج الكود من المسار (مثال: dashboard/fin/gl -> FIN-GL)
        $fullCode = strtoupper(str_replace(['/', '_'], '-', str_replace('dashboard/', '', $cleanPath)));

        $menuItems = [];

        if (!empty($cleanPath) && $cleanPath !== 'dashboard') {
            $currentUnit = Module::where('code', $fullCode)->first();

            if ($currentUnit) {
                // 1. جلب محتويات الفولدر الحالي
                $menuItems = $this->getMenuData($currentUnit->id, $locale);

                // 2. Fallback: لو ملوش محتوى هات "إخوته" عشان السايدبار ميفضاش
                if (empty($menuItems) && $currentUnit->parent_id) {
                    $menuItems = $this->getMenuData($currentUnit->parent_id, $locale);
                }
            }
        }

        // 3. لو لسه فاضي (في الرئيسية مثلاً) هات موديولات المستوى الأول
        if (empty($menuItems)) {
            $menuItems = Cache::remember("sidebar_root_v32_{$locale}", 86400, function () {
                return Module::whereNull('parent_id')
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->get()
                    ->map(fn($m) => $this->formatSidebarItem($m))->toArray();
            });
        }

        return view('livewire.layouts.sidebar', ['menuItems' => $menuItems]);
    }

    private function getMenuData($parentId, $locale) {
        return Cache::remember("sidebar_m_v32_{$parentId}_{$locale}", 86400, function () use ($parentId) {
            return Module::where('parent_id', $parentId)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get()
                ->map(fn($m) => $this->formatSidebarItem($m))->toArray();
        });
    }

    private function formatSidebarItem($m) {
        return [
            'code' => $m->code,
            'icon' => $m->icon,
            'name' => (string) $m->name,
            'url'  => '/' . strtolower(str_replace(['-', '_'], '/', $m->code))
        ];
    }
}
