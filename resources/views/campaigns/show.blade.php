
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $campaign->title }}</title>
    <meta name="description" content="{{ $shareDescription }}">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="nl_NL">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta property="og:title" content="{{ $campaign->title }}">
    <meta property="og:description" content="{{ $shareDescription }}">
    <meta property="og:url" content="{{ $shareUrl }}">

    @if ($shareImageUrl)
        <meta property="og:image" content="{{ $shareImageUrl }}">
        <meta property="og:image:alt" content="Afbeelding bij {{ $campaign->title }}">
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
            /*background-image: url('/images/background-schils.png');*/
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

        .progress-track {
            width: 100%;
            height: 14px;
            background: #dceaf0;
            border-radius: 999px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: #00C7D9;
            border-radius: 999px;
            transition: width 0.5s ease;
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

@php
    $goal = (float) $campaign->goal_amount;
    $raised = (float) ($campaign->raised_amount ?? 0);
    $progress = $goal > 0 ? min(100, ($raised / $goal) * 100) : 0;
@endphp

<main class="hero-image">
    <div class="mb-6 flex justify-between">
        <a href="{{ route('home') }}" class="text-sm font-semibold text-[#003755] hover:underline">← Back to Home</a>
        <a href="{{ route('campaigns.index') }}" class="text-sm font-semibold text-[#003755] hover:underline">View all actions →</a>
    </div>

    <div class="mb-7">
        <h1 class="text-4xl font-bold text-[#003755] sm:text-5xl">{{ $campaign->title }}</h1>

        <p class="mt-4 font-semibold text-[#003755]">Together, we can protect our oceans and preserve marine life.</p>
        <p class="mt-1 font-semibold text-[#003755]">Take action today and help create a cleaner, healthier future.</p>

        @if ($campaign->status !== 'approved')
            <span class="mt-4 inline-block rounded bg-[#FCDA64] px-3 py-1 text-sm font-semibold text-[#003755]">{{ $campaign->status === 'pending_review' ? 'Under review' : ucfirst(str_replace('_', ' ', $campaign->status)) }}</span>
        @endif
    </div>

    <div class="progress-card mb-12">

        <div class="mb-5 flex flex-wrap items-center justify-between gap-3 text-sm sm:text-base">
            <span class="font-bold text-[#003755]">€ {{ number_format($raised, 2, ',', '.') }} collected</span>
            <span class="font-bold text-[#003755]">Goal: € {{ number_format($goal, 2, ',', '.') }}</span>
        </div>

        <div class="progress-track">
            <div
                class="progress-fill"
                style="width: {{ $progress }}%">
            </div>
        </div>
        <p class="mt-3 text-right text-sm text-[#003755]">{{ number_format($progress, 1, ',', '.') }}% of the goal reached</p>
    </div>


    <section class="detail-layout">
        <div>
            <h2 class=" text-2xl font-bold text-[#65D1FF]">About the action</h2>
            @if ($campaign->description)
                <p class="mb-8 whitespace-pre-line text-base leading-7 text-[#003755]">
                    {{ $campaign->description }}
                </p>

            @else
                <p class="mb-8 text-base text-[#003755]">No description available for this action.</p>
            @endif

            <h2 class="mb-4 text-xl font-bold text-[#003755]">
                Practical information
            </h2>

            <div class="info-row">
                <span class="font-bold text-[#FCDA64]">●</span>
                <p>Participation</p>
                <p>Free</p>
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

            @if ($campaign->status === 'approved')
                <div class="mt-8">
                    <a href="{{ route('campaigns.join', $campaign) }}" class="mr-3 inline-block rounded-md bg-[#FCDA64] px-5 py-3 text-sm font-bold text-[#003755]">Join this action →</a>
                    <button type="button" id="share-campaign-button" data-share-text="Support this campaign to turn the ocean red" data-share-url="{{ $shareUrl }}" class="rounded-md bg-[#003755] px-5 py-3 text-sm font-bold text-[#FCDA64] transition hover:bg-[#004b70]">Share action →</button>
                    <p id="share-status" class="mt-2 text-sm text-green-700" role="status" aria-live="polite"></p>
                </div>
            @endif

        </div>

        <div class="space-y-4">

            @if ($campaign->media->isNotEmpty())

                @foreach ($campaign->media as $media)
                    <div class="overflow-hidden rounded-md">
                        @if ($media->media_type === 'image')
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($media->file_path) }}" alt="Image by {{ $campaign->title }}" class="media-image">
                        @else
                            <video controls preload="metadata" class="media-video bg-black">
                                <source src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($media->file_path) }}" type="{{ $media->mime_type }}">Your browser cannot play this video.
                            </video>
                        @endif
                    </div>
                @endforeach

            @else
                <div class="flex min-h-64 items-center justify-center rounded-md bg-white/70 p-6 text-sm text-[#477b91]">No images or videos available.</div>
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
                window.prompt(
                    'Copy this text to share the action:',
                    shareMessage
                );
            }
        });
    }
</script>

</body>
</html>
