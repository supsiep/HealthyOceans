<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'user_id',
    'approved_by_user_id',
    'current_version_id',
    'title',
    'description',
    'goal_amount',
    'allows_donations',
    'allows_participation',
    'status',
    'approved_at',
])]
class Campaign extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'goal_amount' => 'decimal:2',
            'allows_donations' => 'boolean',
            'allows_participation' => 'boolean',
            'approved_at' => 'datetime',
        ];
    }

    /** The user who created the campaign. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** The users who have participated in the campaign. */
    public function participants(): BelongsToMany {
        return $this->belongsToMany(User::class, 'campaign_user', 'campaign_id', 'user_id')
            ->withTimestamps();
    }

    /** The administrator who approved the currently published version. */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_user_id');
    }

    /** The version currently visible to the public. */
    public function currentVersion(): BelongsTo
    {
        return $this->belongsTo(CampaignVersion::class, 'current_version_id');
    }

    /** All versions ever submitted for this campaign. */
    public function versions(): HasMany
    {
        return $this->hasMany(CampaignVersion::class);
    }

    /** The most recently created version. */
    public function latestVersion(): HasOne
    {
        return $this->hasOne(CampaignVersion::class)->latestOfMany();
    }

    /** A version that is currently waiting for review, if one exists. */
    public function pendingVersion(): HasOne
    {
        return $this->hasOne(CampaignVersion::class)
            ->where('status', 'pending_review');
    }

    /** All donations made to this campaign, across all its versions. */
    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    /** All media records belonging to this campaign across its versions. */
    public function media(): HasMany
    {
        return $this->hasMany(CampaignMedia::class);
    }
}
