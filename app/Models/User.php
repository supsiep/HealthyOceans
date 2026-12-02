<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use LogicException;

#[Hidden(['password', 'remember_token'])]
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

    /**
     * Assign the regular user role when no role was explicitly assigned.
     * The role_id is intentionally not fillable, so users cannot assign
     * themselves an admin/support role through mass assignment.
     */
    protected static function booted(): void
    {
        static::creating(function (User $user): void {
            if ($user->role_id !== null) {
                return;
            }

            $userRoleId = Role::query()
                ->where('name', 'user')
                ->value('id');

            if ($userRoleId === null) {
                throw new LogicException(
                    'The default "user" role does not exist. Run php artisan db:seed --class=RoleSeeder first.'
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

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function campaigns(): HasMany
    {
        return $this->hasMany(Campaign::class);
    }

    public function approvedCampaigns(): HasMany
    {
        return $this->hasMany(Campaign::class, 'approved_by_user_id');
    }

    public function badges(): BelongsToMany
    {
        return $this->belongsToMany(Badge::class, 'user_badges')
            ->withPivot(['awarded_by_user_id', 'awarded_at']);
    }

    /** Badges this user has manually awarded to other users. */
    public function badgesAwarded(): BelongsToMany
    {
        return $this->belongsToMany(Badge::class, 'user_badges', 'awarded_by_user_id', 'badge_id')
            ->withPivot(['user_id', 'awarded_at']);
    }
}
