<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body>
<x-header></x-header>

<main>
    <section class="profile-action-section">
        <div class="profile-content">
            <h2 class="profile-h2">All your actions</h2>

            <form method="GET" action="{{ route('profile.actions') }}"
                  class="mb-6 flex flex-row flex-wrap items-end gap-3">

                <div class="min-w-[220px] flex-1">
                    <label for="search" class="mb-1 block text-sm font-semibold">Zoek op titel</label>
                    <input
                        id="search"
                        name="search"
                        type="search"
                        value="{{ $search }}"
                        placeholder="Typ een campagnetitel"
                        class="w-full rounded-md border-gray-300"
                    >
                </div>

                <div class="min-w-[180px]">
                    <label for="filter" class="mb-1 block text-sm font-semibold">Toon acties</label>
                    <select id="filter" name="filter" class="w-full rounded-md border-gray-300">
                        <option value="all" @selected($filter === 'all')>Alle acties</option>
                        <option value="owner" @selected($filter === 'owner')>Door mij gemaakt</option>
                        <option value="participant" @selected($filter === 'participant')>Waar ik aan meedoe</option>
                    </select>
                </div>

                <button type="submit"
                        class="rounded-md bg-[#FCDA64] px-4 py-2 font-semibold text-[#003755] transition-colors hover:bg-[#003755] hover:text-white">
                    Zoeken en filteren
                </button>
            </form>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($campaigns as $campaign)
                    @php
                        $version = $campaign->currentVersion ?? $campaign->latestVersion;
                        $media = $version?->media->first();
                        $allowsDonations = $version?->allows_donations ?? $campaign->allows_donations;
                        $goal = (float) ($version?->goal_amount ?? 0);
                        $raised = (float) ($campaign->raised_amount ?? 0);
                        $progress = $allowsDonations && $goal > 0
                            ? min(100, ($raised / $goal) * 100)
                            : 0;
                        $isOwner = (int) $campaign->user_id === (int) auth()->id();
                    @endphp

                    <article class="overflow-hidden rounded-md bg-[#003755] pb-5">
                        @if ($media)
                            <div class="h-52">
                                @if ($media->media_type === 'image')
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($media->file_path) }}"
                                        alt="Image by {{ $version?->title ?? $campaign->title }}"
                                        class="h-full w-full object-cover"
                                    >
                                @else
                                    <video muted playsinline preload="metadata"
                                           class="h-full w-full bg-black object-contain">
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
                            <h3 class="text-2xl font-bold text-white">
                                <a href="{{ route('campaigns.show', $campaign) }}">
                                    {{ $version?->title ?? $campaign->title }}
                                </a>
                            </h3>

                            <div class="mt-3 flex flex-wrap items-center gap-2">
                                @if ($isOwner)
                                    <span class="rounded bg-[#FCDA64] px-3 py-1 text-xs font-semibold text-[#003755]">Door jou gemaakt</span>
                                @else
                                    <span class="rounded bg-[#65D1FF] px-3 py-1 text-xs font-semibold text-[#003755]">Je doet mee</span>
                                @endif

                                @if ($isOwner && $campaign->pendingVersion)
                                    <span class="rounded bg-[#FCDA64] px-2 py-1 text-xs font-medium text-[#003755]">Changes under review</span>
                                @elseif ($campaign->status !== 'approved')
                                    <span class="rounded bg-[#FCDA64] px-2 py-1 text-xs font-medium text-[#003755]">
                                        {{ $campaign->status === 'pending_review' ? 'Under review' : ucfirst(str_replace('_', ' ', $campaign->status)) }}
                                    </span>
                                @endif

                                @if ($version?->allows_donations ?? $campaign->allows_donations)
                                    <span class="rounded bg-[#FCDA64] px-3 py-1 text-xs font-semibold text-[#003755]">Donations accepted</span>
                                @endif

                                @if ($version?->allows_participation ?? $campaign->allows_participation)
                                    <span class="rounded bg-[#65D1FF] px-3 py-1 text-xs font-semibold text-[#003755]">Physical participation</span>
                                @endif
                            </div>

                            @if ($version?->description ?? $campaign->description)
                                <p class="mt-3 text-sm leading-6 text-white">
                                    {{ \Illuminate\Support\Str::limit($version?->description ?? $campaign->description, 150) }}
                                </p>
                            @else
                                <p class="mt-3 text-sm text-gray-300">
                                    No description available for this action.
                                </p>
                            @endif

                            @if ($allowsDonations)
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
                        </div>
                    </article>
                @empty
                    <p>Je hebt nog geen acties aangemaakt of je doet nog niet mee aan acties.</p>
                @endforelse
            </div>
        </div>
    </section>
</main>

<x-footer></x-footer>
</body>
</html>
