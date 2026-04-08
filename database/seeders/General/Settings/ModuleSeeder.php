<?php

namespace Database\Seeders\General\Settings;

use App\Models\Module;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModuleSeeder extends Seeder
{
    public function run(): void
    {
        // 1. تنظيف الجدول وإعادة ضبط الـ Auto-increment (مع تعطيل القيود مؤقتاً)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Module::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. موديولات المستوى الأول (القطاعات الثمانية الرئيسية)
        $modules = [
            [
                'code' => 'GEN',
                'name' => ['ar' => 'الإعدادات العامة', 'en' => 'General Settings'],
                'description' => ['ar' => 'إدارة الإعدادات الأساسية، المستخدمين، الهيكل التنظيمي.', 'en' => 'Core settings, users, organizational structure.'],
                'type' => 'folder',
                'icon' => 'o-cog-6-tooth',
                'sort_order' => 1,
                'permission_key' => 'gen',
                'is_active' => true,
            ],
            [
                'code' => 'FIN',
                'name' => ['ar' => 'الإدارة المالية', 'en' => 'Financials'],
                'description' => ['ar' => 'الأستاذ العام، البنوك، الخزائن، والأصول الثابتة.', 'en' => 'General Ledger, Banks, Cash, and Fixed Assets.'],
                'type' => 'folder',
                'icon' => 'o-banknotes',
                'sort_order' => 2,
                'permission_key' => 'fin',
                'is_active' => true,
            ],
            [
                'code' => 'INV',
                'name' => ['ar' => 'المخازن والمستودعات', 'en' => 'Inventory'],
                'description' => ['ar' => 'مراقبة المخزون، إدارة الأصناف، والجرد.', 'en' => 'Stock control, item management, and warehousing.'],
                'type' => 'folder',
                'icon' => 'o-archive-box',
                'sort_order' => 3,
                'permission_key' => 'inv',
                'is_active' => true,
            ],
            [
                'code' => 'HR',
                'name' => ['ar' => 'الموارد البشرية', 'en' => 'Human Resources'],
                'description' => ['ar' => 'شؤون الموظفين، الرواتب، الحضور، والتوظيف.', 'en' => 'Personnel, payroll, attendance, and recruitment.'],
                'type' => 'folder',
                'icon' => 'o-users',
                'sort_order' => 4,
                'permission_key' => 'hr',
                'is_active' => true,
            ],
            [
                'code' => 'PUR',
                'name' => ['ar' => 'المشتريات والموردين', 'en' => 'Purchasing'],
                'description' => ['ar' => 'طلبات الشراء، أوامر الشراء، وفواتير الموردين.', 'en' => 'Purchase requests, orders, and vendor invoices.'],
                'type' => 'folder',
                'icon' => 'o-shopping-bag',
                'sort_order' => 5,
                'permission_key' => 'pur',
                'is_active' => true,
            ],
            [
                'code' => 'SAL',
                'name' => ['ar' => 'المبيعات', 'en' => 'Sales'],
                'description' => ['ar' => 'دورة المبيعات، عروض الأسعار، وفواتير العملاء.', 'en' => 'Sales cycle, quotations, and customer invoicing.'],
                'type' => 'folder',
                'icon' => 'o-shopping-cart',
                'sort_order' => 6,
                'permission_key' => 'sal',
                'is_active' => true,
            ],
            [
                'code' => 'CRM',
                'name' => ['ar' => 'إدارة علاقات العملاء', 'en' => 'CRM'],
                'description' => ['ar' => 'إدارة العملاء المحتملين، الفرص البيعية، والأنشطة.', 'en' => 'Leads management, sales opportunities, and activities.'],
                'type' => 'folder',
                'icon' => 'o-presentation-chart-line',
                'sort_order' => 7,
                'permission_key' => 'crm',
                'is_active' => true,
            ],
            [
                'code' => 'PRJ',
                'name' => ['ar' => 'إدارة المشاريع', 'en' => 'Projects'],
                'description' => ['ar' => 'تخطيط المشاريع، المهام، الموارد، والتكاليف.', 'en' => 'Project planning, tasks, resources, and costs.'],
                'type' => 'folder',
                'icon' => 'o-briefcase',
                'sort_order' => 8,
                'permission_key' => 'prj',
                'is_active' => true,
            ],
        ];

        foreach ($modules as $module) {
            Module::updateOrCreate(['code' => $module['code']], $module);
        }
    }
}
