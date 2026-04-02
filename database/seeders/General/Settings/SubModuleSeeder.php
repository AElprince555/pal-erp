<?php

namespace Database\Seeders\General\Settings;

use App\Models\Module;
use Illuminate\Database\Seeder;

class SubModuleSeeder extends Seeder
{
    public function run(): void
    {
        // ==========================================
        // 1. الإعدادات العامة (GEN)
        // ==========================================
        // --- 1. الإعدادات العامة (GEN) ---
        $this->seedSubs('GEN', [
            [
                'code' => 'GEN_WRD',
                'name' => ['ar' => 'العالم والبيانات المركزية', 'en' => 'World & Central Data'],
                'description' => ['ar' => 'القاعدة المركزية لإدارة بيانات الأشخاص، الكيانات، والنطاقات الجغرافية.', 'en' => 'Central base for managing people, entities, and geographical data.']
            ],
            [
                'code' => 'GEN_APP',
                'name' => ['ar' => 'التطبيقات العامة والتواصل', 'en' => 'General Apps & Communication'],
                'description' => ['ar' => 'أدوات العمل المشترك مثل المحادثات الداخلية (Chat)، صندوق الرسائل، والتقويم.', 'en' => 'Collaboration tools such as internal chat, messaging inbox, and calendar.']
            ],
            [
                'code' => 'GEN_SET',
                'name' => ['ar' => 'إعدادات النظام', 'en' => 'System Settings'],
                'description' => ['ar' => 'تهيئة إعدادات النظام الأساسية، العملات، والتقويم المالي.', 'en' => 'Configure core system settings, currencies, and fiscal calendars.']
            ],
            [
                'code' => 'GEN_SEC',
                'name' => ['ar' => 'الأمن والصلاحيات', 'en' => 'Security & Roles'],
                'description' => ['ar' => 'إدارة المستخدمين، المجموعات، وصلاحيات الوصول المتقدمة.', 'en' => 'Manage users, groups, and advanced access permissions.']
            ],
            [
                'code' => 'GEN_AUD',
                'name' => ['ar' => 'سجل العمليات (Audit Trail)', 'en' => 'Audit Trail'],
                'description' => ['ar' => 'سجل كامل لجميع التغييرات التي تمت على البيانات داخل النظام.', 'en' => 'Full log of all data changes performed within the system.']
            ],
            [
                'code' => 'GEN_NOT',
                'name' => ['ar' => 'مركز التنبيهات', 'en' => 'Notifications'],
                'description' => ['ar' => 'إدارة إشعارات النظام، البريد الإلكتروني، والرسائل القصيرة.', 'en' => 'Manage system alerts, emails, and SMS notifications.']
            ],
            [
                'code' => 'GEN_FIL',
                'name' => ['ar' => 'إدارة الملفات', 'en' => 'File Management'],
                'description' => ['ar' => 'إدارة المرفقات والمستندات المؤرشفة والمساحات التخزينية.', 'en' => 'Manage attachments, archived documents, and storage spaces.']
            ],
        ]);

        // ==========================================
        // 2. الإدارة المالية (FIN)
        // ==========================================
        $this->seedSubs('FIN', [
            ['code' => 'FIN_GL',  'name' => ['ar' => 'الأستاذ العام', 'en' => 'General Ledger'], 'description' => ['ar' => 'الأساس المحاسبي، شجرة الحسابات، وقيود اليومية والسنوات المالية.', 'en' => 'Accounting core, Chart of Accounts, journal entries, and fiscal years.']],
            ['code' => 'FIN_AP',  'name' => ['ar' => 'حسابات الموردين', 'en' => 'Accounts Payable'], 'description' => ['ar' => 'تتبع مديونيات الموردين، الفواتير المستلمة، وجدولة الدفعات.', 'en' => 'Track vendor liabilities, received invoices, and payment scheduling.']],
            ['code' => 'FIN_AR',  'name' => ['ar' => 'حسابات العملاء', 'en' => 'Accounts Receivable'], 'description' => ['ar' => 'إدارة مديونيات العملاء، التحصيلات، وإشعارات الخصم والإضافة.', 'en' => 'Manage customer receivables, collections, and debit/credit notes.']],
            ['code' => 'FIN_BNK', 'name' => ['ar' => 'البنوك والمصارف', 'en' => 'Banks Management'], 'description' => ['ar' => 'إدارة الحسابات البنكية، دفاتر الشيكات، والمطابقات البنكية.', 'en' => 'Manage bank accounts, cheque books, and bank reconciliations.']],
            ['code' => 'FIN_CSH', 'name' => ['ar' => 'الخزينة والنقدية', 'en' => 'Cash Management'], 'description' => ['ar' => 'إدارة خزائن النقدية، حركات الصندوق المباشرة، وعمليات الجرد.', 'en' => 'Manage cash boxes, direct cash movements, and audit processes.']],
            ['code' => 'FIN_FND', 'name' => ['ar' => 'العهد والأمانات', 'en' => 'Petty Cash & Funds'], 'description' => ['ar' => 'إدارة عهد الموظفين، طلبات الصرف، وتسوية المصاريف النثرية.', 'en' => 'Manage employee petty cash, cash requests, and expense settlements.']],
            ['code' => 'FIN_AST', 'name' => ['ar' => 'الأصول الثابتة', 'en' => 'Fixed Assets'], 'description' => ['ar' => 'تتبع الأصول، احتساب الإهلاك، وعمليات الصيانة والاستبعاد.', 'en' => 'Track assets, calculate depreciation, and manage maintenance/disposals.']],
            ['code' => 'FIN_TAX', 'name' => ['ar' => 'إدارة الضرائب', 'en' => 'Tax Management'], 'description' => ['ar' => 'إدارة ضريبة القيمة المضافة، ضرائب الاستقطاع، والإقرارات الضريبية.', 'en' => 'Manage VAT, withholding taxes, and tax filing reports.']],
            ['code' => 'FIN_LON', 'name' => ['ar' => 'التمويل والقروض', 'en' => 'Loans & Finance'], 'description' => ['ar' => 'إدارة القروض المؤسسية، خطابات الضمان، والالتزامات التمويلية.', 'en' => 'Manage corporate loans, letters of guarantee, and financial liabilities.']],
            ['code' => 'FIN_FCT', 'name' => ['ar' => 'التوقعات والتحليل المالي', 'en' => 'Financial Forecasting'], 'description' => ['ar' => 'تحليل الأداء المستقبلي، توقعات الكاش فلو، والنسب المالية.', 'en' => 'Analyze future performance, cash flow forecasting, and financial ratios.']],
            ['code' => 'FIN_RPT', 'name' => ['ar' => 'التقارير المالية والختامية', 'en' => 'Financial Reporting'], 'description' => ['ar' => 'توليد القوائم المالية الموحدة وتقارير المراجعة والختاميات.', 'en' => 'Generate consolidated financial statements and audit reports.']],
            ['code' => 'FIN_BGT', 'name' => ['ar' => 'الموازنات التقديرية', 'en' => 'Budgeting'], 'description' => ['ar' => 'تخطيط الميزانيات التقديرية ومراقبة الانحرافات عن الصرف الفعلي.', 'en' => 'Plan estimated budgets and monitor actual spending variances.']],
        ]);

        // ==========================================
        // 3. الموارد البشرية (HR)
        // ==========================================
        $this->seedSubs('HR', [
            ['code' => 'HR_ORG', 'name' => ['ar' => 'الهيكل التنظيمي والشركات', 'en' => 'Organization & Entities'], 'description' => ['ar' => 'إدارة شجرة الأقسام، الشركات التابعة، المسميات الوظيفية والدرجات.', 'en' => 'Manage department tree, subsidiaries, job titles, and grades.']],
            ['code' => 'HR_EMP', 'name' => ['ar' => 'إدارة شؤون الموظفين', 'en' => 'Employees Management'], 'description' => ['ar' => 'ملفات الموظفين، العقود، المستندات الرسمية، والإجازات.', 'en' => 'Employee profiles, contracts, official documents, and leaves.']],
            ['code' => 'HR_ATT', 'name' => ['ar' => 'الحضور والانصراف والورديات', 'en' => 'Attendance & Shifts'], 'description' => ['ar' => 'إدارة ورديات العمل، سجلات البصمة، وتأخيرات الموظفين.', 'en' => 'Manage work shifts, attendance logs, and late tracking.']],
            ['code' => 'HR_PAY', 'name' => ['ar' => 'مسيرات الرواتب', 'en' => 'Payroll'], 'description' => ['ar' => 'احتساب الرواتب، البدلات، الاستقطاعات، وتحويلات البنوك.', 'en' => 'Calculate salaries, allowances, deductions, and bank transfers.']],
            ['code' => 'HR_REC', 'name' => ['ar' => 'التوظيف والتعيين', 'en' => 'Recruitment'], 'description' => ['ar' => 'إدارة طلبات التوظيف، المقابلات، وتقييم المتقدمين للعمل.', 'en' => 'Manage job requisitions, interviews, and candidate evaluations.']],
            ['code' => 'HR_PER', 'name' => ['ar' => 'تقييم الأداء والمواهب', 'en' => 'Performance'], 'description' => ['ar' => 'تقييم أداء الموظفين، تحديد الأهداف الدورية (KPIs)، ومتابعة الإنجاز.', 'en' => 'Employee performance evaluation, setting KPIs, and tracking achievements.']],
            ['code' => 'HR_ESS', 'name' => ['ar' => 'الخدمة الذاتية للموظف', 'en' => 'Employee Self-Service'], 'description' => ['ar' => 'بوابة الموظفين لتقديم طلبات الإجازات، السلف، واستعراض قسائم الراتب.', 'en' => 'Employee portal for leave requests, loans, and payslip viewing.']],
        ]);

        // ==========================================
        // 4. المخازن والمستودعات (INV)
        // ==========================================
        $this->seedSubs('INV', [
            ['code' => 'INV_MST', 'name' => ['ar' => 'البيانات الأساسية', 'en' => 'Master Data'], 'description' => ['ar' => 'تعريف الأصناف، المجموعات، الوحدات، والمستودعات.', 'en' => 'Define items, categories, units, and warehouses.']],
            ['code' => 'INV_OPS', 'name' => ['ar' => 'العمليات المخزنية', 'en' => 'Stock Operations'], 'description' => ['ar' => 'عمليات استلام، صرف، وتحويل البضائع بين المستودعات.', 'en' => 'Handle stock receipts, issues, and inter-warehouse transfers.']],
            ['code' => 'INV_STK', 'name' => ['ar' => 'الجرد والتسويات', 'en' => 'Stock Audit'], 'description' => ['ar' => 'جرد المخزون الفعلي، معالجة العجز والزيادة التسوية.', 'en' => 'Physical stock count and managing shortage/surplus adjustments.']],
            ['code' => 'INV_VAL', 'name' => ['ar' => 'تقييم المخزون', 'en' => 'Inventory Valuation'], 'description' => ['ar' => 'احتساب تكلفة المخزون (متوسط مرجح/FIFO) وقيمة بضاعة آخر المدة.', 'en' => 'Calculate stock costs (Weighted Average/FIFO) and ending inventory value.']],
        ]);

        // ==========================================
        // 5. المبيعات (SAL)
        // ==========================================
        $this->seedSubs('SAL', [
            ['code' => 'SAL_CON', 'name' => ['ar' => 'عقود المبيعات والاتفاقيات', 'en' => 'Sales Contracts'], 'description' => ['ar' => 'إدارة عقود المبيعات طويلة الأجل وتتبع الكميات المسحوبة والالتزامات.', 'en' => 'Manage long-term sales contracts and track withdrawn quantities.']],
            ['code' => 'SAL_QUO', 'name' => ['ar' => 'عروض الأسعار', 'en' => 'Quotations'], 'description' => ['ar' => 'إصدار ومتابعة عروض الأسعار المقدمة للعملاء.', 'en' => 'Issue and track sales quotations provided to customers.']],
            ['code' => 'SAL_ORD', 'name' => ['ar' => 'أوامر البيع', 'en' => 'Sales Orders'], 'description' => ['ar' => 'إدارة طلبات البيع المؤكدة وحجز الكميات مخزنياً استعداداً للتسليم.', 'en' => 'Manage confirmed sales orders and inventory reservations for delivery.']],
            ['code' => 'SAL_INV', 'name' => ['ar' => 'فواتير المبيعات', 'en' => 'Sales Invoices'], 'description' => ['ar' => 'إصدار الفواتير الضريبية والمبسطة والربط مع المالية للتحصيل.', 'en' => 'Issue tax invoices and integrate with finance module for collection.']],
            ['code' => 'SAL_COL', 'name' => ['ar' => 'تحصيل المقبوضات والديون', 'en' => 'Collections & Receipts'], 'description' => ['ar' => 'متابعة الدفعات المستحقة، أعمار الديون، وتحصيل أموال العملاء.', 'en' => 'Track due payments, aging, and collect customer funds.']],
            ['code' => 'SAL_RET', 'name' => ['ar' => 'مرتجع المبيعات', 'en' => 'Sales Returns'], 'description' => ['ar' => 'معالجة البضائع المردودة من العملاء وإصدار الإشعارات الدائنة.', 'en' => 'Process returned goods from customers and issue credit notes.']],
            ['code' => 'SAL_POS', 'name' => ['ar' => 'نقاط البيع', 'en' => 'Point of Sale'], 'description' => ['ar' => 'واجهة نقاط البيع المباشرة وإصدار الفواتير النقدية السريعة للكاشير.', 'en' => 'Direct POS interface and rapid cash invoicing for cashiers.']],
        ]);

        // ==========================================
        // 6. المشتريات (PUR)
        // ==========================================
        $this->seedSubs('PUR', [
            ['code' => 'PUR_CON', 'name' => ['ar' => 'عقود المشتريات والتوريد', 'en' => 'Purchase Contracts'], 'description' => ['ar' => 'إدارة اتفاقيات وعقود التوريد وتتبع شروط الموردين.', 'en' => 'Manage supply agreements, contracts, and track vendor terms.']],
            ['code' => 'PUR_REQ', 'name' => ['ar' => 'طلبات الشراء الداخلية', 'en' => 'Purchase Requests'], 'description' => ['ar' => 'إدارة طلبات الاحتياج الداخلية المرفوعة من الأقسام والمشاريع.', 'en' => 'Manage internal purchase requisitions raised by departments.']],
            ['code' => 'PUR_RFQ', 'name' => ['ar' => 'طلبات تسعير (RFQ)', 'en' => 'Request for Quotation'], 'description' => ['ar' => 'إرسال طلبات التسعير للموردين والمقارنة التلقائية بين العروض.', 'en' => 'Send RFQs to vendors and auto-compare bids.']],
            ['code' => 'PUR_ORD', 'name' => ['ar' => 'أوامر الشراء (PO)', 'en' => 'Purchase Orders'], 'description' => ['ar' => 'إصدار أوامر التوريد الرسمية للموردين ومتابعة التوريد.', 'en' => 'Issue official POs to vendors and track deliveries.']],
            ['code' => 'PUR_INV', 'name' => ['ar' => 'فواتير المشتريات', 'en' => 'Purchase Invoices'], 'description' => ['ar' => 'تسجيل فواتير المشتريات ومطابقتها مع إشعارات الاستلام.', 'en' => 'Record purchase invoices and match them with goods receipts.']],
            ['code' => 'PUR_PAY', 'name' => ['ar' => 'سداد المدفوعات للموردين', 'en' => 'Vendor Payments'], 'description' => ['ar' => 'جدولة الدفعات وسداد مستحقات الموردين بناءً على الفواتير.', 'en' => 'Schedule payments and pay vendor dues based on invoices.']],
            ['code' => 'PUR_RET', 'name' => ['ar' => 'مرتجع المشتريات', 'en' => 'Purchase Returns'], 'description' => ['ar' => 'إدارة مردودات المشتريات التالفة والتسويات المدينة مع المورد.', 'en' => 'Manage defective purchase returns and debit adjustments.']],
            ['code' => 'PUR_VND', 'name' => ['ar' => 'إدارة بيانات الموردين', 'en' => 'Vendor Master Data'], 'description' => ['ar' => 'قاعدة بيانات الموردين، التصنيفات، وتقييم أداء المورد.', 'en' => 'Vendor database, classifications, and vendor performance evaluation.']],
        ]);

        // ==========================================
        // 7. إدارة علاقات العملاء (CRM)
        // ==========================================
        // ملاحظة: تأكد من إضافة CRM في ModuleSeeder (Level 1) كروت موديول
        $this->seedSubs('CRM', [
            ['code' => 'CRM_LD',  'name' => ['ar' => 'العملاء المحتملين (Leads)', 'en' => 'Leads Management'], 'description' => ['ar' => 'تتبع العملاء المحتملين قبل تحولهم لفرص بيعية حقيقية.', 'en' => 'Track potential customers before they become real sales opportunities.']],
            ['code' => 'CRM_OPP', 'name' => ['ar' => 'الفرص البيعية (Opportunities)', 'en' => 'Opportunities'], 'description' => ['ar' => 'إدارة الفرص البيعية، مراحل المبيعات (Pipeline)، واحتمالات الإغلاق.', 'en' => 'Manage sales opportunities, pipeline stages, and win probabilities.']],
            ['code' => 'CRM_ACT', 'name' => ['ar' => 'الأنشطة والمهام', 'en' => 'Activities & Tasks'], 'description' => ['ar' => 'جدولة المكالمات، الاجتماعات، والمهام والمتابعات مع العملاء.', 'en' => 'Schedule calls, meetings, tasks, and follow-ups with customers.']],
            ['code' => 'CRM_CMP', 'name' => ['ar' => 'الحملات التسويقية', 'en' => 'Marketing Campaigns'], 'description' => ['ar' => 'إدارة الحملات التسويقية، استهداف العملاء، وقياس العائد على الاستثمار.', 'en' => 'Manage marketing campaigns, targeting, and measure ROI.']],
            ['code' => 'CRM_CST', 'name' => ['ar' => 'قاعدة بيانات العملاء', 'en' => 'Customer Database'], 'description' => ['ar' => 'القاعدة المركزية الشاملة لبيانات العملاء وجهات الاتصال الخاصة بهم.', 'en' => 'Centralized comprehensive database for customers and contacts.']],
        ]);

        // ==========================================
        // 8. إدارة المشاريع (PROJ)
        // ==========================================
        // ملاحظة: تأكد من إضافة PROJ في ModuleSeeder (Level 1) كروت موديول
        $this->seedSubs('PROJ', [
            ['code' => 'PRJ_MST', 'name' => ['ar' => 'بيانات المشاريع الأساسية', 'en' => 'Project Master Data'], 'description' => ['ar' => 'تعريف المشاريع، أنواعها، الفروع التابعة، ومديري المشاريع.', 'en' => 'Define projects, types, related branches, and project managers.']],
            ['code' => 'PRJ_PLN', 'name' => ['ar' => 'تخطيط وجدولة المشاريع', 'en' => 'Project Planning'], 'description' => ['ar' => 'إنشاء خطة المشروع، المراحل الزمنية، ومخططات جانت (Gantt).', 'en' => 'Create project plan, phases, and Gantt charts.']],
            ['code' => 'PRJ_RES', 'name' => ['ar' => 'إدارة موارد المشاريع', 'en' => 'Resource Management'], 'description' => ['ar' => 'تخصيص الموارد البشرية والمعدات والمواد لمهام المشروع المختلفة.', 'en' => 'Allocate human resources, equipment, and materials to project tasks.']],
            ['code' => 'PRJ_CST', 'name' => ['ar' => 'تكاليف وميزانيات المشاريع', 'en' => 'Project Costing'], 'description' => ['ar' => 'حساب التكاليف الفعلية والمباشرة للمشروع ومقارنتها بالميزانية المعتمدة.', 'en' => 'Calculate actual direct project costs against approved budgets.']],
            ['code' => 'PRJ_TSK', 'name' => ['ar' => 'المهام ومتابعة الإنجاز', 'en' => 'Tasks & Timesheets'], 'description' => ['ar' => 'إدارة المهام اليومية للفريق، وتتبع وقت الإنجاز (Timesheets).', 'en' => 'Manage daily team tasks and track completion time (Timesheets).']],
            ['code' => 'PRJ_DOC', 'name' => ['ar' => 'مستندات ومخططات المشاريع', 'en' => 'Project Documents'], 'description' => ['ar' => 'أرشفة المخططات الهندسية، العقود، والمستندات الخاصة بكل مشروع.', 'en' => 'Archive blueprints, contracts, and documents for each project.']],
        ]);
    }

    private function seedSubs(string $parentCode, array $subs): void
    {
        $parent = Module::where('code', $parentCode)->first();
        if ($parent) {
            foreach ($subs as $index => $sub) {
                Module::create([
                    'parent_id'   => $parent->id,
                    'code'        => $sub['code'],
                    'name'        => $sub['name'],
                    'description' => $sub['description'],
                    'type'        => 'submodule',
                    'sort_order'  => $index + 1,
                ]);
            }
        }
    }
}
