<?php

namespace App\Models;

use App\Enums\CampaignStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Campaign extends Model
{
    use SoftDeletes;

    protected $fillable = [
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
    ];

    protected function casts(): array
    {
        return [
            'goal_amount' => 'decimal:2',
            'allows_donations' => 'boolean',
            'allows_participation' => 'boolean',
            'status' => CampaignStatus::class,
            'approved_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /** The user who created the campaign. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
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
        return $this->hasOne(CampaignVersion::class)->pending();
    }

    /** All donations made to this campaign, across all its versions. */
    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    /** Only the donations that have been paid. */
    public function paidDonations(): HasMany
    {
        return $this->donations()->paid();
    }

    /** All media records belonging to this campaign across its versions. */
    public function media(): HasMany
    {
        return $this->hasMany(CampaignMedia::class);
    }

    /**
     * Users who have joined this campaign.
     * Uses the conventional `campaign_user` pivot table.
     */
    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    /**
     * Campaigns the given user may see in a listing: every published
     * campaign, plus the user's own campaigns.
     */
    public function scopeVisibleTo(Builder $query, ?User $user): Builder
    {
        return $query->where(function (Builder $query) use ($user) {
            $query->whereNotNull('current_version_id');

            if ($user !== null) {
                $query->orWhere('user_id', $user->getKey());
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    /** A campaign is public as soon as one of its versions has been approved. */
    public function isPublished(): bool
    {
        return $this->current_version_id !== null;
    }

    public function isOwnedBy(?User $user): bool
    {
        return $user !== null && (int) $this->user_id === (int) $user->getKey();
    }

    /**
     * The version an owner should edit: a draft waiting for review if there
     * is one, otherwise the newest version.
     */
    public function versionForEditing(): ?CampaignVersion
    {
        return $this->pendingVersion
            ?? $this->latestVersion
            ?? $this->currentVersion;
    }

    /**
     * Percentage (0-100) of the donation goal that has been reached.
     * Expects the `raised_amount` aggregate to be loaded.
     */
    public function donationProgress(): float
    {
        $goal = (float) $this->goal_amount;

        if (! $this->allows_donations || $goal <= 0) {
            return 0.0;
        }

        return min(100.0, ((float) $this->raised_amount / $goal) * 100);
    }

    /** Short plain-text description used for link previews. */
    public function shareDescription(): string
    {
        $description = Str::limit(trim(strip_tags($this->description ?? '')), 160);

        return $description !== ''
            ? $description
            : 'Support this action to help protect our oceans.';
    }
}
