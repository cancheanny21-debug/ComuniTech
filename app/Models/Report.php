<?php

namespace App\Models;

use App\Enums\ReportPriority;
use App\Enums\ReportStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Report extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'title',
        'description',
        'category_id',
        'sector_id',
        'user_id',
        'responsible_entity_id',
        'address_reference',
        'latitude',
        'longitude',
        'is_public',
        'show_exact_location',
        'priority',
        'status',
        'observations',
        'reported_at',
        'resolved_at',
        'resolved_confirmed_by',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'is_public' => 'boolean',
            'show_exact_location' => 'boolean',
            'priority' => ReportPriority::class,
            'status' => ReportStatus::class,
            'reported_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function sector(): BelongsTo
    {
        return $this->belongsTo(Sector::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function responsibleEntity(): BelongsTo
    {
        return $this->belongsTo(ResponsibleEntity::class);
    }

    public function resolvedConfirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_confirmed_by');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ReportImage::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(ReportStatusHistory::class)->orderByDesc('changed_at');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(ReportComment::class)->orderBy('created_at');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(ReportAssignment::class)->orderByDesc('assigned_at');
    }

    public function scopePublicVisible($query)
    {
        return $query->where('is_public', true);
    }

    /**
     * Genera un código único con formato CT-YYYY-00001.
     */
    public static function generateCode(): string
    {
        $year = now()->format('Y');
        $prefix = "CT-{$year}-";

        $lastCode = static::withTrashed()
            ->where('code', 'like', "{$prefix}%")
            ->orderByDesc('id')
            ->value('code');

        $nextNumber = 1;
        if ($lastCode && preg_match('/CT-\d{4}-(\d+)/', $lastCode, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 5, '0', STR_PAD_LEFT);
    }

    /**
     * Devuelve la referencia pública protegiendo direcciones privadas.
     */
    public function publicLocationLabel(): string
    {
        $sectorName = $this->sector?->name ?? 'Calderón';

        return $this->show_exact_location
            ? "{$sectorName} — {$this->address_reference}"
            : "Sector {$sectorName} (ubicación aproximada)";
    }
}
