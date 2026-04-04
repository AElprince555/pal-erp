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
        $this->seedSubs('GEN', [
            ['code' => 'GEN_WRD', 'type' => 'folder', 'icon' => 'o-globe-alt', 'perm' => 'gen.wrd', 'name' => ['ar' => 'العالم والبيانات المركزية', 'en' => 'World & Central Data'], 'description' => ['ar' => 'القاعدة المركزية لإدارة بيانات الأشخاص، الكيانات، والنطاقات الجغرافية.', 'en' => 'Central base for managing people, entities, and geographical data.']],
            ['code' => 'GEN_APP', 'type' => 'folder', 'icon' => 'o-squares-plus', 'perm' => 'gen.app', 'name' => ['ar' => 'التطبيقات العامة والتواصل', 'en' => 'General Apps & Communication'], 'description' => ['ar' => 'أدوات العمل المشترك مثل المحادثات الداخلية، صندوق الرسائل، والتقويم.', 'en' => 'Collaboration tools such as internal chat, messaging inbox, and calendar.']],
            ['code' => 'GEN_SET', 'type' => 'folder', 'icon' => 'o-adjustments-horizontal', 'perm' => 'gen.set', 'name' => ['ar' => 'إعدادات النظام', 'en' => 'System Settings'], 'description' => ['ar' => 'تهيئة إعدادات النظام الأساسية، العملات، والتقويم المالي.', 'en' => 'Configure core system settings, currencies, and fiscal calendars.']],
            ['code' => 'GEN_SEC', 'type' => 'folder', 'icon' => 'o-shield-check', 'perm' => 'gen.sec', 'name' => ['ar' => 'الأمن والصلاحيات', 'en' => 'Security & Roles'], 'description' => ['ar' => 'إدارة المستخدمين، المجموعات، وصلاحيات الوصول المتقدمة.', 'en' => 'Manage users, groups, and advanced access permissions.']],
            ['code' => 'GEN_AUD', 'type' => 'folder', 'icon' => 'o-clipboard-document-list', 'perm' => 'gen.aud', 'name' => ['ar' => 'سجل العمليات (Audit Trail)', 'en' => 'Audit Trail'], 'description' => ['ar' => 'سجل كامل لجميع التغييرات التي تمت على البيانات داخل النظام.', 'en' => 'Full log of all data changes performed within the system.']],
            ['code' => 'GEN_NOT', 'type' => 'folder', 'icon' => 'o-bell', 'perm' => 'gen.not', 'name' => ['ar' => 'مركز التنبيهات', 'en' => 'Notifications'], 'description' => ['ar' => 'إدارة إشعارات النظام، البريد الإلكتروني، والرسائل القصيرة.', 'en' => 'Manage system alerts, emails, and SMS notifications.']],
            ['code' => 'GEN_FIL', 'type' => 'folder', 'icon' => 'o-folder-open', 'perm' => 'gen.fil', 'name' => ['ar' => 'إدارة الملفات', 'en' => 'File Management'], 'description' => ['ar' => 'إدارة المرفقات والمستندات المؤرشفة والمساحات التخزينية.', 'en' => 'Manage attachments, archived documents, and storage spaces.']],
        ]);

        // ==========================================
        // 2. الإدارة المالية (FIN)
        // ==========================================
        $this->seedSubs('FIN', [
            ['code' => 'FIN_GL',  'type' => 'folder', 'icon' => 'o-book-open', 'perm' => 'fin.gl', 'name' => ['ar' => 'الأستاذ العام', 'en' => 'General Ledger'], 'description' => ['ar' => 'الأساس المحاسبي، شجرة الحسابات، وقيود اليومية.', 'en' => 'Accounting core, Chart of Accounts, and journal entries.']],
            ['code' => 'FIN_AP',  'type' => 'folder', 'icon' => 'o-arrow-trending-down', 'perm' => 'fin.ap', 'name' => ['ar' => 'حسابات الموردين', 'en' => 'Accounts Payable'], 'description' => ['ar' => 'تتبع مديونيات الموردين، الفواتير المستلمة، وجدولة الدفعات.', 'en' => 'Track vendor liabilities, received invoices, and payment scheduling.']],
            ['code' => 'FIN_AR',  'type' => 'folder', 'icon' => 'o-arrow-trending-up', 'perm' => 'fin.ar', 'name' => ['ar' => 'حسابات العملاء', 'en' => 'Accounts Receivable'], 'description' => ['ar' => 'إدارة مديونيات العملاء، التحصيلات، وإشعارات الخصم والإضافة.', 'en' => 'Manage customer receivables, collections, and debit/credit notes.']],
            ['code' => 'FIN_BNK', 'type' => 'folder', 'icon' => 'o-building-library', 'perm' => 'fin.bnk', 'name' => ['ar' => 'البنوك والمصارف', 'en' => 'Banks Management'], 'description' => ['ar' => 'إدارة الحسابات البنكية، دفاتر الشيكات، والمطابقات البنكية.', 'en' => 'Manage bank accounts, cheque books, and bank reconciliations.']],
            ['code' => 'FIN_CSH', 'type' => 'folder', 'icon' => 'o-banknotes', 'perm' => 'fin.csh', 'name' => ['ar' => 'الخزينة والنقدية', 'en' => 'Cash Management'], 'description' => ['ar' => 'إدارة خزائن النقدية، حركات الصندوق المباشرة، وعمليات الجرد.', 'en' => 'Manage cash boxes, direct cash movements, and audit processes.']],
            ['code' => 'FIN_FND', 'type' => 'folder', 'icon' => 'o-wallet', 'perm' => 'fin.fnd', 'name' => ['ar' => 'العهد والأمانات', 'en' => 'Petty Cash & Funds'], 'description' => ['ar' => 'إدارة عهد الموظفين، طلبات الصرف، وتسوية المصاريف النثرية.', 'en' => 'Manage employee petty cash, cash requests, and expense settlements.']],
            ['code' => 'FIN_AST', 'type' => 'folder', 'icon' => 'o-building-office', 'perm' => 'fin.ast', 'name' => ['ar' => 'الأصول الثابتة', 'en' => 'Fixed Assets'], 'description' => ['ar' => 'تتبع الأصول، احتساب الإهلاك، وعمليات الصيانة والاستبعاد.', 'en' => 'Track assets, calculate depreciation, and manage maintenance/disposals.']],
            ['code' => 'FIN_TAX', 'type' => 'folder', 'icon' => 'o-calculator', 'perm' => 'fin.tax', 'name' => ['ar' => 'إدارة الضرائب', 'en' => 'Tax Management'], 'description' => ['ar' => 'إدارة ضريبة القيمة المضافة، ضرائب الاستقطاع، والإقرارات الضريبية.', 'en' => 'Manage VAT, withholding taxes, and tax filing reports.']],
            ['code' => 'FIN_LON', 'type' => 'folder', 'icon' => 'o-credit-card', 'perm' => 'fin.lon', 'name' => ['ar' => 'التمويل والقروض', 'en' => 'Loans & Finance'], 'description' => ['ar' => 'إدارة القروض المؤسسية، خطابات الضمان، والالتزامات التمويلية.', 'en' => 'Manage corporate loans, letters of guarantee, and financial liabilities.']],
            ['code' => 'FIN_FCT', 'type' => 'folder', 'icon' => 'o-chart-pie', 'perm' => 'fin.fct', 'name' => ['ar' => 'التوقعات والتحليل المالي', 'en' => 'Financial Forecasting'], 'description' => ['ar' => 'تحليل الأداء المستقبلي، توقعات الكاش فلو، والنسب المالية.', 'en' => 'Analyze future performance, cash flow forecasting, and financial ratios.']],
            ['code' => 'FIN_RPT', 'type' => 'folder', 'icon' => 'o-document-chart-bar', 'perm' => 'fin.rpt', 'name' => ['ar' => 'التقارير المالية والختامية', 'en' => 'Financial Reporting'], 'description' => ['ar' => 'توليد القوائم المالية الموحدة وتقارير المراجعة والختاميات.', 'en' => 'Generate consolidated financial statements and audit reports.']],
            ['code' => 'FIN_BGT', 'type' => 'folder', 'icon' => 'o-chart-bar-square', 'perm' => 'fin.bgt', 'name' => ['ar' => 'الموازنات التقديرية', 'en' => 'Budgeting'], 'description' => ['ar' => 'تخطيط الميزانيات التقديرية ومراقبة الانحرافات عن الصرف الفعلي.', 'en' => 'Plan estimated budgets and monitor actual spending variances.']],
        ]);

        // ==========================================
        // 3. الموارد البشرية (HR)
        // ==========================================
        $this->seedSubs('HR', [
            ['code' => 'HR_ORG', 'type' => 'folder', 'icon' => 'o-building-office-2', 'perm' => 'hr.org', 'name' => ['ar' => 'الهيكل التنظيمي والشركات', 'en' => 'Organization & Entities'], 'description' => ['ar' => 'إدارة شجرة الأقسام، الشركات التابعة، المسميات الوظيفية.', 'en' => 'Manage department tree, subsidiaries, and job titles.']],
            ['code' => 'HR_EMP', 'type' => 'folder', 'icon' => 'o-identification', 'perm' => 'hr.emp', 'name' => ['ar' => 'إدارة شؤون الموظفين', 'en' => 'Employees Management'], 'description' => ['ar' => 'ملفات الموظفين، العقود، المستندات الرسمية، والإجازات.', 'en' => 'Employee profiles, contracts, official documents, and leaves.']],
            ['code' => 'HR_ATT', 'type' => 'folder', 'icon' => 'o-clock', 'perm' => 'hr.att', 'name' => ['ar' => 'الحضور والانصراف والورديات', 'en' => 'Attendance & Shifts'], 'description' => ['ar' => 'إدارة ورديات العمل، سجلات البصمة، وتأخيرات الموظفين.', 'en' => 'Manage work shifts, attendance logs, and late tracking.']],
            ['code' => 'HR_PAY', 'type' => 'folder', 'icon' => 'o-currency-dollar', 'perm' => 'hr.pay', 'name' => ['ar' => 'مسيرات الرواتب', 'en' => 'Payroll'], 'description' => ['ar' => 'احتساب الرواتب، البدلات، الاستقطاعات، وتحويلات البنوك.', 'en' => 'Calculate salaries, allowances, deductions, and bank transfers.']],
            ['code' => 'HR_REC', 'type' => 'folder', 'icon' => 'o-user-plus', 'perm' => 'hr.rec', 'name' => ['ar' => 'التوظيف والتعيين', 'en' => 'Recruitment'], 'description' => ['ar' => 'إدارة طلبات التوظيف، المقابلات، وتقييم المتقدمين للعمل.', 'en' => 'Manage job requisitions, interviews, and candidate evaluations.']],
            ['code' => 'HR_PER', 'type' => 'folder', 'icon' => 'o-star', 'perm' => 'hr.per', 'name' => ['ar' => 'تقييم الأداء والمواهب', 'en' => 'Performance'], 'description' => ['ar' => 'تقييم أداء الموظفين، تحديد الأهداف الدورية (KPIs).', 'en' => 'Employee performance evaluation, setting KPIs.']],
            ['code' => 'HR_ESS', 'type' => 'folder', 'icon' => 'o-user-circle', 'perm' => 'hr.ess', 'name' => ['ar' => 'الخدمة الذاتية للموظف', 'en' => 'Employee Self-Service'], 'description' => ['ar' => 'بوابة الموظفين لتقديم طلبات الإجازات، السلف، واستعراض الراتب.', 'en' => 'Employee portal for leave requests, loans, and payslips.']],
        ]);

        // ==========================================
        // 4. المخازن والمستودعات (INV)
        // ==========================================
        $this->seedSubs('INV', [
            ['code' => 'INV_MST', 'type' => 'folder', 'icon' => 'o-cube', 'perm' => 'inv.mst', 'name' => ['ar' => 'البيانات الأساسية', 'en' => 'Master Data'], 'description' => ['ar' => 'تعريف الأصناف، المجموعات، الوحدات، والمستودعات.', 'en' => 'Define items, categories, units, and warehouses.']],
            ['code' => 'INV_OPS', 'type' => 'folder', 'icon' => 'o-arrows-right-left', 'perm' => 'inv.ops', 'name' => ['ar' => 'العمليات المخزنية', 'en' => 'Stock Operations'], 'description' => ['ar' => 'عمليات استلام، صرف، وتحويل البضائع بين المستودعات.', 'en' => 'Handle stock receipts, issues, and inter-warehouse transfers.']],
            ['code' => 'INV_STK', 'type' => 'folder', 'icon' => 'o-clipboard-document-check', 'perm' => 'inv.stk', 'name' => ['ar' => 'الجرد والتسويات', 'en' => 'Stock Audit'], 'description' => ['ar' => 'جرد المخزون الفعلي، معالجة العجز والزيادة التسوية.', 'en' => 'Physical stock count and managing shortage/surplus adjustments.']],
            ['code' => 'INV_VAL', 'type' => 'folder', 'icon' => 'o-currency-dollar', 'perm' => 'inv.val', 'name' => ['ar' => 'تقييم المخزون', 'en' => 'Inventory Valuation'], 'description' => ['ar' => 'احتساب تكلفة المخزون وقيمة بضاعة آخر المدة.', 'en' => 'Calculate stock costs and ending inventory value.']],
        ]);

        // ==========================================
        // 5. المبيعات (SAL)
        // ==========================================
        $this->seedSubs('SAL', [
            ['code' => 'SAL_CON', 'type' => 'folder', 'icon' => 'o-document-text', 'perm' => 'sal.con', 'name' => ['ar' => 'عقود المبيعات والاتفاقيات', 'en' => 'Sales Contracts'], 'description' => ['ar' => 'إدارة عقود المبيعات وتتبع الكميات المسحوبة.', 'en' => 'Manage sales contracts and track withdrawn quantities.']],
            ['code' => 'SAL_QUO', 'type' => 'folder', 'icon' => 'o-document-magnifying-glass', 'perm' => 'sal.quo', 'name' => ['ar' => 'عروض الأسعار', 'en' => 'Quotations'], 'description' => ['ar' => 'إصدار ومتابعة عروض الأسعار المقدمة للعملاء.', 'en' => 'Issue and track sales quotations provided to customers.']],
            ['code' => 'SAL_ORD', 'type' => 'folder', 'icon' => 'o-shopping-bag', 'perm' => 'sal.ord', 'name' => ['ar' => 'أوامر البيع', 'en' => 'Sales Orders'], 'description' => ['ar' => 'إدارة طلبات البيع المؤكدة وحجز الكميات مخزنياً.', 'en' => 'Manage confirmed sales orders and inventory reservations.']],
            ['code' => 'SAL_INV', 'type' => 'folder', 'icon' => 'o-receipt-percent', 'perm' => 'sal.inv', 'name' => ['ar' => 'فواتير المبيعات', 'en' => 'Sales Invoices'], 'description' => ['ar' => 'إصدار الفواتير الضريبية والمبسطة والربط مع المالية.', 'en' => 'Issue tax invoices and integrate with finance module.']],
            ['code' => 'SAL_COL', 'type' => 'folder', 'icon' => 'o-banknotes', 'perm' => 'sal.col', 'name' => ['ar' => 'تحصيل المقبوضات والديون', 'en' => 'Collections & Receipts'], 'description' => ['ar' => 'متابعة الدفعات المستحقة، وتحصيل أموال العملاء.', 'en' => 'Track due payments, aging, and collect customer funds.']],
            ['code' => 'SAL_RET', 'type' => 'folder', 'icon' => 'o-arrow-uturn-left', 'perm' => 'sal.ret', 'name' => ['ar' => 'مرتجع المبيعات', 'en' => 'Sales Returns'], 'description' => ['ar' => 'معالجة البضائع المردودة وإصدار الإشعارات الدائنة.', 'en' => 'Process returned goods and issue credit notes.']],
            ['code' => 'SAL_POS', 'type' => 'folder', 'icon' => 'o-computer-desktop', 'perm' => 'sal.pos', 'name' => ['ar' => 'نقاط البيع', 'en' => 'Point of Sale'], 'description' => ['ar' => 'واجهة نقاط البيع المباشرة وإصدار الفواتير النقدية.', 'en' => 'Direct POS interface and rapid cash invoicing for cashiers.']],
        ]);

        // ==========================================
        // 6. المشتريات (PUR)
        // ==========================================
        $this->seedSubs('PUR', [
            ['code' => 'PUR_CON', 'type' => 'folder', 'icon' => 'o-document-text', 'perm' => 'pur.con', 'name' => ['ar' => 'عقود المشتريات والتوريد', 'en' => 'Purchase Contracts'], 'description' => ['ar' => 'إدارة اتفاقيات التوريد وتتبع شروط الموردين.', 'en' => 'Manage supply agreements and track vendor terms.']],
            ['code' => 'PUR_REQ', 'type' => 'folder', 'icon' => 'o-clipboard', 'perm' => 'pur.req', 'name' => ['ar' => 'طلبات الشراء الداخلية', 'en' => 'Purchase Requests'], 'description' => ['ar' => 'إدارة طلبات الاحتياج الداخلية من الأقسام.', 'en' => 'Manage internal purchase requisitions raised by departments.']],
            ['code' => 'PUR_RFQ', 'type' => 'folder', 'icon' => 'o-question-mark-circle', 'perm' => 'pur.rfq', 'name' => ['ar' => 'طلبات تسعير (RFQ)', 'en' => 'Request for Quotation'], 'description' => ['ar' => 'إرسال طلبات التسعير للموردين والمقارنة بين العروض.', 'en' => 'Send RFQs to vendors and auto-compare bids.']],
            ['code' => 'PUR_ORD', 'type' => 'folder', 'icon' => 'o-shopping-bag', 'perm' => 'pur.ord', 'name' => ['ar' => 'أوامر الشراء (PO)', 'en' => 'Purchase Orders'], 'description' => ['ar' => 'إصدار أوامر التوريد الرسمية ومتابعة التوريد.', 'en' => 'Issue official POs to vendors and track deliveries.']],
            ['code' => 'PUR_INV', 'type' => 'folder', 'icon' => 'o-receipt-percent', 'perm' => 'pur.inv', 'name' => ['ar' => 'فواتير المشتريات', 'en' => 'Purchase Invoices'], 'description' => ['ar' => 'تسجيل فواتير المشتريات ومطابقتها مع الاستلام.', 'en' => 'Record purchase invoices and match them with goods receipts.']],
            ['code' => 'PUR_PAY', 'type' => 'folder', 'icon' => 'o-credit-card', 'perm' => 'pur.pay', 'name' => ['ar' => 'سداد المدفوعات للموردين', 'en' => 'Vendor Payments'], 'description' => ['ar' => 'جدولة الدفعات وسداد مستحقات الموردين.', 'en' => 'Schedule payments and pay vendor dues based on invoices.']],
            ['code' => 'PUR_RET', 'type' => 'folder', 'icon' => 'o-arrow-uturn-left', 'perm' => 'pur.ret', 'name' => ['ar' => 'مرتجع المشتريات', 'en' => 'Purchase Returns'], 'description' => ['ar' => 'إدارة مردودات المشتريات التالفة والتسويات.', 'en' => 'Manage defective purchase returns and debit adjustments.']],
            ['code' => 'PUR_VND', 'type' => 'folder', 'icon' => 'o-users', 'perm' => 'pur.vnd', 'name' => ['ar' => 'إدارة بيانات الموردين', 'en' => 'Vendor Master Data'], 'description' => ['ar' => 'قاعدة بيانات الموردين، التصنيفات، وتقييم الأداء.', 'en' => 'Vendor database, classifications, and performance evaluation.']],
        ]);

        // ==========================================
        // 7. إدارة علاقات العملاء (CRM)
        // ==========================================
        $this->seedSubs('CRM', [
            ['code' => 'CRM_LD',  'type' => 'folder', 'icon' => 'o-user-plus', 'perm' => 'crm.ld', 'name' => ['ar' => 'العملاء المحتملين (Leads)', 'en' => 'Leads Management'], 'description' => ['ar' => 'تتبع العملاء المحتملين قبل تحولهم لفرص حقيقية.', 'en' => 'Track potential customers before they become real opportunities.']],
            ['code' => 'CRM_OPP', 'type' => 'folder', 'icon' => 'o-light-bulb', 'perm' => 'crm.opp', 'name' => ['ar' => 'الفرص البيعية (Opportunities)', 'en' => 'Opportunities'], 'description' => ['ar' => 'إدارة الفرص البيعية ومراحل المبيعات (Pipeline).', 'en' => 'Manage sales opportunities and pipeline stages.']],
            ['code' => 'CRM_ACT', 'type' => 'folder', 'icon' => 'o-calendar-days', 'perm' => 'crm.act', 'name' => ['ar' => 'الأنشطة والمهام', 'en' => 'Activities & Tasks'], 'description' => ['ar' => 'جدولة المكالمات والاجتماعات والمتابعات.', 'en' => 'Schedule calls, meetings, and follow-ups with customers.']],
            ['code' => 'CRM_CMP', 'type' => 'folder', 'icon' => 'o-megaphone', 'perm' => 'crm.cmp', 'name' => ['ar' => 'الحملات التسويقية', 'en' => 'Marketing Campaigns'], 'description' => ['ar' => 'إدارة الحملات التسويقية وقياس العائد على الاستثمار.', 'en' => 'Manage marketing campaigns and measure ROI.']],
            ['code' => 'CRM_CST', 'type' => 'folder', 'icon' => 'o-users', 'perm' => 'crm.cst', 'name' => ['ar' => 'قاعدة بيانات العملاء', 'en' => 'Customer Database'], 'description' => ['ar' => 'القاعدة المركزية الشاملة لبيانات العملاء.', 'en' => 'Centralized comprehensive database for customers.']],
        ]);

        // ==========================================
        // 8. إدارة المشاريع (PROJ)
        // ==========================================
        $this->seedSubs('PROJ', [
            ['code' => 'PRJ_MST', 'type' => 'folder', 'icon' => 'o-folder-open', 'perm' => 'proj.mst', 'name' => ['ar' => 'بيانات المشاريع الأساسية', 'en' => 'Project Master Data'], 'description' => ['ar' => 'تعريف المشاريع، الفروع التابعة، ومديري المشاريع.', 'en' => 'Define projects, related branches, and project managers.']],
            ['code' => 'PRJ_PLN', 'type' => 'folder', 'icon' => 'o-calendar', 'perm' => 'proj.pln', 'name' => ['ar' => 'تخطيط وجدولة المشاريع', 'en' => 'Project Planning'], 'description' => ['ar' => 'إنشاء خطة المشروع، المراحل الزمنية، ومخططات جانت.', 'en' => 'Create project plan, phases, and Gantt charts.']],
            ['code' => 'PRJ_RES', 'type' => 'folder', 'icon' => 'o-users', 'perm' => 'proj.res', 'name' => ['ar' => 'إدارة موارد المشاريع', 'en' => 'Resource Management'], 'description' => ['ar' => 'تخصيص الموارد البشرية والمعدات لمهام المشروع.', 'en' => 'Allocate human resources and equipment to project tasks.']],
            ['code' => 'PRJ_CST', 'type' => 'folder', 'icon' => 'o-currency-dollar', 'perm' => 'proj.cst', 'name' => ['ar' => 'تكاليف وميزانيات المشاريع', 'en' => 'Project Costing'], 'description' => ['ar' => 'حساب التكاليف ومقارنتها بالميزانية المعتمدة.', 'en' => 'Calculate actual costs against approved budgets.']],
            ['code' => 'PRJ_TSK', 'type' => 'folder', 'icon' => 'o-clipboard-document-list', 'perm' => 'proj.tsk', 'name' => ['ar' => 'المهام ومتابعة الإنجاز', 'en' => 'Tasks & Timesheets'], 'description' => ['ar' => 'إدارة المهام وتتبع وقت الإنجاز (Timesheets).', 'en' => 'Manage daily team tasks and track completion time.']],
            ['code' => 'PRJ_DOC', 'type' => 'folder', 'icon' => 'o-document-duplicate', 'perm' => 'proj.doc', 'name' => ['ar' => 'مستندات ومخططات المشاريع', 'en' => 'Project Documents'], 'description' => ['ar' => 'أرشفة المخططات الهندسية والعقود الخاصة بكل مشروع.', 'en' => 'Archive blueprints and contracts for each project.']],
        ]);
    }

    private function seedSubs(string $parentCode, array $subs): void
    {
        $parent = Module::where('code', $parentCode)->first();

        if ($parent) {
            foreach ($subs as $index => $sub) {
                Module::create([
                    'parent_id'      => $parent->id,
                    'code'           => $sub['code'],
                    'name'           => $sub['name'],
                    'description'    => $sub['description'],
                    'type'           => $sub['type'], // الآن كلها ستكون folder
                    'icon'           => $sub['icon'],
                    'permission_key' => $sub['perm'],
                    'sort_order'     => $index + 1,
                    'is_active'      => true,
                ]);
            }
        }
    }
}
