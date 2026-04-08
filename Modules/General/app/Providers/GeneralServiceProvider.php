<?php

namespace Modules\General\Providers;

use Nwidart\Modules\Support\ModuleServiceProvider;
use Illuminate\Console\Scheduling\Schedule;
use Livewire\Livewire;

class GeneralServiceProvider extends ModuleServiceProvider
{
    /**
     * The name of the module.
     */
    protected string $name = 'General';

    /**
     * The lowercase version of the module name.
     */
    protected string $nameLower = 'general';

    /**
     * Command classes to register.
     *
     * @var string[]
     */
    // protected array $commands = [];

    /**
     * Provider classes to register.
     *
     * @var string[]
     */
    protected array $providers = [
        EventServiceProvider::class,
        RouteServiceProvider::class,
    ];

    /**
     * Define module schedules.
     *
     * @param $schedule
     */
    // protected function configureSchedules(Schedule $schedule): void
    // {
    //     $schedule->command('inspire')->hourly();
    // }

    public function boot(): void
    {
// 1. تعريف لغات الموديول (Modules/General/lang) ونعطيها اسم مستعار 'general'
        $this->loadTranslationsFrom(base_path('Modules/General/lang'), 'general');

        // 2. تعريف اللغات العامة للمشروع (التي في المجلد الرئيسي lang) ونعطيها اسم مستعار 'app_root'
        if (is_dir(base_path('lang'))) {
            $this->loadTranslationsFrom(base_path('lang'), 'app_root');
        }

        // 3. تعريف الواجهات (Views)
        $this->loadViewsFrom(base_path('Modules/General/resources/views'), 'general');

        // 4. تعريف الـ Livewire Component
        \Livewire\Livewire::component('general.world.countries', \Modules\General\Livewire\World\Countries::class);
    }
}
