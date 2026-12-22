<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $regency_id
 * @property string $code
 * @property string $name
 */
#[Fillable(['regency_id', 'code', 'name'])]
class District extends Model
{
    public function regency(): BelongsTo
    {
        return $this->belongsTo(Regency::class);
    }
}
