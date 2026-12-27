<?php

namespace App\Models;

use App\Enums\ReportStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['reference_token_hash', 'category', 'platform', 'description', 'incident_date', 'reporter_name', 'reporter_phone', 'contact_consent'])]
#[Hidden(['reference_token_hash', 'description', 'reporter_name', 'reporter_phone'])]
class Report extends Model
{
    protected $attributes = ['status' => 'pending', 'contact_consent' => false];

    protected function casts(): array
    {
        return [
            'status' => ReportStatus::class,
            'description' => 'encrypted',
            'reporter_name' => 'encrypted',
            'reporter_phone' => 'encrypted',
            'contact_consent' => 'boolean',
            'incident_date' => 'date',
            'reviewed_at' => 'datetime',
            'warning_expires_at' => 'datetime',
        ];
    }

    public function phoneNumber(): BelongsTo
    {
        return $this->belongsTo(PhoneNumber::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function evidences(): HasMany
    {
        return $this->hasMany(Evidence::class);
    }

    public function reviewLogs(): HasMany
    {
        return $this->hasMany(ReviewLog::class);
    }
}
