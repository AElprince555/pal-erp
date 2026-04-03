<?php

namespace App\Livewire;

use App\Models\Module;
use Livewire\Component;

class QuickSwitcher extends Component
{
    public $query = '';
    public function render(): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\View\View
    {
        $results = [];

        if (strlen($this->query) > 1) {
            $searchTerm = strtolower($this->query);

            $results = \App\Models\Module::query()
                // 1. البحث في الكود (نحول الكود لـ lower والقيمة لـ lower)
                ->whereRaw('LOWER(code) LIKE ?', ["%{$searchTerm}%"])

                // 2. البحث في الاسم الإنجليزي داخل الـ JSON
                ->orWhereRaw('LOWER(name->"$.en") LIKE ?', ["%{$searchTerm}%"])

                // 3. البحث في الاسم العربي (اختياري)
                ->orWhereRaw('LOWER(name->"$.ar") LIKE ?', ["%{$searchTerm}%"])

                ->take(10)
                ->get();
        }

        return view('livewire.quick-switcher', [
            'results' => $results
        ]);
    }
}
