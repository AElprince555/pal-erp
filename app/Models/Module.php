<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class Module extends Model
{
    use HasTranslations;
    public array $translatable = ['name', 'description'];
    protected $fillable = [
        'parent_id',
        'code',
        'name',
        'description',
        'level',
        'type',
        'icon',
        'route',
        'sort_order',
        'is_active',
        'settings'
    ];

    /**
     * تحويل الحقول تلقائياً (Casting)
     */
    protected $casts = [
        'name'        => 'array',
        'description' => 'array',
        'settings'    => 'array',
        'is_active'   => 'boolean',
        'level'       => 'integer',
        'sort_order'  => 'integer',
    ];

    /**
     * Boot Method: المحرك الذكي لحساب الـ Levels تلقائياً
     */
    protected static function boot(): void
    {
        parent::boot();

        // قبل الحفظ لأول مرة: حدد المستوى بناءً على الأب
        static::creating(function ($module) {
            if ($module->parent_id) {
                $parent = self::find($module->parent_id);
                $module->level = $parent ? $parent->level + 1 : 1;
            } else {
                $module->level = 1;
            }
        });

        // عند التعديل: لو تم نقل الموديول لأب آخر، حدث المستوى
        static::updating(function ($module) {
            if ($module->isDirty('parent_id')) {
                if ($module->parent_id) {
                    $parent = self::find($module->parent_id);
                    $module->level = $parent ? $parent->level + 1 : 1;
                } else {
                    $module->level = 1;
                }
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | العلاقات (Relations)
    |--------------------------------------------------------------------------
    */

    /**
     * علاقة الأب (المستوى الأعلى مباشرة)
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Module::class, 'parent_id');
    }

    /**
     * علاقة الأبناء (المستويات الأدنى مباشرة)
     */
    public function children(): HasMany
    {
        return $this->hasMany(Module::class, 'parent_id')->orderBy('sort_order');
    }

    /**
     * علاقة الأحفاد (كل المستويات بالأسفل - Recursive)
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

    public function scopeByLevel($query, $level)
    {
        return $query->where('level', $level);
    }

    public function scopeRoots($query)
    {
        return $query->whereNull('parent_id');
    }

    /*
    |--------------------------------------------------------------------------
    | الوصول المخصص (Accessors)
    |--------------------------------------------------------------------------
    */

    /**
     * جلب الاسم بناءً على لغة النظام الحالية
     * استخدامه: $module->display_name
     */
    public function getDisplayNameAttribute()
    {
        $locale = app()->getLocale();
        return $this->name[$locale] ?? ($this->name['en'] ?? 'No Name');
    }
}
