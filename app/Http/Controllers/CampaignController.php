<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class CampaignController extends Controller
{
    /**
     * Toon alle campagnes die de bezoeker mag bekijken.
     */
    public function index(): View
    {
        $userId = auth()->id();

        $campaignQuery = Campaign::with([
            'user',
            'media' => function ($query) {
                $query->orderBy('sort_order');
            },
        ])->withSum([
            'donations as raised_amount' => function ($query) {
                $query->where('status', 'paid');
            },
        ], 'amount');

        $campaignQuery->where(function ($query) use ($userId) {
            $query->where('status', 'approved');

            if ($userId !== null) {
                $query->orWhere('user_id', $userId);
            }
        });

        $campaigns = $campaignQuery
            ->latest()
            ->paginate(12);

        return view('campaigns.index', compact('campaigns'));
    }

    /**
     * Toon de details van één campagne.
     */
    public function show(Campaign $campaign): View
    {
        if ($campaign->status !== 'approved' && $campaign->user_id != auth()->id()) {
            $hasJoined = auth()->check()
                && $campaign->donations()->where('user_id', auth()->id())->exists();

            abort_unless($hasJoined, 404);
        }

        $campaign->load([
            'user',
            'media' => function ($query) {
                $query->orderBy('sort_order');
            },
        ]);

        $campaign->loadSum([
            'donations as raised_amount' => function ($query) {
                $query->where('status', 'paid');
            },
        ], 'amount');

        $shareImage = $campaign->media->firstWhere('media_type', 'image');
        $shareImageUrl = $shareImage
            ? Storage::disk('public')->url($shareImage->file_path)
            : null;

        $shareUrl = route('campaigns.show', $campaign);
        $shareDescription = Str::limit(
            strip_tags($campaign->description ?? 'Steun deze actie om de oceaan te redden.'),
            200
        );

        return view('campaigns.show', compact(
            'campaign',
            'shareImageUrl',
            'shareUrl',
            'shareDescription'
        ));
    }

    /**
     * Toon het formulier om een campagne aan te maken.
     */
    public function create(): View
    {
        return view('campaigns.create');
    }

    /**
     * Sla een nieuwe campagne op.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'goal_amount' => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
            'media' => ['nullable', 'array', 'max:5'],
            'media.*' => [
                'file',
                'mimes:jpg,jpeg,png,webp,mp4,mov,webm',
                'max:51200',
            ],
        ], [
            'media.max' => 'Je kunt maximaal 5 bestanden toevoegen.',
            'media.*.mimes' => 'Upload alleen JPG-, PNG-, WEBP-, MP4-, MOV- of WEBM-bestanden.',
            'media.*.max' => 'Elk bestand mag maximaal 50 MB groot zijn.',
        ]);

        $storedPaths = [];

        try {
            DB::transaction(function () use ($request, $validated, &$storedPaths) {
                $campaign = $request->user()->campaigns()->create([
                    'title' => $validated['title'],
                    'description' => $validated['description'] ?? null,
                    'goal_amount' => $validated['goal_amount'],
                    'status' => 'pending_review',
                ]);

                foreach (($validated['media'] ?? []) as $index => $file) {
                    $path = $file->store("campaigns/{$campaign->id}", 'public');

                    if ($path === false) {
                        throw new RuntimeException('Het uploaden van een mediabestand is mislukt.');
                    }

                    $storedPaths[] = $path;
                    $mimeType = $file->getMimeType() ?: $file->getClientMimeType();

                    $campaign->media()->create([
                        'media_type' => str_starts_with($mimeType, 'image/') ? 'image' : 'video',
                        'file_path' => $path,
                        'mime_type' => $mimeType,
                        'sort_order' => $index,
                    ]);
                }
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($storedPaths);

            throw $exception;
        }

        return redirect()
            ->route('campaigns.index')
            ->with('status', 'Je actie is aangemaakt en wacht op goedkeuring.');
    }
}
