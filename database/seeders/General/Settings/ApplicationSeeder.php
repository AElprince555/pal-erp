<?php

namespace Database\Seeders\General\Settings;

use App\Models\Module;
use Illuminate\Database\Seeder;

class ApplicationSeeder extends Seeder
{
    public function run(): void
    {
        // دالة مساعدة مطورة لزرع التطبيقات الذكية بناءً على الـ (-)
        $seedLayer = function ($subModuleCode, $apps) {
            $parent = Module::where('code', $subModuleCode)->first();
            if ($parent) {
                foreach ($apps as $app) {
                    $icon = $app['icon'] ?? 'squares-2x2';
                    if (!str_starts_with($icon, 'o-') && !str_starts_with($icon, 's-')) {
                        $icon = 'o-' . $icon;
                    }

                    // تجهيز الـ Permission Key ليصبح (مثلاً: gen.wrd.cnt)
                    $suffixLower = strtolower($app['suffix']);
                    $permKey = strtolower(str_replace('-', '.', $subModuleCode)) . '.' . $suffixLower;

                    Module::updateOrCreate(
                        ['code' => $subModuleCode . '-' . $app['suffix']],
                        [
                            'parent_id'      => $parent->id,
                            'name'           => $app['name'],
                            'description'    => $app['description'],
                            'type'           => $app['type'] ?? 'app', // الافتراضي app
                            'icon'           => $icon,
                            'permission_key' => $permKey,
                            'sort_order'     => $app['sort_order'],
                            'is_active'      => true,
                        ]
                    );
                }
            }
        };

        // ==========================================
        // 1. الإدارة المالية (FIN)
        // ==========================================
        $seedLayer('FIN-GL', [
            ['suffix' => 'GRP', 'sort_order' => 1, 'icon' => 'rectangle-group', 'name' => ['ar' => 'مجموعات الحسابات', 'en' => 'Account Groups'], 'description' => ['ar' => 'تصنيف الحسابات إلى مجموعات.', 'en' => 'Categorize accounts into groups.']],
            ['suffix' => 'ACC', 'sort_order' => 2, 'icon' => 'list-bullet', 'name' => ['ar' => 'الحسابات', 'en' => 'Accounts'], 'description' => ['ar' => 'إدارة وتعريف الحسابات المالية.', 'en' => 'Manage and define financial accounts.']],
            ['suffix' => 'COA', 'sort_order' => 3, 'icon' => 'bars-3-bottom-left', 'name' => ['ar' => 'دليل الحسابات', 'en' => 'Chart of Accounts'], 'description' => ['ar' => 'عرض شجري لكافة الحسابات.', 'en' => 'Tree view of all financial accounts.']],
            ['suffix' => 'BKS', 'sort_order' => 4, 'icon' => 'book-open', 'name' => ['ar' => 'دفاتر اليومية', 'en' => 'Books Setup'], 'description' => ['ar' => 'إعداد دفاتر اليومية المختلفة.', 'en' => 'Setup different journal books.']],
            ['suffix' => 'JRN', 'sort_order' => 5, 'icon' => 'document-text', 'type' => 'mix', 'name' => ['ar' => 'قيود اليومية', 'en' => 'Journal Vouchers'], 'description' => ['ar' => 'إدخال ومراجعة قيود اليومية اليدوية.', 'en' => 'Entry and review of manual journals.']],
            ['suffix' => 'AUT', 'sort_order' => 6, 'icon' => 'arrow-path-rounded-square', 'name' => ['ar' => 'القيود التلقائية', 'en' => 'Automation Review'], 'description' => ['ar' => 'القيود المولدة آلياً.', 'en' => 'Monitor auto-generated journals.']],
            ['suffix' => 'AUD', 'sort_order' => 7, 'icon' => 'magnifying-glass-circle', 'name' => ['ar' => 'التدقيق الداخلي', 'en' => 'Internal Audit'], 'description' => ['ar' => 'أدوات مراجعة الحركات المالية.', 'en' => 'Tools for reviewing transactions.']],
            ['suffix' => 'CST', 'sort_order' => 8, 'icon' => 'chart-pie', 'name' => ['ar' => 'مراكز التكلفة', 'en' => 'Cost Centers'], 'description' => ['ar' => 'تحليل المصاريف والإيرادات.', 'en' => 'Analyze expenses and revenues.']],
            ['suffix' => 'SET', 'sort_order' => 9, 'icon' => 'cog-6-tooth', 'name' => ['ar' => 'إعدادات الأستاذ العام', 'en' => 'GL Settings'], 'description' => ['ar' => 'ضبط الخيارات المتقدمة للـ GL.', 'en' => 'Configure advanced GL options.']],
            ['suffix' => 'PRD', 'sort_order' => 10, 'icon' => 'calendar-days', 'name' => ['ar' => 'الفترات المالية', 'en' => 'Fiscal Periods'], 'description' => ['ar' => 'إدارة وإغلاق الفترات المالية.', 'en' => 'Manage and close fiscal periods.']],
        ]);

        $seedLayer('FIN-AP', [
            ['suffix' => 'CAT', 'sort_order' => 1, 'icon' => 'tag', 'name' => ['ar' => 'تصنيفات الموردين', 'en' => 'Vendor Categories'], 'description' => ['ar' => 'تقسيم الموردين إلى فئات.', 'en' => 'Divide vendors into categories.']],
            ['suffix' => 'VND', 'sort_order' => 2, 'icon' => 'users', 'name' => ['ar' => 'بيانات الموردين المالية', 'en' => 'Vendor Finance'], 'description' => ['ar' => 'إدارة الشروط المالية لكل مورد.', 'en' => 'Manage financial terms for vendors.']],
            ['suffix' => 'INV', 'sort_order' => 3, 'icon' => 'document-duplicate', 'name' => ['ar' => 'فواتير الموردين', 'en' => 'Vendor Invoices'], 'description' => ['ar' => 'إدخال فواتير المشتريات.', 'en' => 'Enter purchase invoices.']],
            ['suffix' => 'DEB', 'sort_order' => 4, 'icon' => 'document-minus', 'name' => ['ar' => 'الإشعارات المدينة', 'en' => 'Debit Notes'], 'description' => ['ar' => 'مرتجعات المشتريات والتسويات.', 'en' => 'Purchase returns and adjustments.']],
            ['suffix' => 'PAY', 'sort_order' => 5, 'icon' => 'banknotes', 'name' => ['ar' => 'سداد المدفوعات', 'en' => 'Vendor Payments'], 'description' => ['ar' => 'إصدار أوامر الدفع.', 'en' => 'Issue payment vouchers.']],
            ['suffix' => 'STL', 'sort_order' => 6, 'icon' => 'scale', 'name' => ['ar' => 'تسوية المستحقات', 'en' => 'Settlements'], 'description' => ['ar' => 'مطابقة الفواتير مع الدفعات.', 'en' => 'Match invoices with payments.']],
            ['suffix' => 'AGE', 'sort_order' => 7, 'icon' => 'clock', 'name' => ['ar' => 'أعمار الديون', 'en' => 'AP Aging'], 'description' => ['ar' => 'تقرير الديون المستحقة.', 'en' => 'Outstanding vendor debts.']],
            ['suffix' => 'RCN', 'sort_order' => 8, 'icon' => 'clipboard-document-check', 'name' => ['ar' => 'مطابقة الحسابات', 'en' => 'Reconciliation'], 'description' => ['ar' => 'مطابقة كشوف الموردين.', 'en' => 'Reconcile vendor statements.']],
            ['suffix' => 'SET', 'sort_order' => 9, 'icon' => 'cog', 'name' => ['ar' => 'إعدادات حسابات الموردين', 'en' => 'AP Settings'], 'description' => ['ar' => 'إعدادات الربط المالي للموردين.', 'en' => 'Configure AP financial linking.']],
        ]);

        $seedLayer('FIN-AR', [
            ['suffix' => 'CAT', 'sort_order' => 1, 'icon' => 'tag', 'name' => ['ar' => 'تصنيفات العملاء', 'en' => 'Customer Categories'], 'description' => ['ar' => 'تصنيف العملاء.', 'en' => 'Classify customers.']],
            ['suffix' => 'CST', 'sort_order' => 2, 'icon' => 'user-group', 'name' => ['ar' => 'بيانات العملاء المالية', 'en' => 'Customer Finance'], 'description' => ['ar' => 'إدارة الائتمان والأرصدة للعملاء.', 'en' => 'Manage credit and balances.']],
            ['suffix' => 'INV', 'sort_order' => 3, 'icon' => 'receipt-percent', 'name' => ['ar' => 'فواتير العملاء', 'en' => 'Customer Invoices'], 'description' => ['ar' => 'إصدار فواتير المبيعات.', 'en' => 'Issue sales invoices.']],
            ['suffix' => 'CRD', 'sort_order' => 4, 'icon' => 'document-plus', 'name' => ['ar' => 'الإشعارات الدائنة', 'en' => 'Credit Notes'], 'description' => ['ar' => 'مرتجعات المبيعات والخصومات.', 'en' => 'Sales returns and discounts.']],
            ['suffix' => 'COL', 'sort_order' => 5, 'icon' => 'currency-dollar', 'name' => ['ar' => 'تحصيل المقبوضات', 'en' => 'Customer Receipts'], 'description' => ['ar' => 'إثبات تحصيل المبالغ.', 'en' => 'Record collection of amounts.']],
            ['suffix' => 'STL', 'sort_order' => 6, 'icon' => 'scale', 'name' => ['ar' => 'تسوية التحصيلات', 'en' => 'Settlements'], 'description' => ['ar' => 'ربط التحصيلات بالفواتير.', 'en' => 'Link receipts with invoices.']],
            ['suffix' => 'AGE', 'sort_order' => 7, 'icon' => 'clock', 'name' => ['ar' => 'أعمار الديون', 'en' => 'AR Aging'], 'description' => ['ar' => 'تحليل مديونيات العملاء.', 'en' => 'Analyze overdue receivables.']],
            ['suffix' => 'RCN', 'sort_order' => 8, 'icon' => 'clipboard-document-check', 'name' => ['ar' => 'مطابقة الحسابات', 'en' => 'Reconciliation'], 'description' => ['ar' => 'مطابقة حسابات العملاء.', 'en' => 'Reconcile customer accounts.']],
            ['suffix' => 'SET', 'sort_order' => 9, 'icon' => 'cog', 'name' => ['ar' => 'إعدادات حسابات العملاء', 'en' => 'AR Settings'], 'description' => ['ar' => 'شروط الائتمان والربط للعملاء.', 'en' => 'Configure AR linking.']],
        ]);

        $seedLayer('FIN-BNK', [
            ['suffix' => 'ACC', 'sort_order' => 1, 'icon' => 'building-library', 'name' => ['ar' => 'حسابات البنوك', 'en' => 'Bank Accounts'], 'description' => ['ar' => 'تعريف الحسابات البنكية.', 'en' => 'Define bank accounts.']],
            ['suffix' => 'BKS', 'sort_order' => 2, 'icon' => 'book-open', 'name' => ['ar' => 'دفاتر الشيكات', 'en' => 'Cheque Books'], 'description' => ['ar' => 'تتبع دفاتر الشيكات.', 'en' => 'Track cheque books.']],
            ['suffix' => 'CHQ', 'sort_order' => 3, 'icon' => 'ticket', 'name' => ['ar' => 'أوراق القبض والدفع', 'en' => 'Cheques Cycle'], 'description' => ['ar' => 'دورة حياة الشيك.', 'en' => 'Cheque life cycle.']],
            ['suffix' => 'DIR', 'sort_order' => 4, 'icon' => 'arrows-up-down', 'name' => ['ar' => 'حركات مباشرة', 'en' => 'Direct Transactions'], 'description' => ['ar' => 'إيداعات وسحوبات بنكية.', 'en' => 'Bank deposits and withdrawals.']],
            ['suffix' => 'TRF', 'sort_order' => 5, 'icon' => 'arrows-right-left', 'name' => ['ar' => 'التحويلات البنكية', 'en' => 'Bank Transfers'], 'description' => ['ar' => 'التحويلات بين الحسابات.', 'en' => 'Transfers between accounts.']],
            ['suffix' => 'EXT', 'sort_order' => 6, 'icon' => 'link', 'name' => ['ar' => 'مراجعة الأنظمة', 'en' => 'Integration Review'], 'description' => ['ar' => 'حركات البنوك من موديولات أخرى.', 'en' => 'Monitor integrated bank txns.']],
            ['suffix' => 'RCN', 'sort_order' => 7, 'icon' => 'check-badge', 'name' => ['ar' => 'المطابقة البنكية', 'en' => 'Reconciliation'], 'description' => ['ar' => 'مطابقة كشف الحساب.', 'en' => 'Reconcile bank statement.']],
            ['suffix' => 'SET', 'sort_order' => 8, 'icon' => 'cog', 'name' => ['ar' => 'إعدادات البنوك', 'en' => 'Bank Settings'], 'description' => ['ar' => 'حسابات الوساطة والعمولات.', 'en' => 'Clearing accounts settings.']],
        ]);

        $seedLayer('FIN-CSH', [
            ['suffix' => 'BOX', 'sort_order' => 1, 'icon' => 'inbox', 'name' => ['ar' => 'تعريف الخزائن', 'en' => 'Cash Boxes'], 'description' => ['ar' => 'تعريف الخزائن النقدية.', 'en' => 'Define cash boxes.']],
            ['suffix' => 'MOV', 'sort_order' => 2, 'icon' => 'banknotes', 'name' => ['ar' => 'حركات مباشرة', 'en' => 'Direct Movements'], 'description' => ['ar' => 'عمليات القبض والصرف.', 'en' => 'Cash receipt and payment.']],
            ['suffix' => 'TRF', 'sort_order' => 3, 'icon' => 'arrows-right-left', 'name' => ['ar' => 'التحويلات', 'en' => 'Transfers'], 'description' => ['ar' => 'توريد أو سحب نقدي.', 'en' => 'Cash-bank transfers.']],
            ['suffix' => 'JRD', 'sort_order' => 4, 'icon' => 'calculator', 'name' => ['ar' => 'محاضر الجرد', 'en' => 'Physical Audit'], 'description' => ['ar' => 'الجرد الفعلي للنقدية.', 'en' => 'Actual cash count.']],
            ['suffix' => 'EXT', 'sort_order' => 5, 'icon' => 'link', 'name' => ['ar' => 'مراجعة الأنظمة', 'en' => 'Integration Review'], 'description' => ['ar' => 'مراجعة حركات نقاط البيع.', 'en' => 'Review POS cash txns.']],
            ['suffix' => 'SET', 'sort_order' => 6, 'icon' => 'cog', 'name' => ['ar' => 'إعدادات الخزينة', 'en' => 'Cash Settings'], 'description' => ['ar' => 'صلاحيات أمناء الصندوق.', 'en' => 'Cashiers permissions.']],
        ]);

        $seedLayer('FIN-FND', [
            ['suffix' => 'REQ', 'sort_order' => 1, 'icon' => 'document-arrow-up', 'name' => ['ar' => 'طلبات العهد', 'en' => 'Petty Cash Requests'], 'description' => ['ar' => 'طلبات صرف العهد.', 'en' => 'Petty cash requests.']],
            ['suffix' => 'STL-DIR', 'sort_order' => 2, 'icon' => 'check-circle', 'name' => ['ar' => 'تسويات مباشرة', 'en' => 'Direct Settlements'], 'description' => ['ar' => 'تسوية العهد يدوياً.', 'en' => 'Manual fund settlements.']],
            ['suffix' => 'STL-EXT', 'sort_order' => 3, 'icon' => 'link', 'name' => ['ar' => 'تسويات الأنظمة', 'en' => 'External Settlements'], 'description' => ['ar' => 'تسويات من المشتريات.', 'en' => 'Fund settlements from purchases.']],
            ['suffix' => 'SET', 'sort_order' => 4, 'icon' => 'cog', 'name' => ['ar' => 'إعدادات العهد', 'en' => 'Fund Settings'], 'description' => ['ar' => 'أنواع المصاريف.', 'en' => 'Expense types setup.']],
        ]);

        $seedLayer('FIN-AST', [
            ['suffix' => 'CAT', 'sort_order' => 1, 'icon' => 'squares-2x2', 'name' => ['ar' => 'مجموعات الأصول', 'en' => 'Asset Categories'], 'description' => ['ar' => 'فئات الأصول ونسب إهلاكها.', 'en' => 'Asset categories and depreciation.']],
            ['suffix' => 'REG', 'sort_order' => 2, 'icon' => 'building-office', 'name' => ['ar' => 'سجل الأصول', 'en' => 'Asset Register'], 'description' => ['ar' => 'قاعدة بيانات الأصول.', 'en' => 'Assets database.']],
            ['suffix' => 'DEP', 'sort_order' => 3, 'icon' => 'arrow-trending-down', 'name' => ['ar' => 'الإهلاك الدوري', 'en' => 'Depreciation'], 'description' => ['ar' => 'قيود الإهلاك آلياً.', 'en' => 'Automated depreciation entries.']],
            ['suffix' => 'MOV', 'sort_order' => 4, 'icon' => 'arrows-right-left', 'name' => ['ar' => 'حركات وتحويلات', 'en' => 'Movements'], 'description' => ['ar' => 'نقل عهدة الأصول.', 'en' => 'Transfer asset custody.']],
            ['suffix' => 'MAI', 'sort_order' => 5, 'icon' => 'wrench', 'name' => ['ar' => 'صيانة وتحسين', 'en' => 'Maintenance'], 'description' => ['ar' => 'تكاليف الصيانة.', 'en' => 'Maintenance costs.']],
            ['suffix' => 'DIS', 'sort_order' => 6, 'icon' => 'trash', 'name' => ['ar' => 'استبعاد وتخريد', 'en' => 'Disposal'], 'description' => ['ar' => 'معالجة بيع أو تخريد الأصول.', 'en' => 'Asset disposal and P&L.']],
            ['suffix' => 'JRD', 'sort_order' => 7, 'icon' => 'clipboard-document-check', 'name' => ['ar' => 'جرد الأصول', 'en' => 'Physical Count'], 'description' => ['ar' => 'مطابقة الأصول الفعلي.', 'en' => 'Physical asset matching.']],
            ['suffix' => 'SET', 'sort_order' => 8, 'icon' => 'cog', 'name' => ['ar' => 'إعدادات الأصول', 'en' => 'Asset Settings'], 'description' => ['ar' => 'حسابات الإهلاك بالـ GL.', 'en' => 'GL depreciation accounts.']],
        ]);

        $seedLayer('FIN-TAX', [
            ['suffix' => 'DEF', 'sort_order' => 1, 'icon' => 'receipt-percent', 'name' => ['ar' => 'أنواع الضرائب', 'en' => 'Tax Definitions'], 'description' => ['ar' => 'نسب الضرائب المختلفة.', 'en' => 'Tax rates setup.']],
            ['suffix' => 'GRP', 'sort_order' => 2, 'icon' => 'rectangle-group', 'name' => ['ar' => 'مجموعات الضرائب', 'en' => 'Tax Groups'], 'description' => ['ar' => 'دمج الضرائب في مجموعات.', 'en' => 'Combine taxes into groups.']],
            ['suffix' => 'TRN', 'sort_order' => 3, 'icon' => 'arrows-up-down', 'name' => ['ar' => 'حركات الضرائب', 'en' => 'Tax Transactions'], 'description' => ['ar' => 'تجميع حركات الضرائب.', 'en' => 'Aggregate tax txns.']],
            ['suffix' => 'PAY', 'sort_order' => 4, 'icon' => 'banknotes', 'name' => ['ar' => 'سدادات الضرائب', 'en' => 'Tax Payments'], 'description' => ['ar' => 'تسجيل الدفعات الضريبية.', 'en' => 'Record tax payments.']],
            ['suffix' => 'RPT', 'sort_order' => 5, 'icon' => 'document-chart-bar', 'name' => ['ar' => 'الإقرارات الضريبية', 'en' => 'Tax Returns'], 'description' => ['ar' => 'تقارير الإقرار الضريبي.', 'en' => 'Generate tax returns.']],
            ['suffix' => 'SET', 'sort_order' => 6, 'icon' => 'cog', 'name' => ['ar' => 'إعدادات الضرائب', 'en' => 'Tax Settings'], 'description' => ['ar' => 'الربط المحاسبي للضرائب.', 'en' => 'Configure tax accounting.']],
        ]);

        $seedLayer('FIN-LON', [
            ['suffix' => 'TYP', 'sort_order' => 1, 'icon' => 'tag', 'name' => ['ar' => 'أنواع القروض', 'en' => 'Loan Types'], 'description' => ['ar' => 'تصنيف أنواع التمويلات.', 'en' => 'Classify financing types.']],
            ['suffix' => 'SRC', 'sort_order' => 2, 'icon' => 'building-library', 'name' => ['ar' => 'جهات التمويل', 'en' => 'Financing Sources'], 'description' => ['ar' => 'البنوك والمؤسسات المانحة.', 'en' => 'Banks granting loans.']],
            ['suffix' => 'REG', 'sort_order' => 3, 'icon' => 'document-text', 'name' => ['ar' => 'سجل القروض', 'en' => 'Loan Register'], 'description' => ['ar' => 'إدارة العقود التمويلية.', 'en' => 'Manage financing contracts.']],
            ['suffix' => 'INT', 'sort_order' => 4, 'icon' => 'chart-pie', 'name' => ['ar' => 'الفوائد والعمولات', 'en' => 'Interests'], 'description' => ['ar' => 'حساب الفوائد البنكية.', 'en' => 'Calculate bank interests.']],
            ['suffix' => 'SCH', 'sort_order' => 5, 'icon' => 'calendar-days', 'name' => ['ar' => 'جداول الأقساط', 'en' => 'Schedules'], 'description' => ['ar' => 'جدول سداد الأقساط.', 'en' => 'Payment schedules.']],
            ['suffix' => 'GNT', 'sort_order' => 6, 'icon' => 'shield-check', 'name' => ['ar' => 'خطابات الضمان', 'en' => 'Letters of Guarantee'], 'description' => ['ar' => 'إدارة خطابات الضمان.', 'en' => 'Manage guarantee letters.']],
            ['suffix' => 'SET', 'sort_order' => 7, 'icon' => 'cog', 'name' => ['ar' => 'إعدادات التمويل', 'en' => 'Finance Settings'], 'description' => ['ar' => 'حسابات المصاريف التمويلية.', 'en' => 'Financing accounts setup.']],
        ]);

        $seedLayer('FIN-FCT', [
            ['suffix' => 'SET', 'sort_order' => 1, 'icon' => 'cog', 'name' => ['ar' => 'إعدادات التوقعات', 'en' => 'Forecasting Settings'], 'description' => ['ar' => 'معايير التحليل ونسب التضخم.', 'en' => 'Configure analysis criteria.']],
            ['suffix' => 'CSH', 'sort_order' => 2, 'icon' => 'arrow-trending-up', 'name' => ['ar' => 'توقعات الكاش فلو', 'en' => 'Cash Flow Forecast'], 'description' => ['ar' => 'التنبؤ بالتدفقات النقدية.', 'en' => 'Predict cash inflows/outflows.']],
            ['suffix' => 'REV', 'sort_order' => 3, 'icon' => 'chart-bar', 'name' => ['ar' => 'توقعات الإيرادات', 'en' => 'Revenue Projection'], 'description' => ['ar' => 'تقدير مبيعات الشركة.', 'en' => 'Estimate future sales.']],
            ['suffix' => 'EXP', 'sort_order' => 4, 'icon' => 'arrow-trending-down', 'name' => ['ar' => 'توقعات المصروفات', 'en' => 'Expense Projection'], 'description' => ['ar' => 'تقدير تكاليف التشغيل.', 'en' => 'Estimate operating costs.']],
            ['suffix' => 'ANL', 'sort_order' => 5, 'icon' => 'presentation-chart-line', 'name' => ['ar' => 'التحليل المالي', 'en' => 'Financial Analysis'], 'description' => ['ar' => 'مؤشرات الربحية والسيولة.', 'en' => 'Profitability indicators.']],
        ]);

        $seedLayer('FIN-RPT', [
            ['suffix' => 'SET', 'sort_order' => 1, 'icon' => 'cog', 'name' => ['ar' => 'إعدادات التقارير', 'en' => 'Reporting Settings'], 'description' => ['ar' => 'تخصيص شكل المخرجات.', 'en' => 'Customize output formats.']],
            ['suffix' => 'DEF', 'sort_order' => 2, 'icon' => 'pencil-square', 'name' => ['ar' => 'تعريفات التقارير', 'en' => 'Report Definitions'], 'description' => ['ar' => 'تصميم هيكل الميزانية.', 'en' => 'Design BS and P&L.']],
            ['suffix' => 'CAT', 'sort_order' => 3, 'icon' => 'folder', 'name' => ['ar' => 'تصنيفات التقارير', 'en' => 'Report Categories'], 'description' => ['ar' => 'تنظيم التقارير في مجموعات.', 'en' => 'Organize reports.']],
            ['suffix' => 'AGG', 'sort_order' => 4, 'icon' => 'circle-stack', 'name' => ['ar' => 'التقارير التجميعية', 'en' => 'Aggregated Movements'], 'description' => ['ar' => 'تجميع البيانات الضخمة.', 'en' => 'Aggregate huge data.']],
            ['suffix' => 'SAV', 'sort_order' => 5, 'icon' => 'archive-box', 'name' => ['ar' => 'التقارير المحفوظة', 'en' => 'Saved Reports'], 'description' => ['ar' => 'أرشيف التقارير المالية.', 'en' => 'Archive of financial reports.']],
        ]);

        $seedLayer('FIN-BGT', [
            ['suffix' => 'DEF', 'sort_order' => 1, 'icon' => 'list-bullet', 'name' => ['ar' => 'بنود الموازنة', 'en' => 'Budget Definitions'], 'description' => ['ar' => 'ربط بنود المصروفات.', 'en' => 'Link expense items.']],
            ['suffix' => 'PLN', 'sort_order' => 2, 'icon' => 'chart-pie', 'name' => ['ar' => 'تخطيط الموازنة', 'en' => 'Budget Planning'], 'description' => ['ar' => 'القيم التقديرية للإيرادات.', 'en' => 'Enter estimated budgets.']],
            ['suffix' => 'REV', 'sort_order' => 3, 'icon' => 'pencil-square', 'name' => ['ar' => 'تعديل الموازنة', 'en' => 'Budget Revision'], 'description' => ['ar' => 'تعديل أرقام الموازنة.', 'en' => 'Adjust budget figures.']],
            ['suffix' => 'CTL', 'sort_order' => 4, 'icon' => 'shield-exclamation', 'name' => ['ar' => 'الرقابة على الموازنة', 'en' => 'Budget Control'], 'description' => ['ar' => 'متابعة الفروقات.', 'en' => 'Monitor budget variances.']],
            ['suffix' => 'RPT', 'sort_order' => 5, 'icon' => 'document-chart-bar', 'name' => ['ar' => 'تقارير المقارنات', 'en' => 'Budget Reports'], 'description' => ['ar' => 'تقارير نسب الإنجاز.', 'en' => 'Budget comparison reports.']],
            ['suffix' => 'SET', 'sort_order' => 6, 'icon' => 'cog', 'name' => ['ar' => 'إعدادات الموازنة', 'en' => 'Budget Settings'], 'description' => ['ar' => 'سياسات التحكم بالصرف.', 'en' => 'Configure control policies.']],
        ]);

        // ==========================================
        // 2. المخازن (INV)
        // ==========================================
        $seedLayer('INV-MST', [
            ['suffix' => 'CAT', 'sort_order' => 1, 'icon' => 'rectangle-group', 'name' => ['ar' => 'مجموعات الأصناف', 'en' => 'Item Categories'], 'description' => ['ar' => 'تصنيف الأصناف.', 'en' => 'Categorize items.']],
            ['suffix' => 'UNT', 'sort_order' => 2, 'icon' => 'scale', 'name' => ['ar' => 'وحدات القياس', 'en' => 'Units of Measure'], 'description' => ['ar' => 'وحدات ومعادلات التحويل.', 'en' => 'Define item units.']],
            ['suffix' => 'ITM', 'sort_order' => 3, 'icon' => 'cube', 'name' => ['ar' => 'سجل الأصناف', 'en' => 'Item Master'], 'description' => ['ar' => 'كارت الصنف الشامل.', 'en' => 'Comprehensive item master.']],
            ['suffix' => 'LOC', 'sort_order' => 4, 'icon' => 'building-storefront', 'name' => ['ar' => 'المستودعات والمواقع', 'en' => 'Locations'], 'description' => ['ar' => 'هيكل المخازن.', 'en' => 'Define warehouse structure.']],
            ['suffix' => 'SET', 'sort_order' => 5, 'icon' => 'cog-8-tooth', 'name' => ['ar' => 'إعدادات البيانات', 'en' => 'Master Settings'], 'description' => ['ar' => 'إعدادات التكويد والباركود.', 'en' => 'Item coding settings.']],
        ]);

        $seedLayer('INV-OPS', [
            ['suffix' => 'GRN', 'sort_order' => 1, 'icon' => 'document-arrow-down', 'type' => 'mix', 'name' => ['ar' => 'إشعارات الاستلام', 'en' => 'Goods Receipts'], 'description' => ['ar' => 'استلام البضائع.', 'en' => 'Receive goods physically.']],
            ['suffix' => 'ISS', 'sort_order' => 2, 'icon' => 'document-arrow-up', 'type' => 'mix', 'name' => ['ar' => 'أوامر الصرف', 'en' => 'Material Issues'], 'description' => ['ar' => 'صرف المواد.', 'en' => 'Issue materials.']],
            ['suffix' => 'TRF', 'sort_order' => 3, 'icon' => 'arrows-right-left', 'name' => ['ar' => 'التحويلات المخزنية', 'en' => 'Stock Transfers'], 'description' => ['ar' => 'نقل بضاعة بين المخازن.', 'en' => 'Transfer between warehouses.']],
            ['suffix' => 'RET', 'sort_order' => 4, 'icon' => 'arrow-uturn-left', 'name' => ['ar' => 'المرتجعات المخزنية', 'en' => 'Stock Returns'], 'description' => ['ar' => 'معالجة البضاعة المرتجعة.', 'en' => 'Process returned goods.']],
            ['suffix' => 'SET', 'sort_order' => 5, 'icon' => 'cog-8-tooth', 'name' => ['ar' => 'إعدادات الحركات', 'en' => 'Operations Settings'], 'description' => ['ar' => 'مسارات اعتماد الحركات.', 'en' => 'Approval workflows.']],
        ]);

        $seedLayer('INV-STK', [
            ['suffix' => 'ORD', 'sort_order' => 1, 'icon' => 'clipboard-document-list', 'name' => ['ar' => 'أوامر الجرد', 'en' => 'Audit Orders'], 'description' => ['ar' => 'أوامر الجرد المخزني.', 'en' => 'Create audit orders.']],
            ['suffix' => 'TLY', 'sort_order' => 2, 'icon' => 'pencil-square', 'name' => ['ar' => 'نتائج الجرد', 'en' => 'Stock Counting'], 'description' => ['ar' => 'إدخال الكميات الفعلية.', 'en' => 'Enter actual quantities.']],
            ['suffix' => 'ADJ', 'sort_order' => 3, 'icon' => 'adjustments-horizontal', 'name' => ['ar' => 'التسويات المخزنية', 'en' => 'Stock Adjustments'], 'description' => ['ar' => 'معالجة فروقات الجرد.', 'en' => 'Process audit variances.']],
            ['suffix' => 'SET', 'sort_order' => 4, 'icon' => 'cog-8-tooth', 'name' => ['ar' => 'إعدادات الجرد', 'en' => 'Audit Settings'], 'description' => ['ar' => 'نسب الانحراف المسموحة.', 'en' => 'Define tolerance limits.']],
        ]);

        $seedLayer('INV-VAL', [
            ['suffix' => 'MTH', 'sort_order' => 1, 'icon' => 'calculator', 'name' => ['ar' => 'طرق التسعير', 'en' => 'Costing Methods'], 'description' => ['ar' => 'تحديد طرق حساب التكلفة.', 'en' => 'Setup costing methods.']],
            ['suffix' => 'VAL', 'sort_order' => 2, 'icon' => 'currency-dollar', 'name' => ['ar' => 'قيمة المخزون', 'en' => 'Valuation Reports'], 'description' => ['ar' => 'القيمة المالية للبضاعة.', 'en' => 'Financial value of goods.']],
            ['suffix' => 'CST', 'sort_order' => 3, 'icon' => 'banknotes', 'name' => ['ar' => 'تسوية التكاليف', 'en' => 'Cost Adjustments'], 'description' => ['ar' => 'تعديل التكلفة يدوياً.', 'en' => 'Manually adjust item cost.']],
            ['suffix' => 'SET', 'sort_order' => 4, 'icon' => 'cog-8-tooth', 'name' => ['ar' => 'إعدادات التقييم', 'en' => 'Valuation Settings'], 'description' => ['ar' => 'الربط بالفترات المالية.', 'en' => 'Link with fiscal periods.']],
        ]);

        // ==========================================
        // 3. الموارد البشرية (HR)
        // ==========================================
        $seedLayer('HR-ORG', [
            ['suffix' => 'CMP', 'sort_order' => 1, 'icon' => 'building-office-2', 'name' => ['ar' => 'الشركات', 'en' => 'Companies'], 'description' => ['ar' => 'تعريف الكيانات.', 'en' => 'Define legal entities.']],
            ['suffix' => 'BRN', 'sort_order' => 2, 'icon' => 'map-pin', 'name' => ['ar' => 'الفروع', 'en' => 'Branches'], 'description' => ['ar' => 'تعريف الفروع.', 'en' => 'Define branches.']],
            ['suffix' => 'DEP', 'sort_order' => 3, 'icon' => 'squares-2x2', 'name' => ['ar' => 'الإدارات والأقسام', 'en' => 'Departments'], 'description' => ['ar' => 'الهيكل الداخلي.', 'en' => 'Internal structure.']],
            ['suffix' => 'JOB', 'sort_order' => 4, 'icon' => 'identification', 'name' => ['ar' => 'المسميات الوظيفية', 'en' => 'Job Titles'], 'description' => ['ar' => 'الوظائف المتاحة.', 'en' => 'Define jobs.']],
            ['suffix' => 'GRD', 'sort_order' => 5, 'icon' => 'chart-bar', 'name' => ['ar' => 'الدرجات الوظيفية', 'en' => 'Job Grades'], 'description' => ['ar' => 'مستويات الكادر.', 'en' => 'Setup job cadre.']],
            ['suffix' => 'STR', 'sort_order' => 6, 'icon' => 'share', 'name' => ['ar' => 'الهيكل التنظيمي', 'en' => 'Org Chart'], 'description' => ['ar' => 'عرض شجري.', 'en' => 'View overall structure.']],
            ['suffix' => 'SET', 'sort_order' => 7, 'icon' => 'cog-8-tooth', 'name' => ['ar' => 'إعدادات الهيكل', 'en' => 'Org Settings'], 'description' => ['ar' => 'الترقيم التلقائي.', 'en' => 'Configure numbering.']],
        ]);

        $seedLayer('HR-EMP', [
            ['suffix' => 'REG', 'sort_order' => 1, 'icon' => 'users', 'name' => ['ar' => 'سجل الموظفين', 'en' => 'Employee Register'], 'description' => ['ar' => 'الملف الوظيفي.', 'en' => 'Employee profile.']],
            ['suffix' => 'CON', 'sort_order' => 2, 'icon' => 'document-text', 'name' => ['ar' => 'العقود', 'en' => 'Contracts'], 'description' => ['ar' => 'إدارة العقود.', 'en' => 'Manage contracts.']],
            ['suffix' => 'DOC', 'sort_order' => 3, 'icon' => 'folder-open', 'name' => ['ar' => 'المستندات', 'en' => 'Documents'], 'description' => ['ar' => 'أرشفة الجوازات وغيرها.', 'en' => 'Archive passports.']],
            ['suffix' => 'ALC', 'sort_order' => 4, 'icon' => 'user-plus', 'name' => ['ar' => 'توزيع الموظفين', 'en' => 'Allocation'], 'description' => ['ar' => 'تسكين الموظفين.', 'en' => 'Assign employees.']],
            ['suffix' => 'CUS', 'sort_order' => 5, 'icon' => 'briefcase', 'name' => ['ar' => 'العهد العينية', 'en' => 'Custody'], 'description' => ['ar' => 'تسجيل الأصول.', 'en' => 'Record assets custody.']],
            ['suffix' => 'SET', 'sort_order' => 6, 'icon' => 'cog-8-tooth', 'name' => ['ar' => 'إعدادات شؤون الموظفين', 'en' => 'Settings'], 'description' => ['ar' => 'إعدادات النماذج.', 'en' => 'Personnel settings.']],
        ]);

        $seedLayer('HR-ATT', [
            ['suffix' => 'SHF', 'sort_order' => 1, 'icon' => 'clock', 'name' => ['ar' => 'جداول الورديات', 'en' => 'Shifts'], 'description' => ['ar' => 'مواعيد العمل.', 'en' => 'Define work timings.']],
            ['suffix' => 'POL', 'sort_order' => 2, 'icon' => 'shield-check', 'name' => ['ar' => 'السياسات', 'en' => 'Policies'], 'description' => ['ar' => 'فترات السماح.', 'en' => 'Grace periods rules.']],
            ['suffix' => 'LEV', 'sort_order' => 3, 'icon' => 'calendar-days', 'name' => ['ar' => 'الإجازات', 'en' => 'Leaves'], 'description' => ['ar' => 'طلبات الإجازة.', 'en' => 'Leaves management.']],
            ['suffix' => 'LOG', 'sort_order' => 4, 'icon' => 'finger-print', 'name' => ['ar' => 'سجلات البصمة', 'en' => 'Biometric Logs'], 'description' => ['ar' => 'دخول وخروج.', 'en' => 'Check-in/out logs.']],
            ['suffix' => 'PRC', 'sort_order' => 5, 'icon' => 'arrow-path-rounded-square', 'name' => ['ar' => 'معالجة الدوام', 'en' => 'Processing'], 'description' => ['ar' => 'اعتماد الدوام.', 'en' => 'Review workdays.']],
            ['suffix' => 'SET', 'sort_order' => 6, 'icon' => 'cog-8-tooth', 'name' => ['ar' => 'إعدادات الحضور', 'en' => 'Settings'], 'description' => ['ar' => 'أجهزة البصمة.', 'en' => 'Biometric settings.']],
        ]);

        $seedLayer('HR-PAY', [
            ['suffix' => 'INC', 'sort_order' => 1, 'icon' => 'plus-circle', 'name' => ['ar' => 'الاستحقاقات', 'en' => 'Income'], 'description' => ['ar' => 'الراتب والبدلات.', 'en' => 'Salary and allowances.']],
            ['suffix' => 'DED', 'sort_order' => 2, 'icon' => 'minus-circle', 'name' => ['ar' => 'الاستقطاعات', 'en' => 'Deductions'], 'description' => ['ar' => 'الخصومات والضرائب.', 'en' => 'Deductions and taxes.']],
            ['suffix' => 'STR', 'sort_order' => 3, 'icon' => 'document-duplicate', 'name' => ['ar' => 'هياكل الرواتب', 'en' => 'Structures'], 'description' => ['ar' => 'قوالب الرواتب.', 'en' => 'Salary structures.']],
            ['suffix' => 'ADV', 'sort_order' => 4, 'icon' => 'credit-card', 'name' => ['ar' => 'السلف', 'en' => 'Advances'], 'description' => ['ar' => 'سلف الموظفين.', 'en' => 'Employee loans.']],
            ['suffix' => 'RUN', 'sort_order' => 5, 'icon' => 'calculator', 'name' => ['ar' => 'مسير الرواتب', 'en' => 'Payroll Run'], 'description' => ['ar' => 'احتساب رواتب الشهر.', 'en' => 'Calculate monthly salaries.']],
            ['suffix' => 'EOS', 'sort_order' => 6, 'icon' => 'arrow-right-on-rectangle', 'name' => ['ar' => 'نهاية الخدمة', 'en' => 'EOS'], 'description' => ['ar' => 'حساب المكافأة.', 'en' => 'End of service calculation.']],
            ['suffix' => 'SET', 'sort_order' => 7, 'icon' => 'cog-8-tooth', 'name' => ['ar' => 'إعدادات الرواتب', 'en' => 'Settings'], 'description' => ['ar' => 'الربط المحاسبي.', 'en' => 'Accounting integration.']],
        ]);

        $seedLayer('HR-REC', [
            ['suffix' => 'REQ', 'sort_order' => 1, 'icon' => 'megaphone', 'name' => ['ar' => 'طلبات الاحتياج', 'en' => 'Requisitions'], 'description' => ['ar' => 'طلبات التعيين.', 'en' => 'Hiring requests.']],
            ['suffix' => 'CAN', 'sort_order' => 2, 'icon' => 'user-group', 'name' => ['ar' => 'المتقدمين', 'en' => 'Candidates'], 'description' => ['ar' => 'بنك السير الذاتية.', 'en' => 'CV bank.']],
            ['suffix' => 'INT', 'sort_order' => 3, 'icon' => 'chat-bubble-left-right', 'name' => ['ar' => 'المقابلات', 'en' => 'Interviews'], 'description' => ['ar' => 'جدولة وتقييم.', 'en' => 'Schedule interviews.']],
            ['suffix' => 'OFR', 'sort_order' => 4, 'icon' => 'document-check', 'name' => ['ar' => 'عروض العمل', 'en' => 'Job Offers'], 'description' => ['ar' => 'إنشاء العروض.', 'en' => 'Generate offers.']],
            ['suffix' => 'SET', 'sort_order' => 5, 'icon' => 'cog-8-tooth', 'name' => ['ar' => 'إعدادات التوظيف', 'en' => 'Settings'], 'description' => ['ar' => 'قوالب العروض.', 'en' => 'Offer templates.']],
        ]);

        $seedLayer('HR-PER', [
            ['suffix' => 'KPI', 'sort_order' => 1, 'icon' => 'bullseye', 'name' => ['ar' => 'مؤشرات الأداء', 'en' => 'KPIs'], 'description' => ['ar' => 'الأهداف وأوزانها.', 'en' => 'Define objectives.']],
            ['suffix' => 'APP', 'sort_order' => 2, 'icon' => 'clipboard-document-check', 'name' => ['ar' => 'التقييمات', 'en' => 'Appraisals'], 'description' => ['ar' => 'نماذج التقييم.', 'en' => 'Appraisal forms.']],
            ['suffix' => 'INC', 'sort_order' => 3, 'icon' => 'gift', 'name' => ['ar' => 'الحوافز', 'en' => 'Incentives'], 'description' => ['ar' => 'ربط التقييم بالمكافآت.', 'en' => 'Link to bonuses.']],
            ['suffix' => 'TRN', 'sort_order' => 4, 'icon' => 'academic-cap', 'name' => ['ar' => 'التدريب', 'en' => 'Training'], 'description' => ['ar' => 'خطط التدريب.', 'en' => 'Training plans.']],
            ['suffix' => 'SET', 'sort_order' => 5, 'icon' => 'cog-8-tooth', 'name' => ['ar' => 'إعدادات التقييم', 'en' => 'Settings'], 'description' => ['ar' => 'مقاييس التقييم.', 'en' => 'Appraisal scales.']],
        ]);

        $seedLayer('HR-ESS', [
            ['suffix' => 'LEV', 'sort_order' => 1, 'icon' => 'calendar-days', 'name' => ['ar' => 'طلبات الإجازات', 'en' => 'Leaves'], 'description' => ['ar' => 'طلبات الأذونات.', 'en' => 'Submit leave requests.']],
            ['suffix' => 'ADV', 'sort_order' => 2, 'icon' => 'banknotes', 'name' => ['ar' => 'طلبات السلف', 'en' => 'Advances'], 'description' => ['ar' => 'طلبات مالية.', 'en' => 'Submit advances requests.']],
            ['suffix' => 'LET', 'sort_order' => 3, 'icon' => 'envelope', 'name' => ['ar' => 'الخطابات', 'en' => 'HR Letters'], 'description' => ['ar' => 'شهادات الخبرة.', 'en' => 'Request HR letters.']],
            ['suffix' => 'PAY', 'sort_order' => 4, 'icon' => 'document-text', 'name' => ['ar' => 'قسيمة الراتب', 'en' => 'Payslip'], 'description' => ['ar' => 'راتب الموظف.', 'en' => 'View payslip.']],
            ['suffix' => 'ATT', 'sort_order' => 5, 'icon' => 'clock', 'name' => ['ar' => 'حضوري', 'en' => 'Attendance'], 'description' => ['ar' => 'سجل الحضور.', 'en' => 'View attendance logs.']],
            ['suffix' => 'SET', 'sort_order' => 6, 'icon' => 'cog-8-tooth', 'name' => ['ar' => 'إعدادات الخدمة الذاتية', 'en' => 'Settings'], 'description' => ['ar' => 'مسارات الاعتماد.', 'en' => 'Approval workflows.']],
        ]);

        // ==========================================
        // 4. الإعدادات العامة (GEN)
        // ==========================================
        $seedLayer('GEN-WRD', [
            ['suffix' => 'PPL', 'sort_order' => 1, 'icon' => 'user-group', 'name' => ['ar' => 'دليل الأشخاص', 'en' => 'People'], 'description' => ['ar' => 'بيانات الأفراد.', 'en' => 'Individuals base.']],
            ['suffix' => 'COM', 'sort_order' => 2, 'icon' => 'building-office-2', 'name' => ['ar' => 'الشركات', 'en' => 'Companies'], 'description' => ['ar' => 'الشركات الخارجية.', 'en' => 'External companies.']],
            ['suffix' => 'CNT', 'sort_order' => 3, 'icon' => 'flag', 'name' => ['ar' => 'الدول', 'en' => 'Countries'], 'description' => ['ar' => 'دول العالم.', 'en' => 'World countries.']],
            ['suffix' => 'STA', 'sort_order' => 4, 'icon' => 'map', 'name' => ['ar' => 'المحافظات', 'en' => 'States'], 'description' => ['ar' => 'التقسيمات.', 'en' => 'Admin divisions.']],
            ['suffix' => 'CTY', 'sort_order' => 5, 'icon' => 'map-pin', 'name' => ['ar' => 'المدن', 'en' => 'Cities'], 'description' => ['ar' => 'دليل المدن.', 'en' => 'Cities distribution.']],
            ['suffix' => 'CUR', 'sort_order' => 6, 'icon' => 'banknotes', 'name' => ['ar' => 'العملات', 'en' => 'Currencies'], 'description' => ['ar' => 'العملات العالمية.', 'en' => 'World currencies.']],
            ['suffix' => 'TMZ', 'sort_order' => 7, 'icon' => 'clock', 'name' => ['ar' => 'المناطق الزمنية', 'en' => 'Timezones'], 'description' => ['ar' => 'إدارة الأوقات.', 'en' => 'Global timezones.']],
        ]);

        $seedLayer('GEN-SET', [
            ['suffix' => 'MOD', 'sort_order' => 1, 'icon' => 'squares-plus', 'name' => ['ar' => 'الموديولات', 'en' => 'Modules'], 'description' => ['ar' => 'إدارة الموديولات.', 'en' => 'Manage modules.']],
            ['suffix' => 'BND', 'sort_order' => 2, 'icon' => 'paint-brush', 'name' => ['ar' => 'الهوية', 'en' => 'Branding'], 'description' => ['ar' => 'تخصيص الهوية.', 'en' => 'System branding.']],
            ['suffix' => 'API', 'sort_order' => 3, 'icon' => 'cpu-chip', 'name' => ['ar' => 'الربط', 'en' => 'API Gateway'], 'description' => ['ar' => 'الربط الخارجي.', 'en' => 'API integration.']],
            ['suffix' => 'SEQ', 'sort_order' => 4, 'icon' => 'numbered-list', 'name' => ['ar' => 'الترقيم', 'en' => 'Sequences'], 'description' => ['ar' => 'قوالب الترقيم.', 'en' => 'Auto-numbering.']],
            ['suffix' => 'DEF', 'sort_order' => 5, 'icon' => 'adjustments-horizontal', 'name' => ['ar' => 'الإعدادات الافتراضية', 'en' => 'Defaults'], 'description' => ['ar' => 'خيارات التشغيل.', 'en' => 'Core defaults.']],
        ]);

        $seedLayer('GEN-SEC', [
            ['suffix' => 'USR', 'sort_order' => 1, 'icon' => 'user-circle', 'name' => ['ar' => 'المستخدمين', 'en' => 'Users'], 'description' => ['ar' => 'حسابات الدخول.', 'en' => 'Login accounts.']],
            ['suffix' => 'ROL', 'sort_order' => 2, 'icon' => 'shield-check', 'name' => ['ar' => 'الصلاحيات', 'en' => 'Roles'], 'description' => ['ar' => 'صلاحيات الوصول.', 'en' => 'Access permissions.']],
            ['suffix' => 'FRM', 'sort_order' => 3, 'icon' => 'lock-closed', 'name' => ['ar' => 'صلاحيات الحقول', 'en' => 'Field Security'], 'description' => ['ar' => 'التحكم في الحقول.', 'en' => 'Field visibility.']],
            ['suffix' => 'BCH', 'sort_order' => 4, 'icon' => 'building-library', 'name' => ['ar' => 'صلاحيات الفروع', 'en' => 'Branch Access'], 'description' => ['ar' => 'نطاق الوصول.', 'en' => 'Limit branch access.']],
            ['suffix' => 'POL', 'sort_order' => 5, 'icon' => 'key', 'name' => ['ar' => 'سياسات الحماية', 'en' => 'Security Policies'], 'description' => ['ar' => 'قوة كلمة المرور.', 'en' => 'Password strength.']],
            ['suffix' => 'LOG', 'sort_order' => 6, 'icon' => 'list-bullet', 'name' => ['ar' => 'سجل الدخول', 'en' => 'Login History'], 'description' => ['ar' => 'محاولات الدخول.', 'en' => 'Track logins.']],
        ]);

        $seedLayer('GEN-AUD', [
            ['suffix' => 'TRK', 'sort_order' => 1, 'icon' => 'magnifying-glass-circle', 'name' => ['ar' => 'تتبع التغييرات', 'en' => 'Change Tracking'], 'description' => ['ar' => 'البحث في السجل.', 'en' => 'Search change log.']],
            ['suffix' => 'HST', 'sort_order' => 2, 'icon' => 'clock-history', 'name' => ['ar' => 'تاريخ السجلات', 'en' => 'Record History'], 'description' => ['ar' => 'البيانات القديمة.', 'en' => 'Compare old/new data.']],
            ['suffix' => 'SYS', 'sort_order' => 3, 'icon' => 'bug-ant', 'name' => ['ar' => 'أخطاء النظام', 'en' => 'System Logs'], 'description' => ['ar' => 'مراقبة السيرفر.', 'en' => 'Monitor errors.']],
            ['suffix' => 'SET', 'sort_order' => 4, 'icon' => 'adjustments-vertical', 'name' => ['ar' => 'الإعدادات', 'en' => 'Settings'], 'description' => ['ar' => 'الجداول الحساسة.', 'en' => 'Audit settings.']],
        ]);

        $seedLayer('GEN-NOT', [
            ['suffix' => 'MYN', 'sort_order' => 1, 'icon' => 'bell-alert', 'name' => ['ar' => 'إشعاراتي', 'en' => 'My Notifications'], 'description' => ['ar' => 'التنبيهات الشخصية.', 'en' => 'Personal alerts.']],
            ['suffix' => 'TMP', 'sort_order' => 2, 'icon' => 'document-duplicate', 'name' => ['ar' => 'القوالب', 'en' => 'Templates'], 'description' => ['ar' => 'قوالب الرسائل.', 'en' => 'Message templates.']],
            ['suffix' => 'EVT', 'sort_order' => 3, 'icon' => 'bolt', 'name' => ['ar' => 'الأحداث', 'en' => 'Events'], 'description' => ['ar' => 'أحداث النظام.', 'en' => 'System events triggers.']],
            ['suffix' => 'SET', 'sort_order' => 4, 'icon' => 'user-minus', 'name' => ['ar' => 'التفضيلات', 'en' => 'Preferences'], 'description' => ['ar' => 'تخصيص القنوات.', 'en' => 'Delivery channels.']],
        ]);

        $seedLayer('GEN-FIL', [
            ['suffix' => 'LIB', 'sort_order' => 1, 'icon' => 'folder-open', 'name' => ['ar' => 'مكتبة الوسائط', 'en' => 'Media Library'], 'description' => ['ar' => 'إدارة الملفات.', 'en' => 'Manage files.']],
            ['suffix' => 'SEC', 'sort_order' => 2, 'icon' => 'shield-exclamation', 'name' => ['ar' => 'الأمان', 'en' => 'Security'], 'description' => ['ar' => 'خصوصية الملفات.', 'en' => 'File privacy.']],
            ['suffix' => 'ARC', 'sort_order' => 3, 'icon' => 'archive-box-arrow-down', 'name' => ['ar' => 'الأرشيف', 'en' => 'E-Archiving'], 'description' => ['ar' => 'أرشفة الوثائق.', 'en' => 'Archive documents.']],
            ['suffix' => 'SET', 'sort_order' => 4, 'icon' => 'cloud-arrow-up', 'name' => ['ar' => 'إعدادات التخزين', 'en' => 'Settings'], 'description' => ['ar' => 'مسارات التخزين.', 'en' => 'Storage paths.']],
        ]);

        $seedLayer('GEN-APP', [
            ['suffix' => 'CHT', 'sort_order' => 1, 'icon' => 'chat-bubble-left-right', 'name' => ['ar' => 'المحادثات', 'en' => 'Chat'], 'description' => ['ar' => 'محادثات فورية.', 'en' => 'Instant messaging.']],
            ['suffix' => 'IBX', 'sort_order' => 2, 'icon' => 'inbox-stack', 'name' => ['ar' => 'صندوق المراسلات', 'en' => 'Inbox'], 'description' => ['ar' => 'مراسلات داخلية.', 'en' => 'Internal messages.']],
            ['suffix' => 'CAL', 'sort_order' => 3, 'icon' => 'calendar-days', 'name' => ['ar' => 'التقويم', 'en' => 'Calendar'], 'description' => ['ar' => 'المواعيد.', 'en' => 'Shared calendar.']],
            ['suffix' => 'TSK', 'sort_order' => 4, 'icon' => 'clipboard-document-list', 'name' => ['ar' => 'المهام', 'en' => 'Tasks'], 'description' => ['ar' => 'المهام الشخصية.', 'en' => 'Personal tasks.']],
            ['suffix' => 'NOT', 'sort_order' => 5, 'icon' => 'pencil-square', 'name' => ['ar' => 'المفكرة', 'en' => 'Notes'], 'description' => ['ar' => 'ملاحظات سريعة.', 'en' => 'Quick notes.']],
        ]);

        // ==========================================
        // 5. المشتريات (PUR)
        // ==========================================
        $seedLayer('PUR-CON', [
            ['suffix' => 'MNG', 'sort_order' => 1, 'icon' => 'document-text', 'name' => ['ar' => 'العقود', 'en' => 'Contracts'], 'description' => ['ar' => 'إدارة العقود.', 'en' => 'Contract management.']],
            ['suffix' => 'ITM', 'sort_order' => 2, 'icon' => 'list-bullet', 'name' => ['ar' => 'البنود', 'en' => 'Items'], 'description' => ['ar' => 'الأصناف المشمولة.', 'en' => 'Contract items.']],
            ['suffix' => 'PRC', 'sort_order' => 3, 'icon' => 'tag', 'name' => ['ar' => 'الأسعار', 'en' => 'Prices'], 'description' => ['ar' => 'قوائم الأسعار.', 'en' => 'Supply price lists.']],
            ['suffix' => 'PAY', 'sort_order' => 4, 'icon' => 'credit-card', 'name' => ['ar' => 'شروط الدفع', 'en' => 'Payment Terms'], 'description' => ['ar' => 'آلية الدفع.', 'en' => 'Financial terms.']],
            ['suffix' => 'DOC', 'sort_order' => 5, 'icon' => 'paper-clip', 'name' => ['ar' => 'المرفقات', 'en' => 'Documents'], 'description' => ['ar' => 'أرشيف العقود.', 'en' => 'Signed contracts.']],
        ]);

        $seedLayer('PUR-REQ', [
            ['suffix' => 'CRT', 'sort_order' => 1, 'icon' => 'document-plus', 'name' => ['ar' => 'إنشاء طلب', 'en' => 'Create Request'], 'description' => ['ar' => 'طلبات الاحتياج.', 'en' => 'Requisition creation.']],
            ['suffix' => 'APP', 'sort_order' => 2, 'icon' => 'check-badge', 'name' => ['ar' => 'الاعتماد', 'en' => 'Approvals'], 'description' => ['ar' => 'اعتماد الطلبات.', 'en' => 'Request approval.']],
            ['suffix' => 'CNS', 'sort_order' => 3, 'icon' => 'arrows-pointing-in', 'name' => ['ar' => 'تجميع', 'en' => 'Consolidate'], 'description' => ['ar' => 'تجميع الطلبات.', 'en' => 'Consolidation.']],
            ['suffix' => 'TRK', 'sort_order' => 4, 'icon' => 'eye', 'name' => ['ar' => 'متابعة', 'en' => 'Tracking'], 'description' => ['ar' => 'تتبع الطلبات.', 'en' => 'Request tracking.']],
        ]);

        $seedLayer('PUR-RFQ', [
            ['suffix' => 'CRT', 'sort_order' => 1, 'icon' => 'paper-airplane', 'name' => ['ar' => 'إنشاء RFQ', 'en' => 'Create RFQ'], 'description' => ['ar' => 'طلبات التسعير.', 'en' => 'Create RFQ.']],
            ['suffix' => 'REC', 'sort_order' => 2, 'icon' => 'arrow-down-on-square-stack', 'name' => ['ar' => 'العروض', 'en' => 'Quotations'], 'description' => ['ar' => 'عروض الموردين.', 'en' => 'Vendor quotes.']],
            ['suffix' => 'CMP', 'sort_order' => 3, 'icon' => 'swatch', 'name' => ['ar' => 'المقارنة', 'en' => 'Comparison'], 'description' => ['ar' => 'تحليل العروض.', 'en' => 'Bid comparison.']],
            ['suffix' => 'SEL', 'sort_order' => 4, 'icon' => 'trophy', 'name' => ['ar' => 'الترسية', 'en' => 'Awarding'], 'description' => ['ar' => 'اعتماد المورد.', 'en' => 'Bid awarding.']],
        ]);

        $seedLayer('PUR-ORD', [
            ['suffix' => 'CRT', 'sort_order' => 1, 'icon' => 'document-plus', 'name' => ['ar' => 'أمر شراء', 'en' => 'Create PO'], 'description' => ['ar' => 'إصدار أمر.', 'en' => 'Create PO.']],
            ['suffix' => 'MNG', 'sort_order' => 2, 'icon' => 'briefcase', 'name' => ['ar' => 'إدارة', 'en' => 'Management'], 'description' => ['ar' => 'سجل الأوامر.', 'en' => 'PO management.']],
            ['suffix' => 'APP', 'sort_order' => 3, 'icon' => 'check-badge', 'name' => ['ar' => 'اعتماد', 'en' => 'Approvals'], 'description' => ['ar' => 'اعتماد أمر الشراء.', 'en' => 'PO approval.']],
            ['suffix' => 'TRK', 'sort_order' => 4, 'icon' => 'truck', 'name' => ['ar' => 'تتبع', 'en' => 'Tracking'], 'description' => ['ar' => 'وصول الشحنات.', 'en' => 'Delivery tracking.']],
        ]);

        $seedLayer('PUR-INV', [
            ['suffix' => 'ENT', 'sort_order' => 1, 'icon' => 'document-duplicate', 'name' => ['ar' => 'فاتورة مشتريات', 'en' => 'Invoice Entry'], 'description' => ['ar' => 'تسجيل فاتورة.', 'en' => 'Vendor invoice.']],
            ['suffix' => 'MTCH', 'sort_order' => 2, 'icon' => 'scale', 'name' => ['ar' => 'مطابقة', 'en' => 'Matching'], 'description' => ['ar' => 'مطابقة الفواتير.', 'en' => 'Verify invoice.']],
            ['suffix' => 'EXP', 'sort_order' => 3, 'icon' => 'plus-circle', 'name' => ['ar' => 'تكاليف', 'en' => 'Landed Costs'], 'description' => ['ar' => 'الشحن والجمارك.', 'en' => 'Allocate expenses.']],
            ['suffix' => 'APP', 'sort_order' => 4, 'icon' => 'shield-check', 'name' => ['ar' => 'اعتماد', 'en' => 'Approvals'], 'description' => ['ar' => 'اعتماد الفواتير.', 'en' => 'Approve invoices.']],
        ]);

        $seedLayer('PUR-PAY', [
            ['suffix' => 'PYM', 'sort_order' => 1, 'icon' => 'banknotes', 'name' => ['ar' => 'المدفوعات', 'en' => 'Payments'], 'description' => ['ar' => 'أوامر الدفع.', 'en' => 'Vendor payments.']],
            ['suffix' => 'APP', 'sort_order' => 2, 'icon' => 'check-circle', 'name' => ['ar' => 'اعتماد', 'en' => 'Approvals'], 'description' => ['ar' => 'اعتماد الدفع.', 'en' => 'Payment approval.']],
            ['suffix' => 'ADV', 'sort_order' => 3, 'icon' => 'arrow-up-circle', 'name' => ['ar' => 'دفعات مقدمة', 'en' => 'Advances'], 'description' => ['ar' => 'المدفوعات المقدمة.', 'en' => 'Pre-payments.']],
            ['suffix' => 'STMT', 'sort_order' => 4, 'icon' => 'document-chart-bar', 'name' => ['ar' => 'كشف حساب', 'en' => 'Statement'], 'description' => ['ar' => 'حركة المورد.', 'en' => 'Vendor statement.']],
        ]);

        $seedLayer('PUR-RET', [
            ['suffix' => 'CRT', 'sort_order' => 1, 'icon' => 'arrow-uturn-left', 'name' => ['ar' => 'مرتجع', 'en' => 'Return'], 'description' => ['ar' => 'رد بضاعة.', 'en' => 'Purchase return.']],
            ['suffix' => 'DBN', 'sort_order' => 2, 'icon' => 'document-minus', 'name' => ['ar' => 'إشعارات مدينة', 'en' => 'Debit Notes'], 'description' => ['ar' => 'تقليل مديونية.', 'en' => 'Debit Notes.']],
            ['suffix' => 'APP', 'sort_order' => 3, 'icon' => 'shield-check', 'name' => ['ar' => 'اعتماد', 'en' => 'Approvals'], 'description' => ['ar' => 'اعتماد المرتجع.', 'en' => 'Return approval.']],
        ]);

        $seedLayer('PUR-VND', [
            ['suffix' => 'MAS', 'sort_order' => 1, 'icon' => 'user-plus', 'name' => ['ar' => 'الموردين', 'en' => 'Master'], 'description' => ['ar' => 'البيانات الأساسية.', 'en' => 'Vendor master.']],
            ['suffix' => 'CAT', 'sort_order' => 2, 'icon' => 'rectangle-group', 'name' => ['ar' => 'تصنيفات', 'en' => 'Categories'], 'description' => ['ar' => 'تصنيف الموردين.', 'en' => 'Categories.']],
            ['suffix' => 'EVL', 'sort_order' => 3, 'icon' => 'star', 'name' => ['ar' => 'تقييم', 'en' => 'Evaluation'], 'description' => ['ar' => 'أداء المورد.', 'en' => 'Evaluate vendors.']],
        ]);

        // ==========================================
        // 6. المبيعات (SAL)
        // ==========================================
        $seedLayer('SAL-CON', [
            ['suffix' => 'MNG', 'sort_order' => 1, 'icon' => 'document-check', 'name' => ['ar' => 'العقود', 'en' => 'Contracts'], 'description' => ['ar' => 'اتفاقيات البيع.', 'en' => 'Sales agreements.']],
            ['suffix' => 'PRC', 'sort_order' => 2, 'icon' => 'tag', 'name' => ['ar' => 'قوائم الأسعار', 'en' => 'Price Lists'], 'description' => ['ar' => 'أسعار العملاء.', 'en' => 'Preferential prices.']],
        ]);

        $seedLayer('SAL-QUO', [
            ['suffix' => 'CRT', 'sort_order' => 1, 'icon' => 'document-plus', 'name' => ['ar' => 'عروض الأسعار', 'en' => 'Quotations'], 'description' => ['ar' => 'إعداد العروض.', 'en' => 'Customer quotes.']],
            ['suffix' => 'APP', 'sort_order' => 2, 'icon' => 'shield-check', 'name' => ['ar' => 'الاعتماد', 'en' => 'Approvals'], 'description' => ['ar' => 'اعتماد العروض.', 'en' => 'Quote approvals.']],
            ['suffix' => 'STT', 'sort_order' => 3, 'icon' => 'chart-bar', 'name' => ['ar' => 'حالة العروض', 'en' => 'Status'], 'description' => ['ar' => 'تتبع العروض.', 'en' => 'Quote tracking.']],
        ]);

        $seedLayer('SAL-ORD', [
            ['suffix' => 'CRT', 'sort_order' => 1, 'icon' => 'document-check', 'name' => ['ar' => 'أمر بيع', 'en' => 'Sales Order'], 'description' => ['ar' => 'تأكيد أمر البيع.', 'en' => 'Confirm sales order.']],
            ['suffix' => 'APP', 'sort_order' => 2, 'icon' => 'shield-exclamation', 'name' => ['ar' => 'الاعتماد', 'en' => 'Credit App'], 'description' => ['ar' => 'اعتماد الائتمان.', 'en' => 'Credit approval.']],
            ['suffix' => 'SHP', 'sort_order' => 3, 'icon' => 'shopping-bag', 'name' => ['ar' => 'الشحنات', 'en' => 'Shipping'], 'description' => ['ar' => 'تجهيز البضائع.', 'en' => 'Picking and packing.']],
        ]);

        $seedLayer('SAL-INV', [
            ['suffix' => 'GEN', 'sort_order' => 1, 'icon' => 'document-duplicate', 'name' => ['ar' => 'فاتورة مبيعات', 'en' => 'Invoices'], 'description' => ['ar' => 'إصدار الفواتير.', 'en' => 'Sales invoices.']],
            ['suffix' => 'EINV', 'sort_order' => 2, 'icon' => 'globe-alt', 'name' => ['ar' => 'إلكترونية', 'en' => 'E-Invoicing'], 'description' => ['ar' => 'الربط الضريبي.', 'en' => 'Tax integration.']],
        ]);

        $seedLayer('SAL-COL', [
            ['suffix' => 'RCP', 'sort_order' => 1, 'icon' => 'banknotes', 'name' => ['ar' => 'سندات القبض', 'en' => 'Receipts'], 'description' => ['ar' => 'استلام المبالغ.', 'en' => 'Issue receipts.']],
            ['suffix' => 'AGN', 'sort_order' => 2, 'icon' => 'chart-bar-square', 'name' => ['ar' => 'أعمار الديون', 'en' => 'Aging'], 'description' => ['ar' => 'مديونيات العملاء.', 'en' => 'Overdue debts.']],
            ['suffix' => 'STMT', 'sort_order' => 3, 'icon' => 'document-chart-bar', 'name' => ['ar' => 'كشف حساب', 'en' => 'Statement'], 'description' => ['ar' => 'حركة العميل.', 'en' => 'Customer statements.']],
        ]);

        $seedLayer('SAL-POS', [
            ['suffix' => 'REG', 'sort_order' => 1, 'icon' => 'computer-desktop', 'name' => ['ar' => 'الكاشير', 'en' => 'POS Register'], 'description' => ['ar' => 'البيع المباشر.', 'en' => 'Direct POS.']],
            ['suffix' => 'SES', 'sort_order' => 2, 'icon' => 'key', 'name' => ['ar' => 'الورديات', 'en' => 'Shifts'], 'description' => ['ar' => 'إغلاق الفترات.', 'en' => 'Shift management.']],
            ['suffix' => 'XRC', 'sort_order' => 3, 'icon' => 'calculator', 'name' => ['ar' => 'الجرد', 'en' => 'Z-Report'], 'description' => ['ar' => 'إيرادات اليوم.', 'en' => 'End of day report.']],
        ]);

        // ==========================================
        // 7. إدارة علاقات العملاء (CRM)
        // ==========================================
        $seedLayer('CRM-LD', [
            ['suffix' => 'REG', 'sort_order' => 1, 'icon' => 'user-plus', 'name' => ['ar' => 'المحتملين', 'en' => 'Leads'], 'description' => ['ar' => 'العملاء الجدد.', 'en' => 'New leads.']],
            ['suffix' => 'FLW', 'sort_order' => 2, 'icon' => 'arrow-path', 'name' => ['ar' => 'المتابعة', 'en' => 'Follow-up'], 'description' => ['ar' => 'تتبع الاتصالات.', 'en' => 'Track calls.']],
        ]);

        $seedLayer('CRM-OPP', [
            ['suffix' => 'PIP', 'sort_order' => 1, 'icon' => 'chart-bar', 'name' => ['ar' => 'الفرص', 'en' => 'Pipeline'], 'description' => ['ar' => 'مراحل البيع.', 'en' => 'Opportunities pipeline.']],
            ['suffix' => 'WON', 'sort_order' => 2, 'icon' => 'trophy', 'name' => ['ar' => 'الفرص الرابحة', 'en' => 'Won'], 'description' => ['ar' => 'الصفقات الناجحة.', 'en' => 'Closed deals.']],
        ]);

        $seedLayer('CRM-ACT', [
            ['suffix' => 'CAL', 'sort_order' => 1, 'icon' => 'calendar', 'name' => ['ar' => 'التقويم', 'en' => 'Calendar'], 'description' => ['ar' => 'اجتماعات الفريق.', 'en' => 'Sales meetings.']],
            ['suffix' => 'LOG', 'sort_order' => 2, 'icon' => 'phone', 'name' => ['ar' => 'المكالمات', 'en' => 'Call Logs'], 'description' => ['ar' => 'توثيق المكالمات.', 'en' => 'Document calls.']],
        ]);

        $seedLayer('CRM-CMP', [
            ['suffix' => 'CRT', 'sort_order' => 1, 'icon' => 'megaphone', 'name' => ['ar' => 'الحملات', 'en' => 'Campaigns'], 'description' => ['ar' => 'الحملات المستهدفة.', 'en' => 'Launch campaigns.']],
        ]);

        $seedLayer('CRM-CST', [
            ['suffix' => 'DIR', 'sort_order' => 1, 'icon' => 'users', 'name' => ['ar' => 'العملاء', 'en' => 'Customers'], 'description' => ['ar' => 'العملاء الفعليين.', 'en' => 'Actual customers.']],
        ]);

        // ==========================================
        // 8. المشاريع (PRJ)
        // ==========================================
        $seedLayer('PRJ-MST', [
            ['suffix' => 'CAT', 'sort_order' => 1, 'icon' => 'folder-open', 'name' => ['ar' => 'تصنيفات', 'en' => 'Categories'], 'description' => ['ar' => 'تنظيم المشاريع.', 'en' => 'Project categories.']],
            ['suffix' => 'MST', 'sort_order' => 2, 'icon' => 'building-office-2', 'name' => ['ar' => 'المشاريع', 'en' => 'Project Master'], 'description' => ['ar' => 'السجل المركزي.', 'en' => 'Central record.']],
        ]);

        $seedLayer('PRJ-PLN', [
            ['suffix' => 'WBS', 'sort_order' => 1, 'icon' => 'list-bullet', 'name' => ['ar' => 'هيكل العمل', 'en' => 'WBS'], 'description' => ['ar' => 'تقسيم المشروع.', 'en' => 'Work Breakdown.']],
            ['suffix' => 'GNT', 'sort_order' => 2, 'icon' => 'chart-bar', 'name' => ['ar' => 'مخطط جانت', 'en' => 'Gantt Chart'], 'description' => ['ar' => 'الجدول الزمني.', 'en' => 'Visual timeline.']],
        ]);

        $seedLayer('PRJ-RES', [
            ['suffix' => 'STF', 'sort_order' => 1, 'icon' => 'user-group', 'name' => ['ar' => 'العمالة', 'en' => 'Staff'], 'description' => ['ar' => 'تعيين الفرق.', 'en' => 'Assign teams.']],
            ['suffix' => 'EQP', 'sort_order' => 2, 'icon' => 'truck', 'name' => ['ar' => 'المعدات', 'en' => 'Equipment'], 'description' => ['ar' => 'حركة المعدات.', 'en' => 'Equipment movement.']],
        ]);

        $seedLayer('PRJ-CST', [
            ['suffix' => 'BGT', 'sort_order' => 1, 'icon' => 'calculator', 'name' => ['ar' => 'الميزانية', 'en' => 'Budgeting'], 'description' => ['ar' => 'الميزانيات التقديرية.', 'en' => 'Estimate budgets.']],
            ['suffix' => 'ACT', 'sort_order' => 2, 'icon' => 'currency-dollar', 'name' => ['ar' => 'التكاليف الفعلية', 'en' => 'Actual Costs'], 'description' => ['ar' => 'المصاريف المباشرة.', 'en' => 'Actual expenses.']],
        ]);

        $seedLayer('PRJ-TSK', [
            ['suffix' => 'LST', 'sort_order' => 1, 'icon' => 'clipboard-document-list', 'name' => ['ar' => 'المهام', 'en' => 'Task List'], 'description' => ['ar' => 'إدارة المهام.', 'en' => 'Manage tasks.']],
            ['suffix' => 'TMS', 'sort_order' => 2, 'icon' => 'clock', 'name' => ['ar' => 'سجلات الوقت', 'en' => 'Timesheets'], 'description' => ['ar' => 'الساعات المستغرقة.', 'en' => 'Record hours.']],
        ]);

        $seedLayer('PRJ-DOC', [
            ['suffix' => 'DWG', 'sort_order' => 1, 'icon' => 'map', 'name' => ['ar' => 'المخططات', 'en' => 'Drawings'], 'description' => ['ar' => 'المخططات الهندسية.', 'en' => 'Engineering drawings.']],
            ['suffix' => 'CON', 'sort_order' => 2, 'icon' => 'document-check', 'name' => ['ar' => 'العقود', 'en' => 'Contracts'], 'description' => ['ar' => 'العقود والوثائق.', 'en' => 'Project contracts.']],
        ]);
    }
}
