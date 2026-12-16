<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use LogicException;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'city',
        'profile_completed_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Give new users the default "user" role.
     */
    protected static function booted(): void
    {
        static::creating(function (User $user): void {
            if ($user->role_id !== null) {
                return;
            }

            $userRoleId = Role::query()
                ->where('name', Role::USER)
                ->value('id');

            if ($userRoleId === null) {
                throw new LogicException(
                    'The default role "user" does not exist. Run the RoleSeeder first.'
                );
            }

            $user->role_id = $userRoleId;
        });
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'profile_completed_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role?->name === Role::ADMIN;
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /** Campaigns this user created. */
    public function campaigns(): HasMany
    {
        return $this->hasMany(Campaign::class);
    }

    /** Campaigns this user participates in (via the `campaign_user` pivot table). */
    public function joinedCampaigns(): BelongsToMany
    {
        return $this->belongsToMany(Campaign::class)
            ->withPivot('join_reason')
            ->withTimestamps();
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    /** Campaigns this user approved as an administrator. */
    public function approvedCampaigns(): HasMany
    {
        return $this->hasMany(Campaign::class, 'approved_by_user_id');
    }

    public function badges(): BelongsToMany
    {
        return $this->belongsToMany(Badge::class, 'user_badges')
            ->withPivot(['awarded_by_user_id', 'awarded_at']);
    }

    /** Badges this user manually awarded to others. */
    public function badgesAwarded(): BelongsToMany
    {
        return $this->belongsToMany(Badge::class, 'user_badges', 'awarded_by_user_id', 'badge_id')
            ->withPivot(['user_id', 'awarded_at']);
    }
}
