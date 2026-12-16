@use('App\Enums\CampaignStatus')
@use('App\Enums\JoinReason')
<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $campaign->title }}</title>
    <meta name="description" content="{{ $shareDescription }}">

    <!-- Open Graph metadata for link previews -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="nl_NL">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta property="og:title" content="{{ $campaign->title }}">
    <meta property="og:description" content="{{ $shareDescription }}">
    <meta property="og:url" content="{{ $shareUrl }}">

    @if ($shareImageUrl)
        <meta property="og:image" content="{{ $shareImageUrl }}">
        <meta property="og:image:alt" content="Image for {{ $campaign->title }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:image" content="{{ $shareImageUrl }}">
    @else
        <meta name="twitter:card" content="summary">
    @endif

    <link rel="canonical" href="{{ $shareUrl }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            font-family: 'Figtree', sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .hero-image {
            flex: 1;
            width: 100%;
            box-sizing: border-box;
            background-size: cover;
            background-position: center 15%;
            background-repeat: no-repeat;
            padding: 45px 4.5% 70px;
        }

        .progress-card {
            width: 100%;
            box-sizing: border-box;
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid rgba(101, 209, 255, 0.7);
            border-radius: 9px;
            padding: 24px;
            box-shadow: 0 4px 10px rgba(0, 55, 85, 0.10);
        }

        .detail-layout {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 45px;
            align-items: start;
        }

        .media-image,
        .media-video {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-radius: 6px;
        }

        .info-row {
            display: grid;
            grid-template-columns: 24px 1fr auto;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
        }

        @media (max-width: 768px) {
            .detail-layout {
                grid-template-columns: 1fr;
                gap: 25px;
            }

            .hero-image {
                padding: 30px 5% 50px;
            }
        }
    </style>
</head>

<body class="min-h-screen text-[#003755]">

<x-header></x-header>

<div class="w-full border-b-4 border-[#003755]"></div>

