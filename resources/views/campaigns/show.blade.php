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
            background-image: url('/images/Header-detail.png');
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

        .join-button {
            display: inline-block;
            margin-top: 8px;
            padding: 10px 17px;
            background: #FCDA64;
            color: #003755;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: background .2s ease;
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

        .progress-labels {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 12px;
            color: #111;
            font-size: 14px;
            font-weight: 700;
        }

        .progress-track {
            width: 100%;
            height: 12px;
            overflow: hidden;
            border-radius: 50px;
            background: #d9d9d9;
        }

        .progress-fill {
            height: 100%;
            background: #003755;
            border-radius: 50px;
            transition: width .5s ease;
        }

        .progress-description {
            margin: 8px 0 0;
            color: #111;
            font-size: 13px;
            text-align: right;
        }

        .about-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 45px;
            align-items: start;
            margin: 0 0 40px;
        }

        .about-text {
            margin-top: 0;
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
            background-image: url('/images/card-background.png');
            background-position: center bottom;
            background-repeat: no-repeat;
            background-size: auto 100%;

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

        .action-card a {
            display: inline-block;
            position: relative;
            z-index: 1;
            margin-top: 15px;
            padding: 12px 20px;
            background: #FCDA64;
            color: #003755;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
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
    </style>
</head>

<body>

<x-header></x-header>

<div class="w-full border-b-4 border-[#003755]"></div>

@php
    $goal = (float) $campaign->goal_amount;
    $raised = (float) ($campaign->raised_amount ?? 0);
    $progress = $goal > 0 ? min(100, ($raised / $goal) * 100) : 0;
@endphp

<main class="page-background">


    <div class="page-content">
        <section class="hero">
            <h1>
                {{ $campaign->title }}
                <span>Healthy Oceans</span>
            </h1>

            <p>Challenge yourself, get active and make a real difference for our oceans.</p>

            <div class="hero-buttons">
                <a href="#join-action" class="join-button">Join action →</a>
                <a href="{{ route('campaigns.index') }}" class="back-community-button">← Back to community</a>
            </div>
<main class="hero-image">
    <div class="mb-6 flex justify-between">
        <a href="{{ route('home') }}" class="text-sm font-semibold text-[#003755] hover:underline">← Back to Home</a>
        <a href="{{ route('campaigns.index') }}" class="text-sm font-semibold text-[#003755] hover:underline">View all actions →</a>
    </div>

            @if ($campaign->status !== 'approved')
                <div class="mt-3">
            <span class="inline-block rounded bg-[#FCDA64] px-3 py-1 text-sm font-semibold">
                {{ $campaign->status === 'pending_review' ? 'Under review' : ucfirst(str_replace('_', ' ', $campaign->status)) }}
            </span>
                </div>
            @endif
        </section>

        <section class="progress-card">

            <div class="progress-labels"><span>25KG of plastic removed</span><span>Goal 100%</span></div>
            <div class="progress-track">
                <div class="progress-fill" style="width: {{ $progress }}%"></div>
            </div>

            <p class="progress-description">{{ number_format($progress, 0) }}% of the goal reached</p>
        </section>

        <section class="about-layout">
            <div class="about-text">
                <h2 class="section-title">About the action</h2>

                @if ($campaign->description)
                    <p class="description">{{ $campaign->description }}</p>
                @else
                    <p class="description">No description available for this action.</p>
                @endif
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

            <div class="media-container">

                @if ($campaign->media->isNotEmpty())

                    @foreach ($campaign->media as $media)

                        <div class="mb-3 overflow-hidden rounded-lg">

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
                    <div class="flex min-h-64 items-center justify-center rounded-lg bg-white/70 p-6 text-sm text-[#477b91]">No images or videos available.</div>
                @endif
            </div>
        </section>

        <hr class="section-divider">

        <section class="practical-layout">
            <div class="practical-map">
                <img src="{{ asset('storage/Images/swim-card.png') }}" class="map-image"></div>

            <div class="practical-info">

                <h2 class="practical-title">Practical information</h2>

                <ul class="practical-list">
                    <li>Participation: Free</li>
                    <li>Started by: {{ $campaign->user?->name ?: 'User' }}</li>
                    <li>Date created: {{ $campaign->created_at?->format('d-m-Y') }}</li>
                </ul>

                @if ($campaign->status === 'approved')
                    <button type="button" id="share-campaign-button" data-share-text="Support this campaign and help protect our oceans!" data-share-url="{{ $shareUrl }}" class="share-button">Share action →</button>
                    <p id="share-status" class="share-status" role="status" aria-live="polite"></p>
                @endif
            </div>
        </section>

        <hr class="section-divider">

        <section class="action-cards" id="join-action">
            <div class="action-card">

                <h3>Join the action</h3>
                <h2>Make a splash and protect our oceans.</h2>
                <p>Join our swimming challenge and turn every meter into a step towards healthier oceans.</p>

                <a href="#join-action">Join the action →</a>

            </div>

            <div class="action-card">

                <h3>Donate now!</h3>
                <h2>Every donation makes waves.</h2>
                <p>Help us protect marine life and restore our oceans. Your contribution supports a cleaner, healthier ocean.</p>

                <a href="{{ route('campaigns.index') }}">Donate now →</a>

            </div>
        </section>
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
