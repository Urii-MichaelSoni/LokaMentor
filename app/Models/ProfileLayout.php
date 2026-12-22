<?php

namespace App\Models;

use App\Enums\LayoutStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int|null $designer_id
 * @property string $key
 * @property string $name
 * @property string|null $description
 * @property bool $is_premium
 * @property int|null $price
 * @property bool $is_active
 * @property LayoutStatus $status
 * @property int $sort_order
 */
#[Fillable(['key', 'name', 'description', 'is_premium', 'price', 'is_active', 'sort_order'])]
class ProfileLayout extends Model
{
    protected $attributes = [
        'status' => 'terbit',
    ];

    protected function casts(): array
    {
        return [
            'is_premium' => 'boolean',
            'is_active' => 'boolean',
            'status' => LayoutStatus::class,
        ];
    }

    /**
     * Layout yang boleh dipilih mentor: aktif dan sudah terbit.
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true)
            ->where('status', LayoutStatus::Terbit->value)
            ->orderBy('sort_order');
    }

    public function designer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'designer_id');
    }
}
