<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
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

    /**
     * Boot Method: لحساب الـ Level تلقائياً عند الحفظ أو التعديل
     */
    protected static function boot(): void
    {
        parent::boot();

        static::saving(function ($module) {
            if ($module->parent_id) {
                // جلب مستوى الأب وزيادة 1
                $parent = self::find($module->parent_id);
                $module->level = $parent ? $parent->level + 1 : 1;
            } else {
                $module->level = 1;
            }
        });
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
}
