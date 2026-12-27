<?php

namespace App\Models;

use App\Enums\ReportStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['lawyer_id', 'previous_status', 'new_status', 'decision_reason'])]
#[Hidden(['decision_reason'])]
class ReviewLog extends Model
{
    protected function casts(): array
    {
        return [
            'previous_status' => ReportStatus::class,
            'new_status' => ReportStatus::class,
            'decision_reason' => 'encrypted',
        ];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function lawyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'lawyer_id');
    }
}
