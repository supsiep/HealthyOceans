<?php

namespace App\Http\Controllers;

use App\Http\Requests\JoinCampaignRequest;
use App\Models\Campaign;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CampaignParticipantController extends Controller
{
    /**
     * Register the logged-in user for a campaign, together with the chosen reason.
     */
    public function store(JoinCampaignRequest $request, Campaign $campaign): RedirectResponse
    {
        abort_unless($campaign->isPublished(), 404);
        abort_unless($campaign->allows_participation, 403);

        $user = $request->user();

        if ($campaign->isOwnedBy($user)) {
            return redirect()
                ->route('campaigns.show', $campaign)
                ->with('error', 'You created this action and do not need to join it.');
        }

        // Keep the original answer when the user has already joined.
        if ($campaign->participants()->whereKey($user->getKey())->exists()) {
            return redirect()
                ->route('campaigns.show', $campaign)
                ->with('status', 'You have already joined this action.');
        }

        $campaign->participants()->syncWithoutDetaching([
            $user->getKey() => ['join_reason' => $request->joinReason()->value],
        ]);

        return redirect()
            ->route('campaigns.show', $campaign)
            ->with('status', 'You have successfully joined this action!');
    }

    /**
     * Remove a participant from a campaign.
     * Participants can leave themselves, and the campaign owner can remove participants.
     */
    public function destroy(Request $request, Campaign $campaign, User $participant): RedirectResponse
    {
        Gate::authorize('removeParticipant', [$campaign, $participant]);

        abort_unless(
            $campaign->participants()->whereKey($participant->getKey())->exists(),
            404
        );

        // Only the pivot row is removed. The user account is untouched.
        $campaign->participants()->detach($participant->getKey());

        $message = $participant->is($request->user())
            ? 'You have left this action.'
            : ($participant->name ?: 'The participant').' has been removed from this action.';

        return redirect()
            ->route('campaigns.show', $campaign)
            ->with('status', $message);
    }
}
