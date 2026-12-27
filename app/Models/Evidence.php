<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['file_path', 'file_type', 'file_size', 'file_hash'])]
#[Hidden(['file_path', 'file_hash'])]
class Evidence extends Model
{
    protected $table = 'evidences';

    protected function casts(): array
    {
        return ['file_path' => 'encrypted', 'file_size' => 'integer'];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }
}
