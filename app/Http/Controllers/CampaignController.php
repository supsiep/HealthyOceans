<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\CampaignVersion;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class CampaignController extends Controller
{
    /**
     * Show approved campaigns and the logged-in user's own campaigns.
     */
    public function index(): View
    {
        $userId = auth()->id();

        $campaignQuery = Campaign::with([
            'user',
            'currentVersion.media',
            'latestVersion.media',
            'pendingVersion',
        ])->withSum([
            'donations as raised_amount' => function ($query) {
                $query->where('status', 'paid');
            },
        ], 'amount');

        // A campaign is public when it has a published version.
        if ($userId !== null) {
            $campaignQuery->where(function ($query) use ($userId) {
                $query->whereNotNull('current_version_id')
                    ->orWhere('user_id', $userId);
            });
        } else {
            $campaignQuery->whereNotNull('current_version_id');
        }

        $campaigns = $campaignQuery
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
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCampaign($request);

        $allowsDonations = (bool) $validated['allows_donations'];
        $allowsParticipation = (bool) $validated['allows_participation'];

        if (!$allowsDonations && !$allowsParticipation) {
            return back()
                ->withErrors([
                    'action_type' => 'You must select at least one support option.',
                ])
                ->withInput();
        }

        $storedPaths = [];

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                $allowsDonations,
                $allowsParticipation,
                &$storedPaths
            ) {
                // Create the main campaign record. This ID stays the same
                // throughout the entire lifetime of the campaign.
                $campaign = $request->user()->campaigns()->create([
                    'title' => $validated['title'],
                    'description' => $validated['description'] ?? null,
                    'goal_amount' => $allowsDonations ? $validated['goal_amount'] : null,
                    'allows_donations' => $allowsDonations,
                    'allows_participation' => $allowsParticipation,
                    'status' => CampaignVersion::STATUS_PENDING_REVIEW,
                ]);

                // Every new campaign starts with version 1.
                $version = $campaign->versions()->create([
                    'version_number' => 1,
                    'title' => $validated['title'],
                    'description' => $validated['description'] ?? null,
                    'goal_amount' => $allowsDonations ? $validated['goal_amount'] : null,
                    'allows_donations' => $allowsDonations,
                    'allows_participation' => $allowsParticipation,
                    'status' => CampaignVersion::STATUS_PENDING_REVIEW,
                ]);

                // Upload files and attach them to this first version.
                $this->storeMediaFiles(
                    $campaign,
                    $version,
                    $validated['media'] ?? [],
                    $storedPaths
                );
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($storedPaths);

            throw $exception;
        }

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
        $isOwner = auth()->check()
            && (int) $campaign->user_id === (int) auth()->id();

        abort_unless($campaign->current_version_id !== null || $isOwner, 404);

        $campaign->load([
            'user',
            'currentVersion.media',
            'latestVersion.media',
            'pendingVersion',
        ]);

        $campaign->loadSum([
            'donations as raised_amount' => function ($query) {
                $query->where('status', 'paid');
            },
        ], 'amount');

        // Show the published version. For a campaign awaiting its first approval,
        // show its latest submitted version to its owner.
        $displayVersion = $campaign->currentVersion ?? $campaign->latestVersion;

        $shareUrl = route('campaigns.show', $campaign);

        $shareDescription = Str::limit(
            trim(strip_tags($campaign->description ?? '')),
            160
        );

        if ($shareDescription === '') {
            $shareDescription = 'Support this action to help protect our oceans.';
        }

        $shareImage = $displayVersion?->media->first(function ($media) {
            return $media->media_type === 'image';
        });

        $shareImageUrl = null;

        if ($shareImage !== null) {
            $shareImageUrl = Storage::disk('public')->url($shareImage->file_path);
        }

        return view('campaigns.show', compact(
            'campaign',
            'displayVersion',
            'shareUrl',
            'shareDescription',
            'shareImageUrl'
        ));
    }

    /**
     * Show the form for editing a campaign.
     * Only the campaign owner can edit it.
     */
    public function edit(Request $request, Campaign $campaign): View
    {
        $this->ensureOwner($request, $campaign);

        $campaign->load([
            'currentVersion.media',
            'latestVersion.media',
            'pendingVersion.media',
        ]);

        // If a draft is already waiting for review, edit that draft.
        // Otherwise edit the latest version, keeping the published version safe.
        $versionToEdit = $campaign->pendingVersion
            ?? $campaign->latestVersion
            ?? $campaign->currentVersion;

        abort_if($versionToEdit === null, 404);

        $versionToEdit->load('media');

        return view('campaigns.edit', compact('campaign', 'versionToEdit'));
    }

    /**
     * Save edits as a new version. The currently published version is not changed.
     */
    public function update(Request $request, Campaign $campaign): RedirectResponse
    {
        $this->ensureOwner($request, $campaign);

        $validated = $this->validateCampaign($request);

        $allowsDonations = (bool) $validated['allows_donations'];
        $allowsParticipation = (bool) $validated['allows_participation'];

        if (!$allowsDonations && !$allowsParticipation) {
            return back()
                ->withErrors([
                    'action_type' => 'You must select at least one support option.',
                ])
                ->withInput();
        }

        $campaign->load([
            'currentVersion.media',
            'latestVersion.media',
            'pendingVersion.media',
        ]);

        $sourceVersion = $campaign->pendingVersion
            ?? $campaign->latestVersion
            ?? $campaign->currentVersion;

        abort_if($sourceVersion === null, 404);

        // Only media from the version being edited may be kept.
        $keepMediaIds = array_values(array_unique(array_map(
            'intval',
            $validated['keep_media'] ?? []
        )));

        $existingMedia = $sourceVersion->media()
            ->whereIn('id', $keepMediaIds)
            ->orderBy('sort_order')
            ->get();

        if ($existingMedia->count() !== count($keepMediaIds)) {
            return back()
                ->withErrors(['keep_media' => 'One or more selected media files are invalid.'])
                ->withInput();
        }

        $newMediaFiles = $validated['media'] ?? [];

        if ($existingMedia->count() + count($newMediaFiles) > 5) {
            return back()
                ->withErrors(['media' => 'A campaign can have a maximum of 5 media files.'])
                ->withInput();
        }

        $storedPaths = [];

        try {
            DB::transaction(function () use (
                $request,
                $campaign,
                $validated,
                $allowsDonations,
                $allowsParticipation,
                $existingMedia,
                $newMediaFiles,
                &$storedPaths
            ) {
                // Lock the campaign while creating the next version.
                $lockedCampaign = Campaign::whereKey($campaign->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // If an older draft is still waiting for review, mark it as
                // superseded before creating the new draft. The published
                // version is not changed.
                $previousPendingVersion = $lockedCampaign->versions()
                    ->where('status', CampaignVersion::STATUS_PENDING_REVIEW)
                    ->lockForUpdate()
                    ->first();

                if ($previousPendingVersion !== null) {
                    $previousPendingVersion->update([
                        'status' => CampaignVersion::STATUS_SUPERSEDED,
                    ]);
                }

                $nextVersionNumber = ($lockedCampaign->versions()->max('version_number') ?? 0) + 1;

                $newVersion = $lockedCampaign->versions()->create([
                    'version_number' => $nextVersionNumber,
                    'title' => $validated['title'],
                    'description' => $validated['description'] ?? null,
                    'goal_amount' => $allowsDonations ? $validated['goal_amount'] : null,
                    'allows_donations' => $allowsDonations,
                    'allows_participation' => $allowsParticipation,
                    'status' => CampaignVersion::STATUS_PENDING_REVIEW,
                ]);

                // Link the selected existing files to the new version.
                // The physical files are reused; they are not uploaded again.
                foreach ($existingMedia as $index => $media) {
                    $lockedCampaign->media()->create([
                        'campaign_version_id' => $newVersion->id,
                        'media_type' => $media->media_type,
                        'file_path' => $media->file_path,
                        'mime_type' => $media->mime_type,
                        'sort_order' => $index,
                    ]);
                }

                // Store any newly uploaded files for this version.
                $this->storeMediaFiles(
                    $lockedCampaign,
                    $newVersion,
                    $newMediaFiles,
                    $storedPaths,
                    $existingMedia->count()
                );

                // If this campaign has never been approved, keep its main row
                // up to date so its owner can see the submitted draft.
                // For an already published campaign, leave the current data alone.
                if ($lockedCampaign->current_version_id === null) {
                    $lockedCampaign->update([
                        'title' => $validated['title'],
                        'description' => $validated['description'] ?? null,
                        'goal_amount' => $allowsDonations ? $validated['goal_amount'] : null,
                        'allows_donations' => $allowsDonations,
                        'allows_participation' => $allowsParticipation,
                        'status' => CampaignVersion::STATUS_PENDING_REVIEW,
                    ]);
                }
            });
        } catch (Throwable $exception) {
            // Remove newly uploaded files if the database transaction fails.
            Storage::disk('public')->delete($storedPaths);

            throw $exception;
        }

        return redirect()
            ->route('campaigns.show', $campaign)
            ->with('status', 'Your changes have been submitted and are waiting for approval. The currently approved version remains visible.');
    }

    /**
     * Soft-delete a campaign. Its versions, media records and donations remain in the database.
     */
    public function destroy(Request $request, Campaign $campaign): RedirectResponse
    {
        $this->ensureOwner($request, $campaign);

        $campaign->delete();

        return redirect()
            ->route('campaigns.index')
            ->with('status', 'Your campaign has been removed. Its history is retained.');
    }

    /**
     * Show all versions waiting for administrator review.
     */
    public function pendingVersions(Request $request): View
    {
        $this->ensureAdmin($request);

        $versions = CampaignVersion::with([
            'campaign.user',
            'campaign.currentVersion',
            'media',
        ])
            ->where('status', CampaignVersion::STATUS_PENDING_REVIEW)
            ->whereHas('campaign')
            ->latest()
            ->paginate(12);

        return view('admin.campaigns.pending', compact('versions'));
    }

    /**
     * Approve a version and make it the version visible to the public.
     */
    public function approveVersion(Request $request, CampaignVersion $version): RedirectResponse
    {
        $this->ensureAdmin($request);

        $campaign = Campaign::withTrashed()->findOrFail($version->campaign_id);

        abort_if($campaign->trashed(), 404, 'This campaign has been removed.');

        DB::transaction(function () use ($request, $campaign, $version) {
            $lockedCampaign = Campaign::whereKey($campaign->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedVersion = CampaignVersion::whereKey($version->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $lockedVersion->status === CampaignVersion::STATUS_PENDING_REVIEW,
                409,
                'This version is no longer waiting for approval.'
            );

            // Keep the previous approved version in the database as history.
            if ($lockedCampaign->current_version_id !== null) {
                CampaignVersion::whereKey($lockedCampaign->current_version_id)
                    ->update(['status' => CampaignVersion::STATUS_SUPERSEDED]);
            }

            // Record who approved this version and when.
            $lockedVersion->update([
                'status' => CampaignVersion::STATUS_APPROVED,
                'approved_by_user_id' => $request->user()->id,
                'approved_at' => now(),
                'rejected_by_user_id' => null,
                'rejected_at' => null,
            ]);

            // Update the main campaign so it now represents the approved version.
            $lockedCampaign->update([
                'current_version_id' => $lockedVersion->id,
                'title' => $lockedVersion->title,
                'description' => $lockedVersion->description,
                'goal_amount' => $lockedVersion->goal_amount,
                'allows_donations' => $lockedVersion->allows_donations,
                'allows_participation' => $lockedVersion->allows_participation,
                'status' => CampaignVersion::STATUS_APPROVED,
                'approved_by_user_id' => $request->user()->id,
                'approved_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.campaigns.pending')
            ->with('status', 'Campaign version approved and published.');
    }

    /**
     * Reject a submitted version while keeping the currently published version unchanged.
     */
    public function rejectVersion(Request $request, CampaignVersion $version): RedirectResponse
    {
        $this->ensureAdmin($request);

        $campaign = Campaign::withTrashed()->findOrFail($version->campaign_id);

        abort_if($campaign->trashed(), 404, 'This campaign has been removed.');

        abort_unless(
            $version->status === CampaignVersion::STATUS_PENDING_REVIEW,
            409,
            'This version is no longer waiting for review.'
        );

        DB::transaction(function () use ($request, $campaign, $version) {
            $version->update([
                'status' => CampaignVersion::STATUS_REJECTED,
                'rejected_by_user_id' => $request->user()->id,
                'rejected_at' => now(),
            ]);

            // Only change the main status when the campaign has never been approved.
            if ($campaign->current_version_id === null) {
                $campaign->update([
                    'status' => CampaignVersion::STATUS_REJECTED,
                ]);
            }
        });

        return redirect()
            ->route('admin.campaigns.pending')
            ->with('status', 'Campaign version rejected.');
    }

    /**
     * Validate the campaign form fields.
     */
    private function validateCampaign(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'allows_donations' => ['required', 'boolean'],
            'allows_participation' => ['required', 'boolean'],
            'goal_amount' => [
                'exclude_unless:allows_donations,1',
                'required',
                'numeric',
                'gt:0',
                'max:99999999.99',
            ],
            'media' => ['nullable', 'array', 'max:5'],
            'media.*' => [
                'file',
                'mimes:jpg,jpeg,png,webp,mp4,mov,webm',
                'max:51200',
            ],
            'keep_media' => ['nullable', 'array', 'max:5'],
            'keep_media.*' => ['integer'],
        ], [
            'goal_amount.required' => 'Please enter a donation target.',
            'media.max' => 'You can upload a maximum of 5 files.',
            'media.*.mimes' => 'Only JPG, PNG, WEBP, MP4, MOV or WEBM files are allowed.',
            'media.*.max' => 'Each file can be a maximum of 50 MB.',
        ]);
    }

    /**
     * Store uploaded files and link them to the campaign version.
     */
    private function storeMediaFiles(
        Campaign $campaign,
        CampaignVersion $version,
        array $files,
        array &$storedPaths,
        int $startingOrder = 0
    ): void {
        foreach ($files as $index => $file) {
            $path = $file->store("campaigns/{$campaign->id}", 'public');

            if ($path === false) {
                throw new RuntimeException('Uploading a media file failed.');
            }

            $storedPaths[] = $path;

            $mimeType = $file->getMimeType() ?: $file->getClientMimeType();

            $mediaType = str_starts_with($mimeType, 'image/')
                ? 'image'
                : 'video';

            $campaign->media()->create([
                'campaign_version_id' => $version->id,
                'media_type' => $mediaType,
                'file_path' => $path,
                'mime_type' => $mimeType,
                'sort_order' => $startingOrder + $index,
            ]);
        }
    }

    /**
     * Make sure the logged-in user owns the campaign.
     */
    private function ensureOwner(Request $request, Campaign $campaign): void
    {
        abort_unless(
            (int) $campaign->user_id === (int) $request->user()->id,
            403
        );
    }

    /**
     * Make sure the logged-in user is an administrator.
     */
    private function ensureAdmin(Request $request): void
    {
        abort_unless(
            $request->user()?->role?->name === 'admin',
            403
        );
    }
}
