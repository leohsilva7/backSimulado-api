<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Enums\WorkUnitWeight;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Work extends Model
{
    protected $primaryKey = 'isbn';

    protected $guarded = [
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'unit_weight' => WorkUnitWeight::class,
        'is_hidden' => 'boolean',
    ];

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }
}
