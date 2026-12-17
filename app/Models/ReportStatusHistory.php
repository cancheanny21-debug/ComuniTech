<?php

namespace App\Models;

use App\Enums\ReportStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportStatusHistory extends Model
{
    protected $fillable = [
        'report_id',
        'user_id',
        'previous_status',
        'new_status',
        'observations',
        'changed_at',
    ];

    protected function casts(): array
    {
        return [
            'previous_status' => ReportStatus::class,
            'new_status' => ReportStatus::class,
            'changed_at' => 'datetime',
        ];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
