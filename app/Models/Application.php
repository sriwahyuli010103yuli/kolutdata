<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'full_name',
        'pj',
        'link',
        'guide_link',
        'latar_belakang',
        'proses_bisnis',
        'badge_color',
        'icon_style',
        'icon_image',
        'icon_svg',
        'type',
        'sub_group',
        'status',
        'is_active',
        'order',
        'click_count',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
        'click_count' => 'integer',
    ];

    /**
     * @return BelongsTo<AppCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(AppCategory::class, 'category_id');
    }

    /**
     * Scope for active applications.
     *
     * @param  Builder<Application>  $query
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope by service type.
     *
     * @param  Builder<Application>  $query
     */
    public function scopeOfType(Builder $query, ?string $type = null): Builder
    {
        if ($type && in_array($type, ['internal', 'external'], true)) {
            return $query->where('type', $type);
        }

        return $query;
    }
}
