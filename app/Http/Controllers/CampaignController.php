<?php

namespace App\Http\Controllers;

use App\Http\Requests\CampaignRequest;
use App\Models\Campaign;
use App\Services\CampaignService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CampaignController extends Controller
{
    public function __construct(private readonly CampaignService $campaigns)
    {
    }

    /**
     * Show published campaigns and the logged-in user's own campaigns.
     */
    public function index(): View
    {
        $campaigns = Campaign::query()
            ->visibleTo(auth()->user())
            ->with(['user', 'currentVersion.media', 'latestVersion.media', 'pendingVersion'])
            ->withSum('paidDonations as raised_amount', 'amount')
            ->withCount('participants')
            ->latest()
            ->paginate(12);

        return view('campaigns.index', compact('campaigns'));
    }

    /**
     * Show the form for creating a campaign.
     */
    public function create(): View
    {
        return view('campaigns.create');
    }

    /**
     * Store a new campaign and its first version.
     */
    public function store(CampaignRequest $request): RedirectResponse
    {
        $this->campaigns->create(
            $request->user(),
            $request->campaignData(),
            $request->mediaFiles(),
        );

        return redirect()
            ->route('campaigns.index')
            ->with('status', 'Your action has been created and is awaiting approval.');
    }

    /**
     * Show one campaign.
     * Visitors can only see campaigns that have a published version.
     */
    public function show(Campaign $campaign): View
    {
        Gate::authorize('view', $campaign);

        $campaign
            ->load(['user', 'currentVersion.media', 'latestVersion.media', 'pendingVersion', 'participants'])
            ->loadSum('paidDonations as raised_amount', 'amount');

        $user = auth()->user();

        // Show the published version. For a campaign awaiting its first approval,
        // show the latest submitted version to its owner.
        $displayVersion = $campaign->currentVersion ?? $campaign->latestVersion;

        $currentParticipant = $user === null
            ? null
            : $campaign->participants->firstWhere('id', $user->getKey());

        return view('campaigns.show', [
            'campaign' => $campaign,
            'displayVersion' => $displayVersion,
            'isOwner' => $campaign->isOwnedBy($user),
            'currentParticipant' => $currentParticipant,
            'shareUrl' => route('campaigns.show', $campaign),
            'shareDescription' => $campaign->shareDescription(),
            'shareText' => $currentParticipant !== null
                ? "I'm taking part in \"{$campaign->title}\" to help protect our oceans. Join me!"
                : 'Support this action to help protect our oceans!',
            'shareImageUrl' => $displayVersion?->media->firstWhere('media_type', 'image')?->url,
        ]);
    }

    /**
     * Show the form for editing a campaign.
     */
    public function edit(Campaign $campaign): View
    {
        Gate::authorize('update', $campaign);

        $versionToEdit = $campaign->versionForEditing();

        abort_if($versionToEdit === null, 404);

        $versionToEdit->load('media');

        return view('campaigns.edit', compact('campaign', 'versionToEdit'));
    }

    /**
     * Save edits as a new version. The currently published version is not changed.
     */
    public function update(CampaignRequest $request, Campaign $campaign): RedirectResponse
    {
        $this->campaigns->submitNewVersion(
            $campaign,
            $request->campaignData(),
            $request->mediaFiles(),
            $request->keepMediaIds(),
        );

        return redirect()
            ->route('campaigns.show', $campaign)
            ->with('status', 'Your changes have been submitted and are waiting for approval. The currently approved version remains visible.');
    }

    /**
     * Soft-delete a campaign. Its versions, media records and donations remain in the database.
     */
    public function destroy(Campaign $campaign): RedirectResponse
    {
        Gate::authorize('delete', $campaign);

        $campaign->delete();

        return redirect()
            ->route('campaigns.index')
            ->with('status', 'Your campaign has been removed. Its history is retained.');
    }
}
