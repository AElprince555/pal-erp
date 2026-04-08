<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;
use Spatie\Translatable\HasTranslations;

class Module extends Model
{
    use HasTranslations;

    // الحقول القابلة للترجمة باستخدام Spatie
    public array $translatable = ['name', 'description'];

    protected $fillable = [
        'parent_id',
        'code',
        'name',
        'description',
        'level',
        'type',           // folder, app, mix
        'icon',
        'route',
        'sort_order',
        'is_active',
        'settings',
        'permission_key', // للربط مع هيكل الـ HR والصلاحيات
        'metadata'        // للبحث في الـ Transactions وغيرها
    ];

    /**
     * تحويل الحقول تلقائياً (Casting) لضمان التعامل مع الـ JSON كـ Arrays
     */
    protected $casts = [
        'name'           => 'array',
        'description'    => 'array',
        'settings'       => 'array',
        'metadata'       => 'array',
        'is_active'      => 'boolean',
        'level'          => 'integer',
        'sort_order'     => 'integer',
    ];
    public static function getByCodeCached($code)
    {
        $code = strtoupper($code);
        $locale = app()->getLocale();

        // تكييش الموديول لمدة يوم كامل
        return \Illuminate\Support\Facades\Cache::remember("module_obj_{$code}_{$locale}", 86400, function () use ($code) {
            return self::where('code', $code)->first();
        });
    }
    // دالة بناء الـ Breadcrumbs من الكاش
    public static function getBreadcrumbsByCode($fullCode)
    {
        $locale = app()->getLocale();
        $cacheKey = "bc_tree_v27_" . md5($fullCode) . "_" . $locale;

        return \Illuminate\Support\Facades\Cache::remember($cacheKey, 86400, function () use ($fullCode) {
            $normalizedCode = str_replace('_', '-', $fullCode);
            $parts = explode('-', $normalizedCode);
            $codes = []; $temp = "";

            foreach ($parts as $part) {
                $temp .= ($temp == "" ? "" : "-") . $part;
                $codes[] = $temp;
                $codes[] = str_replace('-', '_', $temp);
            }

            return self::whereIn('code', $codes)
                ->select(['id', 'code', 'name', 'icon'])
                ->get()
                ->sortBy(fn($m) => strlen($m->code))
                ->map(fn($m) => [
                    'code' => $m->code,
                    'name' => (string) $m->name,
                    'icon' => $m->icon,
                    // توليد الرابط النظيف بالسلاش
                    'url'  => '/' . strtolower(str_replace(['-', '_'], '/', $m->code))
                ])
                ->values()
                ->toArray();
        });
    }
    /**
     * Boot Method: لحساب الـ Level تلقائياً عند الحفظ أو التعديل
     */
    protected static function boot(): void
    {
        parent::boot();

        // 1. منطق حساب الـ Level قبل الحفظ
        static::saving(function ($module) {
            if ($module->parent_id) {
                $parent = self::find($module->parent_id);
                $module->level = $parent ? $parent->level + 1 : 1;
            } else {
                $module->level = 1;
            }
        });

        // 2. منطق تطهير الكاش بعد الحفظ أو الحذف
        $clearCache = function ($module) {
            $locales = ['ar', 'en'];
            foreach ($locales as $lang) {
                // مسح كاش الموديول نفسه
                Cache::forget("module_array_{$module->code}_{$lang}");
                Cache::forget("mod_v17_{$module->code}_{$lang}");
                Cache::forget("side_unit_arr_{$module->code}_{$lang}");

                // مسح كاش الأبناء (السايد بار والمنطقة الرئيسية)
                if ($module->parent_id) {
                    Cache::forget("sidebar_menu_v18_{$module->parent_id}_{$lang}");
                    Cache::forget("items_v17_{$module->parent_id}_{$lang}");
                }
            }
            // مسح مفاتيح الـ Breadcrumbs (يفضل مسحها بالكامل عند أي تغيير في الهيكل)
            // إذا كان النظام كبير جداً، يمكن استخدام Cache Tags
        };

        static::saved($clearCache);
        static::deleted($clearCache);
    }

    /*
    |--------------------------------------------------------------------------
    | العلاقات (Relations)
    |--------------------------------------------------------------------------
    */

    /**
     * علاقة الأب (المستوى الأعلى)
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Module::class, 'parent_id');
    }

    /**
     * علاقة الأبناء (المستويات الأدنى)
     */
    public function children(): HasMany
    {
        return $this->hasMany(Module::class, 'parent_id')->orderBy('sort_order');
    }

    /**
     * جلب شجرة الأبناء بالكامل (Recursive)
     */
    public function allChildren(): HasMany
    {
        return $this->children()->with('allChildren');
    }

    /*
    |--------------------------------------------------------------------------
    | الاستعلامات المخصصة (Scopes)
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeRoots($query)
    {
        return $query->whereNull('parent_id');
    }

    /*
    |--------------------------------------------------------------------------
    | دوال مساعدة (Helpers) للـ ModuleExplorer
    |--------------------------------------------------------------------------
    */

    /**
     * هل الموديول يعمل كمجلد؟ (يحتوي على أبناء)
     */
    public function isFolder(): bool
    {
        return in_array($this->type, ['folder', 'mix']);
    }

    /**
     * هل الموديول عبارة عن شاشة تطبيق؟
     */
    public function isApp(): bool
    {
        return in_array($this->type, ['app', 'mix']);
    }

    /**
     * الحصول على المسار الكامل (لأغراض الـ Breadcrumbs أو الـ Debugging)
     */
    public function getPathCodes()
    {
        $path = collect([$this->code]);
        $parent = $this->parent;

        while ($parent) {
            $path->prepend($parent->code);
            $parent = $parent->parent;
        }

        return $path->implode(' / ');
    }
    // هذا الـ Accessor سيجعل {{ $item->name }} تعيد النص باللغة الحالية تلقائياً
    // داخل كلاس Module في ملف app/Models/Module.php

    // استبدل دالة getNameAttribute في ملف Module.php بهذا الكود:
    public function getNameAttribute($value)
    {
        // 1. إذا كانت القيمة نص JSON (String)، نفكها
        $translations = is_string($value) ? json_decode($value, true) : $value;

        // 2. إذا لم تكن مصفوفة أصلاً، نرجع القيمة كما هي (أو الكود)
        if (!is_array($translations)) return $value ?? $this->code;

        // 3. اختيار اللغة الحالية
        $locale = app()->getLocale();

        // نرجع اللغة الحالية، أو الإنجليزية، أو أول لغة متاحة، أو الكود
        return $translations[$locale]
            ?? ($translations['en']
                ?? ($translations['ar']
                    ?? (reset($translations) ?: $this->code)));
    }

    public function getDescriptionAttribute($value)
    {
        if (!$value) return '';
        $desc = is_string($value) ? json_decode($value, true) : $value;
        if (!is_array($desc)) return $value;
        return $desc[app()->getLocale()] ?? ($desc['en'] ?? ($desc['ar'] ?? ''));
    }
}
