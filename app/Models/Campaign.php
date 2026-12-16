<?php

namespace App\Models;

use App\Enums\CampaignStatus;
use App\Models\Concerns\HasStartTime;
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
    use HasStartTime, SoftDeletes;

    /** Number of plastic bottles that one euro of donations pays to collect. */
    public const BOTTLES_PER_EURO = 50;

    protected $fillable = [
        'user_id',
        'approved_by_user_id',
        'current_version_id',
        'title',
        'description',
        'goal_amount',
        'allows_donations',
        'allows_participation',
        'starts_at',
        'location',
        'start_time',
        'status',
        'approved_at',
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

    /** The users who have participated in the campaign. */
//    public function participants(): BelongsToMany {
//        return $this->belongsToMany(User::class, 'campaign_user', 'campaign_id', 'user_id')
//            ->withTimestamps();
//    }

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
        return $this->belongsToMany(User::class)
            ->withPivot('join_reason')
            ->withTimestamps();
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
        return $user !== null && (int)$this->user_id === (int)$user->getKey();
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

    /** Whether the day of the activity has arrived. Campaigns without a date count as started. */
    public function hasStarted(): bool
    {
        return $this->starts_at === null || !$this->starts_at->isFuture();
    }

    /**
     * Number of plastic bottles collected through paid donations.
     * Expects the `raised_amount` aggregate to be loaded.
     * The conversion itself is never shown to visitors.
     */
    public function plasticBottlesCollected(): int
    {
        return (int)floor((float)$this->raised_amount * self::BOTTLES_PER_EURO);
    }

    /**
     * The impact counter is only shown for campaigns that accept donations
     * and whose day has arrived.
     */
    public function impactIsVisible(): bool
    {
        return $this->allows_donations && $this->hasStarted();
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
