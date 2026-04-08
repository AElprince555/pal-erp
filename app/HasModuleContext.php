<?php

namespace App;
use App\Models\Module;
use Illuminate\Support\Facades\Cache;

trait HasModuleContext
{
    public $currentUnit;
    public $breadcrumbItems = [];

    public function loadModuleContext($path = null)
    {
        $path = $path ?? request()->path();
        $cleanPath = trim($path, '/');
        $fullCode = strtoupper(str_replace(['/', '_'], '-', $cleanPath));
        $locale = app()->getLocale();

        // 1. جلب البيانات كمصفوفة (Array) وليس كـ Object
        $unitData = Cache::remember("mod_ctx_v33_{$fullCode}_{$locale}", 86400, function () use ($fullCode) {
            $m = \App\Models\Module::where('code', $fullCode)->first();
            return $m ? [
                'id' => $m->id,
                'code' => $m->code,
                'name' => (string) $m->name,
                'description' => (string) $m->description,
                'type' => $m->type
            ] : null;
        });

        if (!$unitData) abort(404);

        // 2. تحويل المصفوفة لـ Object هنا (بعد الكاش)
        $this->currentUnit = (object) $unitData;

        // 3. بناء الـ Breadcrumbs
        $this->breadcrumbItems = \App\Models\Module::getBreadcrumbsByCode($fullCode);
    }
}
