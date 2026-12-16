<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CampaignParticipantController extends Controller
{
    /**
     * Meld de ingelogde gebruiker aan voor een campagne.
     */
    public function store(Request $request, Campaign $campaign): RedirectResponse
    {
        // Alleen goedgekeurde campagnes zijn open voor deelnemers.
        abort_unless($campaign->status === 'approved', 404);

        $user = $request->user();

        // De eigenaar hoeft zich niet als deelnemer aan te melden.
        if ((int) $campaign->user_id === (int) $user->id) {
            return redirect()
                ->route('campaigns.show', $campaign)
                ->with('error', 'Je bent de eigenaar van deze actie en kunt je niet als deelnemer aanmelden.');
        }

        // Controleer of de gebruiker al is aangemeld.
        $alreadyJoined = $campaign->participants()
            ->where('users.id', $user->id)
            ->exists();

        if ($alreadyJoined) {
            return redirect()
                ->route('campaigns.show', $campaign)
                ->with('status', 'Je bent al aangemeld voor deze actie.');
        }

        // Koppel de gebruiker aan de campagne.
        $user->joinedCampaigns()->attach($campaign->id);

        return redirect()
            ->route('campaigns.show', $campaign)
            ->with('status', 'Je bent aangemeld voor deze actie!');
    }

    /**
     * Verwijder een deelnemer uit de campagne.
     * Alleen de eigenaar van de campagne mag dit doen.
     */
    public function destroy(
        Request $request,
        Campaign $campaign,
        User $participant
    ): RedirectResponse {
        $user = $request->user();

        // Controleer of de ingelogde gebruiker de eigenaar is.
        abort_unless((int) $campaign->user_id === (int) $user->id, 403);

        // Controleer of deze gebruiker daadwerkelijk deelnemer is.
        $isParticipant = $campaign->participants()
            ->where('users.id', $participant->id)
            ->exists();

        abort_unless($isParticipant, 404);

        // Verwijder alleen de koppeling. Het gebruikersaccount blijft bestaan.
        $campaign->participants()->detach($participant->id);

        return redirect()
            ->route('campaigns.show', $campaign)
            ->with('status', $participant->name . ' is uit de actie verwijderd.');
    }
}
