<?php

namespace Modules\General\Livewire\World;

use App\HasModuleContext;
use Livewire\Component;
use Livewire\WithPagination;
use Nnjeim\World\Models\Country;

class Countries extends Component
{
    // ملاحظة: شيلنا تعريف public $currentUnit من هنا عشان التريت هو اللي يديرها
    use WithPagination, HasModuleContext;

    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        // ميثود التريت هتعمل كل حاجة (تجب الموديول والبريد كرمب)
        $this->loadModuleContext();
    }

    public function render()
    {
        $countries = Country::query()
            ->where('name', 'like', '%' . $this->search . '%')
            ->orWhere('iso2', 'like', '%' . $this->search . '%')
            ->paginate(10);

        return view('general::livewire.world.countries', [
            'countries' => $countries
        ])->layout('layouts.app', [
            'hideSidebar' => true,
            // 🔥 تعديل الاسم هنا هو اللي هيخلي البريد كرمب يظهر
            'breadcrumbItems' => $this->breadcrumbItems,
            'currentUnit' => $this->currentUnit
        ]);
    }
}
