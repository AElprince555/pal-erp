<?php

namespace App\Livewire\Layouts;

use App\Models\Module;
use Livewire\Component;

class Sidebar extends Component
{
    public $menuItems = [];
    public $currentUnit = null;

    public function mount()
    {
        // تحليل المسار (مثال: fin/gl)
        $path = request()->path();

        if ($path && $path !== 'dashboard') {
            $fullCode = strtoupper(str_replace('/', '_', $path));
            $this->currentUnit = Module::where('code', $fullCode)->first();

            if ($this->currentUnit) {
                // جلب المجلدات أو التطبيقات التابعة للمسار الحالي
                $this->menuItems = Module::where('parent_id', $this->currentUnit->id)
                    ->orderBy('sort_order')
                    ->get();
            }
        }
    }

    public function render()
    {
        return view('livewire.layouts.sidebar');
    }
}
