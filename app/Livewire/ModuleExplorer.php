<?php

namespace App\Livewire;

use App\Models\Module;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ModuleExplorer extends Component
{
    public $path;
    public $currentUnit;
    public $breadcrumbItems=[];
    public function mount($path): void
    {
        $fullCode = strtoupper(str_replace('/', '_', $path));
        $this->currentUnit = Module::where('code', $fullCode)->first();
        if (!$this->currentUnit) abort(404);
        // تفكيك الكود لعمل الـ Breadcrumbs
        // FIN_GL_JOU -> ['FIN', 'GL', 'JOU']
        $breadcrumbs = explode('_', $this->currentUnit->code);
        $codeToSearch ="";

        foreach ($breadcrumbs as $breadcrumb) {
            $codeToSearch .= ($codeToSearch == "" ? "" : "_") . $breadcrumb;
            $breadcrumb = Module::where('code', $codeToSearch)->select('code', 'name')->firstOrFail();
            $this->breadcrumbItems[] = $breadcrumb;
        }
    }
    /**
     * @return Factory|View|\Illuminate\View\View
     */
    public function render(): Factory|View|\Illuminate\View\View
    {
        return view('livewire.module-explorer')->layout('layouts.app',['breadcrumbItems' => $this->breadcrumbItems]);
    }
}
