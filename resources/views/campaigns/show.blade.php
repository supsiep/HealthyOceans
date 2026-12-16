@use('App\Enums\CampaignStatus')
@use('App\Enums\JoinReason')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $campaign->title }}</title>
    <meta name="description" content="{{ $shareDescription }}">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_US">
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
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Figtree', sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            color: #003755;
            background: #fff;
        }

        .page-background {
            background-image: url('{{ asset('storage/Images/Header-detail.png') }}');
            width: 100%;
            min-height: 780px;
            box-sizing: border-box;
            background-size: 100% auto;
            background-position: top 15%;
            background-repeat: no-repeat;
        }

        .page-content {
            width: 100%;
            max-width: 1085px;
            margin: 0 auto;
            padding: 45px 35px 65px;
        }

        .hero {
            min-height: 230px;
            padding: 0 5px 15px;
        }

        .hero h1 {
            max-width: 550px;
            margin: 0 0 18px;
            color: #003755;
            font-size: 34px;
            line-height: 1.15;
            font-weight: 800;
        }

        .hero h1 span {
            display: block;
            color: #00C7D9;
        }

        .hero p {
            max-width: 400px;
            margin: 0 0 12px;
            color: #003755;
            font-size: 15px;
            line-height: 1.5;
        }

        .hero-buttons {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            margin-top: 15px;
        }

        .join-button,
        .back-community-button {
            display: inline-block;
            padding: 11px 20px;
            background-color: #FCDA64;
            color: #003755;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
        }

        .back-community-button {
            background-color: #003755;
            color: #FCDA64;
        }

        .progress-card {
            width: 100%;
            margin: 0 auto 45px;
            padding: 28px 34px;
            background: rgba(255, 255, 255, .96);
            border: 1px solid #003755;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 55, 85, .12);
        }

        .about-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 45px;
            align-items: start;
            margin-top: 30px;
        }

        .section-title {
            margin: 0 0 5px;
            color: #65D1FF;
            font-size: 22px;
            font-weight: 800;
        }

        .description {
            color: #172b35;
            font-size: 14px;
            line-height: 1.55;
            white-space: pre-line;
        }

        .media-container {
            width: 100%;
            margin-top: 20px;
        }

        .media-image,
        .media-video {
            display: block;
            width: 100%;
            max-height: 290px;
            object-fit: cover;
            border-radius: 7px;
        }

        .section-divider {
            border: 0;
            border-top: 1px solid #003755;
            margin: 40px 0;
        }

        .practical-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 45px;
            align-items: center;
            margin: 35px 0 40px;
        }

        .practical-map {
            width: 100%;
        }

        .map-image {
            display: block;
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 7px;
            background: #e8f4e9;
        }

        .practical-info {
            width: 100%;
            color: #003755;
        }

        .practical-title {
            margin: 0 0 18px;
            color: #003755;
            font-size: 22px;
            font-weight: 800;
        }

        .practical-list {
            list-style: disc;
            padding-left: 22px;
            margin: 0;
            color: #003755;
            font-size: 15px;
            line-height: 1.8;
        }

        .practical-list li {
            padding-left: 3px;
            margin-bottom: 8px;
        }

        .share-button {
            display: inline-block;
            margin-top: 18px;
            padding: 11px 20px;
            background: #003755;
            color: #f5ca3f;
            border: 0;
            border-radius: 7px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
        }

        .share-status {
            margin-top: 8px;
            color: #003755;
            font-size: 13px;
        }

        .action-cards {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 25px;
            margin-top: 40px;
        }

        .action-card {
            position: relative;
            min-height: 280px;
            padding: 30px 35px;
            overflow: hidden;
            background-color: #fff;
            background-image: url('{{ asset('storage/Images/card-background.png') }}');
            background-position: center bottom;
            background-repeat: no-repeat;
            background-size: auto 120%;
            border: 1px solid #e4e4e4;
            border-radius: 12px;
            box-shadow: 0 3px 8px rgba(0, 55, 85, .16);
        }

        .action-card h3 {
            position: relative;
            z-index: 1;
            margin: 0 0 12px;
            color: #65D1FF;
            font-size: 19px;
            font-weight: 700;
        }

        .action-card h2 {
            position: relative;
            z-index: 1;
            max-width: 500px;
            margin: 0 0 12px;
            color: #003755;
            font-size: 23px;
            line-height: 1.3;
            font-weight: 800;
        }

        .action-card p {
            position: relative;
            z-index: 1;
            max-width: 430px;
            color: #003755;
            font-size: 14px;
            line-height: 1.6;
        }

        .action-card > a,
        .action-card .card-button {
            display: inline-block;
            position: relative;
            z-index: 1;
            margin-top: 15px;
            padding: 12px 20px;
            background: #FCDA64;
            color: #003755;
            border: 0;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .action-card form,
        .action-card .card-content {
            position: relative;
            z-index: 1;
        }

        @media (max-width: 768px) {
            .about-layout,
            .practical-layout,
            .action-cards {
                grid-template-columns: 1fr;
                gap: 25px;
            }

            .page-content {
                padding: 30px 20px 50px;
            }
        }
    </style>
</head>

<body>

<x-header></x-header>

<div class="w-full border-b-4 border-[#003755]"></div>

<main class="page-background">
    <div class="page-content">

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

        <section class="hero">
            <h1>
                {{ $campaign->title }}
                <span>Healthy Oceans</span>
            </h1>

            <p>Challenge yourself, get active and make a real difference for our oceans.</p>

            <div class="hero-buttons">
                <a href="{{ route('campaigns.index') }}" class="back-community-button">← Back to community</a>
                @if ($campaign->status === CampaignStatus::Approved)
                    <a href="{{ route('campaigns.join', $campaign) }}" class="join-button">Join action →</a>
                @endif
            </div>

            @if ($isOwner && $campaign->pendingVersion && $campaign->current_version_id !== null)
                <div class="mt-4 rounded-md border border-[#65D1FF] bg-white/80 p-4 text-sm">
                    Your updated version is waiting for approval. Visitors will continue to see the last approved version until your changes are approved.
                </div>
            @elseif ($campaign->status === CampaignStatus::PendingReview)
                <span class="mt-4 inline-block rounded bg-[#FCDA64] px-3 py-1 text-sm font-semibold text-[#003755]">Awaiting initial approval</span>
            @elseif ($campaign->status === CampaignStatus::Rejected)
                <span class="mt-4 inline-block rounded bg-red-100 px-3 py-1 text-sm font-semibold text-red-800">This action needs changes before it can be approved</span>
            @endif
        </section>

        @if ($campaign->allows_donations)
            <section class="progress-card">
                @if ($campaign->impactIsVisible())
                    <p class="text-sm font-semibold uppercase tracking-wide text-[#477b91]">Our impact so far</p>

                    <p class="mt-2 text-[#003755]">
                        <span class="text-4xl font-bold">{{ number_format($campaign->plasticBottlesCollected(), 0, ',', '.') }}</span>
                        <span class="text-xl font-semibold">plastic bottles collected</span>
                    </p>
                @else
                    <p class="font-semibold text-[#003755]">The plastic bottle counter starts on {{ $campaign->starts_at->format('d-m-Y') }}.</p>
                @endif

                @if ($isOwner)
                    <div class="mt-5 border-t border-[#477b91]/30 pt-4 text-sm text-[#003755]">
                        <p class="font-semibold text-[#477b91]">Only visible to you</p>

                        <p class="mt-1">
                            € {{ number_format((float) $campaign->raised_amount, 2, ',', '.') }} raised
                            · Goal: € {{ number_format((float) $campaign->goal_amount, 2, ',', '.') }}
                        </p>
                    </div>
                @endif
            </section>
        @endif

        <section class="about-layout">
            <div class="about-text">
                <h2 class="section-title">About the action</h2>

                @if ($campaign->description)
                    <p class="description">{{ $campaign->description }}</p>
                @else
                    <p class="description">No description available for this action.</p>
                @endif
            </div>

            <div class="media-container">
                @if ($displayVersion && $displayVersion->media->isNotEmpty())
                    @foreach ($displayVersion->media as $media)
                        <div class="mb-3 overflow-hidden rounded-lg">
                            @if ($media->isImage())
                                <img src="{{ $media->url }}" alt="Image by {{ $campaign->title }}" class="media-image">
                            @else
                                <video controls preload="metadata" class="media-video bg-black">
                                    <source src="{{ $media->url }}" type="{{ $media->mime_type }}">Your browser cannot play this video.
                                </video>
                            @endif
                        </div>
                    @endforeach
                @else
                    <div class="flex min-h-64 items-center justify-center rounded-lg bg-white/70 p-6 text-sm text-[#477b91]">No images or videos available.</div>
                @endif
            </div>
        </section>

        <hr class="section-divider">

        <section class="practical-layout">
            <div class="practical-map">
                <img src="{{ asset('storage/Images/swim-card.png') }}" alt="" class="map-image">
            </div>

            <div class="practical-info">
                <div class="mb-4 flex flex-wrap items-center gap-3">
                    <h2 class="practical-title !mb-0">Practical information</h2>

                    @if ($campaign->allows_donations)
                        <span class="rounded bg-[#FCDA64] px-3 py-1 text-sm font-semibold text-[#003755]">Donations accepted</span>
                    @endif

                    @if ($campaign->allows_participation)
                        <span class="rounded bg-[#65D1FF] px-3 py-1 text-sm font-semibold text-[#003755]">Physical participation</span>
                    @endif
                </div>

                <ul class="practical-list">
                    <li>Participation: Free</li>

                    @if ($campaign->allows_participation)
                        <li>Physical participation: Available</li>

                        @if ($campaign->location)
                            <li>Location: {{ $campaign->location }}</li>
                        @endif

                        @if ($campaign->start_time)
                            <li>Time: {{ $campaign->start_time }}</li>
                        @endif
                    @endif

                    <li>Donations: {{ $campaign->allows_donations ? 'Accepted' : 'Not accepted' }}</li>
                    <li>{{ $campaign->hasStarted() ? 'Started on' : 'Starts on' }}: {{ $campaign->starts_at?->format('d-m-Y') ?? '-' }}</li>
                    <li>Started by: {{ $campaign->user?->name ?: 'User' }}</li>
                    <li>Date created: {{ $campaign->created_at?->format('d-m-Y') }}</li>
                </ul>

                @if ($campaign->current_version_id !== null)
                    <button type="button" id="share-campaign-button" data-share-text="{{ $shareText }}" data-share-url="{{ $shareUrl }}" class="share-button">Share action →</button>
                    <p id="share-status" class="share-status" role="status" aria-live="polite"></p>
                @endif

                @if ($isOwner)
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('campaigns.edit', $campaign) }}" class="rounded-md bg-[#003755] px-5 py-3 text-sm font-bold text-[#FCDA64] hover:bg-[#004b70]">Edit action</a>

                        <form method="POST" action="{{ route('campaigns.destroy', $campaign) }}" onsubmit="return confirm('Are you sure you want to remove this action? Its history will be retained.');">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="rounded-md bg-red-100 px-5 py-3 text-sm font-bold text-red-800 hover:bg-red-200">Remove action</button>
                        </form>
                    </div>
                @endif
            </div>
        </section>

        @if ($campaign->allows_participation && $campaign->current_version_id !== null)
            <section class="rounded-md border border-[#65D1FF]/60 bg-white/70 p-5">
                <h3 class="text-lg font-bold text-[#003755]">Participants ({{ $campaign->participants->count() }})</h3>

                @if ($campaign->participants->isNotEmpty())
                    <ul class="mt-3 space-y-2">
                        @foreach ($campaign->participants as $participant)
                            <li class="flex items-center gap-3 text-sm text-[#003755]">
                                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#65D1FF] font-bold text-[#003755]">
                                    {{ strtoupper(substr($participant->name ?: 'U', 0, 1)) }}
                                </span>

                                <div>
                                    <span>{{ $participant->name ?: 'Community member' }}</span>

                                    @if ($reason = JoinReason::tryFrom((string) $participant->pivot->join_reason))
                                        <span class="block text-xs text-[#477b91]">{{ $reason->label() }}</span>
                                    @endif
                                </div>

                                @if ($isOwner)
                                    <form method="POST" action="{{ route('campaigns.participants.destroy', ['campaign' => $campaign, 'participant' => $participant]) }}" onsubmit="return confirm('Are you sure you want to remove {{ e($participant->name ?: 'this participant') }} from this action?');" class="ml-auto">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="rounded-md bg-red-100 px-3 py-1 text-xs font-semibold text-red-800 hover:bg-red-200">Remove</button>
                                    </form>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="mt-3 text-sm text-[#477b91]">Nobody has joined this action yet. Be the first to participate!</p>
                @endif
            </section>
        @endif

        @if ($campaign->current_version_id !== null)
            <hr class="section-divider">

            <section class="action-cards" id="join-action">
                <div class="action-card">
                    <h3>Join the action</h3>
                    <h2>Make a splash and protect our oceans.</h2>
                    <p>Join our swimming challenge and turn every meter into a step towards healthier oceans.</p>

                    @if (! $campaign->allows_participation || auth()->guest())
                        <a href="{{ route('campaigns.join', $campaign) }}">Join the action →</a>
                    @else
                        @if ($isOwner)
                            <p class="card-content font-semibold">You created this action.</p>
                        @elseif ($currentParticipant)
                            <div class="card-content flex flex-wrap items-center gap-3">
                                <span class="rounded-md bg-green-100 px-4 py-3 text-sm font-semibold text-green-800">You are participating</span>

                                <form method="POST" action="{{ route('campaigns.participants.destroy', ['campaign' => $campaign, 'participant' => $currentParticipant]) }}" onsubmit="return confirm('Are you sure you want to leave this action?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="rounded-md border border-[#003755] bg-white px-5 py-3 text-sm font-bold text-[#003755] transition hover:bg-white/60">Leave action</button>
                                </form>
                            </div>
                        @else
                            <form method="POST" action="{{ route('campaigns.participants.store', $campaign) }}">
                                @csrf

                                <fieldset>
                                    <legend class="text-base font-bold text-[#003755]">Why do you want to join this action?</legend>

                                    <div class="mt-3 space-y-2">
                                        @foreach (JoinReason::cases() as $reason)
                                            <label class="flex cursor-pointer items-center gap-3 text-sm text-[#003755]">
                                                <input type="radio" name="join_reason" value="{{ $reason->value }}" @checked(old('join_reason') === $reason->value) required>
                                                <span>{{ $reason->label() }}</span>
                                            </label>
                                        @endforeach
                                    </div>

                                    @error('join_reason')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </fieldset>

                                <button type="submit" class="card-button">Join the action →</button>
                            </form>
                        @endif
                    @endif
                </div>

                <div class="action-card">
                    <h3>Donate now!</h3>
                    <h2>Every donation makes waves.</h2>
                    <p>Help us protect marine life and restore our oceans. Your contribution supports a cleaner, healthier ocean.</p>

                    <a href="{{ route('donate') }}">Donate now →</a>
                </div>
            </section>
        @endif
    </div>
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

                if (shareStatus) {
                    shareStatus.textContent = 'Link copied!';
                }
            } catch (error) {
                window.prompt('Copy this text to share the action:', shareMessage);
            }
        });
    }
</script>

</body>
</html>
