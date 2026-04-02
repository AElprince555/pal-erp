<?php

namespace Database\Seeders\General\Settings;

use App\Models\Module;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // تعطيل الحماية لمسح الجدول وبدء السيردر من جديد
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Module::query()->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // موديولات المستوى الأول (Level 1) - القطاعات الرئيسية لنظام palERP
        $modules = [
            [
                'code' => 'GEN',
                'name' => ['ar' => 'الإعدادات العامة', 'en' => 'General Settings'],
                'description' => [
                    'ar' => 'إدارة الإعدادات الأساسية للنظام، الصلاحيات، المستخدمين، والبيانات التعريفية للمؤسسة.',
                    'en' => 'Management of core system settings, permissions, users, and organizational metadata.'
                ],
                'type' => 'module', // تم التعديل من root إلى module
                'icon' => 'cog-6-tooth',
                'sort_order' => 1,
            ],
            [
                'code' => 'FIN',
                'name' => ['ar' => 'الإدارة المالية', 'en' => 'Finance'],
                'description' => [
                    'ar' => 'النظام المالي المتكامل الذي يشمل الحسابات العامة، التدفقات النقدية، الضرائب، والأصول الثابتة.',
                    'en' => 'Integrated financial system including General Ledger, Cash Flow, Taxes, and Fixed Assets.'
                ],
                'type' => 'module',
                'icon' => 'banknotes',
                'sort_order' => 2,
            ],
            [
                'code' => 'HR',
                'name' => ['ar' => 'الموارد البشرية', 'en' => 'Human Resources'],
                'description' => [
                    'ar' => 'إدارة شؤون الموظفين، الرواتب، الحضور والانصراف، والتقييمات الوظيفية.',
                    'en' => 'Employee management, payroll, time attendance, and performance appraisals.'
                ],
                'type' => 'module',
                'icon' => 'users',
                'sort_order' => 3,
            ],
            [
                'code' => 'INV',
                'name' => ['ar' => 'المخازن والمستودعات', 'en' => 'Inventory'],
                'description' => [
                    'ar' => 'إدارة المخزون، الأصناف، المستودعات، وعمليات الجرد والتحويلات المخزنية.',
                    'en' => 'Inventory control, item management, warehouses, stocktaking, and internal transfers.'
                ],
                'type' => 'module',
                'icon' => 'archive-box',
                'sort_order' => 4,
            ],
            [
                'code' => 'SAL',
                'name' => ['ar' => 'المبيعات والعملاء', 'en' => 'Sales & CRM'],
                'description' => [
                    'ar' => 'إدارة دورة المبيعات، عروض الأسعار، فواتير العملاء، وعلاقات العملاء.',
                    'en' => 'Sales cycle management, quotations, customer invoicing, and CRM.'
                ],
                'type' => 'module',
                'icon' => 'shopping-cart',
                'sort_order' => 5,
            ],
            [
                'code' => 'PUR',
                'name' => ['ar' => 'المشتريات والموردين', 'en' => 'Purchasing'],
                'description' => [
                    'ar' => 'إدارة طلبات الشراء، أوامر الشراء، فواتير الموردين، وتقييم الموردين.',
                    'en' => 'Management of purchase requests, purchase orders, vendor invoices, and supplier evaluation.'
                ],
                'type' => 'module',
                'icon' => 'shopping-bag',
                'sort_order' => 6,
            ],
        ];

        foreach ($modules as $module) {
            Module::create($module);
        }
    }
}
