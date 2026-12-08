<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Take Action Together</title>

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
        }

        .hero-image {
            width: 100%;
            min-height: 780px;
            box-sizing: border-box;
            background-image: url('/images/koraalzee.png');
            background-size: cover;
            background-position: center 15%;
            background-repeat: no-repeat;
            padding: 55px 4.5%;
        }
    </style>
</head>

<body class="text-[#003755]">

<x-header></x-header>

<div class="w-full border-b-4 border-[#003755]"></div>

<main class="hero-image">

    <div class="mb-4 flex flex-col">
        <h1 class="text-5xl text-[#003755]"><strong>Take Action</strong></h1>
        <h1 class="text-5xl text-[#65D1FF]"><strong>Together.</strong></h1>
    </div>

    <div class="mb-8 font-semibold">
        <p>Together, we can protect our oceans and preserve marine life.</p>
        <p>Take action today and help create a cleaner, healthier future.</p>
    </div>

    <div class="mb-8 flex flex-wrap items-center gap-4">
        @auth
            <a href="{{ route('campaigns.create') }}"
               class="rounded-md bg-[#003755] px-4 py-3 text-sm font-semibold text-[#FCDA64] hover:bg-[#004b70]">
                Create action
            </a>
        @else
            <a href="{{ route('login') }}"
               class="rounded-md bg-[#003755] px-4 py-3 text-sm font-semibold text-[#FCDA64] hover:bg-[#004b70]">
                Log in to start an action
            </a>
        @endauth

        <a href="#campaigns"
           class="rounded-md bg-[#FCDA64] px-4 py-3 text-sm font-bold text-[#003755]">
            View community actions
        </a>
    </div>

    @if (session('status'))
        <div class="mb-5 rounded-md bg-green-50 p-3 text-sm text-green-800" role="status">
            {{ session('status') }}
        </div>
    @endif

    <div id="campaigns">
        @if ($campaigns->isEmpty())
            <p class="rounded-md border border-gray-200 bg-white/90 p-6 text-sm">
                There are currently no actions available.
            </p>
        @else
            <div class="mt-16 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">

                @foreach ($campaigns as $campaign)
                    @php
                        // Show the published version to everyone.
                        // For a new campaign awaiting its first approval, show its draft to its owner.
                        $displayVersion = $campaign->currentVersion ?? $campaign->latestVersion;
                        $media = $displayVersion?->media->first();

                        $goal = (float) ($campaign->goal_amount ?? 0);
                        $raised = (float) ($campaign->raised_amount ?? 0);
                        $progress = 0;

                        if ($campaign->allows_donations && $goal > 0) {
                            $progress = min(100, ($raised / $goal) * 100);
                        }

                        $isOwner = auth()->check()
                            && (int) $campaign->user_id === (int) auth()->id();
                    @endphp

                    <article class="overflow-hidden rounded-md bg-[#003755] pb-5">

                        <!-- Campaign media -->
                        @if ($media)
                            <div class="h-52">
                                @if ($media->media_type === 'image')
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($media->file_path) }}"
                                        alt="Image by {{ $campaign->title }}"
                                        class="h-full w-full object-cover"
                                    >
                                @else
                                    <video muted playsinline preload="metadata" class="h-full w-full bg-black object-contain">
                                        <source
                                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($media->file_path) }}"
                                            type="{{ $media->mime_type }}"
                                        >
                                        Your browser cannot play this video.
                                    </video>
                                @endif
                            </div>
                        @else
                            <div class="flex h-48 items-center justify-center bg-gray-100 text-sm text-gray-500">
                                No image available
                            </div>
                        @endif

                        <div class="p-4">

                            <!-- Campaign title and review status -->
                            <div class="flex items-start justify-between gap-2">
                                <h2 class="text-2xl font-bold text-white">
                                    <a href="{{ route('campaigns.show', $campaign) }}">
                                        {{ $campaign->title }}
                                    </a>
                                </h2>

                                @if ($isOwner && $campaign->pendingVersion)
                                    <span class="shrink-0 rounded bg-[#FCDA64] px-2 py-1 text-xs font-medium text-[#003755]">
                                        Changes under review
                                    </span>
                                @elseif ($campaign->status !== 'approved')
                                    <span class="shrink-0 rounded bg-[#FCDA64] px-2 py-1 text-xs font-medium text-[#003755]">
                                        {{ $campaign->status === 'pending_review' ? 'Under review' : ucfirst(str_replace('_', ' ', $campaign->status)) }}
                                    </span>
                                @endif
                            </div>

                            <!-- Available support options -->
                            <div class="mt-3 flex flex-wrap gap-2">
                                @if ($campaign->allows_donations)
                                    <span class="rounded bg-[#FCDA64] px-3 py-1 text-xs font-semibold text-[#003755]">
                                        Donations accepted
                                    </span>
                                @endif

                                @if ($campaign->allows_participation)
                                    <span class="rounded bg-[#65D1FF] px-3 py-1 text-xs font-semibold text-[#003755]">
                                        Physical participation
                                    </span>
                                @endif
                            </div>

                            <!-- Short description -->
                            @if ($campaign->description)
                                <p class="mt-3 text-sm leading-6 text-white">
                                    {{ \Illuminate\Support\Str::limit($campaign->description, 150) }}
                                </p>
                            @else
                                <p class="mt-3 text-sm text-gray-300">
                                    No description available for this action.
                                </p>
                            @endif

                            <!-- Donation progress -->
                            @if ($campaign->allows_donations)
                                <div class="mt-4">
                                    <div class="flex flex-wrap justify-between gap-2 text-sm">
                                        <span class="font-semibold text-[#FCDA64]">
                                            € {{ number_format($raised, 2, ',', '.') }} collected
                                        </span>

                                        <span class="text-white">
                                            Goal: € {{ number_format($goal, 2, ',', '.') }}
                                        </span>
                                    </div>

                                    <div class="mt-2 h-2 overflow-hidden rounded-full bg-white/30">
                                        <div
                                            class="h-full rounded-full bg-[#00C7D9]"
                                            style="width: {{ $progress }}%"
                                        ></div>
                                    </div>
                                </div>
                            @else
                                <p class="mt-4 text-sm text-white">
                                    This action focuses on physical participation.
                                </p>
                            @endif

                            <p class="mt-3 text-xs text-gray-300">
                                Started by {{ $campaign->user?->name ?: 'User' }}
                                · {{ $campaign->created_at?->format('d-m-Y') }}
                            </p>

                            <!-- Owner controls -->
                            @if ($isOwner)
                                <div class="mt-4 flex flex-wrap items-center gap-3">
                                    <a
                                        href="{{ route('campaigns.edit', $campaign) }}"
                                        class="rounded bg-white px-3 py-2 text-xs font-semibold text-[#003755] hover:bg-gray-100"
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
                                            class="rounded bg-red-100 px-3 py-2 text-xs font-semibold text-red-800 hover:bg-red-200"
                                        >
                                            Remove action
                                        </button>
                                    </form>
                                </div>
                            @endif

                            <div class="mt-3 flex justify-end">
                                <a
                                    href="{{ route('campaigns.show', $campaign) }}"
                                    aria-label="View {{ $campaign->title }}"
                                    class="flex h-12 w-12 items-center justify-center rounded-full bg-[#00C7D9] hover:bg-[#65D1FF]"
                                >
                                    <span class="text-4xl font-light leading-none text-white">›</span>
                                </a>
                            </div>

                        </div>
                    </article>
                @endforeach

            </div>

            <div class="mt-6">
                {{ $campaigns->links() }}
            </div>
        @endif
    </div>

</main>

<x-footer></x-footer>

</body>
</html>