<main class="hero-image">

    <div class="mb-6">
        <a href="{{ route('campaigns.index') }}" class="text-sm font-semibold text-[#003755] hover:underline">
            ← Back to all actions
        </a>
    </div>

    @if (session('status'))
        <div class="mb-6 rounded-md border border-green-200 bg-green-50 p-4 text-sm text-green-800" role="status">
            {{ session('status') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 rounded-md border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <div class="mb-7">
        <h1 class="text-4xl font-bold text-[#003755] sm:text-5xl">
            {{ $campaign->title }}
        </h1>

        <p class="mt-4 font-semibold text-[#003755]">
            Together, we can protect our oceans and preserve marine life.
        </p>

        <p class="mt-1 font-semibold text-[#003755]">
            Take action today and help create a cleaner, healthier future.
        </p>

        <!-- Available support options -->
        <div class="mt-4 flex flex-wrap gap-2">
            @if ($campaign->allows_donations)
                <span class="rounded bg-[#FCDA64] px-3 py-2 text-sm font-semibold text-[#003755]">
                    Donations accepted
                </span>
            @endif

            @if ($campaign->allows_participation)
                <span class="rounded bg-[#65D1FF] px-3 py-2 text-sm font-semibold text-[#003755]">
                    Physical participation
                </span>
            @endif
        </div>

        <!-- Current campaign status -->
        @if ($isOwner && $campaign->pendingVersion && $campaign->current_version_id !== null)
            <div class="mt-4 rounded-md border border-[#65D1FF] bg-white/80 p-4 text-sm">
                Your updated version is waiting for approval. Visitors will continue to see the last approved version until your changes are approved.
            </div>
        @elseif ($campaign->status === CampaignStatus::PendingReview)
            <span class="mt-4 inline-block rounded bg-[#FCDA64] px-3 py-1 text-sm font-semibold text-[#003755]">
                Awaiting initial approval
            </span>
        @elseif ($campaign->status === CampaignStatus::Rejected)
            <span class="mt-4 inline-block rounded bg-red-100 px-3 py-1 text-sm font-semibold text-red-800">
                This action needs changes before it can be approved
            </span>
        @endif
    </div>

    <!-- Impact, only when donations are enabled -->
    @if ($campaign->allows_donations)
        <div class="progress-card mb-12">
            @if ($campaign->impactIsVisible())
                <p class="text-sm font-semibold uppercase tracking-wide text-[#477b91]">
                    Our impact so far
                </p>

                <p class="mt-2 text-[#003755]">
                    <span class="text-4xl font-bold">
                        {{ number_format($campaign->plasticBottlesCollected(), 0, ',', '.') }}
                    </span>
                    <span class="text-xl font-semibold">plastic bottles collected</span>
                </p>
            @else
                <p class="font-semibold text-[#003755]">
                    The plastic bottle counter starts on {{ $campaign->starts_at->format('d-m-Y') }}.
                </p>
            @endif

            <!-- Money amounts are only visible to the owner of the action -->
            @if ($isOwner)
                <div class="mt-5 border-t border-[#477b91]/30 pt-4 text-sm text-[#003755]">
                    <p class="font-semibold text-[#477b91]">Only visible to you</p>

                    <p class="mt-1">
                        € {{ number_format((float) $campaign->raised_amount, 2, ',', '.') }} raised
                        · Goal: € {{ number_format((float) $campaign->goal_amount, 2, ',', '.') }}
                    </p>
                </div>
            @endif
        </div>
    @endif

    <!-- Campaign action buttons -->
    @if ($campaign->current_version_id !== null)
        <div class="mb-12 flex flex-wrap gap-4">

            <!-- Donation button -->
            @if ($campaign->allows_donations)
                @auth
                    <button
                        type="button"
                        disabled
                        title="Donation functionality is not available yet"
                        class="cursor-not-allowed rounded-md bg-[#FCDA64] px-6 py-3 text-sm font-bold text-[#003755] opacity-80"
                    >
                        Donate to this action
                    </button>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="rounded-md bg-[#FCDA64] px-6 py-3 text-sm font-bold text-[#003755] transition hover:bg-[#f5ca3f]"
                    >
                        Donate to this action →
                    </a>
                @endauth
            @endif

            <!-- Physical participation button -->
            @if ($campaign->allows_participation)
                @guest
                    <a
                        href="{{ route('login') }}"
                        class="rounded-md bg-[#65D1FF] px-6 py-3 text-sm font-bold text-[#003755] transition hover:bg-[#00C7D9]"
                    >
                        Join this action →
                    </a>
                @else
                    @if ($isOwner)
                        <span class="rounded-md bg-white/80 px-5 py-3 text-sm font-semibold text-[#003755]">
                            You created this action.
                        </span>
                    @elseif ($currentParticipant)
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="rounded-md bg-green-100 px-4 py-3 text-sm font-semibold text-green-800">
                                You are participating
                            </span>

                            <form
                                method="POST"
                                action="{{ route('campaigns.participants.destroy', ['campaign' => $campaign, 'participant' => $currentParticipant]) }}"
                                onsubmit="return confirm('Are you sure you want to leave this action?');"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="rounded-md border border-[#003755] px-5 py-3 text-sm font-bold text-[#003755] transition hover:bg-white/60"
                                >
                                    Leave action
                                </button>
                            </form>
                        </div>
                    @else
                        <form
                            method="POST"
                            action="{{ route('campaigns.participants.store', $campaign) }}"
                            class="w-full max-w-md rounded-md border border-[#65D1FF]/60 bg-white/70 p-5"
                        >
                            @csrf

                            <!-- Fixed answers only, so nothing has to be moderated -->
                            <fieldset>
                                <legend class="text-base font-bold text-[#003755]">
                                    Why do you want to join this action?
                                </legend>

                                <div class="mt-3 space-y-2">
                                    @foreach (JoinReason::cases() as $reason)
                                        <label class="flex cursor-pointer items-center gap-3 text-sm text-[#003755]">
                                            <input
                                                type="radio"
                                                name="join_reason"
                                                value="{{ $reason->value }}"
                                                @checked(old('join_reason') === $reason->value)
                                                required
                                            >
                                            <span>{{ $reason->label() }}</span>
                                        </label>
                                    @endforeach
                                </div>

                                @error('join_reason')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </fieldset>

                            <button
                                type="submit"
                                class="mt-4 rounded-md bg-[#65D1FF] px-6 py-3 text-sm font-bold text-[#003755] transition hover:bg-[#00C7D9]"
                            >
                                Join this action →
                            </button>
                        </form>
                    @endif
                @endguest
            @endif

        </div>
    @endif

    <section class="detail-layout">

        <!-- Campaign information -->
        <div>
            <h2 class="mb-3 text-2xl font-bold text-[#65D1FF]">
                About the action
            </h2>

            @if ($campaign->description)
                <p class="mb-8 whitespace-pre-line text-base leading-7 text-[#003755]">
                    {{ $campaign->description }}
                </p>
            @else
                <p class="mb-8 text-base text-[#003755]">
                    No description available for this action.
                </p>
            @endif

            <h2 class="mb-4 text-xl font-bold text-[#003755]">
                Practical information
            </h2>

            @if ($campaign->allows_participation)
                <div class="info-row">
                    <span class="font-bold text-[#FCDA64]">●</span>
                    <p>Physical participation</p>
                    <p>Available</p>
                </div>

                @if ($campaign->location)
                    <div class="info-row">
                        <span class="font-bold text-[#FCDA64]">●</span>
                        <p>Location</p>
                        <p>{{ $campaign->location }}</p>
                    </div>
                @endif

                @if ($campaign->start_time)
                    <div class="info-row">
                        <span class="font-bold text-[#FCDA64]">●</span>
                        <p>Time</p>
                        <p>{{ $campaign->start_time }}</p>
                    </div>
                @endif
            @endif

            <div class="info-row">
                <span class="font-bold text-[#FCDA64]">●</span>
                <p>Donations</p>
                <p>{{ $campaign->allows_donations ? 'Accepted' : 'Not accepted' }}</p>
            </div>

            <div class="info-row">
                <span class="font-bold text-[#FCDA64]">●</span>
                <p>{{ $campaign->hasStarted() ? 'Started on' : 'Starts on' }}</p>
                <p>{{ $campaign->starts_at?->format('d-m-Y') ?? '-' }}</p>
            </div>

            <div class="info-row">
                <span class="font-bold text-[#FCDA64]">●</span>
                <p>Started by</p>
                <p>{{ $campaign->user?->name ?: 'User' }}</p>
            </div>

            <div class="info-row">
                <span class="font-bold text-[#FCDA64]">●</span>
                <p>Date created</p>
                <p>{{ $campaign->created_at?->format('d-m-Y') }}</p>
            </div>

            <!-- Participant list -->
            @if ($campaign->allows_participation && $campaign->current_version_id !== null)
                <div class="mt-8 rounded-md border border-[#65D1FF]/60 bg-white/70 p-5">
                    <h3 class="text-lg font-bold text-[#003755]">
                        Participants ({{ $campaign->participants->count() }})
                    </h3>

                    @if ($campaign->participants->isNotEmpty())
                        <ul class="mt-3 space-y-2">
                            @foreach ($campaign->participants as $participant)
                                <li class="flex items-center gap-3 text-sm text-[#003755]">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#65D1FF] font-bold text-[#003755]">
                                        {{ strtoupper(substr($participant->name ?: 'U', 0, 1)) }}
                                    </span>

                                    <div>
                                        <span>
                                            {{ $participant->name ?: 'Community member' }}
                                        </span>

                                        <!-- Answer given when joining (empty for people who joined earlier) -->
                                        @if ($reason = JoinReason::tryFrom((string) $participant->pivot->join_reason))
                                            <span class="block text-xs text-[#477b91]">
                                                {{ $reason->label() }}
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Only the owner can remove participants -->
                                    @if ($isOwner)
                                        <form
                                            method="POST"
                                            action="{{ route('campaigns.participants.destroy', ['campaign' => $campaign, 'participant' => $participant]) }}"
                                            onsubmit="return confirm('Are you sure you want to remove {{ e($participant->name ?: 'this participant') }} from this action?');"
                                            class="ml-auto"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="rounded-md bg-red-100 px-3 py-1 text-xs font-semibold text-red-800 hover:bg-red-200"
                                            >
                                                Remove
                                            </button>
                                        </form>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-3 text-sm text-[#477b91]">
                            Nobody has joined this action yet. Be the first to participate!
                        </p>
                    @endif
                </div>
            @endif

            <!-- Owner controls -->
            @if ($isOwner)
                <div class="mt-8 flex flex-wrap gap-3">
                    <a
                        href="{{ route('campaigns.edit', $campaign) }}"
                        class="rounded-md bg-[#003755] px-5 py-3 text-sm font-bold text-[#FCDA64] hover:bg-[#004b70]"
                    >
                        Edit action
                    </a>

                    <form
                        method="POST"
                        action="{{ route('campaigns.destroy', $campaign) }}"
                        onsubmit="return confirm('Are you sure you want to remove this action? Its history will be retained.');"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="rounded-md bg-red-100 px-5 py-3 text-sm font-bold text-red-800 hover:bg-red-200"
                        >
                            Remove action
                        </button>
                    </form>
                </div>
            @endif

            <!-- Share campaign -->
            @if ($campaign->current_version_id !== null)
                <div class="mt-8">
                    <button
                        type="button"
                        id="share-campaign-button"
                        data-share-text="{{ $shareText }}"
                        data-share-url="{{ $shareUrl }}"
                        class="rounded-md bg-[#003755] px-5 py-3 text-sm font-bold text-[#FCDA64] transition hover:bg-[#004b70]"
                    >
                        Share action →
                    </button>

                    <p id="share-status" class="mt-2 text-sm text-green-700" role="status" aria-live="polite"></p>
                </div>
            @endif
        </div>

        <!-- Media from the version being displayed -->
        <div class="space-y-4">
            @if ($displayVersion && $displayVersion->media->isNotEmpty())
                @foreach ($displayVersion->media as $media)
                    <div class="overflow-hidden rounded-md">
                        @if ($media->isImage())
                            <img
                                src="{{ $media->url }}"
                                alt="Image by {{ $campaign->title }}"
                                class="media-image"
                            >
                        @else
                            <video controls preload="metadata" class="media-video bg-black">
                                <source
                                    src="{{ $media->url }}"
                                    type="{{ $media->mime_type }}"
                                >
                                Your browser cannot play this video.
                            </video>
                        @endif
                    </div>
                @endforeach
            @else
                <div class="flex min-h-64 items-center justify-center rounded-md bg-white/70 p-6 text-sm text-[#477b91]">
                    No images or videos available.
                </div>
            @endif
        </div>

    </section>

</main>

<x-footer></x-footer>

<script>
    const shareButton = document.getElementById('share-campaign-button');
    const shareStatus = document.getElementById('share-status');

    if (shareButton) {
        shareButton.addEventListener('click', async function () {
            const shareText = shareButton.dataset.shareText;
            const shareUrl = shareButton.dataset.shareUrl;
            const shareMessage = `${shareText}\n${shareUrl}`;

            try {
                await navigator.clipboard.writeText(shareMessage);
                shareStatus.textContent = 'Link copied!';
            } catch (error) {
                window.prompt('Copy this text to share the action:', shareMessage);
            }
        });
    }
</script>

</body>
</html>
