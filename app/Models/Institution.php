<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ContactType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Institution extends Model
{
    use SoftDeletes;

    protected $guarded = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function diretor(): HasOne
    {
        return $this->hasOne(Contact::class, 'institution_id')
            ->where('type', ContactType::DIRECTOR);
    }

    public function contatoAdministrativo(): HasOne
    {
        return $this->hasOne(Contact::class, 'institution_id')
            ->where('type', ContactType::ADMINISTRATIVE);
    }

    public function works(): HasMany
    {
        return $this->hasMany(Work::class);
    }

    public function activeWorks(): HasMany
    {
        return $this->hasMany(Work::class)
            ->where('is_hidden', false);
    }
}
