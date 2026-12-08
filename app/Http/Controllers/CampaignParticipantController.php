<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CampaignParticipantController extends Controller
{
    /**
     * Register the logged-in user for a campaign.
     */
    public function store(Request $request, Campaign $campaign): RedirectResponse
    {
        abort_unless($campaign->isPublished(), 404);
        abort_unless($campaign->allows_participation, 403);

        $user = $request->user();

        if ($campaign->isOwnedBy($user)) {
            return redirect()
                ->route('campaigns.show', $campaign)
                ->with('error', 'You created this action and do not need to join it.');
        }

        // Nothing is attached when the user has already joined.
        $changes = $campaign->participants()->syncWithoutDetaching([$user->getKey()]);

        $message = $changes['attached'] === []
            ? 'You have already joined this action.'
            : 'You have successfully joined this action!';

        return redirect()
            ->route('campaigns.show', $campaign)
            ->with('status', $message);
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
