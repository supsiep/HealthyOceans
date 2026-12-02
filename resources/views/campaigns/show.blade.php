<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
<main class="mx-auto max-w-4xl px-4 py-8 sm:px-6">
    <a href="{{ route('campaigns.index') }}" class="text-sm text-blue-700 hover:underline">
        &larr; Terug naar alle acties
    </a>

    <article class="mt-5 overflow-hidden rounded-lg border border-gray-200 bg-white">
        <div class="p-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <h1 class="text-2xl font-bold">{{ $campaign->title }}</h1>

                @if ($campaign->status !== 'approved')
                    <span class="rounded bg-yellow-100 px-3 py-1 text-sm font-medium text-yellow-800">
                            {{ $campaign->status === 'pending_review' ? 'In beoordeling' : ucfirst(str_replace('_', ' ', $campaign->status)) }}
                        </span>
                @endif
            </div>

            <p class="mt-2 text-sm text-gray-500">
                Gestart door {{ $campaign->user?->name ?: 'Een gebruiker' }}
                · {{ $campaign->created_at?->format('d-m-Y') }}
            </p>

            <div class="mt-6">
                <div class="flex flex-wrap justify-between gap-2 text-sm">
                    <span class="font-semibold">€ {{ number_format((float) ($campaign->raised_amount ?? 0), 2, ',', '.') }} opgehaald</span>
                    <span
                        class="text-gray-500">Doel: € {{ number_format((float) $campaign->goal_amount, 2, ',', '.') }}</span>
                </div>

                @php
                    $goal = (float) $campaign->goal_amount;
                    $raised = (float) ($campaign->raised_amount ?? 0);
                    $progress = $goal > 0 ? min(100, ($raised / $goal) * 100) : 0;
                @endphp

                <div class="mt-2 h-3 overflow-hidden rounded-full bg-gray-200">
                    <div class="h-full rounded-full bg-blue-600" style="width: {{ $progress }}%"></div>
                </div>
            </div>

            @if ($campaign->status === 'approved')
                <div class="mt-6">
                    <button
                        type="button"
                        id="share-campaign-button"
                        data-share-text="Steun deze actie om de oceaan te redden!"
                        data-share-url="{{ $shareUrl }}"
                        class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700"
                    >
                        Actie delen
                    </button>

                    <p id="share-status" class="mt-2 text-sm text-green-700" role="status" aria-live="polite"></p>
                </div>
            @endif
        </div>
        
        @if ($campaign->media->isNotEmpty())
            <div class="grid gap-3 border-t border-gray-200 bg-gray-50 p-4 sm:grid-cols-2">
                @foreach ($campaign->media as $media)
                    <div class="overflow-hidden rounded-md bg-gray-100">
                        @if ($media->media_type === 'image')
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($media->file_path) }}"
                                alt="Afbeelding bij {{ $campaign->title }}"
                                class="max-h-[500px] w-full object-contain"
                            >
                        @else
                            <video controls preload="metadata" class="max-h-[500px] w-full bg-black">
                                <source
                                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($media->file_path) }}"
                                    type="{{ $media->mime_type }}"
                                >
                                Je browser kan deze video niet afspelen.
                            </video>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <section class="border-t border-gray-200 p-6">
            <h2 class="text-lg font-semibold">Over deze actie</h2>

            @if ($campaign->description)
                <p class="mt-3 whitespace-pre-line text-sm leading-7 text-gray-700">{{ $campaign->description }}</p>
            @else
                <p class="mt-3 text-sm text-gray-500">Voor deze actie is geen beschrijving toegevoegd.</p>
            @endif
        </section>
    </article>
</main>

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
                shareStatus.textContent = 'Link gekopieerd!';
            } catch (error) {
                window.prompt('Kopieer deze tekst om de actie te delen:', shareMessage);
            }
        });
    }
</script>
</body>
</html>
