<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Acties</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
<main class="mx-auto max-w-5xl px-4 py-8 sm:px-6">
    <div class="mb-6 flex items-center justify-between gap-4">
        <h1 class="text-2xl font-bold">Acties</h1>

        @auth
            <a href="{{ route('campaigns.create') }}"
               class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                Actie aanmaken
            </a>
        @else
            <a href="{{ route('login') }}"
               class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100">
                Inloggen om een actie te starten
            </a>
        @endauth
    </div>

    @if (session('status'))
        <div class="mb-5 rounded-md bg-green-50 p-3 text-sm text-green-800" role="status">
            {{ session('status') }}
        </div>
    @endif

    @if ($campaigns->isEmpty())
        <p class="rounded-md border border-gray-200 bg-white p-6 text-sm text-gray-600">
            Er zijn op dit moment geen acties beschikbaar.
        </p>
    @else
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($campaigns as $campaign)
                @php
                    $media = $campaign->media->first();
                    $goal = (float) $campaign->goal_amount;
                    $raised = (float) ($campaign->raised_amount ?? 0);
                    $progress = $goal > 0 ? min(100, ($raised / $goal) * 100) : 0;
                @endphp

                <article class="overflow-hidden rounded-lg border border-gray-200 bg-white">
                    @if ($media)
                        <div class="h-48 bg-gray-100">
                            @if ($media->media_type === 'image')
                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($media->file_path) }}"
                                    alt="Afbeelding bij {{ $campaign->title }}"
                                    class="h-full w-full object-cover"
                                >
                            @else
                                <video muted playsinline preload="metadata"
                                       class="h-full w-full bg-black object-contain">
                                    <source
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($media->file_path) }}"
                                        type="{{ $media->mime_type }}"
                                    >
                                    Je browser kan deze video niet afspelen.
                                </video>
                            @endif
                        </div>
                    @else
                        <div class="flex h-48 items-center justify-center bg-gray-100 text-sm text-gray-500">
                            Geen afbeelding beschikbaar
                        </div>
                    @endif

                    <div class="p-5">
                        <div class="flex items-start justify-between gap-2">
                            <h2 class="text-lg font-semibold">
                                <a href="{{ route('campaigns.show', $campaign) }}"
                                   class="hover:text-blue-700">
                                    {{ $campaign->title }}
                                </a>
                            </h2>

                            @if ($campaign->status !== 'approved')
                                <span
                                    class="shrink-0 rounded bg-yellow-100 px-2 py-1 text-xs font-medium text-yellow-800">
                                        {{ $campaign->status === 'pending_review' ? 'In beoordeling' : ucfirst(str_replace('_', ' ', $campaign->status)) }}
                                    </span>
                            @endif
                        </div>

                        @if ($campaign->description)
                            <p class="mt-2 text-sm leading-6 text-gray-600">
                                {{ \Illuminate\Support\Str::limit($campaign->description, 150) }}
                            </p>
                        @else
                            <p class="mt-2 text-sm text-gray-500">Geen beschrijving toegevoegd.</p>
                        @endif

                        <div class="mt-4">
                            <div class="flex flex-wrap justify-between gap-2 text-sm">
                                <span class="font-semibold">€ {{ number_format($raised, 2, ',', '.') }} opgehaald</span>
                                <span class="text-gray-500">Doel: € {{ number_format($goal, 2, ',', '.') }}</span>
                            </div>
                            <div class="mt-2 h-2 overflow-hidden rounded-full bg-gray-200">
                                <div class="h-full rounded-full bg-blue-600" style="width: {{ $progress }}%"></div>
                            </div>
                        </div>

                        <p class="mt-3 text-xs text-gray-500">
                            Gestart door {{ $campaign->user?->name ?: 'Een gebruiker' }}
                            · {{ $campaign->created_at?->format('d-m-Y') }}
                        </p>

                        <a href="{{ route('campaigns.show', $campaign) }}"
                           class="mt-4 inline-block text-sm font-semibold text-blue-700 hover:underline">
                            Bekijk actie
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $campaigns->links() }}
        </div>
    @endif
</main>
</body>
</html>
