
<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700&display=swap" rel="stylesheet">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Take Action Together</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<style>
    * {
        font-family: 'Figtree', sans-serif;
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

<x-app-layout>
    <x-header></x-header>
    <div class="w-full border-b-4 border-[#003755]"></div>

    <div class="hero-image">

        <div class="flex flex-col mb-4">
            <h1 class="text-5xl text-[#003755]">
                <strong>Take Action</strong>
            </h1>

            <h1 class="text-5xl text-[#65D1FF]">
                <strong>Together.</strong>
            </h1>
        </div>

        <div class="mb-8 font-semibold">
            <p>Together, we can protect our oceans and preserve marine life.</p>
            <p>Take action today and help create a cleaner, healthier future.</p>
        </div>

        <div class="mb-8 flex flex-wrap items-center gap-4 ">

            @auth
                <a href="{{ route('campaigns.create') }}" class="rounded-md bg-[#003755] px-4 py-3 text-sm font-semibold text-[#FCDA64] hover:bg-[#004b70]">Create action</a>
            @else
                <a href="{{ route('login') }}" class="rounded-md bg-[#003755] px-4 py-3 text-sm font-semibold text-[#FCDA64] hover:bg-[#004b70]">Log in to start an action</a>
            @endauth
                <a href="" class=" text-sm px-4 py-3 rounded-md bg-[#FCDA64] text-[#003755] font-bold">View community posts</a>
        </div>

        @if (session('status'))
            <div class="mb-5 rounded-md bg-green-50 p-3 text-sm text-green-800" role="status">{{ session('status') }}</div>
        @endif

        @if ($campaigns->isEmpty())
            <p class="rounded-md border border-gray-200 bg-white/90 p-6 text-sm">There are currently no promotions available.</p>
        @else

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 mt-16">

                @foreach ($campaigns as $campaign)

                    @php
                        $media = $campaign->media->first();
                        $goal = (float) $campaign->goal_amount;
                        $raised = (float) ($campaign->raised_amount ?? 0);
                        $progress = $goal > 0 ? min(100, ($raised / $goal) * 100) : 0;
                    @endphp

                    <article class="overflow-hidden rounded-md bg-[#003755] pb-5">

                        @if ($media)

                            <div class="h-52">
                                @if ($media->media_type === 'image')
                                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($media->file_path) }}" alt="Image by {{ $campaign->title }}" class="h-full w-full object-cover">
                                @else
                                    <video muted playsinline preload="metadata" class="h-full w-full bg-black object-contain">
                                        <source src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($media->file_path) }}" type="{{ $media->mime_type }}">Your browser cannot play this video.
                                    </video>
                                @endif
                            </div>

                        @else
                            <div class="flex h-48 items-center justify-center bg-gray-100 text-sm text-gray-500">No image available</div>
                        @endif

                        <div class="p-4">

                            <div class="flex items-start justify-between gap-2">
                                <h2 class="text-lg font-bold text-[#FCDA64]">
                                    <a href="{{ route('campaigns.show', $campaign) }}" class="text-white text-2xl">{{ $campaign->title }}</a>
                                </h2>

                                @if ($campaign->status !== 'approved')
                                    <span class="shrink-0 rounded bg-[#FCDA64] px-2 py-1 text-xs font-medium text-[#003755]">
                                        {{ $campaign->status === 'pending_review' ? 'Under review' : ucfirst(str_replace('_', ' ', $campaign->status)) }}
                                    </span>
                                @endif

                            </div>

                            @if ($campaign->description)
                                <p class="mt-2 text-sm leading-6 text-white">{{ \Illuminate\Support\Str::limit($campaign->description, 150) }}</p>
                            @else
                                <p class="mt-2 text-sm text-gray-300">No description available for this action.</p>
                            @endif

                            <div class="mt-4">

                                <div class="flex flex-wrap justify-between gap-2 text-sm">

                                    <span class="font-semibold text-[#FCDA64]">
                                         {{ number_format($raised, 2, ',', '.') }}% collected
                                    </span>

{{--                                    <span class="text-white">--}}
{{--                                        Doel: {{ number_format($goal, 2) }}%--}}
{{--                                    </span>--}}

                                </div>

                                <div class="mt-2 h-2 overflow-hidden rounded-full bg-white/30">

                                    <div
                                        class="h-full rounded-full bg-[#00C7D9]"
                                        style="width: {{ $progress }}%">
                                    </div>

                                </div>

                            </div>

                            <p class="mt-3 text-xs text-gray-300">
                                Started by {{ $campaign->user?->name ?: 'user' }}
                                · {{ $campaign->created_at?->format('d-m-Y') }}
                            </p>

                            <div class="flex justify-end">
                                <a href="{{ route('campaigns.show', $campaign) }}"
                                   class="w-12 h-12 rounded-full bg-[#00C7D9] flex items-center justify-center hover:bg-[#65D1FF]">
                                    <span class="text-white text-4xl font-light leading-none">›</span>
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
    <x-footer></x-footer>

</x-app-layout>
