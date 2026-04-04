<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;

// إخبار لايف واير باستخدام الـ Layout الأساسي مع إخفاء الـ Sidebar
#[Layout('layouts.app', ['hideSidebar' => true])]
class Dashboard extends Component
{
    // هنا مستقبلاً هنحط المتغيرات بتاعتنا زي:
    // public $totalRevenue = 0;
    // public $pendingTasks = [];

    public function mount()
    {
        // هنا مستقبلاً هنعمل الـ Queries بتاعتنا عشان نجيب الداتا
    }

    public function render()
    {
        return view('livewire.dashboard');
    }
}
