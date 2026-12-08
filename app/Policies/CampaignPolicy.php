<?php

namespace App\Policies;

use App\Models\Campaign;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CampaignPolicy
{
    /**
     * Visitors may only see published campaigns; owners may also see their
     * own unpublished campaigns. Everyone else gets a 404.
     */
    public function view(?User $user, Campaign $campaign): Response
    {
        return $campaign->isPublished() || $campaign->isOwnedBy($user)
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    public function update(User $user, Campaign $campaign): bool
    {
        return $campaign->isOwnedBy($user);
    }

    public function delete(User $user, Campaign $campaign): bool
    {
        return $campaign->isOwnedBy($user);
    }

    /**
     * A participant can leave themselves, and the campaign owner can
     * remove any participant.
     */
    public function removeParticipant(User $user, Campaign $campaign, User $participant): bool
    {
        return $campaign->isOwnedBy($user) || $user->is($participant);
    }
}
