<?php

namespace App\Services;

use App\Models\Badge;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class BadgeService
{
    /**
     * Award an active badge to a user.
     *
     * Returns true when the badge was added, or false if the user already had it.
     * Pass null as $awardedBy for badges awarded automatically by the system.
     */
    public function award(User $user, string $badgeCode, ?User $awardedBy = null): bool
    {
        $badge = Badge::query()
            ->where('code', $badgeCode)
            ->where('is_active', true)
            ->first();

        if (! $badge) {
            throw (new ModelNotFoundException())->setModel(Badge::class, [$badgeCode]);
        }

        return DB::table('user_badges')->insertOrIgnore([
            'user_id' => $user->getKey(),
            'badge_id' => $badge->getKey(),
            'awarded_by_user_id' => $awardedBy?->getKey(),
            'awarded_at' => now(),
        ]) === 1;
    }
}
