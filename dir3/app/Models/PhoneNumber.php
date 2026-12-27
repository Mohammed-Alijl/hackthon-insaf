<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['phone_encrypted', 'phone_lookup_hash'])]
#[Hidden(['phone_encrypted', 'phone_lookup_hash'])]
class PhoneNumber extends Model
{
    protected function casts(): array
    {
        return ['phone_encrypted' => 'encrypted'];
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }
}
