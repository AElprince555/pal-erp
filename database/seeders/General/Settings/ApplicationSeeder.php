<?php

namespace Database\Seeders\General\Settings;

use App\Models\Module;
use Illuminate\Database\Seeder;

class ApplicationSeeder extends Seeder
{
    public function run(): void
    {
        // دالة مساعدة مع إضافة حقل الوصف (Description)
        $seedLayer = function ($subModuleCode, $apps) {
            $parent = Module::where('code', $subModuleCode)->first();
            if ($parent) {
                foreach ($apps as $app) {
                    Module::create([
                        'parent_id' => $parent->id,
                        'code' => $parent->code . '_' . $app['suffix'],
                        'name' => $app['name'],
                        'description' => $app['description'], // إضافة الوصف هنا
                        'type' => 'app',
                        'sort_order' => $app['sort_order'],
                    ]);
                }
            }
        };

        // 1. الأستاذ العام (FIN_GL)
        $seedLayer('FIN_GL', [
            ['suffix' => 'GRP', 'sort_order' => 1, 'name' => ['ar' => 'مجموعات الحسابات', 'en' => 'Account Groups'], 'description' => ['ar' => 'تصنيف الحسابات إلى مجموعات (أصول، خصوم، إلخ).', 'en' => 'Categorize accounts into groups (Assets, Liabilities, etc.).']],
            ['suffix' => 'ACC', 'sort_order' => 2, 'name' => ['ar' => 'الحسابات', 'en' => 'Accounts'], 'description' => ['ar' => 'إدارة وتعريف الحسابات المالية التفصيلية.', 'en' => 'Manage and define detailed financial accounts.']],
            ['suffix' => 'COA', 'sort_order' => 3, 'name' => ['ar' => 'دليل الحسابات (الشجرة)', 'en' => 'Chart of Accounts'], 'description' => ['ar' => 'عرض شجري لكافة الحسابات المالية للمنشأة.', 'en' => 'Tree view of all financial accounts of the entity.']],
            ['suffix' => 'BKS', 'sort_order' => 4, 'name' => ['ar' => 'تعريف دفاتر اليومية', 'en' => 'Books Setup'], 'description' => ['ar' => 'إعداد دفاتر اليومية المختلفة (صندوق، بنوك، مشتريات).', 'en' => 'Setup different journal books (Cash, Banks, Purchases).']],
            ['suffix' => 'JRN', 'sort_order' => 5, 'name' => ['ar' => 'قيود اليومية اليدوية', 'en' => 'Journal Vouchers'], 'description' => ['ar' => 'إدخال ومراجعة قيود اليومية اليدوية.', 'en' => 'Entry and review of manual journal vouchers.']],
            ['suffix' => 'AUT', 'sort_order' => 6, 'name' => ['ar' => 'مراجعة القيود التلقائية', 'en' => 'Automation Review'], 'description' => ['ar' => 'متابعة القيود المولدة آلياً من الأنظمة الأخرى.', 'en' => 'Monitor journals automatically generated from other modules.']],
            ['suffix' => 'AUD', 'sort_order' => 7, 'name' => ['ar' => 'التدقيق الداخلي', 'en' => 'Internal Audit'], 'description' => ['ar' => 'أدوات مراجعة الحركات المالية والتحقق من صحتها.', 'en' => 'Tools for reviewing financial transactions and verifying accuracy.']],
            ['suffix' => 'CST', 'sort_order' => 8, 'name' => ['ar' => 'مراكز التكلفة', 'en' => 'Cost Centers'], 'description' => ['ar' => 'تحليل المصاريف والإيرادات بناءً على الإدارات أو المشاريع.', 'en' => 'Analyze expenses and revenues based on departments or projects.']],
            ['suffix' => 'SET', 'sort_order' => 9, 'name' => ['ar' => 'إعدادات الأستاذ العام', 'en' => 'GL Settings'], 'description' => ['ar' => 'ضبط الخيارات المتقدمة للأستاذ العام والربط المحاسبي.', 'en' => 'Configure advanced GL options and accounting integration.']],
            ['suffix' => 'PRD', 'sort_order' => 10, 'name' => ['ar' => 'الفترات والسنوات المالية', 'en' => 'Fiscal Periods'], 'description' => ['ar' => 'إدارة وإغلاق الشهور والسنوات المالية.', 'en' => 'Manage and close fiscal months and years.']],
        ]);

        // 2. حسابات الموردين (FIN_AP)
        $seedLayer('FIN_AP', [
            ['suffix' => 'CAT', 'sort_order' => 1, 'name' => ['ar' => 'تصنيفات الموردين', 'en' => 'Vendor Categories'], 'description' => ['ar' => 'تقسيم الموردين إلى فئات (محلي، خارجي، إلخ).', 'en' => 'Divide vendors into categories (Local, International, etc.).']],
            ['suffix' => 'VND', 'sort_order' => 2, 'name' => ['ar' => 'بيانات الموردين المالية', 'en' => 'Vendor Finance'], 'description' => ['ar' => 'إدارة الأرصدة الافتتاحية والشروط المالية لكل مورد.', 'en' => 'Manage opening balances and financial terms for each vendor.']],
            ['suffix' => 'INV', 'sort_order' => 3, 'name' => ['ar' => 'فواتير الموردين', 'en' => 'Vendor Invoices'], 'description' => ['ar' => 'إدخال فواتير المشتريات ومراجعة استحقاقاتها.', 'en' => 'Enter purchase invoices and review their due dates.']],
            ['suffix' => 'DEB', 'sort_order' => 4, 'name' => ['ar' => 'الإشعارات المدينة', 'en' => 'Debit Notes'], 'description' => ['ar' => 'إدارة مرتجعات المشتريات والتسويات المدينة للموردين.', 'en' => 'Manage purchase returns and debit adjustments for vendors.']],
            ['suffix' => 'PAY', 'sort_order' => 5, 'name' => ['ar' => 'سداد المدفوعات', 'en' => 'Vendor Payments'], 'description' => ['ar' => 'إصدار أوامر الدفع وسداد مستحقات الموردين.', 'en' => 'Issue payment vouchers and settle vendor dues.']],
            ['suffix' => 'STL', 'sort_order' => 6, 'name' => ['ar' => 'تسوية المستحقات', 'en' => 'Settlements'], 'description' => ['ar' => 'مطابقة الفواتير مع الدفعات المسددة.', 'en' => 'Match invoices with paid amounts.']],
            ['suffix' => 'AGE', 'sort_order' => 7, 'name' => ['ar' => 'أعمار الديون', 'en' => 'AP Aging'], 'description' => ['ar' => 'تقرير يوضح الفترات الزمنية للديون المستحقة للموردين.', 'en' => 'Report showing the time periods of outstanding vendor debts.']],
            ['suffix' => 'RCN', 'sort_order' => 8, 'name' => ['ar' => 'مطابقة حسابات الموردين', 'en' => 'Reconciliation'], 'description' => ['ar' => 'مطابقة كشوف حسابات الموردين مع سجلات الشركة.', 'en' => 'Reconcile vendor statements with company records.']],
            ['suffix' => 'SET', 'sort_order' => 9, 'name' => ['ar' => 'إعدادات حسابات الموردين', 'en' => 'AP Settings'], 'description' => ['ar' => 'إعدادات طرق الدفع والربط المالي للموردين.', 'en' => 'Configure payment methods and financial linking for vendors.']],
        ]);

        // 3. حسابات العملاء (FIN_AR)
        $seedLayer('FIN_AR', [
            ['suffix' => 'CAT', 'sort_order' => 1, 'name' => ['ar' => 'تصنيفات العملاء', 'en' => 'Customer Categories'], 'description' => ['ar' => 'تصنيف العملاء بناءً على حجم التعامل أو المنطقة.', 'en' => 'Classify customers based on business volume or region.']],
            ['suffix' => 'CST', 'sort_order' => 2, 'name' => ['ar' => 'بيانات العملاء المالية', 'en' => 'Customer Finance'], 'description' => ['ar' => 'إدارة الائتمان والأرصدة والشروط المالية للعملاء.', 'en' => 'Manage credit, balances, and financial terms for customers.']],
            ['suffix' => 'INV', 'sort_order' => 3, 'name' => ['ar' => 'فواتير العملاء', 'en' => 'Customer Invoices'], 'description' => ['ar' => 'إصدار فواتير المبيعات الآجلة والنقدية.', 'en' => 'Issue credit and cash sales invoices.']],
            ['suffix' => 'CRD', 'sort_order' => 4, 'name' => ['ar' => 'الإشعارات الدائنة', 'en' => 'Credit Notes'], 'description' => ['ar' => 'معالجة مرتجعات المبيعات والخصومات الممنوحة.', 'en' => 'Process sales returns and granted discounts.']],
            ['suffix' => 'COL', 'sort_order' => 5, 'name' => ['ar' => 'تحصيل المقبوضات', 'en' => 'Customer Receipts'], 'description' => ['ar' => 'إثبات تحصيل المبالغ من العملاء (كاش، شيكات، تحويل).', 'en' => 'Record collection of amounts from customers (Cash, Cheques, Transfer).']],
            ['suffix' => 'STL', 'sort_order' => 6, 'name' => ['ar' => 'تسوية التحصيلات', 'en' => 'Settlements'], 'description' => ['ar' => 'ربط سندات القبض بالفواتير المفتوحة للعميل.', 'en' => 'Link receipt vouchers with open customer invoices.']],
            ['suffix' => 'AGE', 'sort_order' => 7, 'name' => ['ar' => 'أعمار الديون', 'en' => 'AR Aging'], 'description' => ['ar' => 'تحليل مديونيات العملاء المتأخرة حسب المدة.', 'en' => 'Analyze overdue customer receivables by period.']],
            ['suffix' => 'RCN', 'sort_order' => 8, 'name' => ['ar' => 'مطابقة حسابات العملاء', 'en' => 'Reconciliation'], 'description' => ['ar' => 'مطابقة رصيد العميل دفترياً مع كشف حسابه.', 'en' => 'Match customer balance with their statement.']],
            ['suffix' => 'SET', 'sort_order' => 9, 'name' => ['ar' => 'إعدادات حسابات العملاء', 'en' => 'AR Settings'], 'description' => ['ar' => 'إعدادات شروط الائتمان والربط المالي للعملاء.', 'en' => 'Configure credit terms and financial linking for customers.']],
        ]);

        // 4. البنوك والمصارف (FIN_BNK)
        $seedLayer('FIN_BNK', [
            ['suffix' => 'ACC', 'sort_order' => 1, 'name' => ['ar' => 'حسابات البنوك', 'en' => 'Bank Accounts'], 'description' => ['ar' => 'تعريف الحسابات البنكية والآيبان والعملات.', 'en' => 'Define bank accounts, IBAN, and currencies.']],
            ['suffix' => 'BKS', 'sort_order' => 2, 'name' => ['ar' => 'إدارة دفاتر الشيكات', 'en' => 'Cheque Books Setup'], 'description' => ['ar' => 'تتبع دفاتر الشيكات الصادرة من البنوك.', 'en' => 'Track cheque books issued from banks.']],
            ['suffix' => 'CHQ', 'sort_order' => 3, 'name' => ['ar' => 'أوراق القبض والدفع (الشيكات)', 'en' => 'Cheques Life Cycle'], 'description' => ['ar' => 'متابعة دورة حياة الشيك (استلام، تحصيل، رفض).', 'en' => 'Follow up on the cheque life cycle (Receipt, Collection, Rejection).']],
            ['suffix' => 'DIR', 'sort_order' => 4, 'name' => ['ar' => 'حركات البنك المباشرة', 'en' => 'Direct Bank Transactions'], 'description' => ['ar' => 'إثبات الإيداعات والسحوبات والعمولات البنكية المباشرة.', 'en' => 'Record direct deposits, withdrawals, and bank commissions.']],
            ['suffix' => 'TRF', 'sort_order' => 5, 'name' => ['ar' => 'التحويلات البنكية الداخلية', 'en' => 'Internal Bank Transfers'], 'description' => ['ar' => 'إدارة التحويلات المالية بين حسابات الشركة البنكية.', 'en' => 'Manage money transfers between company bank accounts.']],
            ['suffix' => 'EXT', 'sort_order' => 6, 'name' => ['ar' => 'مراجعة حركات الأنظمة', 'en' => 'System Integration Review'], 'description' => ['ar' => 'متابعة حركات البنوك القادمة من الموديولات الأخرى.', 'en' => 'Monitor bank transactions coming from other modules.']],
            ['suffix' => 'RCN', 'sort_order' => 7, 'name' => ['ar' => 'المطابقة البنكية', 'en' => 'Bank Reconciliation'], 'description' => ['ar' => 'مطابقة كشف الحساب البنكي الفعلي مع السيستم.', 'en' => 'Reconcile actual bank statement with the system.']],
            ['suffix' => 'SET', 'sort_order' => 8, 'name' => ['ar' => 'إعدادات موديول البنوك', 'en' => 'Bank Settings'], 'description' => ['ar' => 'ضبط حسابات الوساطة والعمولات البنكية.', 'en' => 'Configure clearing accounts and bank commissions.']],
        ]);

        // 5. الخزينة والنقدية (FIN_CSH)
        $seedLayer('FIN_CSH', [
            ['suffix' => 'BOX', 'sort_order' => 1, 'name' => ['ar' => 'تعريف الخزائن', 'en' => 'Cash Boxes Setup'], 'description' => ['ar' => 'تعريف الخزائن النقدية الرئيسية والفرعية.', 'en' => 'Define main and sub cash boxes.']],
            ['suffix' => 'MOV', 'sort_order' => 2, 'name' => ['ar' => 'حركات الخزينة المباشرة', 'en' => 'Direct Cash Movements'], 'description' => ['ar' => 'إدارة عمليات القبض والصرف النقدي المباشر.', 'en' => 'Manage direct cash receipt and payment operations.']],
            ['suffix' => 'TRF', 'sort_order' => 3, 'name' => ['ar' => 'تحويلات (خزنة/بنك)', 'en' => 'Cash-Bank Transfers'], 'description' => ['ar' => 'توريد الكاش للبنك أو سحب نقدية لتغذية الخزينة.', 'en' => 'Deposit cash to bank or withdraw cash to replenish the box.']],
            ['suffix' => 'JRD', 'sort_order' => 4, 'name' => ['ar' => 'محاضر جرد الخزينة', 'en' => 'Cash Physical Audit'], 'description' => ['ar' => 'إثبات الجرد الفعلي للنقدية ومعالجة الفروقات.', 'en' => 'Record actual cash count and handle variances.']],
            ['suffix' => 'EXT', 'sort_order' => 5, 'name' => ['ar' => 'مراجعة حركات الأنظمة', 'en' => 'Cash Integration Review'], 'description' => ['ar' => 'مراجعة حركات الكاش الواردة من المبيعات (POS).', 'en' => 'Review cash transactions from sales (POS).']],
            ['suffix' => 'SET', 'sort_order' => 6, 'name' => ['ar' => 'إعدادات موديول الخزينة', 'en' => 'Cash Settings'], 'description' => ['ar' => 'ضبط صلاحيات أمناء الصندوق والربط المحاسبي.', 'en' => 'Configure cashiers permissions and accounting integration.']],
        ]);

        // 6. العهد والأمانات (FIN_FND)
        $seedLayer('FIN_FND', [
            ['suffix' => 'REQ', 'sort_order' => 1, 'name' => ['ar' => 'طلبات عهد الموظفين', 'en' => 'Petty Cash Requests'], 'description' => ['ar' => 'إدارة طلبات صرف العهد النقدية للموظفين.', 'en' => 'Manage employee petty cash disbursement requests.']],
            ['suffix' => 'STL_DIR', 'sort_order' => 2, 'name' => ['ar' => 'تسويات عهد مباشرة', 'en' => 'Direct Fund Settlements'], 'description' => ['ar' => 'إدخال فواتير المصاريف لتسوية عهدة الموظف يدوياً.', 'en' => 'Enter expense invoices to settle employee funds manually.']],
            ['suffix' => 'STL_EXT', 'sort_order' => 3, 'name' => ['ar' => 'تسويات عهد من موديولات خارجية', 'en' => 'External System Settlements'], 'description' => ['ar' => 'اعتماد تسوية العهد بناءً على حركات المشتريات أو السفر.', 'en' => 'Approve fund settlement based on purchase or travel transactions.']],
            ['suffix' => 'SET', 'sort_order' => 4, 'name' => ['ar' => 'إعدادات موديول العهد', 'en' => 'Fund Settings'], 'description' => ['ar' => 'تحديد أنواع المصاريف وحسابات العهد الوسيطة.', 'en' => 'Define expense types and intermediate fund accounts.']],
        ]);

        // 7. الأصول الثابتة (FIN_AST)
        $seedLayer('FIN_AST', [
            ['suffix' => 'CAT', 'sort_order' => 1, 'name' => ['ar' => 'تصنيفات ومجموعات الأصول', 'en' => 'Asset Categories'], 'description' => ['ar' => 'تعريف فئات الأصول ونسب إهلاكها.', 'en' => 'Define asset categories and their depreciation rates.']],
            ['suffix' => 'REG', 'sort_order' => 2, 'name' => ['ar' => 'سجل الأصول الثابتة', 'en' => 'Asset Register'], 'description' => ['ar' => 'قاعدة بيانات شاملة لكافة الأصول المملوكة للمنشأة.', 'en' => 'Comprehensive database of all assets owned by the entity.']],
            ['suffix' => 'DEP', 'sort_order' => 3, 'name' => ['ar' => 'عمليات الإهلاك الدوري', 'en' => 'Depreciation Processing'], 'description' => ['ar' => 'تشغيل قيود الإهلاك الشهري أو السنوي آلياً.', 'en' => 'Automatically run monthly or annual depreciation entries.']],
            ['suffix' => 'MOV', 'sort_order' => 4, 'name' => ['ar' => 'حركات وتحويلات الأصول', 'en' => 'Asset Movements'], 'description' => ['ar' => 'نقل عهدة الأصول بين الموظفين أو الفروع.', 'en' => 'Transfer asset custody between employees or branches.']],
            ['suffix' => 'MAI', 'sort_order' => 5, 'name' => ['ar' => 'صيانة وتحسين الأصول', 'en' => 'Asset Maintenance'], 'description' => ['ar' => 'تسجيل تكاليف الصيانة الدورية والرأسمالية للأصل.', 'en' => 'Record periodic and capital maintenance costs for the asset.']],
            ['suffix' => 'DIS', 'sort_order' => 6, 'name' => ['ar' => 'استبعاد وتخريد الأصول', 'en' => 'Asset Disposal'], 'description' => ['ar' => 'معالجة بيع أو تخريد الأصول وحساب الأرباح/الخسائر.', 'en' => 'Process selling or scrapping assets and calculate P&L.']],
            ['suffix' => 'JRD', 'sort_order' => 7, 'name' => ['ar' => 'جرد الأصول الثابتة', 'en' => 'Physical Asset Count'], 'description' => ['ar' => 'مطابقة الأصول الموجودة فعلياً مع السجل الدفتري.', 'en' => 'Match physical assets with the accounting register.']],
            ['suffix' => 'SET', 'sort_order' => 8, 'name' => ['ar' => 'إعدادات موديول الأصول', 'en' => 'Asset Settings'], 'description' => ['ar' => 'ضبط حسابات الإهلاك ومجمعات الإهلاك في الـ GL.', 'en' => 'Configure depreciation accounts and accumulated depreciation in GL.']],
        ]);

        // 8. إدارة الضرائب (FIN_TAX)
        $seedLayer('FIN_TAX', [
            ['suffix' => 'DEF', 'sort_order' => 1, 'name' => ['ar' => 'تعريف أنواع الضرائب', 'en' => 'Tax Definitions'], 'description' => ['ar' => 'إعداد نسب ضرائب القيمة المضافة والاستقطاع.', 'en' => 'Setup VAT and withholding tax rates.']],
            ['suffix' => 'GRP', 'sort_order' => 2, 'name' => ['ar' => 'مجموعات الضرائب', 'en' => 'Tax Groups'], 'description' => ['ar' => 'دمج عدة ضرائب في مجموعة واحدة لتسهيل الاختيار.', 'en' => 'Combine multiple taxes into one group for easier selection.']],
            ['suffix' => 'TRN', 'sort_order' => 3, 'name' => ['ar' => 'إضافة وحركات الضرائب', 'en' => 'Tax Transactions'], 'description' => ['ar' => 'تجميع الضرائب من الفواتير وإمكانية الإضافة اليدوية.', 'en' => 'Aggregate taxes from invoices and allow manual entries.']],
            ['suffix' => 'PAY', 'sort_order' => 4, 'name' => ['ar' => 'سدادات الضرائب', 'en' => 'Tax Payments'], 'description' => ['ar' => 'تسجيل الدفعات المسددة لمصلحة الضرائب.', 'en' => 'Record payments made to the tax authority.']],
            ['suffix' => 'RPT', 'sort_order' => 5, 'name' => ['ar' => 'الإقرارات الضريبية', 'en' => 'Tax Returns'], 'description' => ['ar' => 'توليد تقارير الإقرار الضريبي للفترات المالية.', 'en' => 'Generate tax return reports for fiscal periods.']],
            ['suffix' => 'SET', 'sort_order' => 6, 'name' => ['ar' => 'إعدادات موديول الضرائب', 'en' => 'Tax Settings'], 'description' => ['ar' => 'ضبط فترات التقديم والربط المحاسبي للضرائب.', 'en' => 'Configure filing periods and accounting linking for taxes.']],
        ]);

        // 9. التمويل والقروض (FIN_LON)
        $seedLayer('FIN_LON', [
            ['suffix' => 'TYP', 'sort_order' => 1, 'name' => ['ar' => 'أنواع القروض', 'en' => 'Loan Types'], 'description' => ['ar' => 'تصنيف أنواع التمويلات (بنكي، تجاري، إلخ).', 'en' => 'Classify financing types (Bank, Commercial, etc.).']],
            ['suffix' => 'SRC', 'sort_order' => 2, 'name' => ['ar' => 'جهات التمويل', 'en' => 'Financing Sources'], 'description' => ['ar' => 'تعريف البنوك والمؤسسات المانحة للقروض.', 'en' => 'Define banks and institutions granting loans.']],
            ['suffix' => 'REG', 'sort_order' => 3, 'name' => ['ar' => 'سجل القروض', 'en' => 'Loan Register'], 'description' => ['ar' => 'إدارة العقود التمويلية وتواريخ استحقاقها.', 'en' => 'Manage financing contracts and their due dates.']],
            ['suffix' => 'INT', 'sort_order' => 4, 'name' => ['ar' => 'الفوائد والعمولات', 'en' => 'Interests & Charges'], 'description' => ['ar' => 'حساب وتتبع الفوائد البنكية المترتبة على القروض.', 'en' => 'Calculate and track bank interests resulting from loans.']],
            ['suffix' => 'SCH', 'sort_order' => 5, 'name' => ['ar' => 'جداول الأقساط', 'en' => 'Payment Schedules'], 'description' => ['ar' => 'توليد جدول سداد الأقساط (أصل القرض + الفائدة).', 'en' => 'Generate payment schedules (Principal + Interest).']],
            ['suffix' => 'GNT', 'sort_order' => 6, 'name' => ['ar' => 'خطابات الضمان', 'en' => 'Letters of Guarantee'], 'description' => ['ar' => 'إدارة خطابات الضمان المصرفية والاعتمادات.', 'en' => 'Manage bank letters of guarantee and credits.']],
            ['suffix' => 'SET', 'sort_order' => 7, 'name' => ['ar' => 'إعدادات موديول التمويل', 'en' => 'Finance Settings'], 'description' => ['ar' => 'ضبط حسابات المصاريف التمويلية والالتزامات.', 'en' => 'Configure financing expense and liability accounts.']],
        ]);

        // 10. التوقعات والتحليل المالي (FIN_FCT)
        $seedLayer('FIN_FCT', [
            ['suffix' => 'SET', 'sort_order' => 1, 'name' => ['ar' => 'إعدادات التوقعات والتحليل المالي', 'en' => 'Forecasting Settings'], 'description' => ['ar' => 'ضبط معايير التحليل ونسب التضخم المتوقعة.', 'en' => 'Configure analysis criteria and expected inflation rates.']],
            ['suffix' => 'CSH', 'sort_order' => 2, 'name' => ['ar' => 'توقعات الكاش فلو', 'en' => 'Cash Flow Forecast'], 'description' => ['ar' => 'التنبؤ بالتدفقات النقدية الداخلة والخارجة مستقبلاً.', 'en' => 'Predict future cash inflows and outflows.']],
            ['suffix' => 'REV', 'sort_order' => 3, 'name' => ['ar' => 'توقعات الإيرادات', 'en' => 'Revenue Projection'], 'description' => ['ar' => 'تقدير مبيعات الشركة المستقبلية بناءً على المعطيات.', 'en' => 'Estimate company future sales based on data.']],
            ['suffix' => 'EXP', 'sort_order' => 4, 'name' => ['ar' => 'توقعات المصروفات', 'en' => 'Expense Projection'], 'description' => ['ar' => 'تقدير تكاليف التشغيل والمصاريف القادمة.', 'en' => 'Estimate upcoming operating costs and expenses.']],
            ['suffix' => 'ANL', 'sort_order' => 5, 'name' => ['ar' => 'التحليل المالي والنسب', 'en' => 'Financial Analysis'], 'description' => ['ar' => 'استخراج مؤشرات الربحية والسيولة والأداء.', 'en' => 'Extract profitability, liquidity, and performance indicators.']],
        ]);

        // 11. التقارير والختاميات (FIN_RPT)
        $seedLayer('FIN_RPT', [
            ['suffix' => 'SET', 'sort_order' => 1, 'name' => ['ar' => 'إعدادات التقارير', 'en' => 'Reporting Settings'], 'description' => ['ar' => 'تخصيص شكل المخرجات المالية وصلاحيات الوصول.', 'en' => 'Customize financial output format and access permissions.']],
            ['suffix' => 'DEF', 'sort_order' => 2, 'name' => ['ar' => 'تعريفات التقارير', 'en' => 'Report Definitions'], 'description' => ['ar' => 'تصميم هيكل الميزانية وقائمة الدخل والتدفقات.', 'en' => 'Design the structure of BS, P&L, and Cash Flow.']],
            ['suffix' => 'CAT', 'sort_order' => 3, 'name' => ['ar' => 'تصنيفات التقارير', 'en' => 'Report Categories'], 'description' => ['ar' => 'تنظيم التقارير في مجموعات (دورية، إدارية، ضريبية).', 'en' => 'Organize reports into groups (periodic, management, tax).']],
            ['suffix' => 'AGG', 'sort_order' => 4, 'name' => ['ar' => 'حركات التقارير التجميعية', 'en' => 'Aggregated Movements'], 'description' => ['ar' => 'تجميع البيانات الضخمة من الـ GL لتحسين سرعة التقارير.', 'en' => 'Aggregate huge data from GL to improve report speed.']],
            ['suffix' => 'SAV', 'sort_order' => 5, 'name' => ['ar' => 'التقارير المحفوظة', 'en' => 'Saved Reports'], 'description' => ['ar' => 'أرشيف التقارير المالية المستخرجة مسبقاً للرجوع إليها.', 'en' => 'Archive of previously extracted financial reports for reference.']],
        ]);

        // 12. الموازنات التقديرية (FIN_BGT)
        $seedLayer('FIN_BGT', [
            ['suffix' => 'DEF', 'sort_order' => 1, 'name' => ['ar' => 'تعريف بنود الموازنة', 'en' => 'Budget Definitions'], 'description' => ['ar' => 'ربط بنود المصروفات بحسابات الأستاذ العام للموازنة.', 'en' => 'Link expense items to GL accounts for budgeting.']],
            ['suffix' => 'PLN', 'sort_order' => 2, 'name' => ['ar' => 'تخطيط الموازنة السنوية', 'en' => 'Budget Planning'], 'description' => ['ar' => 'إدخال القيم التقديرية للإيرادات والمصاريف لكل قسم.', 'en' => 'Enter estimated values for revenues and expenses per department.']],
            ['suffix' => 'REV', 'sort_order' => 3, 'name' => ['ar' => 'مراجعة وتعديل الموازنة', 'en' => 'Budget Revision'], 'description' => ['ar' => 'إعادة تخصيص ميزانيات أو تعديل أرقام الموازنة القائمة.', 'en' => 'Reallocate budgets or adjust existing budget figures.']],
            ['suffix' => 'CTL', 'sort_order' => 4, 'name' => ['ar' => 'الرقابة على الموازنة', 'en' => 'Budget Control & Variance'], 'description' => ['ar' => 'متابعة الفروقات بين الفعلي والمقدر ومنع تجاوز الصرف.', 'en' => 'Monitor variances between actual and estimated and prevent overspending.']],
            ['suffix' => 'RPT', 'sort_order' => 5, 'name' => ['ar' => 'تقارير الأداء والمقارنات', 'en' => 'Budget Reports'], 'description' => ['ar' => 'تقارير مقارنة توضح نسب الإنجاز والانحرافات المالية.', 'en' => 'Comparison reports showing achievement ratios and financial variances.']],
            ['suffix' => 'SET', 'sort_order' => 6, 'name' => ['ar' => 'إعدادات موديول الموازنة', 'en' => 'Budget Settings'], 'description' => ['ar' => 'ضبط سياسات التحكم بالصرف وصلاحيات التجاوز.', 'en' => 'Configure spending control policies and override permissions.']],
        ]);
        // 1. البيانات الأساسية للمخزون (INV_MST)
        $seedLayer('INV_MST', [
            [
                'suffix' => 'CAT',
                'sort_order' => 1,
                'icon' => 'rectangle-group', // التاج / الأيقونة
                'name' => ['ar' => 'مجموعات الأصناف', 'en' => 'Item Categories'],
                'description' => ['ar' => 'تصنيف الأصناف (مواد خام، منتج تام، قطع غيار) وربطها محاسبياً.', 'en' => 'Categorize items (Raw, Finished, Spares) and link them to GL.']
            ],
            [
                'suffix' => 'UNT',
                'sort_order' => 2,
                'icon' => 'scale',
                'name' => ['ar' => 'وحدات القياس', 'en' => 'Units of Measure'],
                'description' => ['ar' => 'تعريف وحدات قياس الصنف (حبة، كرتون، طن) ومعادلات التحويل بينها.', 'en' => 'Define item units (Piece, Box, Ton) and conversion rules.']
            ],
            [
                'suffix' => 'ITM',
                'sort_order' => 3,
                'icon' => 'cube',
                'name' => ['ar' => 'سجل الأصناف', 'en' => 'Item Master'],
                'description' => ['ar' => 'كارت الصنف الشامل: تعريف الأصناف، الباركود، المنشأ، وحدود الطلب.', 'en' => 'Comprehensive item master: define items, barcodes, origin, and reorder limits.']
            ],
            [
                'suffix' => 'LOC',
                'sort_order' => 4,
                'icon' => 'building-storefront',
                'name' => ['ar' => 'المستودعات والمواقع', 'en' => 'Warehouses & Locations'],
                'description' => ['ar' => 'تعريف هيكل المخازن (رئيسي، فرعي) وتقسيماتها الداخلية (الأرفف - Bins).', 'en' => 'Define warehouse structure (Main, Sub) and internal bins.']
            ],
            [
                'suffix' => 'SET',
                'sort_order' => 5,
                'icon' => 'cog-8-tooth',
                'name' => ['ar' => 'إعدادات البيانات الأساسية', 'en' => 'Master Data Settings'],
                'description' => ['ar' => 'إعدادات قواعد التكويد الآلي للأصناف، وسياسات الباركود.', 'en' => 'Settings for automatic item coding rules and barcode policies.']
            ],
        ]);
        // 2. العمليات المخزنية (INV_OPS)
        $seedLayer('INV_OPS', [
            [
                'suffix' => 'GRN',
                'sort_order' => 1,
                'icon' => 'document-arrow-down', // أيقونة استلام
                'name' => ['ar' => 'إشعارات الاستلام (GRN)', 'en' => 'Goods Receipts (GRN)'],
                'description' => ['ar' => 'استلام البضائع فعلياً في المخزن بناءً على فواتير أو أوامر شراء (تزيد الرصيد).', 'en' => 'Receive goods physically in the warehouse based on invoices or POs (Increases stock).']
            ],
            [
                'suffix' => 'ISS',
                'sort_order' => 2,
                'icon' => 'document-arrow-up', // أيقونة صرف
                'name' => ['ar' => 'أوامر الصرف المخزني', 'en' => 'Material Issues'],
                'description' => ['ar' => 'صرف المواد من المخزن لصالح قسم أو مشروع أو صيانة داخلية (تنقص الرصيد).', 'en' => 'Issue materials to a department, project, or internal maintenance (Decreases stock).']
            ],
            [
                'suffix' => 'TRF',
                'sort_order' => 3,
                'icon' => 'arrows-right-left', // أيقونة تحويل
                'name' => ['ar' => 'التحويلات المخزنية', 'en' => 'Stock Transfers'],
                'description' => ['ar' => 'نقل كميات من البضاعة بين مستودعات الشركة المختلفة (صرف من فرع واستلام في آخر).', 'en' => 'Transfer quantities between different company warehouses (Issue from one, receive in another).']
            ],
            [
                'suffix' => 'RET',
                'sort_order' => 4,
                'icon' => 'arrow-uturn-left', // أيقونة مرتجع
                'name' => ['ar' => 'المرتجعات المخزنية', 'en' => 'Stock Returns'],
                'description' => ['ar' => 'معالجة البضاعة المرتجعة سواء إلى المورد (صرف) أو من العميل (استلام).', 'en' => 'Process returned goods whether to the vendor (Issue) or from the customer (Receipt).']
            ],
            [
                'suffix' => 'SET',
                'sort_order' => 5,
                'icon' => 'cog-8-tooth',
                'name' => ['ar' => 'إعدادات حركات المخازن', 'en' => 'Operations Settings'],
                'description' => ['ar' => 'إعدادات مسارات الاعتماد لعمليات الصرف، ونماذج الطباعة لإشعارات الاستلام.', 'en' => 'Settings for issue approval workflows and receipt print templates.']
            ],
        ]);
        // 3. الجرد والتسويات (INV_STK)
        $seedLayer('INV_STK', [
            [
                'suffix' => 'ORD',
                'sort_order' => 1,
                'icon' => 'clipboard-document-list',
                'name' => ['ar' => 'أوامر الجرد', 'en' => 'Audit Orders'],
                'description' => ['ar' => 'إنشاء أوامر الجرد الدوري أو الفجائي لمخزن أو صنف محدد وتجميد حركته.', 'en' => 'Create periodic or sudden audit orders for a warehouse or specific item and freeze its movement.']
            ],
            [
                'suffix' => 'TLY',
                'sort_order' => 2,
                'icon' => 'pencil-square',
                'name' => ['ar' => 'تسجيل نتائج الجرد', 'en' => 'Stock Counting'],
                'description' => ['ar' => 'إدخال الكميات التي تم عدها فعلياً من قِبل لجنة الجرد لمطابقتها مع السيستم.', 'en' => 'Enter actual quantities counted by the audit committee to match with the system.']
            ],
            [
                'suffix' => 'ADJ',
                'sort_order' => 3,
                'icon' => 'adjustments-horizontal',
                'name' => ['ar' => 'التسويات المخزنية', 'en' => 'Stock Adjustments'],
                'description' => ['ar' => 'معالجة فروقات الجرد (عجز/زيادة) وتوجيهها محاسبياً لضبط الأرصدة الدفترية.', 'en' => 'Process audit variances (shortage/surplus) and account for them to adjust book balances.']
            ],
            [
                'suffix' => 'SET',
                'sort_order' => 4,
                'icon' => 'cog-8-tooth',
                'name' => ['ar' => 'إعدادات الجرد', 'en' => 'Audit Settings'],
                'description' => ['ar' => 'تحديد نسب الانحراف المسموح بها وصلاحيات اعتماد فروقات الجرد.', 'en' => 'Define tolerance limits and approval permissions for audit variances.']
            ],
        ]);
        // 4. تقييم المخزون (INV_VAL)
        $seedLayer('INV_VAL', [
            [
                'suffix' => 'MTH',
                'sort_order' => 1,
                'icon' => 'calculator',
                'name' => ['ar' => 'طرق تسعير المخزون', 'en' => 'Costing Methods'],
                'description' => ['ar' => 'إعداد وتحديد طريقة حساب التكلفة (متوسط مرجح، ما يرد أولاً) لكل مجموعة أصناف.', 'en' => 'Setup costing methods (Weighted Average, FIFO) per item category.']
            ],
            [
                'suffix' => 'VAL',
                'sort_order' => 2,
                'icon' => 'currency-dollar',
                'name' => ['ar' => 'تقارير قيمة المخزون', 'en' => 'Valuation Reports'],
                'description' => ['ar' => 'عرض القيمة المالية الحالية لكل بضاعة في المستودعات (أصل متداول).', 'en' => 'View current financial value for all goods in warehouses (Current Asset).']
            ],
            [
                'suffix' => 'CST',
                'sort_order' => 3,
                'icon' => 'banknotes',
                'name' => ['ar' => 'تسوية تكاليف الأصناف', 'en' => 'Cost Adjustments'],
                'description' => ['ar' => 'تعديل تكلفة صنف يدوياً في حالات خاصة مثل التكاليف المتأخرة لشحنات الاستيراد.', 'en' => 'Manually adjust item cost for special cases like delayed import shipment costs.']
            ],
            [
                'suffix' => 'SET',
                'sort_order' => 4,
                'icon' => 'cog-8-tooth',
                'name' => ['ar' => 'إعدادات التقييم والتكاليف', 'en' => 'Valuation Settings'],
                'description' => ['ar' => 'ربط فترات حساب التكلفة بالفترات المالية وحساب تكلفة البضاعة المباعة (COGS).', 'en' => 'Link costing periods with fiscal periods and COGS calculations.']
            ],
        ]);
// 1. الهيكل التنظيمي والشركات (HR_ORG)
        $seedLayer('HR_ORG', [
            [
                'suffix' => 'CMP',
                'sort_order' => 1,
                'icon' => 'building-office-2',
                'name' => ['ar' => 'الشركات والمؤسسات', 'en' => 'Companies'],
                'description' => ['ar' => 'تعريف الكيانات القانونية، السجلات التجارية، والبيانات الرسمية للشركة.', 'en' => 'Define legal entities, commercial registers, and official company data.']
            ],
            [
                'suffix' => 'BRN',
                'sort_order' => 2,
                'icon' => 'map-pin',
                'name' => ['ar' => 'الفروع والمواقع', 'en' => 'Branches'],
                'description' => ['ar' => 'تعريف الفروع الجغرافية، العناوين، ومواقع العمل التابعة لكل شركة.', 'en' => 'Define geographical branches, addresses, and work sites for each company.']
            ],
            [
                'suffix' => 'DEP',
                'sort_order' => 3,
                'icon' => 'squares-2x2',
                'name' => ['ar' => 'الإدارات والأقسام', 'en' => 'Departments & Sections'],
                'description' => ['ar' => 'بناء الهيكل الإداري الداخلي (إدارات، أقسام، شُعب) بشكل شجري متداخل.', 'en' => 'Build the internal administrative structure (Departments, Sections) hierarchically.']
            ],
            [
                'suffix' => 'JOB',
                'sort_order' => 4,
                'icon' => 'identification',
                'name' => ['ar' => 'المسميات الوظيفية', 'en' => 'Job Titles'],
                'description' => ['ar' => 'تعريف الوظائف المتاحة، المهام المطلوبة لكل وظيفة، والمتطلبات الفنية.', 'en' => 'Define available jobs, required tasks for each role, and technical requirements.']
            ],
            [
                'suffix' => 'GRD',
                'sort_order' => 5,
                'icon' => 'chart-bar',
                'name' => ['ar' => 'الدرجات الوظيفية', 'en' => 'Job Grades'],
                'description' => ['ar' => 'إعداد مستويات الكادر الوظيفي (الدرجات المالية والإدارية) وسلّم الرواتب.', 'en' => 'Setup job cadre levels (financial and administrative grades) and salary scales.']
            ],
            [
                'suffix' => 'STR',
                'sort_order' => 6,
                'icon' => 'share',
                'name' => ['ar' => 'الهيكل التنظيمي (الشجرة)', 'en' => 'Organization Chart'],
                'description' => ['ar' => 'عرض وإدارة الهيكل الكلي للشركة (رؤية شجرية) والتبعية الإدارية.', 'en' => 'View and manage the overall company structure (Tree view) and reporting lines.']
            ],
            [
                'suffix' => 'SET',
                'sort_order' => 7,
                'icon' => 'cog-8-tooth',
                'name' => ['ar' => 'إعدادات الهيكل', 'en' => 'Org Settings'],
                'description' => ['ar' => 'ضبط خيارات الترقيم التلقائي، سياسات الفروع، والربط مع المالية.', 'en' => 'Configure auto-numbering, branch policies, and financial integration.']
            ],
        ]);
        // 2. شؤون الموظفين (HR_EMP)
        $seedLayer('HR_EMP', [
            [
                'suffix' => 'REG',
                'sort_order' => 1,
                'icon' => 'users',
                'name' => ['ar' => 'سجل الموظفين', 'en' => 'Employee Register'],
                'description' => ['ar' => 'الملف الوظيفي للموظف وربطه بالسجل المركزي للأشخاص، مع بيانات التعيين.', 'en' => 'Employee functional profile linked to central people directory, with hiring data.']
            ],
            [
                'suffix' => 'CON',
                'sort_order' => 2,
                'icon' => 'document-text',
                'name' => ['ar' => 'عقود الموظفين', 'en' => 'Employee Contracts'],
                'description' => ['ar' => 'إدارة العقود، فترات التجربة، الرواتب المتفق عليها، وتجديد العقود.', 'en' => 'Manage contracts, probation periods, agreed salaries, and renewals.']
            ],
            [
                'suffix' => 'DOC',
                'sort_order' => 3,
                'icon' => 'folder-open',
                'name' => ['ar' => 'المستندات والوثائق', 'en' => 'Documents & Records'],
                'description' => ['ar' => 'أرشفة ومتابعة الجوازات، الإقامات، التراخيص، وتنبيهات انتهاء الصلاحية.', 'en' => 'Archive and track passports, IDs, licenses, and expiry alerts.']
            ],
            [
                'suffix' => 'ALC',
                'sort_order' => 4,
                'icon' => 'user-plus',
                'name' => ['ar' => 'توزيع الموظفين', 'en' => 'Employee Allocation'],
                'description' => ['ar' => 'تسكين الموظفين على الفروع، الأقسام، والمسميات الوظيفية المختلفة.', 'en' => 'Assign employees to branches, departments, and specific job titles.']
            ],
            [
                'suffix' => 'CUS',
                'sort_order' => 5,
                'icon' => 'briefcase',
                'name' => ['ar' => 'عهد الموظفين العينية', 'en' => 'Employee Custody'],
                'description' => ['ar' => 'تسجيل ما بحوزة الموظف من أصول (سيارة، لابتوب، مفاتيح) وإخلائها.', 'en' => 'Record assets in employee custody (Car, Laptop, Keys) and clearances.']
            ],
            [
                'suffix' => 'SET',
                'sort_order' => 6,
                'icon' => 'cog-8-tooth',
                'name' => ['ar' => 'إعدادات شؤون الموظفين', 'en' => 'Personnel Settings'],
                'description' => ['ar' => 'إعدادات النماذج الافتراضية، أنواع المستندات، وقواعد التكويد الآلي للموظفين.', 'en' => 'Settings for default templates, document types, and auto-coding rules.']
            ],
        ]);
        // 3. الحضور والانصراف والورديات (HR_ATT)
        $seedLayer('HR_ATT', [
            [
                'suffix' => 'SHF',
                'sort_order' => 1,
                'icon' => 'clock',
                'name' => ['ar' => 'جداول الورديات', 'en' => 'Shifts & Schedules'],
                'description' => ['ar' => 'تعريف مواعيد العمل (صباحي/مسائي)، أيام العطل، والورديات المرنة.', 'en' => 'Define work timings (morning/evening), weekends, and flexible shifts.']
            ],
            [
                'suffix' => 'POL',
                'sort_order' => 2,
                'icon' => 'shield-check',
                'name' => ['ar' => 'سياسات الحضور', 'en' => 'Attendance Policies'],
                'description' => ['ar' => 'تحديد فترات السماح للتأخير، قواعد احتساب الإضافي (Overtime)، والخصومات.', 'en' => 'Set grace periods for lateness, overtime calculation rules, and deductions.']
            ],
            [
                'suffix' => 'LEV',
                'sort_order' => 3,
                'icon' => 'calendar-days',
                'name' => ['ar' => 'إدارة الإجازات والمغادرات', 'en' => 'Leaves & Permissions'],
                'description' => ['ar' => 'أرصدة الإجازات، طلبات الإجازة السنوية والمرضية، والأذونات اليومية.', 'en' => 'Leave balances, annual/sick leave requests, and daily permissions.']
            ],
            [
                'suffix' => 'LOG',
                'sort_order' => 4,
                'icon' => 'finger-print',
                'name' => ['ar' => 'سجلات البصمة', 'en' => 'Biometric Logs'],
                'description' => ['ar' => 'سحب وعرض حركات (الدخول والخروج) من أجهزة البصمة.', 'en' => 'Fetch and display (Check-in/Check-out) logs from biometric devices.']
            ],
            [
                'suffix' => 'PRC',
                'sort_order' => 5,
                'icon' => 'arrow-path-rounded-square',
                'name' => ['ar' => 'معالجة الدوام اليومي', 'en' => 'Attendance Processing'],
                'description' => ['ar' => 'مراجعة واعتماد أيام العمل، التأخيرات، والغياب قبل ترحيلها للرواتب.', 'en' => 'Review and approve workdays, lateness, and absences before payroll posting.']
            ],
            [
                'suffix' => 'SET',
                'sort_order' => 6,
                'icon' => 'cog-8-tooth',
                'name' => ['ar' => 'إعدادات الحضور', 'en' => 'Attendance Settings'],
                'description' => ['ar' => 'ربط السيستم بأجهزة البصمة (API/IP) وتحديد إعدادات التكامل العام.', 'en' => 'Link the system with biometric devices (API/IP) and define integration settings.']
            ],
        ]);
        // 4. مسيرات الرواتب (HR_PAY)
        $seedLayer('HR_PAY', [
            [
                'suffix' => 'INC',
                'sort_order' => 1,
                'icon' => 'plus-circle',
                'name' => ['ar' => 'بنود ومفردات الراتب', 'en' => 'Income & Allowances'],
                'description' => ['ar' => 'تعريف الراتب الأساسي، البدلات (سكن، انتقال)، والمكافآت المالية.', 'en' => 'Define basic salary, allowances (housing, transport), and financial bonuses.']
            ],
            [
                'suffix' => 'DED',
                'sort_order' => 2,
                'icon' => 'minus-circle',
                'name' => ['ar' => 'بنود ومفردات الخصومات', 'en' => 'Deduction Elements'],
                'description' => ['ar' => 'تعريف الاستقطاعات، التأمينات الاجتماعية، الضرائب، والجزاءات الإدارية.', 'en' => 'Define deductions, social insurance, taxes, and administrative penalties.']
            ],
            [
                'suffix' => 'STR',
                'sort_order' => 3,
                'icon' => 'document-duplicate',
                'name' => ['ar' => 'هياكل الرواتب', 'en' => 'Salary Structures'],
                'description' => ['ar' => 'تجميع بنود الاستحقاقات والخصومات في قوالب لربطها بالدرجات أو الموظفين.', 'en' => 'Group income and deduction elements into templates linked to grades or employees.']
            ],
            [
                'suffix' => 'ADV',
                'sort_order' => 4,
                'icon' => 'credit-card',
                'name' => ['ar' => 'السلف والقروض', 'en' => 'Loans & Advances'],
                'description' => ['ar' => 'تسجيل سلف الموظفين، جدولتها، وخصم أقساطها تلقائياً من الراتب الشهري.', 'en' => 'Record employee loans, schedule them, and auto-deduct installments from monthly payroll.']
            ],
            [
                'suffix' => 'RUN',
                'sort_order' => 5,
                'icon' => 'calculator',
                'name' => ['ar' => 'مسير الرواتب الشهري', 'en' => 'Payroll Run'],
                'description' => ['ar' => 'احتساب رواتب الشهر لكل الموظفين، مراجعتها، واعتمادها للصرف.', 'en' => 'Calculate monthly salaries for all employees, review, and approve for payment.']
            ],
            [
                'suffix' => 'EOS',
                'sort_order' => 6,
                'icon' => 'arrow-right-on-rectangle',
                'name' => ['ar' => 'نهاية الخدمة', 'en' => 'End of Service'],
                'description' => ['ar' => 'حساب مكافأة نهاية الخدمة، وتصفية مستحقات الموظف عند الاستقالة أو الإقالة.', 'en' => 'Calculate end of service benefits and clear employee dues upon resignation or termination.']
            ],
            [
                'suffix' => 'SET',
                'sort_order' => 7,
                'icon' => 'cog-8-tooth',
                'name' => ['ar' => 'إعدادات الرواتب', 'en' => 'Payroll Settings'],
                'description' => ['ar' => 'الربط المحاسبي لبنود الراتب والخصومات بحسابات الأستاذ العام (GL) لإصدار القيود الآلية.', 'en' => 'Accounting integration for salary elements to GL accounts for auto-journal entries.']
            ],
        ]);
        // 5. التوظيف والتعيين (HR_REC)
        $seedLayer('HR_REC', [
            [
                'suffix' => 'REQ',
                'sort_order' => 1,
                'icon' => 'megaphone',
                'name' => ['ar' => 'طلبات الاحتياج الوظيفي', 'en' => 'Job Requisitions'],
                'description' => ['ar' => 'طلبات الأقسام لتعيين موظفين جدد بناءً على الشواغر في الهيكل التنظيمي واعتمادها.', 'en' => 'Department requests for hiring new employees based on org chart vacancies.']
            ],
            [
                'suffix' => 'CAN',
                'sort_order' => 2,
                'icon' => 'user-group',
                'name' => ['ar' => 'قاعدة بيانات المتقدمين', 'en' => 'Candidates Database'],
                'description' => ['ar' => 'بنك السير الذاتية، تسجيل بيانات المتقدمين، وفرزهم حسب الوظيفة المطلوبة.', 'en' => 'CV bank, candidate registration, and filtering based on the required job.']
            ],
            [
                'suffix' => 'INT',
                'sort_order' => 3,
                'icon' => 'chat-bubble-left-right',
                'name' => ['ar' => 'المقابلات والتقييم', 'en' => 'Interviews & Evaluation'],
                'description' => ['ar' => 'جدولة المقابلات (HR & Technical)، وتسجيل ملاحظات وتقييمات لجان المقابلة.', 'en' => 'Schedule interviews (HR & Technical) and record committee evaluations.']
            ],
            [
                'suffix' => 'OFR',
                'sort_order' => 4,
                'icon' => 'document-check',
                'name' => ['ar' => 'عروض العمل', 'en' => 'Job Offers'],
                'description' => ['ar' => 'إنشاء عرض العمل الرسمي بمفردات الراتب المقترحة وإرساله للمرشح.', 'en' => 'Generate the official job offer with proposed salary details and send it.']
            ],
            [
                'suffix' => 'SET',
                'sort_order' => 5,
                'icon' => 'cog-8-tooth',
                'name' => ['ar' => 'إعدادات التوظيف', 'en' => 'Recruitment Settings'],
                'description' => ['ar' => 'إعداد قوالب عروض العمل، مراحل التوظيف (Pipeline)، ونماذج التقييم.', 'en' => 'Setup job offer templates, recruitment pipeline stages, and evaluation forms.']
            ],
        ]);
        // 6. تقييم الأداء والمواهب (HR_PER)
        $seedLayer('HR_PER', [
            [
                'suffix' => 'KPI',
                'sort_order' => 1,
                'icon' => 'bullseye',
                'name' => ['ar' => 'مؤشرات الأداء (KPIs)', 'en' => 'KPIs Management'],
                'description' => ['ar' => 'تعريف الأهداف الوظيفية وأوزانها النسبية لكل إدارة أو مسمى وظيفي.', 'en' => 'Define job objectives and their relative weights for each department or title.']
            ],
            [
                'suffix' => 'APP',
                'sort_order' => 2,
                'icon' => 'clipboard-document-check',
                'name' => ['ar' => 'التقييمات الدورية', 'en' => 'Periodic Appraisals'],
                'description' => ['ar' => 'نماذج تقييم الموظفين (شهري، ربع سنوي، سنوي) وتقييم 360 درجة.', 'en' => 'Employee appraisal forms (monthly, quarterly, annual) and 360-degree feedback.']
            ],
            [
                'suffix' => 'INC',
                'sort_order' => 3,
                'icon' => 'gift',
                'name' => ['ar' => 'الحوافز والمكافآت', 'en' => 'Incentives & Bonuses'],
                'description' => ['ar' => 'ربط نتائج التقييم بالمكافآت المالية وترحيلها لمسير الرواتب.', 'en' => 'Link appraisal results with financial bonuses and post them to payroll.']
            ],
            [
                'suffix' => 'TRN',
                'sort_order' => 4,
                'icon' => 'academic-cap',
                'name' => ['ar' => 'التدريب والتطوير', 'en' => 'Training & Development'],
                'description' => ['ar' => 'تحديد الفجوات الأدائية وإنشاء خطط ومسارات تدريبية للموظفين.', 'en' => 'Identify performance gaps and create training plans and tracks for employees.']
            ],
            [
                'suffix' => 'SET',
                'sort_order' => 5,
                'icon' => 'cog-8-tooth',
                'name' => ['ar' => 'إعدادات التقييم', 'en' => 'Performance Settings'],
                'description' => ['ar' => 'إعداد مقاييس التقييم (رقمية/نسب مئوية) ومسارات الاعتماد الإداري.', 'en' => 'Setup appraisal scales (numeric/percentages) and administrative approval workflows.']
            ],
        ]);
// 7. الخدمة الذاتية للموظف (HR_ESS)
        $seedLayer('HR_ESS', [
            [
                'suffix' => 'LEV',
                'sort_order' => 1,
                'icon' => 'calendar-days',
                'name' => ['ar' => 'طلبات الإجازات والأذونات', 'en' => 'Leaves & Permissions'],
                'description' => ['ar' => 'تمكين الموظف من تقديم طلبات الإجازات والأذونات ومتابعة رصيده وحالة الطلب.', 'en' => 'Enable employees to submit leave and permission requests and track balance/status.']
            ],
            [
                'suffix' => 'ADV',
                'sort_order' => 2,
                'icon' => 'banknotes',
                'name' => ['ar' => 'طلبات السلف والعهد', 'en' => 'Loans & Advances'],
                'description' => ['ar' => 'تقديم طلبات السلف المالية والعهد العينية ومتابعة دفعات السداد.', 'en' => 'Submit requests for financial advances and custody and track installments.']
            ],
            [
                'suffix' => 'LET',
                'sort_order' => 3,
                'icon' => 'envelope',
                'name' => ['ar' => 'الخطابات الإدارية', 'en' => 'HR Letters'],
                'description' => ['ar' => 'طلب استخراج خطابات تعريف بالراتب أو شهادات خبرة إلكترونياً.', 'en' => 'Request salary certificates or experience letters electronically.']
            ],
            [
                'suffix' => 'PAY',
                'sort_order' => 4,
                'icon' => 'document-text',
                'name' => ['ar' => 'استعراض قسيمة الراتب', 'en' => 'My Payslip'],
                'description' => ['ar' => 'عرض تفصيلي لراتب الموظف الشهري، البدلات، والاستقطاعات.', 'en' => 'Detailed view of the monthly salary, allowances, and deductions.']
            ],
            [
                'suffix' => 'ATT',
                'sort_order' => 5,
                'icon' => 'clock',
                'name' => ['ar' => 'سجل حضوري', 'en' => 'My Attendance'],
                'description' => ['ar' => 'عرض سجل الحضور والانصراف الخاص بالموظف وتتبع ساعات العمل والغياب.', 'en' => 'View personal attendance logs and track working hours and absences.']
            ],
            [
                'suffix' => 'SET',
                'sort_order' => 6,
                'icon' => 'cog-8-tooth',
                'name' => ['ar' => 'إعدادات الخدمة الذاتية', 'en' => 'ESS Settings'],
                'description' => ['ar' => 'ضبط مسارات الاعتماد لطلبات الموظفين وتحديد الصلاحيات المتاحة لهم.', 'en' => 'Setup approval workflows for employee requests and available permissions.']
            ],
        ]);
        // 0. العالم والبيانات المركزية (GEN_WRD)
        $seedLayer('GEN_WRD', [
            [
                'suffix' => 'PPL',
                'sort_order' => 1,
                'icon' => 'user-group',
                'name' => ['ar' => 'دليل الأشخاص', 'en' => 'People Directory'],
                'description' => ['ar' => 'السجل المركزي لبيانات الأفراد الأساسية ووسائل التواصل.', 'en' => 'Central registry for individuals basic data and contacts.']
            ],
            [
                'suffix' => 'COM',
                'sort_order' => 2,
                'icon' => 'building-office-2',
                'name' => ['ar' => 'دليل الشركات', 'en' => 'Companies Directory'],
                'description' => ['ar' => 'قاعدة بيانات الشركات والمؤسسات الخارجية وبيانات سجلاتهم التجارية.', 'en' => 'External companies and organizations database and commercial records.']
            ],
            [
                'suffix' => 'CNT',
                'sort_order' => 3,
                'icon' => 'flag',
                'name' => ['ar' => 'دليل الدول', 'en' => 'Countries Directory'],
                'description' => ['ar' => 'تعريف دول العالم، مفاتيح الاتصال، والرموز الدولية.', 'en' => 'Define world countries, dialing codes, and international symbols.']
            ],
            [
                'suffix' => 'STS',
                'sort_order' => 4,
                'icon' => 'map',
                'name' => ['ar' => 'دليل المحافظات (States)', 'en' => 'States Directory'],
                'description' => ['ar' => 'إدارة التقسيمات الإدارية (المحافظات/الولايات) التابعة لكل دولة.', 'en' => 'Manage administrative divisions (States/Provinces) for each country.']
            ],
            [
                'suffix' => 'CIT',
                'sort_order' => 5,
                'icon' => 'map-pin',
                'name' => ['ar' => 'دليل المدن', 'en' => 'Cities Directory'],
                'description' => ['ar' => 'تعريف المدن والأحياء وتوزيعها الجغرافي داخل المحافظات.', 'en' => 'Define cities and districts and their distribution within states.']
            ],
            [
                'suffix' => 'CUR',
                'sort_order' => 6,
                'icon' => 'banknotes',
                'name' => ['ar' => 'دليل العملات', 'en' => 'Currencies Directory'],
                'description' => ['ar' => 'تعريف العملات العالمية، رموزها، وأجزاء العملة لضبط العمليات المالية.', 'en' => 'Define world currencies, symbols, and fractions for financial operations.']
            ],
            [
                'suffix' => 'TMZ',
                'sort_order' => 7,
                'icon' => 'clock',
                'name' => ['ar' => 'دليل الأوقات', 'en' => 'Timezones Directory'],
                'description' => ['ar' => 'إدارة المناطق الزمنية العالمية وفروق التوقيت لضبط توقيت النظام.', 'en' => 'Manage global timezones and offsets for system timing.']
            ],
        ]);
        // 2. إعدادات النظام (GEN_SET)
        $seedLayer('GEN_SET', [
            [
                'suffix' => 'MOD',
                'sort_order' => 1,
                'icon' => 'squares-plus',
                'name' => ['ar' => 'إدارة الموديولات', 'en' => 'Modules Management'],
                'description' => ['ar' => 'التحكم في تفعيل وتعطيل الموديولات الأساسية للنظام.', 'en' => 'Control and manage core system modules activation.']
            ],
            [
                'suffix' => 'SBM',
                'sort_order' => 2,
                'icon' => 'rectangle-stack',
                'name' => ['ar' => 'إدارة الساب موديولز', 'en' => 'Sub-Modules'],
                'description' => ['ar' => 'إدارة الأجزاء الفرعية لكل موديول والتحكم في خصائصها.', 'en' => 'Manage sub-modules and control their properties.']
            ],
            [
                'suffix' => 'APP',
                'sort_order' => 3,
                'icon' => 'window',
                'name' => ['ar' => 'إدارة التطبيقات', 'en' => 'Applications'],
                'description' => ['ar' => 'إدارة الشاشات والبرامج المتاحة داخل كل ساب موديول.', 'en' => 'Manage applications and screens available within sub-modules.']
            ],
            [
                'suffix' => 'SAP',
                'sort_order' => 4,
                'icon' => 'puzzle-piece',
                'name' => ['ar' => 'إدارة الساب ابلكيشنز', 'en' => 'Sub-Applications'],
                'description' => ['ar' => 'التحكم في العمليات والمهام الدقيقة داخل كل تطبيق.', 'en' => 'Control detailed operations and tasks within each application.']
            ],
            [
                'suffix' => 'DBM',
                'sort_order' => 5,
                'icon' => 'circle-stack',
                'name' => ['ar' => 'إدارة قاعدة البيانات', 'en' => 'Database Management'],
                'description' => ['ar' => 'أدوات مراقبة الجداول، النسخ الاحتياطي، وصيانة البيانات.', 'en' => 'Tools for table monitoring, backups, and data maintenance.']
            ],
            [
                'suffix' => 'BND',
                'sort_order' => 6,
                'icon' => 'paint-brush',
                'name' => ['ar' => 'هوية النظام', 'en' => 'System Branding'],
                'description' => ['ar' => 'تخصيص شعارات المؤسسة، الألوان، والهوية البصرية للنظام.', 'en' => 'Customize company logos, colors, and system visual identity.']
            ],
            [
                'suffix' => 'API',
                'sort_order' => 7,
                'icon' => 'cpu-chip',
                'name' => ['ar' => 'بوابة الربط', 'en' => 'API Gateway'],
                'description' => ['ar' => 'إدارة إعدادات الربط الخارجي، مفاتيح الـ API، والـ Webhooks.', 'en' => 'Manage external integration settings, API keys, and webhooks.']
            ],
            [
                'suffix' => 'SEQ',
                'sort_order' => 8,
                'icon' => 'numbered-list',
                'name' => ['ar' => 'التسلسلات والترقيم', 'en' => 'Sequences'],
                'description' => ['ar' => 'تصميم قوالب الترقيم التلقائي للمستندات والعمليات المالية.', 'en' => 'Design auto-numbering templates for documents and financial operations.']
            ],
            [
                'suffix' => 'DEF',
                'sort_order' => 9,
                'icon' => 'adjustments-horizontal',
                'name' => ['ar' => 'الإعدادات الافتراضية', 'en' => 'Default Settings'],
                'description' => ['ar' => 'ضبط خيارات التشغيل الأساسية، اللغات، والعملات الافتراضية.', 'en' => 'Configure core system options, languages, and default currencies.']
            ],
        ]);
        // 3. الأمن والصلاحيات (GEN_SEC)
        $seedLayer('GEN_SEC', [
            [
                'suffix' => 'USR',
                'sort_order' => 1,
                'icon' => 'user-circle',
                'name' => ['ar' => 'إدارة المستخدمين', 'en' => 'Users Management'],
                'description' => ['ar' => 'إضافة وتعديل حسابات دخول المستخدمين وربطهم بسجل الأشخاص المركزي.', 'en' => 'Manage user login accounts and link them to the central people registry.']
            ],
            [
                'suffix' => 'ROL',
                'sort_order' => 2,
                'icon' => 'shield-check',
                'name' => ['ar' => 'الأدوار والصلاحيات', 'en' => 'Roles & Permissions'],
                'description' => ['ar' => 'تعريف المجموعات الوظيفية وتحديد صلاحيات الوصول للشاشات والعمليات.', 'en' => 'Define functional roles and set access permissions for screens and operations.']
            ],
            [
                'suffix' => 'FRM',
                'sort_order' => 3,
                'icon' => 'lock-closed',
                'name' => ['ar' => 'صلاحيات الحقول', 'en' => 'Field-Level Security'],
                'description' => ['ar' => 'التحكم الدقيق في رؤية وتعديل حقول معينة داخل الشاشات للمستخدمين.', 'en' => 'Granular control over viewing and editing specific fields within screens.']
            ],
            [
                'suffix' => 'BCH',
                'sort_order' => 4,
                'icon' => 'building-library',
                'name' => ['ar' => 'صلاحيات الفروع', 'en' => 'Branch Access Control'],
                'description' => ['ar' => 'تحديد نطاق وصول المستخدمين لبيانات فروع أو كيانات محددة فقط.', 'en' => 'Limit user access to data from specific branches or entities only.']
            ],
            [
                'suffix' => 'POL',
                'sort_order' => 5,
                'icon' => 'key',
                'name' => ['ar' => 'سياسات الحماية', 'en' => 'Security Policies'],
                'description' => ['ar' => 'إعدادات قوة كلمة المرور، المصادقة الثنائية، وسياسات انتهاء الجلسة.', 'en' => 'Configure password strength, 2FA, and session timeout policies.']
            ],
            [
                'suffix' => 'LOG',
                'sort_order' => 6,
                'icon' => 'list-bullet',
                'name' => ['ar' => 'سجل الدخول', 'en' => 'Login History'],
                'description' => ['ar' => 'تتبع محاولات الدخول، عناوين الـ IP، والأجهزة المستخدمة للوصول للنظام.', 'en' => 'Track login attempts, IP addresses, and devices used to access the system.']
            ],
        ]);
        // 4. سجل العمليات (Audit Trail - GEN_AUD)
        $seedLayer('GEN_AUD', [
            [
                'suffix' => 'TRK',
                'sort_order' => 1,
                'icon' => 'magnifying-glass-circle',
                'name' => ['ar' => 'تتبع التغييرات', 'en' => 'Change Tracking'],
                'description' => ['ar' => 'البحث في سجل الإضافة، التعديل، والحذف لكل حركات النظام.', 'en' => 'Search the log of additions, modifications, and deletions for all system actions.']
            ],
            [
                'suffix' => 'HST',
                'sort_order' => 2,
                'icon' => 'clock-history',
                'name' => ['ar' => 'تاريخ السجلات', 'en' => 'Record History'],
                'description' => ['ar' => 'عرض ومقارنة نسخ البيانات القديمة والجديدة قبل وبعد التعديل.', 'en' => 'View and compare old and new data versions before and after modification.']
            ],
            [
                'suffix' => 'SYS',
                'sort_order' => 3,
                'icon' => 'bug-ant',
                'name' => ['ar' => 'سجل أخطاء النظام', 'en' => 'System Logs'],
                'description' => ['ar' => 'مراقبة أخطاء السيرفر (Exceptions) والعمليات التقنية المتعثرة.', 'en' => 'Monitor server errors (Exceptions) and failed technical operations.']
            ],
            [
                'suffix' => 'SET',
                'sort_order' => 4,
                'icon' => 'adjustments-vertical',
                'name' => ['ar' => 'إعدادات الرقابة', 'en' => 'Audit Settings'],
                'description' => ['ar' => 'تحديد الجداول الحساسة للمراقبة وفترات الاحتفاظ بسجلات العمليات.', 'en' => 'Define sensitive tables for monitoring and audit log retention periods.']
            ],
        ]);
        // 5. مركز التنبيهات (GEN_NOT)
        $seedLayer('GEN_NOT', [
            [
                'suffix' => 'MYN',
                'sort_order' => 1,
                'icon' => 'bell-alert',
                'name' => ['ar' => 'مركز إشعاراتي', 'en' => 'My Notifications'],
                'description' => ['ar' => 'قاعدة بيانات التنبيهات الشخصية للمستخدم وإدارة الإشعارات الواردة.', 'en' => 'User personal notifications database and inbox management.']
            ],
            [
                'suffix' => 'TMP',
                'sort_order' => 2,
                'icon' => 'document-duplicate',
                'name' => ['ar' => 'قوالب الرسائل', 'en' => 'Notification Templates'],
                'description' => ['ar' => 'تصميم قوالب الإيميلات والرسائل للنظام.', 'en' => 'Design email and system message templates.']
            ],
            [
                'suffix' => 'EVT',
                'sort_order' => 3,
                'icon' => 'bolt',
                'name' => ['ar' => 'محرك الأحداث', 'en' => 'Event Triggers'],
                'description' => ['ar' => 'ربط إرسال التنبيهات بأحداث معينة داخل النظام.', 'en' => 'Link notifications to specific system events.']
            ],
            [
                'suffix' => 'LOG',
                'sort_order' => 4,
                'icon' => 'archive-box',
                'name' => ['ar' => 'سجل الإرسال العام', 'en' => 'General Dispatch Log'],
                'description' => ['ar' => 'أرشيف كامل لمراقبة حالة خروج الرسائل والتنبيهات من السيستم.', 'en' => 'Full archive to monitor the status of outgoing system alerts.']
            ],
            [
                'suffix' => 'SET',
                'sort_order' => 5,
                'icon' => 'user-minus',
                'name' => ['ar' => 'تفضيلات التنبيه', 'en' => 'Notification Preferences'],
                'description' => ['ar' => 'تخصيص قنوات الاستلام المفضلة لكل مستخدم (نظام/إيميل/SMS).', 'en' => 'Customize preferred delivery channels for each user.']
            ],
        ]);
        // 6. إدارة الملفات (GEN_FIL)
        $seedLayer('GEN_FIL', [
            [
                'suffix' => 'LIB',
                'sort_order' => 1,
                'icon' => 'folder-open',
                'name' => ['ar' => 'مكتبة الوسائط', 'en' => 'Media Library'],
                'description' => ['ar' => 'استعراض وإدارة جميع الملفات والمجلدات المرفوعة على النظام.', 'en' => 'Browse and manage all uploaded files and folders on the system.']
            ],
            [
                'suffix' => 'SEC',
                'sort_order' => 2,
                'icon' => 'shield-exclamation',
                'name' => ['ar' => 'أمن المستندات', 'en' => 'Document Security'],
                'description' => ['ar' => 'إدارة صلاحيات الوصول والتحكم في خصوصية الملفات المرفوعة.', 'en' => 'Manage access permissions and privacy control for uploaded files.']
            ],
            [
                'suffix' => 'ARC',
                'sort_order' => 3,
                'icon' => 'archive-box-arrow-down',
                'name' => ['ar' => 'الأرشيف الإلكتروني', 'en' => 'E-Archiving'],
                'description' => ['ar' => 'أرشفة الوثائق القديمة وإدارة دورة حياة المستندات.', 'en' => 'Archive old documents and manage the document lifecycle.']
            ],
            [
                'suffix' => 'SET',
                'sort_order' => 4,
                'icon' => 'cloud-arrow-up',
                'name' => ['ar' => 'إعدادات التخزين', 'en' => 'Storage Settings'],
                'description' => ['ar' => 'ضبط أحجام الملفات، أنواعها، ومسارات التخزين السحابية أو المحلية.', 'en' => 'Configure file sizes, types, and cloud or local storage paths.']
            ],
            [
                'suffix' => 'CLN',
                'sort_order' => 5,
                'icon' => 'trash',
                'name' => ['ar' => 'تنظيف البيانات', 'en' => 'Cleanup Tool'],
                'description' => ['ar' => 'أداة لحذف الملفات غير المرتبطة بسجلات لتوفير مساحة التخزين.', 'en' => 'Tool to delete unlinked files to save storage space.']
            ],
        ]);
        // 7. تطبيقات التواصل والعمل المشترك (GEN_APP)
        $seedLayer('GEN_APP', [
            [
                'suffix' => 'CHT',
                'sort_order' => 1,
                'icon' => 'chat-bubble-left-right',
                'name' => ['ar' => 'المحادثات الداخلية', 'en' => 'Internal Chat'],
                'description' => ['ar' => 'نظام محادثات فورية ومجموعات عمل للتواصل بين الموظفين.', 'en' => 'Instant messaging and workgroups for employee communication.']
            ],
            [
                'suffix' => 'IBX',
                'sort_order' => 2,
                'icon' => 'inbox-stack',
                'name' => ['ar' => 'صندوق المراسلات', 'en' => 'Internal Inbox'],
                'description' => ['ar' => 'نظام مراسلات رسمي داخلي لتبادل القرارات والمخاطبات الإدارية.', 'en' => 'Internal messaging system for administrative correspondence.']
            ],
            [
                'suffix' => 'CAL',
                'sort_order' => 3,
                'icon' => 'calendar-days',
                'name' => ['ar' => 'التقويم والاجتماعات', 'en' => 'Shared Calendar'],
                'description' => ['ar' => 'تقويم مركزي لعرض المواعيد، الفعاليات، واجتماعات الأقسام.', 'en' => 'Central calendar for appointments, events, and department meetings.']
            ],
            [
                'suffix' => 'TSK',
                'sort_order' => 4,
                'icon' => 'clipboard-document-list',
                'name' => ['ar' => 'مدير المهام (To-Do)', 'en' => 'Task Manager'],
                'description' => ['ar' => 'أداة لإدارة وتنظيم المهام الشخصية واليومية للموظفين.', 'en' => 'Tool for managing and organizing employees daily personal tasks.']
            ],
            [
                'suffix' => 'NOT',
                'sort_order' => 5,
                'icon' => 'pencil-square',
                'name' => ['ar' => 'المفكرة الذكية', 'en' => 'Quick Notes'],
                'description' => ['ar' => 'مساحة خاصة للموظف لتدوين الملاحظات والمسودات السريعة.', 'en' => 'Private space for employees to write quick notes and drafts.']
            ],
            [
                'suffix' => 'BUL',
                'sort_order' => 6,
                'icon' => 'megaphone',
                'name' => ['ar' => 'لوحة الإعلانات', 'en' => 'Bulletin Board'],
                'description' => ['ar' => 'نشر الإعلانات العامة والتعميمات الإدارية لجميع الموظفين.', 'en' => 'Post general announcements and administrative circulars to all employees.']
            ],
        ]);
        // 1. عقود المشتريات والتوريد (PUR_CON)
        $seedLayer('PUR_CON', [
            [
                'suffix' => 'MNG',
                'sort_order' => 1,
                'icon' => 'document-text',
                'name' => ['ar' => 'إدارة العقود', 'en' => 'Contract Management'],
                'description' => ['ar' => 'تسجيل وإدارة اتفاقيات التوريد الأساسية مع الموردين وتواريخ سريانها.', 'en' => 'Register and manage basic supply agreements and their validity dates.']
            ],
            [
                'suffix' => 'ITM',
                'sort_order' => 2,
                'icon' => 'list-bullet',
                'name' => ['ar' => 'بنود العقود', 'en' => 'Contract Items'],
                'description' => ['ar' => 'تحديد الأصناف والخدمات والكميات المشمولة ضمن نطاق العقد.', 'en' => 'Define items, services, and quantities within the contract scope.']
            ],
            [
                'suffix' => 'PRC',
                'sort_order' => 3,
                'icon' => 'tag',
                'name' => ['ar' => 'قوائم أسعار التوريد', 'en' => 'Supply Price Lists'],
                'description' => ['ar' => 'إدارة قوائم الأسعار المتفق عليها للأصناف طوال فترة العقد.', 'en' => 'Manage agreed price lists for items throughout the contract period.']
            ],
            [
                'suffix' => 'PAY',
                'sort_order' => 4,
                'icon' => 'credit-card',
                'name' => ['ar' => 'شروط الدفع', 'en' => 'Payment Terms'],
                'description' => ['ar' => 'تحديد آلية وجدولة الدفعات المالية المتفق عليها مع المورد.', 'en' => 'Define the mechanism and scheduling of financial payments agreed with the vendor.']
            ],
            [
                'suffix' => 'DOC',
                'sort_order' => 5,
                'icon' => 'paper-clip',
                'name' => ['ar' => 'مرفقات العقود', 'en' => 'Contract Documents'],
                'description' => ['ar' => 'الأرشيف الرقمي لنسخ العقود الموقعة والوثائق القانونية المرتبطة.', 'en' => 'Digital archive for signed contract copies and related legal documents.']
            ],
        ]);
        // 2. طلبات الشراء الداخلية (PUR_REQ)
        $seedLayer('PUR_REQ', [
            [
                'suffix' => 'CRT',
                'sort_order' => 1,
                'icon' => 'document-plus',
                'name' => ['ar' => 'إنشاء طلب احتياج', 'en' => 'Create Requisition'],
                'description' => ['ar' => 'تمكين الموظفين من تقديم طلبات الاحتياج للمواد أو الخدمات.', 'en' => 'Enable employees to submit requisitions for materials or services.']
            ],
            [
                'suffix' => 'APP',
                'sort_order' => 2,
                'icon' => 'check-badge',
                'name' => ['ar' => 'اعتماد الطلبات', 'en' => 'Requisition Approvals'],
                'description' => ['ar' => 'دورة اعتماد طلبات الشراء من قبل المديرين المعنيين.', 'en' => 'Purchase requisition approval cycle by relevant managers.']
            ],
            [
                'suffix' => 'CNS',
                'sort_order' => 3,
                'icon' => 'arrows-pointing-in',
                'name' => ['ar' => 'تجميع الطلبات', 'en' => 'Consolidation'],
                'description' => ['ar' => 'تجميع الطلبات المتشابهة من مختلف الأقسام لشرائها كدفعة واحدة.', 'en' => 'Consolidate similar requests from different departments for bulk purchase.']
            ],
            [
                'suffix' => 'TRK',
                'sort_order' => 4,
                'icon' => 'eye',
                'name' => ['ar' => 'متابعة حالة الطلب', 'en' => 'Request Tracking'],
                'description' => ['ar' => 'تتبع مراحل الطلب من الموافقة وحتى وصول البضاعة للمخزن.', 'en' => 'Track request stages from approval until goods arrive at the warehouse.']
            ],
            [
                'suffix' => 'BDG',
                'sort_order' => 5,
                'icon' => 'calculator',
                'name' => ['ar' => 'الربط مع الميزانية', 'en' => 'Budget Verification'],
                'description' => ['ar' => 'التحقق من توفر رصيد مالي في ميزانية القسم قبل اعتماد الشراء.', 'en' => 'Verify financial budget availability in the department before approval.']
            ],
        ]);
        // 3. طلبات تسعير (PUR_RFQ)
        $seedLayer('PUR_RFQ', [
            [
                'suffix' => 'CRT',
                'sort_order' => 1,
                'icon' => 'paper-airplane',
                'name' => ['ar' => 'إنشاء طلب تسعير', 'en' => 'Create RFQ'],
                'description' => ['ar' => 'تحويل طلبات الشراء المعتمدة لطلبات تسعير رسمية للموردين.', 'en' => 'Convert approved requisitions into official RFQs for vendors.']
            ],
            [
                'suffix' => 'REC',
                'sort_order' => 2,
                'icon' => 'arrow-down-on-square-stack',
                'name' => ['ar' => 'عروض الموردين الواردة', 'en' => 'Vendor Quotations'],
                'description' => ['ar' => 'تسجيل وتحليل عروض الأسعار والمواصفات الفنية المستلمة من الموردين.', 'en' => 'Record and analyze price quotes and technical specs received from vendors.']
            ],
            [
                'suffix' => 'CMP',
                'sort_order' => 3,
                'icon' => 'swatch',
                'name' => ['ar' => 'المقارنة والتحليل', 'en' => 'Bid Comparison'],
                'description' => ['ar' => 'مقارنة فنية ومالية تلقائية بين عروض الموردين لاختيار الأنسب.', 'en' => 'Automated technical and financial comparison between vendor bids.']
            ],
            [
                'suffix' => 'SEL',
                'sort_order' => 4,
                'icon' => 'trophy',
                'name' => ['ar' => 'ترسية العطاء', 'en' => 'Bid Awarding'],
                'description' => ['ar' => 'اعتماد المورد الفائز وتحويل العرض المختار إلى أمر شراء.', 'en' => 'Approve the winning vendor and convert the selected bid to a PO.']
            ],
            [
                'suffix' => 'DUE',
                'sort_order' => 5,
                'icon' => 'clock',
                'name' => ['ar' => 'إدارة المواعيد النهائية', 'en' => 'Submission Deadlines'],
                'description' => ['ar' => 'ضبط فترات التقديم وإغلاق استقبال العروض آلياً.', 'en' => 'Set submission periods and automatically close bid reception.']
            ],
        ]);
        // 4. أوامر الشراء (PUR_ORD)
        $seedLayer('PUR_ORD', [
            [
                'suffix' => 'CRT',
                'sort_order' => 1,
                'icon' => 'document-plus',
                'name' => ['ar' => 'إصدار أمر شراء', 'en' => 'Create PO'],
                'description' => ['ar' => 'إنشاء أوامر شراء جديدة وتحديد الأصناف والموردين والأسعار.', 'en' => 'Create new POs and define items, vendors, and prices.']
            ],
            [
                'suffix' => 'MNG',
                'sort_order' => 2,
                'icon' => 'briefcase',
                'name' => ['ar' => 'إدارة أوامر الشراء', 'en' => 'PO Management'],
                'description' => ['ar' => 'متابعة سجل أوامر الشراء وحالاتها المختلفة من الإرسال حتى التوريد.', 'en' => 'Track PO records and their statuses from issuance to delivery.']
            ],
            [
                'suffix' => 'PAY',
                'sort_order' => 3,
                'icon' => 'credit-card',
                'name' => ['ar' => 'شروط الدفع', 'en' => 'Payment Terms'],
                'description' => ['ar' => 'تحديد شروط وجدولة الدفعات المالية المرتبطة بأمر الشراء.', 'en' => 'Define payment terms and schedules linked to the PO.']
            ],
            [
                'suffix' => 'APP',
                'sort_order' => 4,
                'icon' => 'check-badge',
                'name' => ['ar' => 'اعتماد أوامر الشراء', 'en' => 'PO Approvals'],
                'description' => ['ar' => 'نظام اعتمادات أوامر الشراء بناءً على الصلاحيات المالية الممنوحة.', 'en' => 'PO approval system based on granted financial authorities.']
            ],
            [
                'suffix' => 'AMD',
                'sort_order' => 5,
                'icon' => 'pencil-square',
                'name' => ['ar' => 'تعديل أوامر الشراء', 'en' => 'PO Amendment'],
                'description' => ['ar' => 'إجراء تعديلات على أوامر الشراء القائمة مع الاحتفاظ بسجل التغييرات.', 'en' => 'Amend existing POs while maintaining a version history.']
            ],
            [
                'suffix' => 'TRK',
                'sort_order' => 6,
                'icon' => 'truck',
                'name' => ['ar' => 'تتبع التوريد والاستلام', 'en' => 'Delivery Tracking'],
                'description' => ['ar' => 'متابعة وصول الشحنات ومطابقتها مع الجدول الزمني لأمر الشراء.', 'en' => 'Track shipments arrival and match them with the PO schedule.']
            ],
        ]);
        // 5. فواتير المشتريات (PUR_INV)
        $seedLayer('PUR_INV', [
            [
                'suffix' => 'ENT',
                'sort_order' => 1,
                'icon' => 'document-duplicate',
                'name' => ['ar' => 'تسجيل فاتورة مشتريات', 'en' => 'Purchase Invoice Entry'],
                'description' => ['ar' => 'تسجيل فواتير الموردين ومطابقتها مع أوامر الشراء وإشعارات الاستلام.', 'en' => 'Record vendor invoices and match them with POs and GRNs.']
            ],
            [
                'suffix' => 'MTCH',
                'sort_order' => 2,
                'icon' => 'scale',
                'name' => ['ar' => 'نظام مطابقة الفواتير', 'en' => 'Invoice Matching'],
                'description' => ['ar' => 'التحقق من صحة الفاتورة بمقارنتها بالكميات المستلمة والأسعار المتعاقد عليها.', 'en' => 'Verify invoice accuracy by comparing it to received quantities and contracted prices.']
            ],
            [
                'suffix' => 'EXP',
                'sort_order' => 3,
                'icon' => 'plus-circle',
                'name' => ['ar' => 'تكاليف إضافية (Landed Costs)', 'en' => 'Landed Costs'],
                'description' => ['ar' => 'توزيع مصاريف الشحن والجمارك على تكلفة الأصناف المشتراة.', 'en' => 'Allocate shipping and customs expenses to the cost of purchased items.']
            ],
            [
                'suffix' => 'MNG',
                'sort_order' => 4,
                'icon' => 'list-bullet',
                'name' => ['ar' => 'إدارة الفواتير والأرشفة', 'en' => 'Invoice Management'],
                'description' => ['ar' => 'متابعة سجلات الفواتير وحالات سدادها وأرشفتها إلكترونياً.', 'en' => 'Track invoice records, payment statuses, and electronic archiving.']
            ],
            [
                'suffix' => 'APP',
                'sort_order' => 5,
                'icon' => 'shield-check',
                'name' => ['ar' => 'اعتماد الفواتير', 'en' => 'Invoice Approvals'],
                'description' => ['ar' => 'مراجعة واعتماد الفواتير مالياً تمهيداً لترحيلها للحسابات العامة.', 'en' => 'Review and approve invoices financially for GL posting.']
            ],
        ]);
        // 5. فواتير المشتريات (PUR_INV)
        $seedLayer('PUR_INV', [
            [
                'suffix' => 'ENT',
                'sort_order' => 1,
                'icon' => 'document-duplicate',
                'name' => ['ar' => 'تسجيل فاتورة مشتريات', 'en' => 'Purchase Invoice Entry'],
                'description' => ['ar' => 'تسجيل فواتير الموردين ومطابقتها مع أوامر الشراء وإشعارات الاستلام.', 'en' => 'Record vendor invoices and match them with POs and GRNs.']
            ],
            [
                'suffix' => 'MTCH',
                'sort_order' => 2,
                'icon' => 'scale',
                'name' => ['ar' => 'نظام مطابقة الفواتير', 'en' => 'Invoice Matching'],
                'description' => ['ar' => 'التحقق من صحة الفاتورة بمقارنتها بالكميات المستلمة والأسعار المتعاقد عليها.', 'en' => 'Verify invoice accuracy by comparing it to received quantities and contracted prices.']
            ],
            [
                'suffix' => 'EXP',
                'sort_order' => 3,
                'icon' => 'plus-circle',
                'name' => ['ar' => 'تكاليف إضافية (Landed Costs)', 'en' => 'Landed Costs'],
                'description' => ['ar' => 'توزيع مصاريف الشحن والجمارك على تكلفة الأصناف المشتراة.', 'en' => 'Allocate shipping and customs expenses to the cost of purchased items.']
            ],
            [
                'suffix' => 'MNG',
                'sort_order' => 4,
                'icon' => 'list-bullet',
                'name' => ['ar' => 'إدارة الفواتير والأرشفة', 'en' => 'Invoice Management'],
                'description' => ['ar' => 'متابعة سجلات الفواتير وحالات سدادها وأرشفتها إلكترونياً.', 'en' => 'Track invoice records, payment statuses, and electronic archiving.']
            ],
            [
                'suffix' => 'SET',
                'sort_order' => 5,
                'icon' => 'adjustments-vertical',
                'name' => ['ar' => 'إعدادات الفواتير والضرائب', 'en' => 'Invoice & Tax Settings'],
                'description' => ['ar' => 'ضبط إعدادات الضرائب، الخصومات، والربط المحاسبي التلقائي للفواتير.', 'en' => 'Configure tax settings, discounts, and automatic accounting integration for invoices.']
            ],
            [
                'suffix' => 'APP',
                'sort_order' => 6,
                'icon' => 'shield-check',
                'name' => ['ar' => 'اعتماد الفواتير', 'en' => 'Invoice Approvals'],
                'description' => ['ar' => 'مراجعة واعتماد الفواتير مالياً تمهيداً لترحيلها للحسابات العامة.', 'en' => 'Review and approve invoices financially for GL posting.']
            ],
        ]);
        // 6. سداد المدفوعات للموردين (PUR_PAY)
        $seedLayer('PUR_PAY', [
            [
                'suffix' => 'SCH',
                'sort_order' => 1,
                'icon' => 'calendar-days',
                'name' => ['ar' => 'جدولة المدفوعات', 'en' => 'Payment Scheduling'],
                'description' => ['ar' => 'تخطيط مواعيد سداد الفواتير المستحقة بناءً على تاريخ الاستحقاق.', 'en' => 'Plan invoice payment dates based on due dates and aging.']
            ],
            [
                'suffix' => 'PYM',
                'sort_order' => 2,
                'icon' => 'banknotes',
                'name' => ['ar' => 'أوامر دفع الموردين', 'en' => 'Vendor Payments'],
                'description' => ['ar' => 'إصدار سندات الصرف المالي للموردين بمختلف طرق الدفع (شيك، تحويل، نقدي).', 'en' => 'Issue payment vouchers to vendors via various methods (Check, Transfer, Cash).']
            ],
            [
                'suffix' => 'APP',
                'sort_order' => 3,
                'icon' => 'check-circle',
                'name' => ['ar' => 'اعتماد المدفوعات', 'en' => 'Payment Approvals'],
                'description' => ['ar' => 'دورة اعتماد صرف المبالغ المالية للموردين من الإدارة المالية.', 'en' => 'Financial approval cycle for releasing vendor payments.']
            ],
            [
                'suffix' => 'ADV',
                'sort_order' => 4,
                'icon' => 'arrow-up-circle',
                'name' => ['ar' => 'المدفوعات المقدمة', 'en' => 'Advance Payments'],
                'description' => ['ar' => 'تسجيل وإدارة الدفعات المقدمة للموردين وتسويتها مع الفواتير لاحقاً.', 'en' => 'Manage vendor pre-payments and settle them with future invoices.']
            ],
            [
                'suffix' => 'STMT',
                'sort_order' => 5,
                'icon' => 'document-chart-bar',
                'name' => ['ar' => 'كشف حساب مورد', 'en' => 'Vendor Statement'],
                'description' => ['ar' => 'عرض تقرير مفصل بحركة المورد المالية والأرصدة الافتتاحية والمتبقية.', 'en' => 'View detailed vendor financial statements and remaining balances.']
            ],
        ]);
        // 7. مرتجع المشتريات (PUR_RET)
        $seedLayer('PUR_RET', [
            [
                'suffix' => 'CRT',
                'sort_order' => 1,
                'icon' => 'arrow-uturn-left',
                'name' => ['ar' => 'إنشاء طلب مرتجع', 'en' => 'Create Purchase Return'],
                'description' => ['ar' => 'إنشاء طلب رد بضاعة للمورد مع تحديد الأسباب والربط بالفاتورة.', 'en' => 'Create a return request to the vendor with reasons and link to invoice.']
            ],
            [
                'suffix' => 'ISS',
                'sort_order' => 2,
                'icon' => 'archive-box-arrow-down',
                'name' => ['ar' => 'إذن صرف مرتجع', 'en' => 'Return Goods Issue'],
                'description' => ['ar' => 'إصدار مستند إخراج البضاعة من المخزن فعلياً للمورد وتحديث الأرصدة.', 'en' => 'Issue document for physical goods exit from warehouse and update stocks.']
            ],
            [
                'suffix' => 'DBN',
                'sort_order' => 3,
                'icon' => 'document-minus',
                'name' => ['ar' => 'إشعارات مدينة (Debit Note)', 'en' => 'Debit Notes'],
                'description' => ['ar' => 'إصدار الإشعار المدين لتسوية الحسابات المالية وتقليل مديونية المورد.', 'en' => 'Issue Debit Notes for financial settlement and vendor liability reduction.']
            ],
            [
                'suffix' => 'APP',
                'sort_order' => 4,
                'icon' => 'shield-check',
                'name' => ['ar' => 'اعتماد المرتجعات', 'en' => 'Return Approvals'],
                'description' => ['ar' => 'دورة اعتماد عمليات الرد لضمان سلامة الإجراءات المخزنية والمالية.', 'en' => 'Approval cycle for returns to ensure inventory and financial integrity.']
            ],
            [
                'suffix' => 'HST',
                'sort_order' => 5,
                'icon' => 'clipboard-document-check',
                'name' => ['ar' => 'سجل المرتجعات وأسبابها', 'en' => 'Returns History'],
                'description' => ['ar' => 'تتبع سجل البضائع المرتجعة وتحليل أسباب الرد لتقييم كفاءة الموردين.', 'en' => 'Track returned goods history and analyze return reasons for vendor evaluation.']
            ],
        ]);
        // 8. إدارة بيانات الموردين (PUR_VND)
        $seedLayer('PUR_VND', [
            [
                'suffix' => 'MAS',
                'sort_order' => 1,
                'icon' => 'user-plus',
                'name' => ['ar' => 'السجل الرئيسي للموردين', 'en' => 'Vendor Master'],
                'description' => ['ar' => 'إدارة البيانات الأساسية والتجارية والضريبية لجميع الموردين.', 'en' => 'Manage basic, commercial, and tax data for all vendors.']
            ],
            [
                'suffix' => 'CON',
                'sort_order' => 2,
                'icon' => 'identification',
                'name' => ['ar' => 'جهات اتصال الموردين', 'en' => 'Vendor Contacts'],
                'description' => ['ar' => 'سجل ببيانات الأشخاص المسؤولين وطرق التواصل معهم لدى المورد.', 'en' => 'Registry of responsible personnel and contact methods at the vendor.']
            ],
            [
                'suffix' => 'CAT',
                'sort_order' => 3,
                'icon' => 'rectangle-group',
                'name' => ['ar' => 'تصنيفات الموردين', 'en' => 'Vendor Categories'],
                'description' => ['ar' => 'تنظيم الموردين في مجموعات وتصنيفات لتسهيل عمليات البحث والفرز.', 'en' => 'Organize vendors into groups and categories for easier search and filtering.']
            ],
            [
                'suffix' => 'EVL',
                'sort_order' => 4,
                'icon' => 'star',
                'name' => ['ar' => 'تقييم أداء المورد', 'en' => 'Vendor Evaluation'],
                'description' => ['ar' => 'نظام لتقييم كفاءة المورد بناءً على الجودة والالتزام والأسعار.', 'en' => 'System to evaluate vendor efficiency based on quality, commitment, and prices.']
            ],
            [
                'suffix' => 'DOC',
                'sort_order' => 5,
                'icon' => 'document-duplicate',
                'name' => ['ar' => 'وثائق ومستندات المورد', 'en' => 'Vendor Documents'],
                'description' => ['ar' => 'أرشفة السجلات الرسمية والشهادات والوثائق القانونية الخاصة بالمورد.', 'en' => 'Archive official records, certificates, and legal documents of the vendor.']
            ],
            [
                'suffix' => 'BLK',
                'sort_order' => 6,
                'icon' => 'no-symbol',
                'name' => ['ar' => 'الموردين المحظورين', 'en' => 'Blacklisted Vendors'],
                'description' => ['ar' => 'إدارة قائمة الموردين الذين تم إيقاف التعامل معهم وحظر إصدار أوامر شراء لهم.', 'en' => 'Manage vendors with whom dealing is suspended and block PO issuance.']
            ],
        ]);

        // 1. عقود المبيعات والاتفاقيات (SAL_CON)
        $seedLayer('SAL_CON', [
            [
                'suffix' => 'MNG',
                'sort_order' => 1,
                'icon' => 'document-check',
                'name' => ['ar' => 'إدارة عقود البيع', 'en' => 'Sales Contracts'],
                'description' => ['ar' => 'إدارة اتفاقيات البيع طويلة الأجل مع العملاء وتحديد مدة سريانها.', 'en' => 'Manage long-term sales agreements with customers and their validity.']
            ],
            [
                'suffix' => 'ITM',
                'sort_order' => 2,
                'icon' => 'list-bullet',
                'name' => ['ar' => 'بنود التعاقد', 'en' => 'Contract Items'],
                'description' => ['ar' => 'تحديد الأصناف والكميات الملتزم بتوريدها للعميل خلال فترة العقد.', 'en' => 'Define items and quantities committed for delivery during the contract.']
            ],
            [
                'suffix' => 'PRC',
                'sort_order' => 3,
                'icon' => 'tag',
                'name' => ['ar' => 'قوائم أسعار العقود', 'en' => 'Contract Price Lists'],
                'description' => ['ar' => 'ضبط الأسعار التفضيلية المتفق عليها لكل عميل متعاقد.', 'en' => 'Set agreed preferential prices for each contracted customer.']
            ],
            [
                'suffix' => 'TRM',
                'sort_order' => 4,
                'icon' => 'credit-card',
                'name' => ['ar' => 'شروط الدفع والائتمان', 'en' => 'Payment & Credit Terms'],
                'description' => ['ar' => 'تحديد فترات السداد والحدود الائتمانية الممنوحة للعميل.', 'en' => 'Define payment periods and credit limits granted to the customer.']
            ],
            [
                'suffix' => 'USA',
                'sort_order' => 5,
                'icon' => 'chart-pie',
                'name' => ['ar' => 'تتبع المسحوبات', 'en' => 'Usage Tracking'],
                'description' => ['ar' => 'متابعة الكميات التي تم توريدها فعلياً من إجمالي كميات العقد.', 'en' => 'Track quantities actually delivered out of total contract quantities.']
            ],
            [
                'suffix' => 'DOC',
                'sort_order' => 6,
                'icon' => 'paper-clip',
                'name' => ['ar' => 'مرفقات العقود', 'en' => 'Contract Documents'],
                'description' => ['ar' => 'أرشفة النسخ الإلكترونية من العقود والضمانات البنكية للعملاء.', 'en' => 'Archive electronic copies of contracts and customer bank guarantees.']
            ],
        ]);
        // 2. عروض الأسعار (SAL_QUO)
        $seedLayer('SAL_QUO', [
            [
                'suffix' => 'CRT',
                'sort_order' => 1,
                'icon' => 'document-plus',
                'name' => ['ar' => 'إنشاء عرض سعر', 'en' => 'Create Quotation'],
                'description' => ['ar' => 'إعداد عروض أسعار فنية ومالية مفصلة للعملاء.', 'en' => 'Prepare detailed technical and financial quotes for customers.']
            ],
            [
                'suffix' => 'EXP',
                'sort_order' => 2,
                'icon' => 'calendar-days',
                'name' => ['ar' => 'إدارة صلاحية العروض', 'en' => 'Quote Validity'],
                'description' => ['ar' => 'تحديد فترات سريان العروض ومتابعة التواريخ النهائية للقبول.', 'en' => 'Set quote validity periods and track acceptance deadlines.']
            ],
            [
                'suffix' => 'APP',
                'sort_order' => 3,
                'icon' => 'shield-check',
                'name' => ['ar' => 'اعتماد عروض الأسعار', 'en' => 'Quote Approval'],
                'description' => ['ar' => 'دورة موافقة الإدارة على الخصومات والشروط الخاصة في العروض.', 'en' => 'Management approval cycle for discounts and special terms in quotes.']
            ],
            [
                'suffix' => 'REV',
                'sort_order' => 4,
                'icon' => 'clock',
                'name' => ['ar' => 'مراجعات وتعديلات', 'en' => 'Quote Revisions'],
                'description' => ['ar' => 'تتبع نسخ وتعديلات عروض الأسعار (Versioning) بناءً على طلب العميل.', 'en' => 'Track quote versions and revisions based on customer requests.']
            ],
            [
                'suffix' => 'PRN',
                'sort_order' => 5,
                'icon' => 'printer',
                'name' => ['ar' => 'طباعة وتصدير العروض', 'en' => 'Print & Export'],
                'description' => ['ar' => 'توليد عروض الأسعار بصيغ احترافية وإرسالها للعملاء آلياً.', 'en' => 'Generate professional quotes and send them automatically to customers.']
            ],
            [
                'suffix' => 'STT',
                'sort_order' => 6,
                'icon' => 'chart-bar',
                'name' => ['ar' => 'متابعة حالة العروض', 'en' => 'Quote Status Tracking'],
                'description' => ['ar' => 'تحليل أداء المبيعات ومتابعة تحول العروض إلى طلبات مؤكدة.', 'en' => 'Analyze sales performance and track quote conversion to orders.']
            ],
        ]);
        // 3. أوامر البيع (SAL_ORD)
        $seedLayer('SAL_ORD', [
            [
                'suffix' => 'CRT',
                'sort_order' => 1,
                'icon' => 'document-check',
                'name' => ['ar' => 'تأكيد أمر بيع', 'en' => 'Confirm Sales Order'],
                'description' => ['ar' => 'تحويل العروض المقبولة لأوامر بيع رسمية وتحديد جداول التوريد.', 'en' => 'Convert accepted quotes into official sales orders and set delivery schedules.']
            ],
            [
                'suffix' => 'RSV',
                'sort_order' => 2,
                'icon' => 'lock-closed',
                'name' => ['ar' => 'حجز المخزون', 'en' => 'Inventory Reservation'],
                'description' => ['ar' => 'حجز الكميات المطلوبة آلياً من المخزن لضمان توفرها عند الشحن.', 'en' => 'Auto-reserve required quantities from stock to ensure availability for shipment.']
            ],
            [
                'suffix' => 'MNG',
                'sort_order' => 3,
                'icon' => 'queue-list',
                'name' => ['ar' => 'إدارة أوامر البيع', 'en' => 'Order Management'],
                'description' => ['ar' => 'متابعة سجلات وحالات أوامر البيع من الطلب وحتى التسليم.', 'en' => 'Track sales order records and statuses from request to delivery.']
            ],
            [
                'suffix' => 'APP',
                'sort_order' => 4,
                'icon' => 'shield-exclamation',
                'name' => ['ar' => 'اعتماد الائتمان', 'en' => 'Credit Approval'],
                'description' => ['ar' => 'التحقق من الحد الائتماني للعميل قبل تأكيد الطلبات الآجلة.', 'en' => 'Verify customer credit limits before confirming credit orders.']
            ],
            [
                'suffix' => 'SHP',
                'sort_order' => 5,
                'icon' => 'shopping-bag',
                'name' => ['ar' => 'أوامر تجهيز الشحنات', 'en' => 'Picking & Packing'],
                'description' => ['ar' => 'إصدار تعليمات للمستودع لبدء تجهيز وتغليف بضائع العملاء.', 'en' => 'Issue instructions to the warehouse to start picking and packing customer goods.']
            ],
            [
                'suffix' => 'AMD',
                'sort_order' => 6,
                'icon' => 'pencil-square',
                'name' => ['ar' => 'تعديل أوامر البيع', 'en' => 'Order Amendment'],
                'description' => ['ar' => 'إدارة التعديلات على الطلبات المؤكدة مع حفظ نسخ التغييرات.', 'en' => 'Manage amendments to confirmed orders while keeping version history.']
            ],
        ]);
        // 4. فواتير المبيعات (SAL_INV)
        $seedLayer('SAL_INV', [
            [
                'suffix' => 'GEN',
                'sort_order' => 1,
                'icon' => 'document-duplicate',
                'name' => ['ar' => 'توليد فاتورة مبيعات', 'en' => 'Generate Invoice'],
                'description' => ['ar' => 'تحويل أوامر البيع وشحنات المستودع إلى فواتير ضريبية.', 'en' => 'Convert sales orders and warehouse shipments into tax invoices.']
            ],
            [
                'suffix' => 'EINV',
                'sort_order' => 2,
                'icon' => 'globe-alt',
                'name' => ['ar' => 'الفاتورة الإلكترونية', 'en' => 'E-Invoicing'],
                'description' => ['ar' => 'إرسال الفواتير والربط مع بوابات الضرائب الرسمية (API).', 'en' => 'Submit invoices and integrate with official tax portals (API).']
            ],
            [
                'suffix' => 'MNG',
                'sort_order' => 3,
                'icon' => 'list-bullet',
                'name' => ['ar' => 'إدارة الفواتير والأرشفة', 'en' => 'Invoice Management'],
                'description' => ['ar' => 'متابعة سجلات الفواتير المعتمدة وأرشفتها إلكترونياً.', 'en' => 'Track approved invoice records and their electronic archiving.']
            ],
            [
                'suffix' => 'APP',
                'sort_order' => 4,
                'icon' => 'shield-check',
                'name' => ['ar' => 'اعتماد الفواتير', 'en' => 'Invoice Approvals'],
                'description' => ['ar' => 'المراجعة المحاسبية للفواتير قبل الترحيل النهائي للحسابات.', 'en' => 'Accounting review of invoices before final posting to GL.']
            ],
            [
                'suffix' => 'SET',
                'sort_order' => 5,
                'icon' => 'cog-8-tooth',
                'name' => ['ar' => 'إعدادات الفواتير', 'en' => 'Invoice Settings'],
                'description' => ['ar' => 'ضبط قوالب الطباعة، الضرائب، والتسلسل الرقمي للفواتير.', 'en' => 'Configure print templates, taxes, and invoice numbering sequences.']
            ],
        ]);
        // 5. تحصيل المقبوضات والديون (SAL_COL)
        $seedLayer('SAL_COL', [
            [
                'suffix' => 'RCP',
                'sort_order' => 1,
                'icon' => 'banknotes',
                'name' => ['ar' => 'سندات القبض', 'en' => 'Receipt Vouchers'],
                'description' => ['ar' => 'إصدار سندات استلام المبالغ المالية من العملاء بمختلف طرق الدفع.', 'en' => 'Issue payment receipt vouchers from customers via various methods.']
            ],
            [
                'suffix' => 'AGN',
                'sort_order' => 2,
                'icon' => 'chart-bar-square',
                'name' => ['ar' => 'أعمار الديون', 'en' => 'AR Aging Report'],
                'description' => ['ar' => 'تحليل مديونيات العملاء المتأخرة وتصنيفها حسب فترات التأخير.', 'en' => 'Analyze overdue customer debts and classify them by aging periods.']
            ],
            [
                'suffix' => 'REM',
                'sort_order' => 3,
                'icon' => 'bell-alert',
                'name' => ['ar' => 'مطالبات التحصيل', 'en' => 'Collection Reminders'],
                'description' => ['ar' => 'إدارة وإرسال إخطارات السداد للعملاء المتأخرين آلياً.', 'en' => 'Manage and send payment notifications to overdue customers automatically.']
            ],
            [
                'suffix' => 'STL',
                'sort_order' => 4,
                'icon' => 'scale',
                'name' => ['ar' => 'تسوية الحسابات', 'en' => 'Account Settlement'],
                'description' => ['ar' => 'إجراء التسويات المالية والخصومات الممنوحة على أرصدة العملاء.', 'en' => 'Perform financial settlements and discounts on customer balances.']
            ],
            [
                'suffix' => 'STMT',
                'sort_order' => 5,
                'icon' => 'document-chart-bar',
                'name' => ['ar' => 'كشف حساب عميل', 'en' => 'Customer Statement'],
                'description' => ['ar' => 'عرض تقرير مفصل بحركة العميل المالية والأرصدة المتبقية.', 'en' => 'View detailed customer financial statements and remaining balances.']
            ],
        ]);
        // 5. تحصيل المقبوضات والديون (SAL_COL)
        $seedLayer('SAL_COL', [
            [
                'suffix' => 'RCP',
                'sort_order' => 1,
                'icon' => 'banknotes',
                'name' => ['ar' => 'سندات القبض', 'en' => 'Receipt Vouchers'],
                'description' => ['ar' => 'إصدار سندات استلام المبالغ المالية من العملاء بمختلف طرق الدفع.', 'en' => 'Issue payment receipt vouchers from customers via various methods.']
            ],
            [
                'suffix' => 'AGN',
                'sort_order' => 2,
                'icon' => 'chart-bar-square',
                'name' => ['ar' => 'أعمار الديون', 'en' => 'AR Aging Report'],
                'description' => ['ar' => 'تحليل مديونيات العملاء المتأخرة وتصنيفها حسب فترات التأخير.', 'en' => 'Analyze overdue customer debts and classify them by aging periods.']
            ],
            [
                'suffix' => 'REM',
                'sort_order' => 3,
                'icon' => 'bell-alert',
                'name' => ['ar' => 'مطالبات التحصيل', 'en' => 'Collection Reminders'],
                'description' => ['ar' => 'إدارة وإرسال إخطارات السداد للعملاء المتأخرين آلياً.', 'en' => 'Manage and send payment notifications to overdue customers automatically.']
            ],
            [
                'suffix' => 'STL',
                'sort_order' => 4,
                'icon' => 'scale',
                'name' => ['ar' => 'تسوية الحسابات', 'en' => 'Account Settlement'],
                'description' => ['ar' => 'إجراء التسويات المالية والخصومات الممنوحة على أرصدة العملاء.', 'en' => 'Perform financial settlements and discounts on customer balances.']
            ],
            [
                'suffix' => 'STMT',
                'sort_order' => 5,
                'icon' => 'document-chart-bar',
                'name' => ['ar' => 'كشف حساب عميل', 'en' => 'Customer Statement'],
                'description' => ['ar' => 'عرض تقرير مفصل بحركة العميل المالية والأرصدة المتبقية.', 'en' => 'View detailed customer financial statements and remaining balances.']
            ],
        ]);
// 7. نقاط البيع (SAL_POS)
        $seedLayer('SAL_POS', [
            [
                'suffix' => 'REG',
                'sort_order' => 1,
                'icon' => 'computer-desktop',
                'name' => ['ar' => 'شاشة الكاشير السريعة', 'en' => 'POS Register'],
                'description' => ['ar' => 'واجهة البيع المباشر ودعم الباركود لإصدار الفواتير النقدية.', 'en' => 'Direct sales interface and barcode support for cash invoicing.']
            ],
            [
                'suffix' => 'SES',
                'sort_order' => 2,
                'icon' => 'key',
                'name' => ['ar' => 'إدارة الورديات والعهد', 'en' => 'Shift Management'],
                'description' => ['ar' => 'فتح وإغلاق فترات البيع ومتابعة عهدة الكاشير المالية.', 'en' => 'Open and close sales shifts and track cashier cash custody.']
            ],
            [
                'suffix' => 'PYM',
                'sort_order' => 3,
                'icon' => 'credit-card',
                'name' => ['ar' => 'طرق الدفع المتعددة', 'en' => 'Quick Payment'],
                'description' => ['ar' => 'إدارة عمليات الدفع بالبطاقات أو النقد أو المحافظ الإلكترونية.', 'en' => 'Manage payments via cards, cash, or e-wallets.']
            ],
            [
                'suffix' => 'RET',
                'sort_order' => 4,
                'icon' => 'arrow-uturn-left',
                'name' => ['ar' => 'مرتجع نقاط البيع', 'en' => 'POS Returns'],
                'description' => ['ar' => 'معالجة المرتجعات السريعة للعملاء مباشرة من شاشة البيع.', 'en' => 'Process quick customer returns directly from the sales screen.']
            ],
            [
                'suffix' => 'XRC',
                'sort_order' => 5,
                'icon' => 'calculator',
                'name' => ['ar' => 'تقارير الجرد اليومي (Z-Report)', 'en' => 'End of Day Reports'],
                'description' => ['ar' => 'تقرير ختامي لإيرادات اليوم ومطابقة النقدية مع مبيعات النظام.', 'en' => 'Final daily revenue report and matching cash with system sales.']
            ],
            [
                'suffix' => 'SET',
                'sort_order' => 6,
                'icon' => 'cog',
                'name' => ['ar' => 'إعدادات أجهزة النقطة', 'en' => 'POS Device Settings'],
                'description' => ['ar' => 'ضبط إعدادات الطابعات، الأدراج، وشاشات العرض الملحقة.', 'en' => 'Configure printer settings, cash drawers, and attached displays.']
            ],
        ]);
// 1. بيانات المشاريع الأساسية (PRJ_MST)
        $seedLayer('PRJ_MST', [
            [
                'suffix' => 'CAT',
                'sort_order' => 1,
                'icon' => 'folder-open',
                'name' => ['ar' => 'تصنيفات المشاريع', 'en' => 'Project Categories'],
                'description' => ['ar' => 'تنظيم المشاريع في مجموعات رئيسية حسب قطاع العمل أو جهة التعاقد.', 'en' => 'Organize projects into major groups by sector or contracting entity.']
            ],
            [
                'suffix' => 'TYP',
                'sort_order' => 2,
                'icon' => 'rectangle-stack',
                'name' => ['ar' => 'أنواع المشاريع', 'en' => 'Project Types'],
                'description' => ['ar' => 'تحديد طبيعة العمل الفنية للمشاريع لضمان دقة التقارير والإدارة.', 'en' => 'Define the technical nature of projects for accurate reporting and management.']
            ],
            [
                'suffix' => 'MST',
                'sort_order' => 3,
                'icon' => 'building-office-2',
                'name' => ['ar' => 'دليل المشاريع', 'en' => 'Project Master'],
                'description' => ['ar' => 'السجل المركزي لكافة بيانات المشاريع المتعاقد عليها وتفاصيلها الأساسية.', 'en' => 'The central record for all contracted projects and their basic details.']
            ],
            [
                'suffix' => 'SET',
                'sort_order' => 4,
                'icon' => 'adjustments-horizontal',
                'name' => ['ar' => 'إعدادات المشاريع', 'en' => 'Project Settings'],
                'description' => ['ar' => 'ضبط معايير العمل، حالات المشاريع، وقواعد الترقيم التلقائي.', 'en' => 'Configure work standards, project statuses, and auto-numbering rules.']
            ],
            [
                'suffix' => 'STD',
                'sort_order' => 5,
                'icon' => 'magnifying-glass-circle',
                'name' => ['ar' => 'دراسة المشاريع', 'en' => 'Project Feasibility'],
                'description' => ['ar' => 'إجراء الدراسات الفنية والمالية الأولية للمشاريع قبل بدء التنفيذ.', 'en' => 'Conduct initial technical and financial feasibility studies before execution.']
            ],
        ]);
        // 2. تخطيط وجدولة المشاريع (PRJ_PLN)
        $seedLayer('PRJ_PLN', [
            [
                'suffix' => 'WBS',
                'sort_order' => 1,
                'icon' => 'list-bullet',
                'name' => ['ar' => 'هيكل تجزئة العمل (WBS)', 'en' => 'Work Breakdown Structure'],
                'description' => ['ar' => 'تقسيم المشروع إلى مراحل ومهام قابلة للإدارة والتتبع.', 'en' => 'Divide the project into manageable phases and tasks for tracking.']
            ],
            [
                'suffix' => 'GNT',
                'sort_order' => 2,
                'icon' => 'chart-bar',
                'name' => ['ar' => 'مخطط جانت التفاعلي', 'en' => 'Gantt Chart'],
                'description' => ['ar' => 'عرض مرئي للجدول الزمني والعلاقات بين مهام المشروع.', 'en' => 'Visual representation of the timeline and relationships between tasks.']
            ],
            [
                'suffix' => 'MLS',
                'sort_order' => 3,
                'icon' => 'flag',
                'name' => ['ar' => 'المعالم الرئيسية للتسليم', 'en' => 'Project Milestones'],
                'description' => ['ar' => 'تحديد نقاط الإنجاز الكبرى وتواريخ الاستحقاق الهامة للمشروع.', 'en' => 'Define major achievement points and critical due dates for the project.']
            ],
            [
                'suffix' => 'SCH',
                'sort_order' => 4,
                'icon' => 'calendar-days',
                'name' => ['ar' => 'إدارة الجدول الزمني', 'en' => 'Project Schedule'],
                'description' => ['ar' => 'ضبط ومراقبة التواريخ المخططة مقابل التواريخ الفعلية للتنفيذ.', 'en' => 'Set and monitor planned dates versus actual execution dates.']
            ],
            [
                'suffix' => 'CRT',
                'sort_order' => 5,
                'icon' => 'exclamation-triangle',
                'name' => ['ar' => 'تحليل المسار الحرج', 'en' => 'Critical Path Analysis'],
                'description' => ['ar' => 'تحديد المهام الحرجة التي تؤثر بشكل مباشر على تاريخ انتهاء المشروع.', 'en' => 'Identify critical tasks that directly affect the project completion date.']
            ],
        ]);
        // 3. إدارة موارد المشاريع (PRJ_RES)
        $seedLayer('PRJ_RES', [
            [
                'suffix' => 'STF',
                'sort_order' => 1,
                'icon' => 'user-group',
                'name' => ['ar' => 'تخصيص القوى العاملة', 'en' => 'Staff Allocation'],
                'description' => ['ar' => 'تعيين الفرق والموظفين لمهام المشروع بناءً على التوفر والمهارات.', 'en' => 'Assign teams and staff to project tasks based on availability and skills.']
            ],
            [
                'suffix' => 'EQP',
                'sort_order' => 2,
                'icon' => 'truck',
                'name' => ['ar' => 'إدارة وتوزيع المعدات', 'en' => 'Equipment Dispatch'],
                'description' => ['ar' => 'جدولة حركة المعدات والآلات وتخصيصها لمواقع العمل المختلفة.', 'en' => 'Schedule equipment movement and allocate it to various work sites.']
            ],
            [
                'suffix' => 'MAT',
                'sort_order' => 3,
                'icon' => 'cube-transparent',
                'name' => ['ar' => 'تخصيص مواد المشروع', 'en' => 'Material Allocation'],
                'description' => ['ar' => 'ربط كميات المواد المطلوبة بالمهام وجدولتها مع إدارة المخازن.', 'en' => 'Link required material quantities to tasks and schedule them with inventory.']
            ],
            [
                'suffix' => 'UTL',
                'sort_order' => 4,
                'icon' => 'chart-pie',
                'name' => ['ar' => 'تحليل استهلاك الموارد', 'en' => 'Resource Utilization'],
                'description' => ['ar' => 'قياس كفاءة استخدام الموارد البشرية والمادية وتقليل فترات التعطل.', 'en' => 'Measure the efficiency of human and physical resources and reduce downtime.']
            ],
            [
                'suffix' => 'REL',
                'sort_order' => 5,
                'icon' => 'user-minus',
                'name' => ['ar' => 'تحرير وإعادة تدوير الموارد', 'en' => 'Resource Release'],
                'description' => ['ar' => 'إنهاء ارتباط المورد بالمهمة وتحديث حالته للجاهزية لمشاريع أخرى.', 'en' => 'Release resource from task and update status for next projects.']
            ],
        ]);
        // 4. تكاليف وميزانيات المشاريع (PRJ_CST)
        $seedLayer('PRJ_CST', [
            [
                'suffix' => 'BGT',
                'sort_order' => 1,
                'icon' => 'calculator',
                'name' => ['ar' => 'تخطيط ميزانية المشروع', 'en' => 'Project Budgeting'],
                'description' => ['ar' => 'إعداد وتقدير الميزانيات التقديرية لكل بنود ومراحل المشروع.', 'en' => 'Prepare and estimate budgets for all project items and phases.']
            ],
            [
                'suffix' => 'ACT',
                'sort_order' => 2,
                'icon' => 'currency-dollar',
                'name' => ['ar' => 'رصد التكاليف الفعلية', 'en' => 'Actual Costs Tracking'],
                'description' => ['ar' => 'تجميع كافة المصاريف الفعلية المباشرة وغير المباشرة المرتبطة بالمشروع.', 'en' => 'Collect all actual direct and indirect expenses related to the project.']
            ],
            [
                'suffix' => 'VAR',
                'sort_order' => 3,
                'icon' => 'chart-pie',
                'name' => ['ar' => 'تحليل انحراف الميزانية', 'en' => 'Budget Variance'],
                'description' => ['ar' => 'مقارنة التكاليف الفعلية بالمخطط المالي وتحديد فجوات الصرف.', 'en' => 'Compare actual costs with financial plans and identify spending gaps.']
            ],
            [
                'suffix' => 'EVM',
                'sort_order' => 4,
                'icon' => 'presentation-chart-line',
                'name' => ['ar' => 'تحليل القيمة المكتسبة (EVM)', 'en' => 'Earned Value Analysis'],
                'description' => ['ar' => 'قياس كفاءة أداء المشروع من حيث التكلفة والجدول الزمني المنجز.', 'en' => 'Measure project performance efficiency in terms of cost and schedule.']
            ],
            [
                'suffix' => 'DIR',
                'sort_order' => 5,
                'icon' => 'credit-card',
                'name' => ['ar' => 'إدارة التكاليف المباشرة', 'en' => 'Direct Expenses Management'],
                'description' => ['ar' => 'تسجيل وتتبع المصاريف النثرية واليومية المباشرة في مواقع العمل.', 'en' => 'Record and track daily direct out-of-pocket expenses at work sites.']
            ],
        ]);
        // 5. المهام ومتابعة الإنجاز (PRJ_TSK)
        $seedLayer('PRJ_TSK', [
            [
                'suffix' => 'LST',
                'sort_order' => 1,
                'icon' => 'clipboard-document-list',
                'name' => ['ar' => 'قائمة المهام اليومية', 'en' => 'My Task List'],
                'description' => ['ar' => 'عرض وإدارة المهام المسندة لفريق العمل وتحديد أولوياتها.', 'en' => 'Display and manage assigned tasks and set their priorities.']
            ],
            [
                'suffix' => 'TMS',
                'sort_order' => 2,
                'icon' => 'clock',
                'name' => ['ar' => 'سجلات الوقت (Timesheets)', 'en' => 'Timesheets'],
                'description' => ['ar' => 'تسجيل الساعات الفعلية المستغرقة في تنفيذ مهام المشروع.', 'en' => 'Record actual hours spent on executing project tasks.']
            ],
            [
                'suffix' => 'PRG',
                'sort_order' => 3,
                'icon' => 'arrow-trending-up',
                'name' => ['ar' => 'متابعة نسب الإنجاز', 'en' => 'Progress Tracking'],
                'description' => ['ar' => 'تحديث ومراقبة التقدم الفعلي للمهام مقارنة بالمخطط الزمني.', 'en' => 'Update and monitor actual task progress versus the timeline.']
            ],
            [
                'suffix' => 'WRK',
                'sort_order' => 4,
                'icon' => 'document-text',
                'name' => ['ar' => 'تقارير الإنجاز اليومية', 'en' => 'Daily Work Reports'],
                'description' => ['ar' => 'توثيق أحداث العمل اليومية والمعوقات الفنية في مواقع المشاريع.', 'en' => 'Document daily work events and technical obstacles at project sites.']
            ],
            [
                'suffix' => 'REV',
                'sort_order' => 5,
                'icon' => 'check-badge',
                'name' => ['ar' => 'مراجعة واعتماد الإنجاز', 'en' => 'Task Approval'],
                'description' => ['ar' => 'شاشة المراجعة الفنية والاعتماد للمهام المنجزة من قبل فريق العمل.', 'en' => 'Technical review and approval screen for tasks completed by the team.']
            ],
        ]);
        // 6. مستندات ومخططات المشاريع (PRJ_DOC)
        $seedLayer('PRJ_DOC', [
            [
                'suffix' => 'DWG',
                'sort_order' => 1,
                'icon' => 'map',
                'name' => ['ar' => 'المخططات والرسومات', 'en' => 'Engineering Drawings'],
                'description' => ['ar' => 'أرشفة وإدارة المخططات الهندسية والرسومات الفنية الخاصة بالمشروع.', 'en' => 'Archive and manage engineering drawings and technical blueprints.']
            ],
            [
                'suffix' => 'CON',
                'sort_order' => 2,
                'icon' => 'document-check',
                'name' => ['ar' => 'وثائق العقود والاتفاقيات', 'en' => 'Project Contracts'],
                'description' => ['ar' => 'حفظ العقود الموقعة مع العملاء والموردين ومقاولي الباطن.', 'en' => 'Save signed contracts with customers, vendors, and sub-contractors.']
            ],
            [
                'suffix' => 'IMG',
                'sort_order' => 3,
                'icon' => 'camera',
                'name' => ['ar' => 'التوثيق الصوري للموقع', 'en' => 'Site Documentation'],
                'description' => ['ar' => 'مكتبة صور وفيديوهات لتوثيق مراحل الإنجاز الفعلي في مواقع العمل.', 'en' => 'Photo and video library to document actual progress at work sites.']
            ],
            [
                'suffix' => 'SUB',
                'sort_order' => 4,
                'icon' => 'paper-airplane',
                'name' => ['ar' => 'إدارة التقديمات (Submittals)', 'en' => 'Project Submittals'],
                'description' => ['ar' => 'تتبع طلبات اعتماد المواد والعينات والمخططات من قبل الاستشاري.', 'en' => 'Track material, sample, and drawing approval requests by the consultant.']
            ],
            [
                'suffix' => 'PRM',
                'sort_order' => 5,
                'icon' => 'identification',
                'name' => ['ar' => 'التصاريح والتراخيص', 'en' => 'Permits & Licenses'],
                'description' => ['ar' => 'إدارة التراخيص القانونية وتصاريح العمل اللازمة لتنفيذ المشروع.', 'en' => 'Manage legal licenses and work permits required for project execution.']
            ],
        ]);
    }
}
