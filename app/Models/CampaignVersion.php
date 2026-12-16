<?php

namespace App\Models;

use App\Enums\CampaignStatus;
use App\Models\Concerns\HasStartTime;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CampaignVersion extends Model
{
    use HasStartTime;

    protected $fillable = [
        'campaign_id',
        'version_number',
        'title',
        'description',
        'goal_amount',
        'allows_donations',
        'allows_participation',
        'starts_at',
        'location',
        'start_time',
        'status',
        'approved_by_user_id',
        'approved_at',
        'rejected_by_user_id',
        'rejected_at',
    ];

    protected function casts(): array
    {
        return [
            'goal_amount' => 'decimal:2',
            'allows_donations' => 'boolean',
            'allows_participation' => 'boolean',
            'starts_at' => 'date',
            'status' => CampaignStatus::class,
            'approved_at' => 'datetime',
            'rejected_at' => 'datetime',
        ];
    }

    /** The main campaign this version belongs to. */
    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    /** The administrator who approved this version. */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_user_id');
    }

    /** The administrator who rejected this version. */
    public function rejectedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rejected_by_user_id');
    }

    /** Media belonging specifically to this version. */
    public function media(): HasMany
    {
        return $this->hasMany(CampaignMedia::class)->orderBy('sort_order');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', CampaignStatus::PendingReview->value);
    }

    public function isPendingReview(): bool
    {
        return $this->status === CampaignStatus::PendingReview;
    }
}
