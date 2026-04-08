<?php

namespace Database\Seeders\General\Settings;

use App\Models\Module;
use Illuminate\Database\Seeder;

class SubModuleSeeder extends Seeder
{
    public function run(): void
    {
        // 1. الإعدادات العامة (GEN)
        $this->seedSubs('GEN', [
            ['code' => 'GEN-WRD', 'icon' => 'o-globe-alt', 'perm' => 'gen.wrd', 'name' => ['ar' => 'العالم والبيانات المركزية', 'en' => 'World & Central Data'], 'description' => ['ar' => 'إدارة بيانات الدول والمدن والعملات.', 'en' => 'Manage countries, cities, and currencies.']],
            ['code' => 'GEN-SET', 'icon' => 'o-adjustments-horizontal', 'perm' => 'gen.set', 'name' => ['ar' => 'إعدادات النظام', 'en' => 'System Settings'], 'description' => ['ar' => 'إعدادات النظام الأساسية.', 'en' => 'Core system settings.']],
            ['code' => 'GEN-SEC', 'icon' => 'o-shield-check', 'perm' => 'gen.sec', 'name' => ['ar' => 'الأمان والصلاحيات', 'en' => 'Security & Roles'], 'description' => ['ar' => 'إدارة المستخدمين والصلاحيات.', 'en' => 'Users and permissions management.']],
            ['code' => 'GEN-AUD', 'icon' => 'o-magnifying-glass-circle', 'perm' => 'gen.aud', 'name' => 'التدقيق والسجلات', 'en' => 'Audit & Logs', 'description' => ['ar' => 'تتبع التغييرات وأخطاء النظام.', 'en' => 'Track changes and system errors.']],
            ['code' => 'GEN-NOT', 'icon' => 'o-bell-alert', 'perm' => 'gen.not', 'name' => ['ar' => 'الإشعارات والتنبيهات', 'en' => 'Notifications'], 'description' => ['ar' => 'إدارة قوالب ومحركات التنبيه.', 'en' => 'Manage alert templates and triggers.']],
            ['code' => 'GEN-FIL', 'icon' => 'o-folder-open', 'perm' => 'gen.fil', 'name' => ['ar' => 'إدارة الملفات والأرشيف', 'en' => 'File Management'], 'description' => ['ar' => 'مكتبة الوسائط والأرشيف الإلكتروني.', 'en' => 'Media library and e-archiving.']],
            ['code' => 'GEN-APP', 'icon' => 'o-squares-plus', 'perm' => 'gen.app', 'name' => ['ar' => 'التطبيقات العامة', 'en' => 'General Apps'], 'description' => ['ar' => 'أدوات العمل المشترك.', 'en' => 'Collaboration tools.']],
        ]);

        // 2. المالية (FIN)
        $this->seedSubs('FIN', [
            ['code' => 'FIN-GL',  'icon' => 'o-book-open', 'perm' => 'fin.gl', 'name' => ['ar' => 'الأستاذ العام', 'en' => 'General Ledger']],
            ['code' => 'FIN-AP',  'icon' => 'o-arrow-down-tray', 'perm' => 'fin.ap', 'name' => ['ar' => 'حسابات الدائنين', 'en' => 'Accounts Payable']],
            ['code' => 'FIN-AR',  'icon' => 'o-arrow-up-tray', 'perm' => 'fin.ar', 'name' => ['ar' => 'حسابات المدينين', 'en' => 'Accounts Receivable']],
            ['code' => 'FIN-BNK', 'icon' => 'o-building-library', 'perm' => 'fin.bnk', 'name' => ['ar' => 'البنوك والشيكات', 'en' => 'Banks & Cheques']],
            ['code' => 'FIN-CSH', 'icon' => 'o-banknotes', 'perm' => 'fin.csh', 'name' => ['ar' => 'الخزائن والنقدية', 'en' => 'Cash Management']],
            ['code' => 'FIN-FND', 'icon' => 'o-wallet', 'perm' => 'fin.fnd', 'name' => ['ar' => 'العهد والتسويات', 'en' => 'Petty Cash & Funds']],
            ['code' => 'FIN-AST', 'icon' => 'o-building-office', 'perm' => 'fin.ast', 'name' => ['ar' => 'الأصول الثابتة', 'en' => 'Fixed Assets']],
            ['code' => 'FIN-TAX', 'icon' => 'o-receipt-percent', 'perm' => 'fin.tax', 'name' => ['ar' => 'الضرائب والإقرارات', 'en' => 'Taxes & Returns']],
            ['code' => 'FIN-LON', 'icon' => 'o-scale', 'perm' => 'fin.lon', 'name' => ['ar' => 'القروض والتسهيلات', 'en' => 'Loans & Facilities']],
            ['code' => 'FIN-FCT', 'icon' => 'o-presentation-chart-line', 'perm' => 'fin.fct', 'name' => ['ar' => 'التوقعات المالية', 'en' => 'Financial Forecasting']],
            ['code' => 'FIN-RPT', 'icon' => 'o-chart-pie', 'perm' => 'fin.rpt', 'name' => ['ar' => 'التقارير المالية', 'en' => 'Financial Reports']],
            ['code' => 'FIN-BGT', 'icon' => 'o-calculator', 'perm' => 'fin.bgt', 'name' => ['ar' => 'الموازنات التقديرية', 'en' => 'Budgets']],
        ]);

        // 3. المخازن (INV)
        $this->seedSubs('INV', [
            ['code' => 'INV-MST', 'icon' => 'o-cube', 'perm' => 'inv.mst', 'name' => ['ar' => 'البيانات الأساسية', 'en' => 'Master Data']],
            ['code' => 'INV-OPS', 'icon' => 'o-arrows-right-left', 'perm' => 'inv.ops', 'name' => ['ar' => 'حركات المخازن', 'en' => 'Inventory Operations']],
            ['code' => 'INV-STK', 'icon' => 'o-clipboard-document-list', 'perm' => 'inv.stk', 'name' => ['ar' => 'الجرد والتسويات', 'en' => 'Stock Taking']],
            ['code' => 'INV-VAL', 'icon' => 'o-currency-dollar', 'perm' => 'inv.val', 'name' => ['ar' => 'التقييم والتكاليف', 'en' => 'Valuation & Costing']],
        ]);

        // 4. الموارد البشرية (HR)
        $this->seedSubs('HR', [
            ['code' => 'HR-ORG', 'icon' => 'o-share', 'perm' => 'hr.org', 'name' => ['ar' => 'الهيكل التنظيمي', 'en' => 'Organization']],
            ['code' => 'HR-EMP', 'icon' => 'o-users', 'perm' => 'hr.emp', 'name' => ['ar' => 'شؤون الموظفين', 'en' => 'Personnel']],
            ['code' => 'HR-ATT', 'icon' => 'o-clock', 'perm' => 'hr.att', 'name' => ['ar' => 'الحضور والانصراف', 'en' => 'Attendance']],
            ['code' => 'HR-PAY', 'icon' => 'o-calculator', 'perm' => 'hr.pay', 'name' => ['ar' => 'الرواتب والأجور', 'en' => 'Payroll']],
            ['code' => 'HR-REC', 'icon' => 'o-user-plus', 'perm' => 'hr.rec', 'name' => ['ar' => 'التوظيف', 'en' => 'Recruitment']],
            ['code' => 'HR-PER', 'icon' => 'o-star', 'perm' => 'hr.per', 'name' => ['ar' => 'تقييم الأداء', 'en' => 'Performance']],
            ['code' => 'HR-ESS', 'icon' => 'o-device-phone-mobile', 'perm' => 'hr.ess', 'name' => ['ar' => 'الخدمة الذاتية', 'en' => 'Self Service']],
        ]);

        // 5. المشتريات (PUR)
        $this->seedSubs('PUR', [
            ['code' => 'PUR-VND', 'icon' => 'o-users', 'perm' => 'pur.vnd', 'name' => ['ar' => 'سجل الموردين', 'en' => 'Vendor Master']],
            ['code' => 'PUR-CON', 'icon' => 'o-document-text', 'perm' => 'pur.con', 'name' => ['ar' => 'العقود والاتفاقيات', 'en' => 'Contracts']],
            ['code' => 'PUR-REQ', 'icon' => 'o-document-arrow-up', 'perm' => 'pur.req', 'name' => ['ar' => 'طلبات الاحتياج', 'en' => 'Requisitions']],
            ['code' => 'PUR-RFQ', 'icon' => 'o-swatch', 'perm' => 'pur.rfq', 'name' => ['ar' => 'عروض الأسعار', 'en' => 'RFQs']],
            ['code' => 'PUR-ORD', 'icon' => 'o-shopping-bag', 'perm' => 'pur.ord', 'name' => ['ar' => 'أوامر الشراء', 'en' => 'Purchase Orders']],
            ['code' => 'PUR-INV', 'icon' => 'o-document-duplicate', 'perm' => 'pur.inv', 'name' => ['ar' => 'فواتير المشتريات', 'en' => 'Purchase Invoices']],
            ['code' => 'PUR-PAY', 'icon' => 'o-credit-card', 'perm' => 'pur.pay', 'name' => ['ar' => 'المدفوعات', 'en' => 'Payments']],
            ['code' => 'PUR-RET', 'icon' => 'o-arrow-uturn-left', 'perm' => 'pur.ret', 'name' => ['ar' => 'المرتجعات', 'en' => 'Returns']],
        ]);

        // 6. المبيعات (SAL)
        $this->seedSubs('SAL', [
            ['code' => 'SAL-CON', 'icon' => 'o-document-text', 'perm' => 'sal.con', 'name' => ['ar' => 'عقود البيع', 'en' => 'Sales Contracts']],
            ['code' => 'SAL-QUO', 'icon' => 'o-document-plus', 'perm' => 'sal.quo', 'name' => ['ar' => 'عروض الأسعار', 'en' => 'Quotations']],
            ['code' => 'SAL-ORD', 'icon' => 'o-shopping-cart', 'perm' => 'sal.ord', 'name' => ['ar' => 'أوامر البيع', 'en' => 'Sales Orders']],
            ['code' => 'SAL-INV', 'icon' => 'o-document-duplicate', 'perm' => 'sal.inv', 'name' => ['ar' => 'فواتير المبيعات', 'en' => 'Sales Invoices']],
            ['code' => 'SAL-COL', 'icon' => 'o-banknotes', 'perm' => 'sal.col', 'name' => ['ar' => 'التحصيلات', 'en' => 'Collections']],
            ['code' => 'SAL-POS', 'icon' => 'o-computer-desktop', 'perm' => 'sal.pos', 'name' => ['ar' => 'نقاط البيع', 'en' => 'POS']],
        ]);

        // 7. علاقات العملاء (CRM)
        $this->seedSubs('CRM', [
            ['code' => 'CRM-LD',  'icon' => 'o-user-plus', 'perm' => 'crm.ld', 'name' => ['ar' => 'العملاء المحتملين', 'en' => 'Leads']],
            ['code' => 'CRM-OPP', 'icon' => 'o-chart-pie', 'perm' => 'crm.opp', 'name' => ['ar' => 'الفرص البيعية', 'en' => 'Opportunities']],
            ['code' => 'CRM-ACT', 'icon' => 'o-calendar', 'perm' => 'crm.act', 'name' => ['ar' => 'الأنشطة والمكالمات', 'en' => 'Activities']],
            ['code' => 'CRM-CMP', 'icon' => 'o-megaphone', 'perm' => 'crm.cmp', 'name' => ['ar' => 'الحملات التسويقية', 'en' => 'Campaigns']],
            ['code' => 'CRM-CST', 'icon' => 'o-users', 'perm' => 'crm.cst', 'name' => ['ar' => 'قاعدة العملاء', 'en' => 'Customers']],
        ]);

        // 8. المشاريع (PRJ)
        $this->seedSubs('PRJ', [
            ['code' => 'PRJ-MST', 'icon' => 'o-building-office-2', 'perm' => 'prj.mst', 'name' => ['ar' => 'دليل المشاريع', 'en' => 'Project Master']],
            ['code' => 'PRJ-PLN', 'icon' => 'o-chart-bar', 'perm' => 'prj.pln', 'name' => ['ar' => 'تخطيط المشاريع', 'en' => 'Planning & WBS']],
            ['code' => 'PRJ-RES', 'icon' => 'o-truck', 'perm' => 'prj.res', 'name' => ['ar' => 'الموارد والمعدات', 'en' => 'Resources']],
            ['code' => 'PRJ-CST', 'icon' => 'o-currency-dollar', 'perm' => 'prj.cst', 'name' => ['ar' => 'تكاليف المشاريع', 'en' => 'Project Costs']],
            ['code' => 'PRJ-TSK', 'icon' => 'o-clipboard-document-list', 'perm' => 'prj.tsk', 'name' => ['ar' => 'المهام والإنجاز', 'en' => 'Tasks & Progress']],
            ['code' => 'PRJ-DOC', 'icon' => 'o-document-check', 'perm' => 'prj.doc', 'name' => ['ar' => 'المستندات والمخططات', 'en' => 'Documents']],
        ]);
    }

    private function seedSubs(string $parentCode, array $subs): void
    {
        $parent = Module::where('code', $parentCode)->first();
        if ($parent) {
            foreach ($subs as $index => $sub) {
                Module::updateOrCreate(
                    ['code' => $sub['code']],
                    [
                        'parent_id'      => $parent->id,
                        'name'           => $sub['name'],
                        'description'    => $sub['description'] ?? null,
                        'type'           => 'folder',
                        'icon'           => $sub['icon'],
                        'permission_key' => $sub['perm'],
                        'sort_order'     => $index + 1,
                        'is_active'      => true,
                    ]
                );
            }
        }
    }
}
