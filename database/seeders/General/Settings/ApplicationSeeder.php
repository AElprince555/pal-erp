<?php

namespace Database\Seeders\General\Settings;

use App\Models\Module;
use Illuminate\Database\Seeder;

class ApplicationSeeder extends Seeder
{
    public function run(): void
    {
        // دالة مساعدة مطورة لزرع التطبيقات الذكية
        $seedLayer = function ($subModuleCode, $apps) {
            $parent = Module::where('code', $subModuleCode)->first();
            if ($parent) {
                foreach ($apps as $app) {
                    // تجهيز الأيقونة (إذا لم تكن موجودة، نضع أيقونة افتراضية)
                    $icon = $app['icon'] ?? 'squares-2x2';
                    if (!str_starts_with($icon, 'o-')) {
                        $icon = 'o-' . $icon;
                    }

                    // تجهيز الـ Permission Key ليصبح (parent.suffix)
                    $suffixLower = strtolower($app['suffix']);
                    $permKey = $parent->permission_key
                        ? $parent->permission_key . '.' . $suffixLower
                        : strtolower(str_replace('_', '.', $subModuleCode)) . '.' . $suffixLower;

                    Module::create([
                        'parent_id'      => $parent->id,
                        'code'           => $parent->code . '_' . $app['suffix'],
                        'name'           => $app['name'],
                        'description'    => $app['description'],
                        'type'           => $app['type'] ?? 'app', // الافتراضي app ويمكن أن يكون mix
                        'icon'           => $icon,
                        'permission_key' => $permKey,
                        'sort_order'     => $app['sort_order'],
                        'is_active'      => true,
                    ]);
                }
            }
        };

        // ==========================================
        // 1. الإدارة المالية (FIN)
        // ==========================================
        $seedLayer('FIN_GL', [
            ['suffix' => 'GRP', 'sort_order' => 1, 'icon' => 'rectangle-group', 'name' => ['ar' => 'مجموعات الحسابات', 'en' => 'Account Groups'], 'description' => ['ar' => 'تصنيف الحسابات إلى مجموعات (أصول، خصوم، إلخ).', 'en' => 'Categorize accounts into groups (Assets, Liabilities, etc.).']],
            ['suffix' => 'ACC', 'sort_order' => 2, 'icon' => 'list-bullet', 'name' => ['ar' => 'الحسابات', 'en' => 'Accounts'], 'description' => ['ar' => 'إدارة وتعريف الحسابات المالية التفصيلية.', 'en' => 'Manage and define detailed financial accounts.']],
            ['suffix' => 'COA', 'sort_order' => 3, 'icon' => 'bars-3-bottom-left', 'name' => ['ar' => 'دليل الحسابات (الشجرة)', 'en' => 'Chart of Accounts'], 'description' => ['ar' => 'عرض شجري لكافة الحسابات المالية للمنشأة.', 'en' => 'Tree view of all financial accounts of the entity.']],
            ['suffix' => 'BKS', 'sort_order' => 4, 'icon' => 'book-open', 'name' => ['ar' => 'تعريف دفاتر اليومية', 'en' => 'Books Setup'], 'description' => ['ar' => 'إعداد دفاتر اليومية المختلفة (صندوق، بنوك، مشتريات).', 'en' => 'Setup different journal books (Cash, Banks, Purchases).']],
            ['suffix' => 'JRN', 'sort_order' => 5, 'icon' => 'document-text', 'type' => 'mix', 'name' => ['ar' => 'قيود اليومية اليدوية', 'en' => 'Journal Vouchers'], 'description' => ['ar' => 'إدخال ومراجعة قيود اليومية اليدوية.', 'en' => 'Entry and review of manual journal vouchers.']],
            ['suffix' => 'AUT', 'sort_order' => 6, 'icon' => 'arrow-path-rounded-square', 'name' => ['ar' => 'مراجعة القيود التلقائية', 'en' => 'Automation Review'], 'description' => ['ar' => 'متابعة القيود المولدة آلياً من الأنظمة الأخرى.', 'en' => 'Monitor journals automatically generated from other modules.']],
            ['suffix' => 'AUD', 'sort_order' => 7, 'icon' => 'magnifying-glass-circle', 'name' => ['ar' => 'التدقيق الداخلي', 'en' => 'Internal Audit'], 'description' => ['ar' => 'أدوات مراجعة الحركات المالية والتحقق من صحتها.', 'en' => 'Tools for reviewing financial transactions and verifying accuracy.']],
            ['suffix' => 'CST', 'sort_order' => 8, 'icon' => 'chart-pie', 'name' => ['ar' => 'مراكز التكلفة', 'en' => 'Cost Centers'], 'description' => ['ar' => 'تحليل المصاريف والإيرادات بناءً على الإدارات أو المشاريع.', 'en' => 'Analyze expenses and revenues based on departments or projects.']],
            ['suffix' => 'SET', 'sort_order' => 9, 'icon' => 'cog-6-tooth', 'name' => ['ar' => 'إعدادات الأستاذ العام', 'en' => 'GL Settings'], 'description' => ['ar' => 'ضبط الخيارات المتقدمة للأستاذ العام والربط المحاسبي.', 'en' => 'Configure advanced GL options and accounting integration.']],
            ['suffix' => 'PRD', 'sort_order' => 10, 'icon' => 'calendar-days', 'name' => ['ar' => 'الفترات والسنوات المالية', 'en' => 'Fiscal Periods'], 'description' => ['ar' => 'إدارة وإغلاق الشهور والسنوات المالية.', 'en' => 'Manage and close fiscal months and years.']],
        ]);

        $seedLayer('FIN_AP', [
            ['suffix' => 'CAT', 'sort_order' => 1, 'icon' => 'tag', 'name' => ['ar' => 'تصنيفات الموردين', 'en' => 'Vendor Categories'], 'description' => ['ar' => 'تقسيم الموردين إلى فئات (محلي، خارجي، إلخ).', 'en' => 'Divide vendors into categories (Local, International, etc.).']],
            ['suffix' => 'VND', 'sort_order' => 2, 'icon' => 'users', 'name' => ['ar' => 'بيانات الموردين المالية', 'en' => 'Vendor Finance'], 'description' => ['ar' => 'إدارة الأرصدة الافتتاحية والشروط المالية لكل مورد.', 'en' => 'Manage opening balances and financial terms for each vendor.']],
            ['suffix' => 'INV', 'sort_order' => 3, 'icon' => 'document-duplicate', 'name' => ['ar' => 'فواتير الموردين', 'en' => 'Vendor Invoices'], 'description' => ['ar' => 'إدخال فواتير المشتريات ومراجعة استحقاقاتها.', 'en' => 'Enter purchase invoices and review their due dates.']],
            ['suffix' => 'DEB', 'sort_order' => 4, 'icon' => 'document-minus', 'name' => ['ar' => 'الإشعارات المدينة', 'en' => 'Debit Notes'], 'description' => ['ar' => 'إدارة مرتجعات المشتريات والتسويات المدينة للموردين.', 'en' => 'Manage purchase returns and debit adjustments for vendors.']],
            ['suffix' => 'PAY', 'sort_order' => 5, 'icon' => 'banknotes', 'name' => ['ar' => 'سداد المدفوعات', 'en' => 'Vendor Payments'], 'description' => ['ar' => 'إصدار أوامر الدفع وسداد مستحقات الموردين.', 'en' => 'Issue payment vouchers and settle vendor dues.']],
            ['suffix' => 'STL', 'sort_order' => 6, 'icon' => 'scale', 'name' => ['ar' => 'تسوية المستحقات', 'en' => 'Settlements'], 'description' => ['ar' => 'مطابقة الفواتير مع الدفعات المسددة.', 'en' => 'Match invoices with paid amounts.']],
            ['suffix' => 'AGE', 'sort_order' => 7, 'icon' => 'clock', 'name' => ['ar' => 'أعمار الديون', 'en' => 'AP Aging'], 'description' => ['ar' => 'تقرير يوضح الفترات الزمنية للديون المستحقة للموردين.', 'en' => 'Report showing the time periods of outstanding vendor debts.']],
            ['suffix' => 'RCN', 'sort_order' => 8, 'icon' => 'clipboard-document-check', 'name' => ['ar' => 'مطابقة حسابات الموردين', 'en' => 'Reconciliation'], 'description' => ['ar' => 'مطابقة كشوف حسابات الموردين مع سجلات الشركة.', 'en' => 'Reconcile vendor statements with company records.']],
            ['suffix' => 'SET', 'sort_order' => 9, 'icon' => 'cog', 'name' => ['ar' => 'إعدادات حسابات الموردين', 'en' => 'AP Settings'], 'description' => ['ar' => 'إعدادات طرق الدفع والربط المالي للموردين.', 'en' => 'Configure payment methods and financial linking for vendors.']],
        ]);

        $seedLayer('FIN_AR', [
            ['suffix' => 'CAT', 'sort_order' => 1, 'icon' => 'tag', 'name' => ['ar' => 'تصنيفات العملاء', 'en' => 'Customer Categories'], 'description' => ['ar' => 'تصنيف العملاء بناءً على حجم التعامل أو المنطقة.', 'en' => 'Classify customers based on business volume or region.']],
            ['suffix' => 'CST', 'sort_order' => 2, 'icon' => 'user-group', 'name' => ['ar' => 'بيانات العملاء المالية', 'en' => 'Customer Finance'], 'description' => ['ar' => 'إدارة الائتمان والأرصدة والشروط المالية للعملاء.', 'en' => 'Manage credit, balances, and financial terms for customers.']],
            ['suffix' => 'INV', 'sort_order' => 3, 'icon' => 'receipt-percent', 'name' => ['ar' => 'فواتير العملاء', 'en' => 'Customer Invoices'], 'description' => ['ar' => 'إصدار فواتير المبيعات الآجلة والنقدية.', 'en' => 'Issue credit and cash sales invoices.']],
            ['suffix' => 'CRD', 'sort_order' => 4, 'icon' => 'document-plus', 'name' => ['ar' => 'الإشعارات الدائنة', 'en' => 'Credit Notes'], 'description' => ['ar' => 'معالجة مرتجعات المبيعات والخصومات الممنوحة.', 'en' => 'Process sales returns and granted discounts.']],
            ['suffix' => 'COL', 'sort_order' => 5, 'icon' => 'currency-dollar', 'name' => ['ar' => 'تحصيل المقبوضات', 'en' => 'Customer Receipts'], 'description' => ['ar' => 'إثبات تحصيل المبالغ من العملاء (كاش، شيكات، تحويل).', 'en' => 'Record collection of amounts from customers (Cash, Cheques, Transfer).']],
            ['suffix' => 'STL', 'sort_order' => 6, 'icon' => 'scale', 'name' => ['ar' => 'تسوية التحصيلات', 'en' => 'Settlements'], 'description' => ['ar' => 'ربط سندات القبض بالفواتير المفتوحة للعميل.', 'en' => 'Link receipt vouchers with open customer invoices.']],
            ['suffix' => 'AGE', 'sort_order' => 7, 'icon' => 'clock', 'name' => ['ar' => 'أعمار الديون', 'en' => 'AR Aging'], 'description' => ['ar' => 'تحليل مديونيات العملاء المتأخرة حسب المدة.', 'en' => 'Analyze overdue customer receivables by period.']],
            ['suffix' => 'RCN', 'sort_order' => 8, 'icon' => 'clipboard-document-check', 'name' => ['ar' => 'مطابقة حسابات العملاء', 'en' => 'Reconciliation'], 'description' => ['ar' => 'مطابقة رصيد العميل دفترياً مع كشف حسابه.', 'en' => 'Match customer balance with their statement.']],
            ['suffix' => 'SET', 'sort_order' => 9, 'icon' => 'cog', 'name' => ['ar' => 'إعدادات حسابات العملاء', 'en' => 'AR Settings'], 'description' => ['ar' => 'إعدادات شروط الائتمان والربط المالي للعملاء.', 'en' => 'Configure credit terms and financial linking for customers.']],
        ]);

        $seedLayer('FIN_BNK', [
            ['suffix' => 'ACC', 'sort_order' => 1, 'icon' => 'building-library', 'name' => ['ar' => 'حسابات البنوك', 'en' => 'Bank Accounts'], 'description' => ['ar' => 'تعريف الحسابات البنكية والآيبان والعملات.', 'en' => 'Define bank accounts, IBAN, and currencies.']],
            ['suffix' => 'BKS', 'sort_order' => 2, 'icon' => 'book-open', 'name' => ['ar' => 'إدارة دفاتر الشيكات', 'en' => 'Cheque Books Setup'], 'description' => ['ar' => 'تتبع دفاتر الشيكات الصادرة من البنوك.', 'en' => 'Track cheque books issued from banks.']],
            ['suffix' => 'CHQ', 'sort_order' => 3, 'icon' => 'ticket', 'name' => ['ar' => 'أوراق القبض والدفع (الشيكات)', 'en' => 'Cheques Life Cycle'], 'description' => ['ar' => 'متابعة دورة حياة الشيك (استلام، تحصيل، رفض).', 'en' => 'Follow up on the cheque life cycle (Receipt, Collection, Rejection).']],
            ['suffix' => 'DIR', 'sort_order' => 4, 'icon' => 'arrows-up-down', 'name' => ['ar' => 'حركات البنك المباشرة', 'en' => 'Direct Bank Transactions'], 'description' => ['ar' => 'إثبات الإيداعات والسحوبات والعمولات البنكية المباشرة.', 'en' => 'Record direct deposits, withdrawals, and bank commissions.']],
            ['suffix' => 'TRF', 'sort_order' => 5, 'icon' => 'arrows-right-left', 'name' => ['ar' => 'التحويلات البنكية الداخلية', 'en' => 'Internal Bank Transfers'], 'description' => ['ar' => 'إدارة التحويلات المالية بين حسابات الشركة البنكية.', 'en' => 'Manage money transfers between company bank accounts.']],
            ['suffix' => 'EXT', 'sort_order' => 6, 'icon' => 'link', 'name' => ['ar' => 'مراجعة حركات الأنظمة', 'en' => 'System Integration Review'], 'description' => ['ar' => 'متابعة حركات البنوك القادمة من الموديولات الأخرى.', 'en' => 'Monitor bank transactions coming from other modules.']],
            ['suffix' => 'RCN', 'sort_order' => 7, 'icon' => 'check-badge', 'name' => ['ar' => 'المطابقة البنكية', 'en' => 'Bank Reconciliation'], 'description' => ['ar' => 'مطابقة كشف الحساب البنكي الفعلي مع السيستم.', 'en' => 'Reconcile actual bank statement with the system.']],
            ['suffix' => 'SET', 'sort_order' => 8, 'icon' => 'cog', 'name' => ['ar' => 'إعدادات موديول البنوك', 'en' => 'Bank Settings'], 'description' => ['ar' => 'ضبط حسابات الوساطة والعمولات البنكية.', 'en' => 'Configure clearing accounts and bank commissions.']],
        ]);

        $seedLayer('FIN_CSH', [
            ['suffix' => 'BOX', 'sort_order' => 1, 'icon' => 'inbox', 'name' => ['ar' => 'تعريف الخزائن', 'en' => 'Cash Boxes Setup'], 'description' => ['ar' => 'تعريف الخزائن النقدية الرئيسية والفرعية.', 'en' => 'Define main and sub cash boxes.']],
            ['suffix' => 'MOV', 'sort_order' => 2, 'icon' => 'banknotes', 'name' => ['ar' => 'حركات الخزينة المباشرة', 'en' => 'Direct Cash Movements'], 'description' => ['ar' => 'إدارة عمليات القبض والصرف النقدي المباشر.', 'en' => 'Manage direct cash receipt and payment operations.']],
            ['suffix' => 'TRF', 'sort_order' => 3, 'icon' => 'arrows-right-left', 'name' => ['ar' => 'تحويلات (خزنة/بنك)', 'en' => 'Cash-Bank Transfers'], 'description' => ['ar' => 'توريد الكاش للبنك أو سحب نقدية لتغذية الخزينة.', 'en' => 'Deposit cash to bank or withdraw cash to replenish the box.']],
            ['suffix' => 'JRD', 'sort_order' => 4, 'icon' => 'calculator', 'name' => ['ar' => 'محاضر جرد الخزينة', 'en' => 'Cash Physical Audit'], 'description' => ['ar' => 'إثبات الجرد الفعلي للنقدية ومعالجة الفروقات.', 'en' => 'Record actual cash count and handle variances.']],
            ['suffix' => 'EXT', 'sort_order' => 5, 'icon' => 'link', 'name' => ['ar' => 'مراجعة حركات الأنظمة', 'en' => 'Cash Integration Review'], 'description' => ['ar' => 'مراجعة حركات الكاش الواردة من المبيعات (POS).', 'en' => 'Review cash transactions from sales (POS).']],
            ['suffix' => 'SET', 'sort_order' => 6, 'icon' => 'cog', 'name' => ['ar' => 'إعدادات موديول الخزينة', 'en' => 'Cash Settings'], 'description' => ['ar' => 'ضبط صلاحيات أمناء الصندوق والربط المحاسبي.', 'en' => 'Configure cashiers permissions and accounting integration.']],
        ]);

        $seedLayer('FIN_FND', [
            ['suffix' => 'REQ', 'sort_order' => 1, 'icon' => 'document-arrow-up', 'name' => ['ar' => 'طلبات عهد الموظفين', 'en' => 'Petty Cash Requests'], 'description' => ['ar' => 'إدارة طلبات صرف العهد النقدية للموظفين.', 'en' => 'Manage employee petty cash disbursement requests.']],
            ['suffix' => 'STL_DIR', 'sort_order' => 2, 'icon' => 'check-circle', 'name' => ['ar' => 'تسويات عهد مباشرة', 'en' => 'Direct Fund Settlements'], 'description' => ['ar' => 'إدخال فواتير المصاريف لتسوية عهدة الموظف يدوياً.', 'en' => 'Enter expense invoices to settle employee funds manually.']],
            ['suffix' => 'STL_EXT', 'sort_order' => 3, 'icon' => 'link', 'name' => ['ar' => 'تسويات عهد من موديولات خارجية', 'en' => 'External System Settlements'], 'description' => ['ar' => 'اعتماد تسوية العهد بناءً على حركات المشتريات أو السفر.', 'en' => 'Approve fund settlement based on purchase or travel transactions.']],
            ['suffix' => 'SET', 'sort_order' => 4, 'icon' => 'cog', 'name' => ['ar' => 'إعدادات موديول العهد', 'en' => 'Fund Settings'], 'description' => ['ar' => 'تحديد أنواع المصاريف وحسابات العهد الوسيطة.', 'en' => 'Define expense types and intermediate fund accounts.']],
        ]);

        $seedLayer('FIN_AST', [
            ['suffix' => 'CAT', 'sort_order' => 1, 'icon' => 'squares-2x2', 'name' => ['ar' => 'تصنيفات ومجموعات الأصول', 'en' => 'Asset Categories'], 'description' => ['ar' => 'تعريف فئات الأصول ونسب إهلاكها.', 'en' => 'Define asset categories and their depreciation rates.']],
            ['suffix' => 'REG', 'sort_order' => 2, 'icon' => 'building-office', 'name' => ['ar' => 'سجل الأصول الثابتة', 'en' => 'Asset Register'], 'description' => ['ar' => 'قاعدة بيانات شاملة لكافة الأصول المملوكة للمنشأة.', 'en' => 'Comprehensive database of all assets owned by the entity.']],
            ['suffix' => 'DEP', 'sort_order' => 3, 'icon' => 'arrow-trending-down', 'name' => ['ar' => 'عمليات الإهلاك الدوري', 'en' => 'Depreciation Processing'], 'description' => ['ar' => 'تشغيل قيود الإهلاك الشهري أو السنوي آلياً.', 'en' => 'Automatically run monthly or annual depreciation entries.']],
            ['suffix' => 'MOV', 'sort_order' => 4, 'icon' => 'arrows-right-left', 'name' => ['ar' => 'حركات وتحويلات الأصول', 'en' => 'Asset Movements'], 'description' => ['ar' => 'نقل عهدة الأصول بين الموظفين أو الفروع.', 'en' => 'Transfer asset custody between employees or branches.']],
            ['suffix' => 'MAI', 'sort_order' => 5, 'icon' => 'wrench', 'name' => ['ar' => 'صيانة وتحسين الأصول', 'en' => 'Asset Maintenance'], 'description' => ['ar' => 'تسجيل تكاليف الصيانة الدورية والرأسمالية للأصل.', 'en' => 'Record periodic and capital maintenance costs for the asset.']],
            ['suffix' => 'DIS', 'sort_order' => 6, 'icon' => 'trash', 'name' => ['ar' => 'استبعاد وتخريد الأصول', 'en' => 'Asset Disposal'], 'description' => ['ar' => 'معالجة بيع أو تخريد الأصول وحساب الأرباح/الخسائر.', 'en' => 'Process selling or scrapping assets and calculate P&L.']],
            ['suffix' => 'JRD', 'sort_order' => 7, 'icon' => 'clipboard-document-check', 'name' => ['ar' => 'جرد الأصول الثابتة', 'en' => 'Physical Asset Count'], 'description' => ['ar' => 'مطابقة الأصول الموجودة فعلياً مع السجل الدفتري.', 'en' => 'Match physical assets with the accounting register.']],
            ['suffix' => 'SET', 'sort_order' => 8, 'icon' => 'cog', 'name' => ['ar' => 'إعدادات موديول الأصول', 'en' => 'Asset Settings'], 'description' => ['ar' => 'ضبط حسابات الإهلاك ومجمعات الإهلاك في الـ GL.', 'en' => 'Configure depreciation accounts and accumulated depreciation in GL.']],
        ]);

        $seedLayer('FIN_TAX', [
            ['suffix' => 'DEF', 'sort_order' => 1, 'icon' => 'receipt-percent', 'name' => ['ar' => 'تعريف أنواع الضرائب', 'en' => 'Tax Definitions'], 'description' => ['ar' => 'إعداد نسب ضرائب القيمة المضافة والاستقطاع.', 'en' => 'Setup VAT and withholding tax rates.']],
            ['suffix' => 'GRP', 'sort_order' => 2, 'icon' => 'rectangle-group', 'name' => ['ar' => 'مجموعات الضرائب', 'en' => 'Tax Groups'], 'description' => ['ar' => 'دمج عدة ضرائب في مجموعة واحدة لتسهيل الاختيار.', 'en' => 'Combine multiple taxes into one group for easier selection.']],
            ['suffix' => 'TRN', 'sort_order' => 3, 'icon' => 'arrows-up-down', 'name' => ['ar' => 'إضافة وحركات الضرائب', 'en' => 'Tax Transactions'], 'description' => ['ar' => 'تجميع الضرائب من الفواتير وإمكانية الإضافة اليدوية.', 'en' => 'Aggregate taxes from invoices and allow manual entries.']],
            ['suffix' => 'PAY', 'sort_order' => 4, 'icon' => 'banknotes', 'name' => ['ar' => 'سدادات الضرائب', 'en' => 'Tax Payments'], 'description' => ['ar' => 'تسجيل الدفعات المسددة لمصلحة الضرائب.', 'en' => 'Record payments made to the tax authority.']],
            ['suffix' => 'RPT', 'sort_order' => 5, 'icon' => 'document-chart-bar', 'name' => ['ar' => 'الإقرارات الضريبية', 'en' => 'Tax Returns'], 'description' => ['ar' => 'توليد تقارير الإقرار الضريبي للفترات المالية.', 'en' => 'Generate tax return reports for fiscal periods.']],
            ['suffix' => 'SET', 'sort_order' => 6, 'icon' => 'cog', 'name' => ['ar' => 'إعدادات موديول الضرائب', 'en' => 'Tax Settings'], 'description' => ['ar' => 'ضبط فترات التقديم والربط المحاسبي للضرائب.', 'en' => 'Configure filing periods and accounting linking for taxes.']],
        ]);

        $seedLayer('FIN_LON', [
            ['suffix' => 'TYP', 'sort_order' => 1, 'icon' => 'tag', 'name' => ['ar' => 'أنواع القروض', 'en' => 'Loan Types'], 'description' => ['ar' => 'تصنيف أنواع التمويلات (بنكي، تجاري، إلخ).', 'en' => 'Classify financing types (Bank, Commercial, etc.).']],
            ['suffix' => 'SRC', 'sort_order' => 2, 'icon' => 'building-library', 'name' => ['ar' => 'جهات التمويل', 'en' => 'Financing Sources'], 'description' => ['ar' => 'تعريف البنوك والمؤسسات المانحة للقروض.', 'en' => 'Define banks and institutions granting loans.']],
            ['suffix' => 'REG', 'sort_order' => 3, 'icon' => 'document-text', 'name' => ['ar' => 'سجل القروض', 'en' => 'Loan Register'], 'description' => ['ar' => 'إدارة العقود التمويلية وتواريخ استحقاقها.', 'en' => 'Manage financing contracts and their due dates.']],
            ['suffix' => 'INT', 'sort_order' => 4, 'icon' => 'chart-pie', 'name' => ['ar' => 'الفوائد والعمولات', 'en' => 'Interests & Charges'], 'description' => ['ar' => 'حساب وتتبع الفوائد البنكية المترتبة على القروض.', 'en' => 'Calculate and track bank interests resulting from loans.']],
            ['suffix' => 'SCH', 'sort_order' => 5, 'icon' => 'calendar-days', 'name' => ['ar' => 'جداول الأقساط', 'en' => 'Payment Schedules'], 'description' => ['ar' => 'توليد جدول سداد الأقساط (أصل القرض + الفائدة).', 'en' => 'Generate payment schedules (Principal + Interest).']],
            ['suffix' => 'GNT', 'sort_order' => 6, 'icon' => 'shield-check', 'name' => ['ar' => 'خطابات الضمان', 'en' => 'Letters of Guarantee'], 'description' => ['ar' => 'إدارة خطابات الضمان المصرفية والاعتمادات.', 'en' => 'Manage bank letters of guarantee and credits.']],
            ['suffix' => 'SET', 'sort_order' => 7, 'icon' => 'cog', 'name' => ['ar' => 'إعدادات موديول التمويل', 'en' => 'Finance Settings'], 'description' => ['ar' => 'ضبط حسابات المصاريف التمويلية والالتزامات.', 'en' => 'Configure financing expense and liability accounts.']],
        ]);

        $seedLayer('FIN_FCT', [
            ['suffix' => 'SET', 'sort_order' => 1, 'icon' => 'cog', 'name' => ['ar' => 'إعدادات التوقعات والتحليل المالي', 'en' => 'Forecasting Settings'], 'description' => ['ar' => 'ضبط معايير التحليل ونسب التضخم المتوقعة.', 'en' => 'Configure analysis criteria and expected inflation rates.']],
            ['suffix' => 'CSH', 'sort_order' => 2, 'icon' => 'arrow-trending-up', 'name' => ['ar' => 'توقعات الكاش فلو', 'en' => 'Cash Flow Forecast'], 'description' => ['ar' => 'التنبؤ بالتدفقات النقدية الداخلة والخارجة مستقبلاً.', 'en' => 'Predict future cash inflows and outflows.']],
            ['suffix' => 'REV', 'sort_order' => 3, 'icon' => 'chart-bar', 'name' => ['ar' => 'توقعات الإيرادات', 'en' => 'Revenue Projection'], 'description' => ['ar' => 'تقدير مبيعات الشركة المستقبلية بناءً على المعطيات.', 'en' => 'Estimate company future sales based on data.']],
            ['suffix' => 'EXP', 'sort_order' => 4, 'icon' => 'arrow-trending-down', 'name' => ['ar' => 'توقعات المصروفات', 'en' => 'Expense Projection'], 'description' => ['ar' => 'تقدير تكاليف التشغيل والمصاريف القادمة.', 'en' => 'Estimate upcoming operating costs and expenses.']],
            ['suffix' => 'ANL', 'sort_order' => 5, 'icon' => 'presentation-chart-line', 'name' => ['ar' => 'التحليل المالي والنسب', 'en' => 'Financial Analysis'], 'description' => ['ar' => 'استخراج مؤشرات الربحية والسيولة والأداء.', 'en' => 'Extract profitability, liquidity, and performance indicators.']],
        ]);

        $seedLayer('FIN_RPT', [
            ['suffix' => 'SET', 'sort_order' => 1, 'icon' => 'cog', 'name' => ['ar' => 'إعدادات التقارير', 'en' => 'Reporting Settings'], 'description' => ['ar' => 'تخصيص شكل المخرجات المالية وصلاحيات الوصول.', 'en' => 'Customize financial output format and access permissions.']],
            ['suffix' => 'DEF', 'sort_order' => 2, 'icon' => 'pencil-square', 'name' => ['ar' => 'تعريفات التقارير', 'en' => 'Report Definitions'], 'description' => ['ar' => 'تصميم هيكل الميزانية وقائمة الدخل والتدفقات.', 'en' => 'Design the structure of BS, P&L, and Cash Flow.']],
            ['suffix' => 'CAT', 'sort_order' => 3, 'icon' => 'folder', 'name' => ['ar' => 'تصنيفات التقارير', 'en' => 'Report Categories'], 'description' => ['ar' => 'تنظيم التقارير في مجموعات (دورية، إدارية، ضريبية).', 'en' => 'Organize reports into groups (periodic, management, tax).']],
            ['suffix' => 'AGG', 'sort_order' => 4, 'icon' => 'circle-stack', 'name' => ['ar' => 'حركات التقارير التجميعية', 'en' => 'Aggregated Movements'], 'description' => ['ar' => 'تجميع البيانات الضخمة من الـ GL لتحسين سرعة التقارير.', 'en' => 'Aggregate huge data from GL to improve report speed.']],
            ['suffix' => 'SAV', 'sort_order' => 5, 'icon' => 'archive-box', 'name' => ['ar' => 'التقارير المحفوظة', 'en' => 'Saved Reports'], 'description' => ['ar' => 'أرشيف التقارير المالية المستخرجة مسبقاً للرجوع إليها.', 'en' => 'Archive of previously extracted financial reports for reference.']],
        ]);

        $seedLayer('FIN_BGT', [
            ['suffix' => 'DEF', 'sort_order' => 1, 'icon' => 'list-bullet', 'name' => ['ar' => 'تعريف بنود الموازنة', 'en' => 'Budget Definitions'], 'description' => ['ar' => 'ربط بنود المصروفات بحسابات الأستاذ العام للموازنة.', 'en' => 'Link expense items to GL accounts for budgeting.']],
            ['suffix' => 'PLN', 'sort_order' => 2, 'icon' => 'chart-pie', 'name' => ['ar' => 'تخطيط الموازنة السنوية', 'en' => 'Budget Planning'], 'description' => ['ar' => 'إدخال القيم التقديرية للإيرادات والمصاريف لكل قسم.', 'en' => 'Enter estimated values for revenues and expenses per department.']],
            ['suffix' => 'REV', 'sort_order' => 3, 'icon' => 'pencil-square', 'name' => ['ar' => 'مراجعة وتعديل الموازنة', 'en' => 'Budget Revision'], 'description' => ['ar' => 'إعادة تخصيص ميزانيات أو تعديل أرقام الموازنة القائمة.', 'en' => 'Reallocate budgets or adjust existing budget figures.']],
            ['suffix' => 'CTL', 'sort_order' => 4, 'icon' => 'shield-exclamation', 'name' => ['ar' => 'الرقابة على الموازنة', 'en' => 'Budget Control & Variance'], 'description' => ['ar' => 'متابعة الفروقات بين الفعلي والمقدر ومنع تجاوز الصرف.', 'en' => 'Monitor variances between actual and estimated and prevent overspending.']],
            ['suffix' => 'RPT', 'sort_order' => 5, 'icon' => 'document-chart-bar', 'name' => ['ar' => 'تقارير الأداء والمقارنات', 'en' => 'Budget Reports'], 'description' => ['ar' => 'تقارير مقارنة توضح نسب الإنجاز والانحرافات المالية.', 'en' => 'Comparison reports showing achievement ratios and financial variances.']],
            ['suffix' => 'SET', 'sort_order' => 6, 'icon' => 'cog', 'name' => ['ar' => 'إعدادات موديول الموازنة', 'en' => 'Budget Settings'], 'description' => ['ar' => 'ضبط سياسات التحكم بالصرف وصلاحيات التجاوز.', 'en' => 'Configure spending control policies and override permissions.']],
        ]);

        // ==========================================
        // 2. المخازن (INV)
        // ==========================================
        $seedLayer('INV_MST', [
            ['suffix' => 'CAT', 'sort_order' => 1, 'icon' => 'rectangle-group', 'name' => ['ar' => 'مجموعات الأصناف', 'en' => 'Item Categories'], 'description' => ['ar' => 'تصنيف الأصناف وربطها محاسبياً.', 'en' => 'Categorize items and link them to GL.']],
            ['suffix' => 'UNT', 'sort_order' => 2, 'icon' => 'scale', 'name' => ['ar' => 'وحدات القياس', 'en' => 'Units of Measure'], 'description' => ['ar' => 'تعريف وحدات قياس الصنف ومعادلات التحويل.', 'en' => 'Define item units and conversion rules.']],
            ['suffix' => 'ITM', 'sort_order' => 3, 'icon' => 'cube', 'name' => ['ar' => 'سجل الأصناف', 'en' => 'Item Master'], 'description' => ['ar' => 'كارت الصنف الشامل: الباركود، وحدود الطلب.', 'en' => 'Comprehensive item master.']],
            ['suffix' => 'LOC', 'sort_order' => 4, 'icon' => 'building-storefront', 'name' => ['ar' => 'المستودعات والمواقع', 'en' => 'Warehouses & Locations'], 'description' => ['ar' => 'تعريف هيكل المخازن وتقسيماتها الداخلية.', 'en' => 'Define warehouse structure and internal bins.']],
            ['suffix' => 'SET', 'sort_order' => 5, 'icon' => 'cog-8-tooth', 'name' => ['ar' => 'إعدادات البيانات الأساسية', 'en' => 'Master Data Settings'], 'description' => ['ar' => 'إعدادات التكويد الآلي والباركود.', 'en' => 'Settings for automatic item coding and barcode policies.']],
        ]);

        $seedLayer('INV_OPS', [
            ['suffix' => 'GRN', 'sort_order' => 1, 'icon' => 'document-arrow-down', 'type' => 'mix', 'name' => ['ar' => 'إشعارات الاستلام (GRN)', 'en' => 'Goods Receipts (GRN)'], 'description' => ['ar' => 'استلام البضائع فعلياً في المخزن.', 'en' => 'Receive goods physically in the warehouse.']],
            ['suffix' => 'ISS', 'sort_order' => 2, 'icon' => 'document-arrow-up', 'type' => 'mix', 'name' => ['ar' => 'أوامر الصرف المخزني', 'en' => 'Material Issues'], 'description' => ['ar' => 'صرف المواد من المخزن.', 'en' => 'Issue materials from the warehouse.']],
            ['suffix' => 'TRF', 'sort_order' => 3, 'icon' => 'arrows-right-left', 'name' => ['ar' => 'التحويلات المخزنية', 'en' => 'Stock Transfers'], 'description' => ['ar' => 'نقل كميات من البضاعة بين مستودعات الشركة.', 'en' => 'Transfer quantities between company warehouses.']],
            ['suffix' => 'RET', 'sort_order' => 4, 'icon' => 'arrow-uturn-left', 'name' => ['ar' => 'المرتجعات المخزنية', 'en' => 'Stock Returns'], 'description' => ['ar' => 'معالجة البضاعة المرتجعة.', 'en' => 'Process returned goods.']],
            ['suffix' => 'SET', 'sort_order' => 5, 'icon' => 'cog-8-tooth', 'name' => ['ar' => 'إعدادات حركات المخازن', 'en' => 'Operations Settings'], 'description' => ['ar' => 'إعدادات مسارات الاعتماد لعمليات الصرف.', 'en' => 'Settings for issue approval workflows.']],
        ]);

        $seedLayer('INV_STK', [
            ['suffix' => 'ORD', 'sort_order' => 1, 'icon' => 'clipboard-document-list', 'name' => ['ar' => 'أوامر الجرد', 'en' => 'Audit Orders'], 'description' => ['ar' => 'إنشاء أوامر الجرد وتجميد حركته.', 'en' => 'Create audit orders and freeze its movement.']],
            ['suffix' => 'TLY', 'sort_order' => 2, 'icon' => 'pencil-square', 'name' => ['ar' => 'تسجيل نتائج الجرد', 'en' => 'Stock Counting'], 'description' => ['ar' => 'إدخال الكميات التي تم عدها فعلياً.', 'en' => 'Enter actual quantities counted.']],
            ['suffix' => 'ADJ', 'sort_order' => 3, 'icon' => 'adjustments-horizontal', 'name' => ['ar' => 'التسويات المخزنية', 'en' => 'Stock Adjustments'], 'description' => ['ar' => 'معالجة فروقات الجرد وتوجيهها محاسبياً.', 'en' => 'Process audit variances and account for them.']],
            ['suffix' => 'SET', 'sort_order' => 4, 'icon' => 'cog-8-tooth', 'name' => ['ar' => 'إعدادات الجرد', 'en' => 'Audit Settings'], 'description' => ['ar' => 'تحديد نسب الانحراف المسموح بها.', 'en' => 'Define tolerance limits for audit variances.']],
        ]);

        $seedLayer('INV_VAL', [
            ['suffix' => 'MTH', 'sort_order' => 1, 'icon' => 'calculator', 'name' => ['ar' => 'طرق تسعير المخزون', 'en' => 'Costing Methods'], 'description' => ['ar' => 'تحديد طريقة حساب التكلفة (متوسط مرجح، ما يرد أولاً).', 'en' => 'Setup costing methods (Weighted Average, FIFO).']],
            ['suffix' => 'VAL', 'sort_order' => 2, 'icon' => 'currency-dollar', 'name' => ['ar' => 'تقارير قيمة المخزون', 'en' => 'Valuation Reports'], 'description' => ['ar' => 'عرض القيمة المالية الحالية لكل بضاعة.', 'en' => 'View current financial value for all goods.']],
            ['suffix' => 'CST', 'sort_order' => 3, 'icon' => 'banknotes', 'name' => ['ar' => 'تسوية تكاليف الأصناف', 'en' => 'Cost Adjustments'], 'description' => ['ar' => 'تعديل تكلفة صنف يدوياً.', 'en' => 'Manually adjust item cost.']],
            ['suffix' => 'SET', 'sort_order' => 4, 'icon' => 'cog-8-tooth', 'name' => ['ar' => 'إعدادات التقييم والتكاليف', 'en' => 'Valuation Settings'], 'description' => ['ar' => 'ربط فترات حساب التكلفة بالفترات المالية.', 'en' => 'Link costing periods with fiscal periods.']],
        ]);

        // ==========================================
        // 3. الموارد البشرية (HR)
        // ==========================================
        $seedLayer('HR_ORG', [
            ['suffix' => 'CMP', 'sort_order' => 1, 'icon' => 'building-office-2', 'name' => ['ar' => 'الشركات والمؤسسات', 'en' => 'Companies'], 'description' => ['ar' => 'تعريف الكيانات القانونية.', 'en' => 'Define legal entities.']],
            ['suffix' => 'BRN', 'sort_order' => 2, 'icon' => 'map-pin', 'name' => ['ar' => 'الفروع والمواقع', 'en' => 'Branches'], 'description' => ['ar' => 'تعريف الفروع الجغرافية.', 'en' => 'Define geographical branches.']],
            ['suffix' => 'DEP', 'sort_order' => 3, 'icon' => 'squares-2x2', 'name' => ['ar' => 'الإدارات والأقسام', 'en' => 'Departments & Sections'], 'description' => ['ar' => 'بناء الهيكل الإداري الداخلي.', 'en' => 'Build the internal administrative structure.']],
            ['suffix' => 'JOB', 'sort_order' => 4, 'icon' => 'identification', 'name' => ['ar' => 'المسميات الوظيفية', 'en' => 'Job Titles'], 'description' => ['ar' => 'تعريف الوظائف المتاحة.', 'en' => 'Define available jobs.']],
            ['suffix' => 'GRD', 'sort_order' => 5, 'icon' => 'chart-bar', 'name' => ['ar' => 'الدرجات الوظيفية', 'en' => 'Job Grades'], 'description' => ['ar' => 'إعداد مستويات الكادر الوظيفي.', 'en' => 'Setup job cadre levels.']],
            ['suffix' => 'STR', 'sort_order' => 6, 'icon' => 'share', 'name' => ['ar' => 'الهيكل التنظيمي (الشجرة)', 'en' => 'Organization Chart'], 'description' => ['ar' => 'عرض وإدارة الهيكل الكلي للشركة.', 'en' => 'View and manage the overall company structure.']],
            ['suffix' => 'SET', 'sort_order' => 7, 'icon' => 'cog-8-tooth', 'name' => ['ar' => 'إعدادات الهيكل', 'en' => 'Org Settings'], 'description' => ['ar' => 'ضبط خيارات الترقيم التلقائي.', 'en' => 'Configure auto-numbering.']],
        ]);

        $seedLayer('HR_EMP', [
            ['suffix' => 'REG', 'sort_order' => 1, 'icon' => 'users', 'name' => ['ar' => 'سجل الموظفين', 'en' => 'Employee Register'], 'description' => ['ar' => 'الملف الوظيفي للموظف.', 'en' => 'Employee functional profile.']],
            ['suffix' => 'CON', 'sort_order' => 2, 'icon' => 'document-text', 'name' => ['ar' => 'عقود الموظفين', 'en' => 'Employee Contracts'], 'description' => ['ar' => 'إدارة العقود، فترات التجربة.', 'en' => 'Manage contracts.']],
            ['suffix' => 'DOC', 'sort_order' => 3, 'icon' => 'folder-open', 'name' => ['ar' => 'المستندات والوثائق', 'en' => 'Documents & Records'], 'description' => ['ar' => 'أرشفة ومتابعة الجوازات، الإقامات.', 'en' => 'Archive and track passports, IDs.']],
            ['suffix' => 'ALC', 'sort_order' => 4, 'icon' => 'user-plus', 'name' => ['ar' => 'توزيع الموظفين', 'en' => 'Employee Allocation'], 'description' => ['ar' => 'تسكين الموظفين على الفروع والأقسام.', 'en' => 'Assign employees to branches and departments.']],
            ['suffix' => 'CUS', 'sort_order' => 5, 'icon' => 'briefcase', 'name' => ['ar' => 'عهد الموظفين العينية', 'en' => 'Employee Custody'], 'description' => ['ar' => 'تسجيل ما بحوزة الموظف من أصول.', 'en' => 'Record assets in employee custody.']],
            ['suffix' => 'SET', 'sort_order' => 6, 'icon' => 'cog-8-tooth', 'name' => ['ar' => 'إعدادات شؤون الموظفين', 'en' => 'Personnel Settings'], 'description' => ['ar' => 'إعدادات النماذج وقواعد التكويد.', 'en' => 'Settings for templates and auto-coding.']],
        ]);

        $seedLayer('HR_ATT', [
            ['suffix' => 'SHF', 'sort_order' => 1, 'icon' => 'clock', 'name' => ['ar' => 'جداول الورديات', 'en' => 'Shifts & Schedules'], 'description' => ['ar' => 'تعريف مواعيد العمل.', 'en' => 'Define work timings.']],
            ['suffix' => 'POL', 'sort_order' => 2, 'icon' => 'shield-check', 'name' => ['ar' => 'سياسات الحضور', 'en' => 'Attendance Policies'], 'description' => ['ar' => 'تحديد فترات السماح للتأخير والإضافي.', 'en' => 'Set grace periods and overtime rules.']],
            ['suffix' => 'LEV', 'sort_order' => 3, 'icon' => 'calendar-days', 'name' => ['ar' => 'إدارة الإجازات والمغادرات', 'en' => 'Leaves & Permissions'], 'description' => ['ar' => 'أرصدة الإجازات، طلبات الإجازة.', 'en' => 'Leave balances, leave requests.']],
            ['suffix' => 'LOG', 'sort_order' => 4, 'icon' => 'finger-print', 'name' => ['ar' => 'سجلات البصمة', 'en' => 'Biometric Logs'], 'description' => ['ar' => 'سحب وعرض حركات الدخول والخروج.', 'en' => 'Fetch Check-in/Check-out logs.']],
            ['suffix' => 'PRC', 'sort_order' => 5, 'icon' => 'arrow-path-rounded-square', 'name' => ['ar' => 'معالجة الدوام اليومي', 'en' => 'Attendance Processing'], 'description' => ['ar' => 'مراجعة واعتماد أيام العمل.', 'en' => 'Review and approve workdays.']],
            ['suffix' => 'SET', 'sort_order' => 6, 'icon' => 'cog-8-tooth', 'name' => ['ar' => 'إعدادات الحضور', 'en' => 'Attendance Settings'], 'description' => ['ar' => 'ربط السيستم بأجهزة البصمة.', 'en' => 'Link system with biometric devices.']],
        ]);

        $seedLayer('HR_PAY', [
            ['suffix' => 'INC', 'sort_order' => 1, 'icon' => 'plus-circle', 'name' => ['ar' => 'بنود ومفردات الراتب', 'en' => 'Income & Allowances'], 'description' => ['ar' => 'تعريف الراتب الأساسي والبدلات.', 'en' => 'Define basic salary and allowances.']],
            ['suffix' => 'DED', 'sort_order' => 2, 'icon' => 'minus-circle', 'name' => ['ar' => 'بنود ومفردات الخصومات', 'en' => 'Deduction Elements'], 'description' => ['ar' => 'تعريف الاستقطاعات والضرائب.', 'en' => 'Define deductions and taxes.']],
            ['suffix' => 'STR', 'sort_order' => 3, 'icon' => 'document-duplicate', 'name' => ['ar' => 'هياكل الرواتب', 'en' => 'Salary Structures'], 'description' => ['ar' => 'تجميع الاستحقاقات والخصومات في قوالب.', 'en' => 'Group income and deduction elements.']],
            ['suffix' => 'ADV', 'sort_order' => 4, 'icon' => 'credit-card', 'name' => ['ar' => 'السلف والقروض', 'en' => 'Loans & Advances'], 'description' => ['ar' => 'تسجيل سلف الموظفين وجدولتها.', 'en' => 'Record and schedule employee loans.']],
            ['suffix' => 'RUN', 'sort_order' => 5, 'icon' => 'calculator', 'name' => ['ar' => 'مسير الرواتب الشهري', 'en' => 'Payroll Run'], 'description' => ['ar' => 'احتساب رواتب الشهر لكل الموظفين.', 'en' => 'Calculate monthly salaries for all.']],
            ['suffix' => 'EOS', 'sort_order' => 6, 'icon' => 'arrow-right-on-rectangle', 'name' => ['ar' => 'نهاية الخدمة', 'en' => 'End of Service'], 'description' => ['ar' => 'حساب مكافأة نهاية الخدمة.', 'en' => 'Calculate end of service benefits.']],
            ['suffix' => 'SET', 'sort_order' => 7, 'icon' => 'cog-8-tooth', 'name' => ['ar' => 'إعدادات الرواتب', 'en' => 'Payroll Settings'], 'description' => ['ar' => 'الربط المحاسبي لبنود الراتب.', 'en' => 'Accounting integration for salary.']],
        ]);

        $seedLayer('HR_REC', [
            ['suffix' => 'REQ', 'sort_order' => 1, 'icon' => 'megaphone', 'name' => ['ar' => 'طلبات الاحتياج الوظيفي', 'en' => 'Job Requisitions'], 'description' => ['ar' => 'طلبات الأقسام لتعيين موظفين.', 'en' => 'Department requests for hiring.']],
            ['suffix' => 'CAN', 'sort_order' => 2, 'icon' => 'user-group', 'name' => ['ar' => 'قاعدة بيانات المتقدمين', 'en' => 'Candidates Database'], 'description' => ['ar' => 'بنك السير الذاتية.', 'en' => 'CV bank and candidate registration.']],
            ['suffix' => 'INT', 'sort_order' => 3, 'icon' => 'chat-bubble-left-right', 'name' => ['ar' => 'المقابلات والتقييم', 'en' => 'Interviews & Evaluation'], 'description' => ['ar' => 'جدولة المقابلات وتسجيل التقييمات.', 'en' => 'Schedule interviews and evaluations.']],
            ['suffix' => 'OFR', 'sort_order' => 4, 'icon' => 'document-check', 'name' => ['ar' => 'عروض العمل', 'en' => 'Job Offers'], 'description' => ['ar' => 'إنشاء عرض العمل الرسمي.', 'en' => 'Generate the official job offer.']],
            ['suffix' => 'SET', 'sort_order' => 5, 'icon' => 'cog-8-tooth', 'name' => ['ar' => 'إعدادات التوظيف', 'en' => 'Recruitment Settings'], 'description' => ['ar' => 'إعداد قوالب عروض العمل.', 'en' => 'Setup job offer templates.']],
        ]);

        $seedLayer('HR_PER', [
            ['suffix' => 'KPI', 'sort_order' => 1, 'icon' => 'bullseye', 'name' => ['ar' => 'مؤشرات الأداء (KPIs)', 'en' => 'KPIs Management'], 'description' => ['ar' => 'تعريف الأهداف الوظيفية وأوزانها.', 'en' => 'Define job objectives and weights.']],
            ['suffix' => 'APP', 'sort_order' => 2, 'icon' => 'clipboard-document-check', 'name' => ['ar' => 'التقييمات الدورية', 'en' => 'Periodic Appraisals'], 'description' => ['ar' => 'نماذج تقييم الموظفين.', 'en' => 'Employee appraisal forms.']],
            ['suffix' => 'INC', 'sort_order' => 3, 'icon' => 'gift', 'name' => ['ar' => 'الحوافز والمكافآت', 'en' => 'Incentives & Bonuses'], 'description' => ['ar' => 'ربط نتائج التقييم بالمكافآت.', 'en' => 'Link appraisal results with bonuses.']],
            ['suffix' => 'TRN', 'sort_order' => 4, 'icon' => 'academic-cap', 'name' => ['ar' => 'التدريب والتطوير', 'en' => 'Training & Development'], 'description' => ['ar' => 'خطط ومسارات تدريبية للموظفين.', 'en' => 'Training plans and tracks.']],
            ['suffix' => 'SET', 'sort_order' => 5, 'icon' => 'cog-8-tooth', 'name' => ['ar' => 'إعدادات التقييم', 'en' => 'Performance Settings'], 'description' => ['ar' => 'إعداد مقاييس التقييم والاعتماد.', 'en' => 'Setup appraisal scales.']],
        ]);

        $seedLayer('HR_ESS', [
            ['suffix' => 'LEV', 'sort_order' => 1, 'icon' => 'calendar-days', 'name' => ['ar' => 'طلبات الإجازات', 'en' => 'Leaves & Permissions'], 'description' => ['ar' => 'تقديم طلبات الإجازات والأذونات.', 'en' => 'Submit leave requests.']],
            ['suffix' => 'ADV', 'sort_order' => 2, 'icon' => 'banknotes', 'name' => ['ar' => 'طلبات السلف والعهد', 'en' => 'Loans & Advances'], 'description' => ['ar' => 'تقديم طلبات السلف المالية.', 'en' => 'Submit requests for advances.']],
            ['suffix' => 'LET', 'sort_order' => 3, 'icon' => 'envelope', 'name' => ['ar' => 'الخطابات الإدارية', 'en' => 'HR Letters'], 'description' => ['ar' => 'طلب خطابات تعريف أو شهادات خبرة.', 'en' => 'Request HR letters.']],
            ['suffix' => 'PAY', 'sort_order' => 4, 'icon' => 'document-text', 'name' => ['ar' => 'استعراض قسيمة الراتب', 'en' => 'My Payslip'], 'description' => ['ar' => 'عرض تفصيلي لراتب الموظف الشهري.', 'en' => 'Detailed view of monthly salary.']],
            ['suffix' => 'ATT', 'sort_order' => 5, 'icon' => 'clock', 'name' => ['ar' => 'سجل حضوري', 'en' => 'My Attendance'], 'description' => ['ar' => 'عرض سجل الحضور والانصراف.', 'en' => 'View personal attendance logs.']],
            ['suffix' => 'SET', 'sort_order' => 6, 'icon' => 'cog-8-tooth', 'name' => ['ar' => 'إعدادات الخدمة الذاتية', 'en' => 'ESS Settings'], 'description' => ['ar' => 'ضبط مسارات الاعتماد.', 'en' => 'Setup approval workflows.']],
        ]);

        // ==========================================
        // 4. الإعدادات العامة (GEN)
        // ==========================================
        $seedLayer('GEN_WRD', [
            ['suffix' => 'PPL', 'sort_order' => 1, 'icon' => 'user-group', 'name' => ['ar' => 'دليل الأشخاص', 'en' => 'People Directory'], 'description' => ['ar' => 'السجل المركزي لبيانات الأفراد.', 'en' => 'Central registry for individuals.']],
            ['suffix' => 'COM', 'sort_order' => 2, 'icon' => 'building-office-2', 'name' => ['ar' => 'دليل الشركات', 'en' => 'Companies Directory'], 'description' => ['ar' => 'قاعدة بيانات الشركات الخارجية.', 'en' => 'External companies database.']],
            ['suffix' => 'CNT', 'sort_order' => 3, 'icon' => 'flag', 'name' => ['ar' => 'دليل الدول', 'en' => 'Countries Directory'], 'description' => ['ar' => 'تعريف دول العالم.', 'en' => 'Define world countries.']],
            ['suffix' => 'STS', 'sort_order' => 4, 'icon' => 'map', 'name' => ['ar' => 'دليل المحافظات', 'en' => 'States Directory'], 'description' => ['ar' => 'إدارة التقسيمات الإدارية.', 'en' => 'Manage administrative divisions.']],
            ['suffix' => 'CIT', 'sort_order' => 5, 'icon' => 'map-pin', 'name' => ['ar' => 'دليل المدن', 'en' => 'Cities Directory'], 'description' => ['ar' => 'تعريف المدن وتوزيعها الجغرافي.', 'en' => 'Define cities distribution.']],
            ['suffix' => 'CUR', 'sort_order' => 6, 'icon' => 'banknotes', 'name' => ['ar' => 'دليل العملات', 'en' => 'Currencies Directory'], 'description' => ['ar' => 'تعريف العملات العالمية.', 'en' => 'Define world currencies.']],
            ['suffix' => 'TMZ', 'sort_order' => 7, 'icon' => 'clock', 'name' => ['ar' => 'دليل الأوقات', 'en' => 'Timezones Directory'], 'description' => ['ar' => 'إدارة المناطق الزمنية العالمية.', 'en' => 'Manage global timezones.']],
        ]);

        $seedLayer('GEN_SET', [
            ['suffix' => 'MOD', 'sort_order' => 1, 'icon' => 'squares-plus', 'name' => ['ar' => 'إدارة الموديولات', 'en' => 'Modules Management'], 'description' => ['ar' => 'التحكم في الموديولات الأساسية.', 'en' => 'Manage core system modules.']],
            ['suffix' => 'SBM', 'sort_order' => 2, 'icon' => 'rectangle-stack', 'name' => ['ar' => 'إدارة الساب موديولز', 'en' => 'Sub-Modules'], 'description' => ['ar' => 'إدارة الأجزاء الفرعية.', 'en' => 'Manage sub-modules.']],
            ['suffix' => 'APP', 'sort_order' => 3, 'icon' => 'window', 'name' => ['ar' => 'إدارة التطبيقات', 'en' => 'Applications'], 'description' => ['ar' => 'إدارة الشاشات والبرامج.', 'en' => 'Manage applications and screens.']],
            ['suffix' => 'SAP', 'sort_order' => 4, 'icon' => 'puzzle-piece', 'name' => ['ar' => 'إدارة الساب ابلكيشنز', 'en' => 'Sub-Applications'], 'description' => ['ar' => 'التحكم في العمليات الدقيقة.', 'en' => 'Control detailed operations.']],
            ['suffix' => 'DBM', 'sort_order' => 5, 'icon' => 'circle-stack', 'name' => ['ar' => 'إدارة قاعدة البيانات', 'en' => 'Database Management'], 'description' => ['ar' => 'مراقبة الجداول والنسخ الاحتياطي.', 'en' => 'Database monitoring and backups.']],
            ['suffix' => 'BND', 'sort_order' => 6, 'icon' => 'paint-brush', 'name' => ['ar' => 'هوية النظام', 'en' => 'System Branding'], 'description' => ['ar' => 'تخصيص شعارات المؤسسة والألوان.', 'en' => 'Customize company logos.']],
            ['suffix' => 'API', 'sort_order' => 7, 'icon' => 'cpu-chip', 'name' => ['ar' => 'بوابة الربط', 'en' => 'API Gateway'], 'description' => ['ar' => 'إدارة الربط الخارجي ومفاتيح الـ API.', 'en' => 'Manage external integrations.']],
            ['suffix' => 'SEQ', 'sort_order' => 8, 'icon' => 'numbered-list', 'name' => ['ar' => 'التسلسلات والترقيم', 'en' => 'Sequences'], 'description' => ['ar' => 'تصميم قوالب الترقيم التلقائي.', 'en' => 'Auto-numbering templates.']],
            ['suffix' => 'DEF', 'sort_order' => 9, 'icon' => 'adjustments-horizontal', 'name' => ['ar' => 'الإعدادات الافتراضية', 'en' => 'Default Settings'], 'description' => ['ar' => 'ضبط خيارات التشغيل الأساسية.', 'en' => 'Configure core options.']],
        ]);

        $seedLayer('GEN_SEC', [
            ['suffix' => 'USR', 'sort_order' => 1, 'icon' => 'user-circle', 'name' => ['ar' => 'إدارة المستخدمين', 'en' => 'Users Management'], 'description' => ['ar' => 'حسابات دخول المستخدمين.', 'en' => 'User login accounts.']],
            ['suffix' => 'ROL', 'sort_order' => 2, 'icon' => 'shield-check', 'name' => ['ar' => 'الأدوار والصلاحيات', 'en' => 'Roles & Permissions'], 'description' => ['ar' => 'صلاحيات الوصول للشاشات.', 'en' => 'Access permissions for screens.']],
            ['suffix' => 'FRM', 'sort_order' => 3, 'icon' => 'lock-closed', 'name' => ['ar' => 'صلاحيات الحقول', 'en' => 'Field-Level Security'], 'description' => ['ar' => 'التحكم الدقيق في رؤية الحقول.', 'en' => 'Granular field visibility control.']],
            ['suffix' => 'BCH', 'sort_order' => 4, 'icon' => 'building-library', 'name' => ['ar' => 'صلاحيات الفروع', 'en' => 'Branch Access Control'], 'description' => ['ar' => 'تحديد نطاق وصول المستخدمين.', 'en' => 'Limit user branch access.']],
            ['suffix' => 'POL', 'sort_order' => 5, 'icon' => 'key', 'name' => ['ar' => 'سياسات الحماية', 'en' => 'Security Policies'], 'description' => ['ar' => 'إعدادات قوة كلمة المرور.', 'en' => 'Configure password strength.']],
            ['suffix' => 'LOG', 'sort_order' => 6, 'icon' => 'list-bullet', 'name' => ['ar' => 'سجل الدخول', 'en' => 'Login History'], 'description' => ['ar' => 'تتبع محاولات الدخول والـ IP.', 'en' => 'Track login attempts and IP.']],
        ]);

        $seedLayer('GEN_AUD', [
            ['suffix' => 'TRK', 'sort_order' => 1, 'icon' => 'magnifying-glass-circle', 'name' => ['ar' => 'تتبع التغييرات', 'en' => 'Change Tracking'], 'description' => ['ar' => 'البحث في سجل التغييرات.', 'en' => 'Search change log.']],
            ['suffix' => 'HST', 'sort_order' => 2, 'icon' => 'clock-history', 'name' => ['ar' => 'تاريخ السجلات', 'en' => 'Record History'], 'description' => ['ar' => 'مقارنة البيانات القديمة والجديدة.', 'en' => 'Compare old and new data.']],
            ['suffix' => 'SYS', 'sort_order' => 3, 'icon' => 'bug-ant', 'name' => ['ar' => 'سجل أخطاء النظام', 'en' => 'System Logs'], 'description' => ['ar' => 'مراقبة أخطاء السيرفر.', 'en' => 'Monitor server errors.']],
            ['suffix' => 'SET', 'sort_order' => 4, 'icon' => 'adjustments-vertical', 'name' => ['ar' => 'إعدادات الرقابة', 'en' => 'Audit Settings'], 'description' => ['ar' => 'تحديد الجداول الحساسة.', 'en' => 'Define sensitive tables.']],
        ]);

        $seedLayer('GEN_NOT', [
            ['suffix' => 'MYN', 'sort_order' => 1, 'icon' => 'bell-alert', 'name' => ['ar' => 'مركز إشعاراتي', 'en' => 'My Notifications'], 'description' => ['ar' => 'قاعدة التنبيهات الشخصية.', 'en' => 'User personal notifications.']],
            ['suffix' => 'TMP', 'sort_order' => 2, 'icon' => 'document-duplicate', 'name' => ['ar' => 'قوالب الرسائل', 'en' => 'Notification Templates'], 'description' => ['ar' => 'قوالب الإيميلات والرسائل.', 'en' => 'Email and message templates.']],
            ['suffix' => 'EVT', 'sort_order' => 3, 'icon' => 'bolt', 'name' => ['ar' => 'محرك الأحداث', 'en' => 'Event Triggers'], 'description' => ['ar' => 'ربط التنبيهات بأحداث النظام.', 'en' => 'Link notifications to events.']],
            ['suffix' => 'LOG', 'sort_order' => 4, 'icon' => 'archive-box', 'name' => ['ar' => 'سجل الإرسال العام', 'en' => 'General Dispatch Log'], 'description' => ['ar' => 'مراقبة حالة خروج الرسائل.', 'en' => 'Monitor outgoing system alerts.']],
            ['suffix' => 'SET', 'sort_order' => 5, 'icon' => 'user-minus', 'name' => ['ar' => 'تفضيلات التنبيه', 'en' => 'Notification Preferences'], 'description' => ['ar' => 'تخصيص قنوات الاستلام.', 'en' => 'Customize delivery channels.']],
        ]);

        $seedLayer('GEN_FIL', [
            ['suffix' => 'LIB', 'sort_order' => 1, 'icon' => 'folder-open', 'name' => ['ar' => 'مكتبة الوسائط', 'en' => 'Media Library'], 'description' => ['ar' => 'إدارة جميع الملفات المرفوعة.', 'en' => 'Manage all uploaded files.']],
            ['suffix' => 'SEC', 'sort_order' => 2, 'icon' => 'shield-exclamation', 'name' => ['ar' => 'أمن المستندات', 'en' => 'Document Security'], 'description' => ['ar' => 'التحكم في خصوصية الملفات.', 'en' => 'Privacy control for files.']],
            ['suffix' => 'ARC', 'sort_order' => 3, 'icon' => 'archive-box-arrow-down', 'name' => ['ar' => 'الأرشيف الإلكتروني', 'en' => 'E-Archiving'], 'description' => ['ar' => 'أرشفة الوثائق القديمة.', 'en' => 'Archive old documents.']],
            ['suffix' => 'SET', 'sort_order' => 4, 'icon' => 'cloud-arrow-up', 'name' => ['ar' => 'إعدادات التخزين', 'en' => 'Storage Settings'], 'description' => ['ar' => 'مسارات التخزين السحابية.', 'en' => 'Cloud or local storage paths.']],
            ['suffix' => 'CLN', 'sort_order' => 5, 'icon' => 'trash', 'name' => ['ar' => 'تنظيف البيانات', 'en' => 'Cleanup Tool'], 'description' => ['ar' => 'حذف الملفات غير المرتبطة.', 'en' => 'Delete unlinked files.']],
        ]);

        $seedLayer('GEN_APP', [
            ['suffix' => 'CHT', 'sort_order' => 1, 'icon' => 'chat-bubble-left-right', 'name' => ['ar' => 'المحادثات الداخلية', 'en' => 'Internal Chat'], 'description' => ['ar' => 'نظام محادثات فورية.', 'en' => 'Instant messaging.']],
            ['suffix' => 'IBX', 'sort_order' => 2, 'icon' => 'inbox-stack', 'name' => ['ar' => 'صندوق المراسلات', 'en' => 'Internal Inbox'], 'description' => ['ar' => 'نظام مراسلات رسمي داخلي.', 'en' => 'Internal messaging system.']],
            ['suffix' => 'CAL', 'sort_order' => 3, 'icon' => 'calendar-days', 'name' => ['ar' => 'التقويم والاجتماعات', 'en' => 'Shared Calendar'], 'description' => ['ar' => 'تقويم مركزي للمواعيد.', 'en' => 'Central calendar for appointments.']],
            ['suffix' => 'TSK', 'sort_order' => 4, 'icon' => 'clipboard-document-list', 'name' => ['ar' => 'مدير المهام (To-Do)', 'en' => 'Task Manager'], 'description' => ['ar' => 'إدارة المهام الشخصية.', 'en' => 'Personal tasks management.']],
            ['suffix' => 'NOT', 'sort_order' => 5, 'icon' => 'pencil-square', 'name' => ['ar' => 'المفكرة الذكية', 'en' => 'Quick Notes'], 'description' => ['ar' => 'مساحة للملاحظات السريعة.', 'en' => 'Quick notes and drafts space.']],
            ['suffix' => 'BUL', 'sort_order' => 6, 'icon' => 'megaphone', 'name' => ['ar' => 'لوحة الإعلانات', 'en' => 'Bulletin Board'], 'description' => ['ar' => 'نشر التعميمات الإدارية.', 'en' => 'Post administrative circulars.']],
        ]);

        // ==========================================
        // 5. المشتريات (PUR)
        // ==========================================
        $seedLayer('PUR_CON', [
            ['suffix' => 'MNG', 'sort_order' => 1, 'icon' => 'document-text', 'name' => ['ar' => 'إدارة العقود', 'en' => 'Contract Management'], 'description' => ['ar' => 'تسجيل وإدارة اتفاقيات التوريد.', 'en' => 'Manage basic supply agreements.']],
            ['suffix' => 'ITM', 'sort_order' => 2, 'icon' => 'list-bullet', 'name' => ['ar' => 'بنود العقود', 'en' => 'Contract Items'], 'description' => ['ar' => 'تحديد الأصناف المشمولة بالعقد.', 'en' => 'Define items within the contract.']],
            ['suffix' => 'PRC', 'sort_order' => 3, 'icon' => 'tag', 'name' => ['ar' => 'قوائم أسعار التوريد', 'en' => 'Supply Price Lists'], 'description' => ['ar' => 'إدارة أسعار الأصناف للعقد.', 'en' => 'Manage agreed price lists.']],
            ['suffix' => 'PAY', 'sort_order' => 4, 'icon' => 'credit-card', 'name' => ['ar' => 'شروط الدفع', 'en' => 'Payment Terms'], 'description' => ['ar' => 'آلية الدفع مع المورد.', 'en' => 'Define financial payments scheduling.']],
            ['suffix' => 'DOC', 'sort_order' => 5, 'icon' => 'paper-clip', 'name' => ['ar' => 'مرفقات العقود', 'en' => 'Contract Documents'], 'description' => ['ar' => 'أرشيف العقود الموقعة.', 'en' => 'Archive for signed contracts.']],
        ]);

        $seedLayer('PUR_REQ', [
            ['suffix' => 'CRT', 'sort_order' => 1, 'icon' => 'document-plus', 'name' => ['ar' => 'إنشاء طلب احتياج', 'en' => 'Create Requisition'], 'description' => ['ar' => 'تقديم طلبات الاحتياج للمواد.', 'en' => 'Submit requisitions for materials.']],
            ['suffix' => 'APP', 'sort_order' => 2, 'icon' => 'check-badge', 'name' => ['ar' => 'اعتماد الطلبات', 'en' => 'Requisition Approvals'], 'description' => ['ar' => 'دورة اعتماد طلبات الشراء.', 'en' => 'Purchase requisition approval cycle.']],
            ['suffix' => 'CNS', 'sort_order' => 3, 'icon' => 'arrows-pointing-in', 'name' => ['ar' => 'تجميع الطلبات', 'en' => 'Consolidation'], 'description' => ['ar' => 'تجميع الطلبات المتشابهة.', 'en' => 'Consolidate similar requests.']],
            ['suffix' => 'TRK', 'sort_order' => 4, 'icon' => 'eye', 'name' => ['ar' => 'متابعة حالة الطلب', 'en' => 'Request Tracking'], 'description' => ['ar' => 'تتبع مراحل الطلب.', 'en' => 'Track request stages.']],
            ['suffix' => 'BDG', 'sort_order' => 5, 'icon' => 'calculator', 'name' => ['ar' => 'الربط مع الميزانية', 'en' => 'Budget Verification'], 'description' => ['ar' => 'التحقق من الرصيد المالي للقسم.', 'en' => 'Verify financial budget availability.']],
        ]);

        $seedLayer('PUR_RFQ', [
            ['suffix' => 'CRT', 'sort_order' => 1, 'icon' => 'paper-airplane', 'name' => ['ar' => 'إنشاء طلب تسعير', 'en' => 'Create RFQ'], 'description' => ['ar' => 'تحويل الطلبات لطلبات تسعير.', 'en' => 'Convert requisitions into RFQs.']],
            ['suffix' => 'REC', 'sort_order' => 2, 'icon' => 'arrow-down-on-square-stack', 'name' => ['ar' => 'عروض الموردين الواردة', 'en' => 'Vendor Quotations'], 'description' => ['ar' => 'تسجيل عروض الموردين.', 'en' => 'Record received vendor quotes.']],
            ['suffix' => 'CMP', 'sort_order' => 3, 'icon' => 'swatch', 'name' => ['ar' => 'المقارنة والتحليل', 'en' => 'Bid Comparison'], 'description' => ['ar' => 'مقارنة آلية بين العروض.', 'en' => 'Automated bid comparison.']],
            ['suffix' => 'SEL', 'sort_order' => 4, 'icon' => 'trophy', 'name' => ['ar' => 'ترسية العطاء', 'en' => 'Bid Awarding'], 'description' => ['ar' => 'اعتماد المورد الفائز.', 'en' => 'Approve the winning vendor.']],
            ['suffix' => 'DUE', 'sort_order' => 5, 'icon' => 'clock', 'name' => ['ar' => 'إدارة المواعيد النهائية', 'en' => 'Submission Deadlines'], 'description' => ['ar' => 'فترات استلام العروض.', 'en' => 'Set bid submission periods.']],
        ]);

        $seedLayer('PUR_ORD', [
            ['suffix' => 'CRT', 'sort_order' => 1, 'icon' => 'document-plus', 'name' => ['ar' => 'إصدار أمر شراء', 'en' => 'Create PO'], 'description' => ['ar' => 'إنشاء أوامر شراء جديدة.', 'en' => 'Create new POs.']],
            ['suffix' => 'MNG', 'sort_order' => 2, 'icon' => 'briefcase', 'name' => ['ar' => 'إدارة أوامر الشراء', 'en' => 'PO Management'], 'description' => ['ar' => 'متابعة سجل أوامر الشراء.', 'en' => 'Track PO records and statuses.']],
            ['suffix' => 'PAY', 'sort_order' => 3, 'icon' => 'credit-card', 'name' => ['ar' => 'شروط الدفع', 'en' => 'Payment Terms'], 'description' => ['ar' => 'جدولة الدفعات المتعلقة بالأمر.', 'en' => 'Define PO payment schedules.']],
            ['suffix' => 'APP', 'sort_order' => 4, 'icon' => 'check-badge', 'name' => ['ar' => 'اعتماد أوامر الشراء', 'en' => 'PO Approvals'], 'description' => ['ar' => 'نظام اعتمادات أوامر الشراء.', 'en' => 'PO approval system.']],
            ['suffix' => 'AMD', 'sort_order' => 5, 'icon' => 'pencil-square', 'name' => ['ar' => 'تعديل أوامر الشراء', 'en' => 'PO Amendment'], 'description' => ['ar' => 'تعديل الأوامر القائمة.', 'en' => 'Amend existing POs.']],
            ['suffix' => 'TRK', 'sort_order' => 6, 'icon' => 'truck', 'name' => ['ar' => 'تتبع التوريد', 'en' => 'Delivery Tracking'], 'description' => ['ar' => 'متابعة وصول الشحنات.', 'en' => 'Track shipments arrival.']],
        ]);

        $seedLayer('PUR_INV', [
            ['suffix' => 'ENT', 'sort_order' => 1, 'icon' => 'document-duplicate', 'name' => ['ar' => 'تسجيل فاتورة مشتريات', 'en' => 'Purchase Invoice Entry'], 'description' => ['ar' => 'تسجيل فواتير الموردين.', 'en' => 'Record vendor invoices.']],
            ['suffix' => 'MTCH', 'sort_order' => 2, 'icon' => 'scale', 'name' => ['ar' => 'مطابقة الفواتير', 'en' => 'Invoice Matching'], 'description' => ['ar' => 'مقارنة الفاتورة بالاستلام.', 'en' => 'Verify invoice with receipts.']],
            ['suffix' => 'EXP', 'sort_order' => 3, 'icon' => 'plus-circle', 'name' => ['ar' => 'تكاليف إضافية', 'en' => 'Landed Costs'], 'description' => ['ar' => 'توزيع الشحن والجمارك.', 'en' => 'Allocate shipping expenses.']],
            ['suffix' => 'MNG', 'sort_order' => 4, 'icon' => 'list-bullet', 'name' => ['ar' => 'إدارة الفواتير', 'en' => 'Invoice Management'], 'description' => ['ar' => 'متابعة حالات السداد.', 'en' => 'Track payment statuses.']],
            ['suffix' => 'SET', 'sort_order' => 5, 'icon' => 'adjustments-vertical', 'name' => ['ar' => 'إعدادات الفواتير', 'en' => 'Invoice & Tax Settings'], 'description' => ['ar' => 'إعدادات الضرائب للفواتير.', 'en' => 'Configure invoice taxes.']],
            ['suffix' => 'APP', 'sort_order' => 6, 'icon' => 'shield-check', 'name' => ['ar' => 'اعتماد الفواتير', 'en' => 'Invoice Approvals'], 'description' => ['ar' => 'مراجعة واعتماد الفواتير مالياً.', 'en' => 'Financially approve invoices.']],
        ]);

        $seedLayer('PUR_PAY', [
            ['suffix' => 'SCH', 'sort_order' => 1, 'icon' => 'calendar-days', 'name' => ['ar' => 'جدولة المدفوعات', 'en' => 'Payment Scheduling'], 'description' => ['ar' => 'تخطيط مواعيد سداد الفواتير.', 'en' => 'Plan invoice payment dates.']],
            ['suffix' => 'PYM', 'sort_order' => 2, 'icon' => 'banknotes', 'name' => ['ar' => 'أوامر دفع الموردين', 'en' => 'Vendor Payments'], 'description' => ['ar' => 'سندات الصرف للموردين.', 'en' => 'Issue payment vouchers.']],
            ['suffix' => 'APP', 'sort_order' => 3, 'icon' => 'check-circle', 'name' => ['ar' => 'اعتماد المدفوعات', 'en' => 'Payment Approvals'], 'description' => ['ar' => 'اعتماد صرف المبالغ.', 'en' => 'Approve releasing payments.']],
            ['suffix' => 'ADV', 'sort_order' => 4, 'icon' => 'arrow-up-circle', 'name' => ['ar' => 'المدفوعات المقدمة', 'en' => 'Advance Payments'], 'description' => ['ar' => 'تسجيل الدفعات المقدمة.', 'en' => 'Manage vendor pre-payments.']],
            ['suffix' => 'STMT', 'sort_order' => 5, 'icon' => 'document-chart-bar', 'name' => ['ar' => 'كشف حساب مورد', 'en' => 'Vendor Statement'], 'description' => ['ar' => 'حركة المورد المالية.', 'en' => 'View vendor statements.']],
        ]);

        $seedLayer('PUR_RET', [
            ['suffix' => 'CRT', 'sort_order' => 1, 'icon' => 'arrow-uturn-left', 'name' => ['ar' => 'إنشاء طلب مرتجع', 'en' => 'Create Purchase Return'], 'description' => ['ar' => 'رد بضاعة للمورد.', 'en' => 'Return request to vendor.']],
            ['suffix' => 'ISS', 'sort_order' => 2, 'icon' => 'archive-box-arrow-down', 'name' => ['ar' => 'إذن صرف مرتجع', 'en' => 'Return Goods Issue'], 'description' => ['ar' => 'إخراج البضاعة من المخزن.', 'en' => 'Issue goods from warehouse.']],
            ['suffix' => 'DBN', 'sort_order' => 3, 'icon' => 'document-minus', 'name' => ['ar' => 'إشعارات مدينة', 'en' => 'Debit Notes'], 'description' => ['ar' => 'إشعار لتقليل المديونية.', 'en' => 'Issue Debit Notes.']],
            ['suffix' => 'APP', 'sort_order' => 4, 'icon' => 'shield-check', 'name' => ['ar' => 'اعتماد المرتجعات', 'en' => 'Return Approvals'], 'description' => ['ar' => 'دورة اعتماد المرتجع.', 'en' => 'Approval cycle for returns.']],
            ['suffix' => 'HST', 'sort_order' => 5, 'icon' => 'clipboard-document-check', 'name' => ['ar' => 'سجل المرتجعات', 'en' => 'Returns History'], 'description' => ['ar' => 'سجل البضائع المرتجعة.', 'en' => 'Track returned goods history.']],
        ]);

        $seedLayer('PUR_VND', [
            ['suffix' => 'MAS', 'sort_order' => 1, 'icon' => 'user-plus', 'name' => ['ar' => 'السجل الرئيسي للموردين', 'en' => 'Vendor Master'], 'description' => ['ar' => 'إدارة البيانات الأساسية للموردين.', 'en' => 'Manage basic vendor data.']],
            ['suffix' => 'CON', 'sort_order' => 2, 'icon' => 'identification', 'name' => ['ar' => 'جهات اتصال الموردين', 'en' => 'Vendor Contacts'], 'description' => ['ar' => 'الأشخاص المسؤولين للمورد.', 'en' => 'Vendor contact personnel.']],
            ['suffix' => 'CAT', 'sort_order' => 3, 'icon' => 'rectangle-group', 'name' => ['ar' => 'تصنيفات الموردين', 'en' => 'Vendor Categories'], 'description' => ['ar' => 'تنظيم الموردين في مجموعات.', 'en' => 'Organize vendors into groups.']],
            ['suffix' => 'EVL', 'sort_order' => 4, 'icon' => 'star', 'name' => ['ar' => 'تقييم أداء المورد', 'en' => 'Vendor Evaluation'], 'description' => ['ar' => 'تقييم كفاءة المورد.', 'en' => 'System to evaluate vendors.']],
            ['suffix' => 'DOC', 'sort_order' => 5, 'icon' => 'document-duplicate', 'name' => ['ar' => 'وثائق المورد', 'en' => 'Vendor Documents'], 'description' => ['ar' => 'أرشفة السجلات الرسمية.', 'en' => 'Archive vendor documents.']],
            ['suffix' => 'BLK', 'sort_order' => 6, 'icon' => 'no-symbol', 'name' => ['ar' => 'الموردين المحظورين', 'en' => 'Blacklisted Vendors'], 'description' => ['ar' => 'حظر إصدار الأوامر للموردين.', 'en' => 'Block dealing with vendors.']],
        ]);

        // ==========================================
        // 6. المبيعات (SAL)
        // ==========================================
        $seedLayer('SAL_CON', [
            ['suffix' => 'MNG', 'sort_order' => 1, 'icon' => 'document-check', 'name' => ['ar' => 'إدارة عقود البيع', 'en' => 'Sales Contracts'], 'description' => ['ar' => 'اتفاقيات البيع طويلة الأجل.', 'en' => 'Long-term sales agreements.']],
            ['suffix' => 'ITM', 'sort_order' => 2, 'icon' => 'list-bullet', 'name' => ['ar' => 'بنود التعاقد', 'en' => 'Contract Items'], 'description' => ['ar' => 'الأصناف الملتزم بتوريدها.', 'en' => 'Committed delivery items.']],
            ['suffix' => 'PRC', 'sort_order' => 3, 'icon' => 'tag', 'name' => ['ar' => 'قوائم أسعار العقود', 'en' => 'Contract Price Lists'], 'description' => ['ar' => 'الأسعار المتفق عليها للعميل.', 'en' => 'Agreed preferential prices.']],
            ['suffix' => 'TRM', 'sort_order' => 4, 'icon' => 'credit-card', 'name' => ['ar' => 'شروط الدفع والائتمان', 'en' => 'Payment & Credit Terms'], 'description' => ['ar' => 'فترات السداد للعميل.', 'en' => 'Payment periods for customer.']],
            ['suffix' => 'USA', 'sort_order' => 5, 'icon' => 'chart-pie', 'name' => ['ar' => 'تتبع المسحوبات', 'en' => 'Usage Tracking'], 'description' => ['ar' => 'الكميات الموردة فعلياً.', 'en' => 'Track delivered quantities.']],
            ['suffix' => 'DOC', 'sort_order' => 6, 'icon' => 'paper-clip', 'name' => ['ar' => 'مرفقات العقود', 'en' => 'Contract Documents'], 'description' => ['ar' => 'أرشفة النسخ الإلكترونية.', 'en' => 'Archive electronic copies.']],
        ]);

        $seedLayer('SAL_QUO', [
            ['suffix' => 'CRT', 'sort_order' => 1, 'icon' => 'document-plus', 'name' => ['ar' => 'إنشاء عرض سعر', 'en' => 'Create Quotation'], 'description' => ['ar' => 'إعداد عروض أسعار للعملاء.', 'en' => 'Prepare customer quotes.']],
            ['suffix' => 'EXP', 'sort_order' => 2, 'icon' => 'calendar-days', 'name' => ['ar' => 'صلاحية العروض', 'en' => 'Quote Validity'], 'description' => ['ar' => 'سريان العروض وتاريخ الانتهاء.', 'en' => 'Set quote validity periods.']],
            ['suffix' => 'APP', 'sort_order' => 3, 'icon' => 'shield-check', 'name' => ['ar' => 'اعتماد عروض الأسعار', 'en' => 'Quote Approval'], 'description' => ['ar' => 'موافقة الإدارة على الخصومات.', 'en' => 'Management approval for quotes.']],
            ['suffix' => 'REV', 'sort_order' => 4, 'icon' => 'clock', 'name' => ['ar' => 'مراجعات وتعديلات', 'en' => 'Quote Revisions'], 'description' => ['ar' => 'تعديلات عروض الأسعار.', 'en' => 'Track quote revisions.']],
            ['suffix' => 'PRN', 'sort_order' => 5, 'icon' => 'printer', 'name' => ['ar' => 'طباعة العروض', 'en' => 'Print & Export'], 'description' => ['ar' => 'توليد عروض الأسعار.', 'en' => 'Generate professional quotes.']],
            ['suffix' => 'STT', 'sort_order' => 6, 'icon' => 'chart-bar', 'name' => ['ar' => 'حالة العروض', 'en' => 'Quote Status Tracking'], 'description' => ['ar' => 'تحول العروض لطلبات.', 'en' => 'Track quote conversion.']],
        ]);

        $seedLayer('SAL_ORD', [
            ['suffix' => 'CRT', 'sort_order' => 1, 'icon' => 'document-check', 'name' => ['ar' => 'تأكيد أمر بيع', 'en' => 'Confirm Sales Order'], 'description' => ['ar' => 'تحويل العرض لأمر بيع.', 'en' => 'Convert quote to sales order.']],
            ['suffix' => 'RSV', 'sort_order' => 2, 'icon' => 'lock-closed', 'name' => ['ar' => 'حجز المخزون', 'en' => 'Inventory Reservation'], 'description' => ['ar' => 'حجز الكميات آلياً.', 'en' => 'Auto-reserve quantities.']],
            ['suffix' => 'MNG', 'sort_order' => 3, 'icon' => 'queue-list', 'name' => ['ar' => 'إدارة أوامر البيع', 'en' => 'Order Management'], 'description' => ['ar' => 'حالات أوامر البيع.', 'en' => 'Track sales order statuses.']],
            ['suffix' => 'APP', 'sort_order' => 4, 'icon' => 'shield-exclamation', 'name' => ['ar' => 'اعتماد الائتمان', 'en' => 'Credit Approval'], 'description' => ['ar' => 'التحقق من الحد الائتماني.', 'en' => 'Verify credit limits.']],
            ['suffix' => 'SHP', 'sort_order' => 5, 'icon' => 'shopping-bag', 'name' => ['ar' => 'تجهيز الشحنات', 'en' => 'Picking & Packing'], 'description' => ['ar' => 'تجهيز وتغليف البضائع.', 'en' => 'Picking and packing goods.']],
            ['suffix' => 'AMD', 'sort_order' => 6, 'icon' => 'pencil-square', 'name' => ['ar' => 'تعديل أوامر البيع', 'en' => 'Order Amendment'], 'description' => ['ar' => 'التعديلات على الطلبات.', 'en' => 'Amend confirmed orders.']],
        ]);

        $seedLayer('SAL_INV', [
            ['suffix' => 'GEN', 'sort_order' => 1, 'icon' => 'document-duplicate', 'name' => ['ar' => 'توليد فاتورة مبيعات', 'en' => 'Generate Invoice'], 'description' => ['ar' => 'إصدار الفواتير الضريبية.', 'en' => 'Convert to tax invoices.']],
            ['suffix' => 'EINV', 'sort_order' => 2, 'icon' => 'globe-alt', 'name' => ['ar' => 'الفاتورة الإلكترونية', 'en' => 'E-Invoicing'], 'description' => ['ar' => 'الربط مع الضرائب (API).', 'en' => 'Integrate with tax portals.']],
            ['suffix' => 'MNG', 'sort_order' => 3, 'icon' => 'list-bullet', 'name' => ['ar' => 'إدارة الفواتير', 'en' => 'Invoice Management'], 'description' => ['ar' => 'سجلات الفواتير المعتمدة.', 'en' => 'Track approved invoices.']],
            ['suffix' => 'APP', 'sort_order' => 4, 'icon' => 'shield-check', 'name' => ['ar' => 'اعتماد الفواتير', 'en' => 'Invoice Approvals'], 'description' => ['ar' => 'المراجعة المحاسبية للفواتير.', 'en' => 'Accounting review of invoices.']],
            ['suffix' => 'SET', 'sort_order' => 5, 'icon' => 'cog-8-tooth', 'name' => ['ar' => 'إعدادات الفواتير', 'en' => 'Invoice Settings'], 'description' => ['ar' => 'قوالب الطباعة والتسلسل.', 'en' => 'Configure invoice templates.']],
        ]);

        $seedLayer('SAL_COL', [
            ['suffix' => 'RCP', 'sort_order' => 1, 'icon' => 'banknotes', 'name' => ['ar' => 'سندات القبض', 'en' => 'Receipt Vouchers'], 'description' => ['ar' => 'سندات استلام المبالغ.', 'en' => 'Issue receipt vouchers.']],
            ['suffix' => 'AGN', 'sort_order' => 2, 'icon' => 'chart-bar-square', 'name' => ['ar' => 'أعمار الديون', 'en' => 'AR Aging Report'], 'description' => ['ar' => 'مديونيات العملاء المتأخرة.', 'en' => 'Overdue customer debts.']],
            ['suffix' => 'REM', 'sort_order' => 3, 'icon' => 'bell-alert', 'name' => ['ar' => 'مطالبات التحصيل', 'en' => 'Collection Reminders'], 'description' => ['ar' => 'إخطارات السداد للعملاء.', 'en' => 'Send payment notifications.']],
            ['suffix' => 'STL', 'sort_order' => 4, 'icon' => 'scale', 'name' => ['ar' => 'تسوية الحسابات', 'en' => 'Account Settlement'], 'description' => ['ar' => 'التسويات والخصومات.', 'en' => 'Financial settlements.']],
            ['suffix' => 'STMT', 'sort_order' => 5, 'icon' => 'document-chart-bar', 'name' => ['ar' => 'كشف حساب عميل', 'en' => 'Customer Statement'], 'description' => ['ar' => 'حركة العميل والأرصدة.', 'en' => 'Customer financial statements.']],
        ]);

        $seedLayer('SAL_POS', [
            ['suffix' => 'REG', 'sort_order' => 1, 'icon' => 'computer-desktop', 'name' => ['ar' => 'شاشة الكاشير السريعة', 'en' => 'POS Register'], 'description' => ['ar' => 'واجهة البيع المباشر.', 'en' => 'Direct POS interface.']],
            ['suffix' => 'SES', 'sort_order' => 2, 'icon' => 'key', 'name' => ['ar' => 'إدارة الورديات', 'en' => 'Shift Management'], 'description' => ['ar' => 'إغلاق فترات البيع.', 'en' => 'Manage POS shifts.']],
            ['suffix' => 'PYM', 'sort_order' => 3, 'icon' => 'credit-card', 'name' => ['ar' => 'الدفع المتعدد', 'en' => 'Quick Payment'], 'description' => ['ar' => 'الدفع بالبطاقات أو النقد.', 'en' => 'Manage card/cash payments.']],
            ['suffix' => 'RET', 'sort_order' => 4, 'icon' => 'arrow-uturn-left', 'name' => ['ar' => 'مرتجع نقاط البيع', 'en' => 'POS Returns'], 'description' => ['ar' => 'المرتجعات من شاشة البيع.', 'en' => 'Process POS returns.']],
            ['suffix' => 'XRC', 'sort_order' => 5, 'icon' => 'calculator', 'name' => ['ar' => 'تقارير الجرد (Z-Report)', 'en' => 'End of Day Reports'], 'description' => ['ar' => 'إيرادات اليوم ومطابقة النقدية.', 'en' => 'End of day Z-Report.']],
            ['suffix' => 'SET', 'sort_order' => 6, 'icon' => 'cog', 'name' => ['ar' => 'إعدادات أجهزة النقطة', 'en' => 'POS Device Settings'], 'description' => ['ar' => 'إعدادات الطابعات والأدراج.', 'en' => 'Configure POS hardware.']],
        ]);

        // ==========================================
        // 7. إدارة علاقات العملاء (CRM) - [تم إضافته حصرياً بناءً على هيكل السيستم]
        // ==========================================
        $seedLayer('CRM_LD', [
            ['suffix' => 'REG', 'sort_order' => 1, 'icon' => 'user-plus', 'name' => ['ar' => 'تسجيل العملاء المحتملين', 'en' => 'Register Leads'], 'description' => ['ar' => 'إدخال بيانات العملاء الجدد.', 'en' => 'Enter data for new leads.']],
            ['suffix' => 'FLW', 'sort_order' => 2, 'icon' => 'arrow-path', 'name' => ['ar' => 'متابعة العملاء', 'en' => 'Leads Follow-up'], 'description' => ['ar' => 'جدولة وتتبع الاتصالات.', 'en' => 'Schedule and track calls.']],
            ['suffix' => 'CNV', 'sort_order' => 3, 'icon' => 'check-badge', 'name' => ['ar' => 'تحويل العملاء', 'en' => 'Convert Leads'], 'description' => ['ar' => 'تحويل لفرصة فعلية.', 'en' => 'Convert lead to opportunity.']],
        ]);

        $seedLayer('CRM_OPP', [
            ['suffix' => 'PIP', 'sort_order' => 1, 'icon' => 'chart-bar', 'name' => ['ar' => 'مسار المبيعات (Pipeline)', 'en' => 'Sales Pipeline'], 'description' => ['ar' => 'مراحل البيع المختلفة.', 'en' => 'View opportunities stages.']],
            ['suffix' => 'WON', 'sort_order' => 2, 'icon' => 'trophy', 'name' => ['ar' => 'الفرص الرابحة', 'en' => 'Won Opportunities'], 'description' => ['ar' => 'سجل الصفقات الناجحة.', 'en' => 'Log of successfully closed deals.']],
            ['suffix' => 'LST', 'sort_order' => 3, 'icon' => 'x-circle', 'name' => ['ar' => 'الفرص الخاسرة', 'en' => 'Lost Opportunities'], 'description' => ['ar' => 'تحليل أسباب الخسارة.', 'en' => 'Analyze lost deals reasons.']],
        ]);

        $seedLayer('CRM_ACT', [
            ['suffix' => 'CAL', 'sort_order' => 1, 'icon' => 'calendar', 'name' => ['ar' => 'تقويم المبيعات', 'en' => 'Sales Calendar'], 'description' => ['ar' => 'جدولة اجتماعات الفريق.', 'en' => 'Schedule sales meetings.']],
            ['suffix' => 'LOG', 'sort_order' => 2, 'icon' => 'phone', 'name' => ['ar' => 'سجل المكالمات', 'en' => 'Call Logs'], 'description' => ['ar' => 'توثيق وتتبع المكالمات.', 'en' => 'Document and track calls.']],
        ]);

        $seedLayer('CRM_CMP', [
            ['suffix' => 'CRT', 'sort_order' => 1, 'icon' => 'megaphone', 'name' => ['ar' => 'إطلاق حملة', 'en' => 'Create Campaign'], 'description' => ['ar' => 'إطلاق حملات مستهدفة.', 'en' => 'Launch targeted campaigns.']],
            ['suffix' => 'ROI', 'sort_order' => 2, 'icon' => 'chart-pie', 'name' => ['ar' => 'تحليل العائد (ROI)', 'en' => 'ROI Analysis'], 'description' => ['ar' => 'مقارنة التكلفة بالإيراد.', 'en' => 'Measure campaign success.']],
        ]);

        $seedLayer('CRM_CST', [
            ['suffix' => 'DIR', 'sort_order' => 1, 'icon' => 'users', 'name' => ['ar' => 'دليل العملاء', 'en' => 'Customers Directory'], 'description' => ['ar' => 'قاعدة العملاء الفعليين.', 'en' => 'Central base for actual customers.']],
            ['suffix' => 'VIP', 'sort_order' => 2, 'icon' => 'star', 'name' => ['ar' => 'برامج الولاء', 'en' => 'Loyalty Programs'], 'description' => ['ar' => 'نقاط الولاء وعملاء الـ VIP.', 'en' => 'Manage loyalty points.']],
        ]);

        // ==========================================
        // 8. المشاريع (PROJ)
        // ==========================================
        $seedLayer('PRJ_MST', [
            ['suffix' => 'CAT', 'sort_order' => 1, 'icon' => 'folder-open', 'name' => ['ar' => 'تصنيفات المشاريع', 'en' => 'Project Categories'], 'description' => ['ar' => 'تنظيم المشاريع في مجموعات.', 'en' => 'Organize projects into groups.']],
            ['suffix' => 'TYP', 'sort_order' => 2, 'icon' => 'rectangle-stack', 'name' => ['ar' => 'أنواع المشاريع', 'en' => 'Project Types'], 'description' => ['ar' => 'طبيعة العمل الفنية.', 'en' => 'Define technical nature.']],
            ['suffix' => 'MST', 'sort_order' => 3, 'icon' => 'building-office-2', 'name' => ['ar' => 'دليل المشاريع', 'en' => 'Project Master'], 'description' => ['ar' => 'السجل المركزي للمشاريع.', 'en' => 'Central record for projects.']],
            ['suffix' => 'SET', 'sort_order' => 4, 'icon' => 'adjustments-horizontal', 'name' => ['ar' => 'إعدادات المشاريع', 'en' => 'Project Settings'], 'description' => ['ar' => 'ضبط معايير العمل والترقيم.', 'en' => 'Configure work standards.']],
            ['suffix' => 'STD', 'sort_order' => 5, 'icon' => 'magnifying-glass-circle', 'name' => ['ar' => 'دراسة المشاريع', 'en' => 'Project Feasibility'], 'description' => ['ar' => 'الدراسات الفنية والمالية.', 'en' => 'Initial feasibility studies.']],
        ]);

        $seedLayer('PRJ_PLN', [
            ['suffix' => 'WBS', 'sort_order' => 1, 'icon' => 'list-bullet', 'name' => ['ar' => 'هيكل تجزئة العمل (WBS)', 'en' => 'Work Breakdown Structure'], 'description' => ['ar' => 'تقسيم المشروع لمراحل.', 'en' => 'Divide project into phases.']],
            ['suffix' => 'GNT', 'sort_order' => 2, 'icon' => 'chart-bar', 'name' => ['ar' => 'مخطط جانت', 'en' => 'Gantt Chart'], 'description' => ['ar' => 'جدول زمني مرئي للمهام.', 'en' => 'Visual timeline representation.']],
            ['suffix' => 'MLS', 'sort_order' => 3, 'icon' => 'flag', 'name' => ['ar' => 'المعالم الرئيسية', 'en' => 'Project Milestones'], 'description' => ['ar' => 'نقاط الإنجاز الكبرى.', 'en' => 'Major achievement points.']],
            ['suffix' => 'SCH', 'sort_order' => 4, 'icon' => 'calendar-days', 'name' => ['ar' => 'الجدول الزمني', 'en' => 'Project Schedule'], 'description' => ['ar' => 'التواريخ المخططة والفعلية.', 'en' => 'Planned vs actual dates.']],
            ['suffix' => 'CRT', 'sort_order' => 5, 'icon' => 'exclamation-triangle', 'name' => ['ar' => 'المسار الحرج', 'en' => 'Critical Path Analysis'], 'description' => ['ar' => 'المهام المؤثرة على تاريخ الانتهاء.', 'en' => 'Critical tasks impacting deadline.']],
        ]);

        $seedLayer('PRJ_RES', [
            ['suffix' => 'STF', 'sort_order' => 1, 'icon' => 'user-group', 'name' => ['ar' => 'تخصيص العمالة', 'en' => 'Staff Allocation'], 'description' => ['ar' => 'تعيين الفرق لمهام المشروع.', 'en' => 'Assign teams to tasks.']],
            ['suffix' => 'EQP', 'sort_order' => 2, 'icon' => 'truck', 'name' => ['ar' => 'المعدات', 'en' => 'Equipment Dispatch'], 'description' => ['ar' => 'حركة المعدات لمواقع العمل.', 'en' => 'Schedule equipment movement.']],
            ['suffix' => 'MAT', 'sort_order' => 3, 'icon' => 'cube-transparent', 'name' => ['ar' => 'مواد المشروع', 'en' => 'Material Allocation'], 'description' => ['ar' => 'كميات المواد للمهام.', 'en' => 'Link material quantities to tasks.']],
            ['suffix' => 'UTL', 'sort_order' => 4, 'icon' => 'chart-pie', 'name' => ['ar' => 'استهلاك الموارد', 'en' => 'Resource Utilization'], 'description' => ['ar' => 'كفاءة الموارد وتقليل التعطل.', 'en' => 'Measure resource efficiency.']],
            ['suffix' => 'REL', 'sort_order' => 5, 'icon' => 'user-minus', 'name' => ['ar' => 'إخلاء الموارد', 'en' => 'Resource Release'], 'description' => ['ar' => 'إنهاء ارتباط المورد بالمهمة.', 'en' => 'Release resource from task.']],
        ]);

        $seedLayer('PRJ_CST', [
            ['suffix' => 'BGT', 'sort_order' => 1, 'icon' => 'calculator', 'name' => ['ar' => 'ميزانية المشروع', 'en' => 'Project Budgeting'], 'description' => ['ar' => 'الميزانيات التقديرية.', 'en' => 'Prepare and estimate budgets.']],
            ['suffix' => 'ACT', 'sort_order' => 2, 'icon' => 'currency-dollar', 'name' => ['ar' => 'التكاليف الفعلية', 'en' => 'Actual Costs Tracking'], 'description' => ['ar' => 'المصاريف المباشرة وغير المباشرة.', 'en' => 'Collect all actual expenses.']],
            ['suffix' => 'VAR', 'sort_order' => 3, 'icon' => 'chart-pie', 'name' => ['ar' => 'انحراف الميزانية', 'en' => 'Budget Variance'], 'description' => ['ar' => 'مقارنة الفعلي بالمخطط.', 'en' => 'Compare actual costs with plan.']],
            ['suffix' => 'EVM', 'sort_order' => 4, 'icon' => 'presentation-chart-line', 'name' => ['ar' => 'القيمة المكتسبة', 'en' => 'Earned Value Analysis'], 'description' => ['ar' => 'كفاءة الأداء المالي والزمني.', 'en' => 'Measure performance efficiency.']],
            ['suffix' => 'DIR', 'sort_order' => 5, 'icon' => 'credit-card', 'name' => ['ar' => 'المصاريف المباشرة', 'en' => 'Direct Expenses Management'], 'description' => ['ar' => 'المصاريف النثرية في المواقع.', 'en' => 'Track daily direct expenses.']],
        ]);

        $seedLayer('PRJ_TSK', [
            ['suffix' => 'LST', 'sort_order' => 1, 'icon' => 'clipboard-document-list', 'name' => ['ar' => 'قائمة المهام', 'en' => 'My Task List'], 'description' => ['ar' => 'إدارة المهام المسندة للفريق.', 'en' => 'Manage assigned tasks.']],
            ['suffix' => 'TMS', 'sort_order' => 2, 'icon' => 'clock', 'name' => ['ar' => 'سجلات الوقت', 'en' => 'Timesheets'], 'description' => ['ar' => 'الساعات الفعلية المستغرقة.', 'en' => 'Record actual hours spent.']],
            ['suffix' => 'PRG', 'sort_order' => 3, 'icon' => 'arrow-trending-up', 'name' => ['ar' => 'نسب الإنجاز', 'en' => 'Progress Tracking'], 'description' => ['ar' => 'التقدم الفعلي مقابل المخطط.', 'en' => 'Update actual task progress.']],
            ['suffix' => 'WRK', 'sort_order' => 4, 'icon' => 'document-text', 'name' => ['ar' => 'تقارير الإنجاز', 'en' => 'Daily Work Reports'], 'description' => ['ar' => 'أحداث العمل اليومية في المواقع.', 'en' => 'Document daily work events.']],
            ['suffix' => 'REV', 'sort_order' => 5, 'icon' => 'check-badge', 'name' => ['ar' => 'اعتماد الإنجاز', 'en' => 'Task Approval'], 'description' => ['ar' => 'الاعتماد الفني للمهام المنجزة.', 'en' => 'Approval for completed tasks.']],
        ]);

        $seedLayer('PRJ_DOC', [
            ['suffix' => 'DWG', 'sort_order' => 1, 'icon' => 'map', 'name' => ['ar' => 'المخططات', 'en' => 'Engineering Drawings'], 'description' => ['ar' => 'المخططات الهندسية والفنية.', 'en' => 'Archive engineering drawings.']],
            ['suffix' => 'CON', 'sort_order' => 2, 'icon' => 'document-check', 'name' => ['ar' => 'وثائق العقود', 'en' => 'Project Contracts'], 'description' => ['ar' => 'العقود مع العملاء والمقاولين.', 'en' => 'Save signed contracts.']],
            ['suffix' => 'IMG', 'sort_order' => 3, 'icon' => 'camera', 'name' => ['ar' => 'توثيق الموقع', 'en' => 'Site Documentation'], 'description' => ['ar' => 'مكتبة صور مراحل الإنجاز.', 'en' => 'Photo library of progress.']],
            ['suffix' => 'SUB', 'sort_order' => 4, 'icon' => 'paper-airplane', 'name' => ['ar' => 'التقديمات (Submittals)', 'en' => 'Project Submittals'], 'description' => ['ar' => 'طلبات اعتماد المواد والمخططات.', 'en' => 'Track material approval requests.']],
            ['suffix' => 'PRM', 'sort_order' => 5, 'icon' => 'identification', 'name' => ['ar' => 'التصاريح', 'en' => 'Permits & Licenses'], 'description' => ['ar' => 'التراخيص القانونية وتصاريح العمل.', 'en' => 'Manage work permits.']],
        ]);
    }
}
