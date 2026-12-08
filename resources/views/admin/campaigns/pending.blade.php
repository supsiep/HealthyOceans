<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campaigns awaiting review</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100 p-6 text-[#003755]">

<main class="mx-auto max-w-5xl">

    <div class="mb-6">
        <h1 class="text-3xl font-bold">Campaign versions awaiting review</h1>
        <p class="mt-2 text-sm text-gray-600">
            Approving a version makes it the public version. The previous version remains in the database as history.
        </p>
    </div>

    @if (session('status'))
        <div class="mb-5 rounded-md bg-green-50 p-4 text-sm text-green-800" role="status">
            {{ session('status') }}
        </div>
    @endif

    @if ($versions->isEmpty())
        <div class="rounded-lg bg-white p-6 shadow-sm">
            There are no campaign versions waiting for review.
        </div>
    @else
        <div class="space-y-5">
            @foreach ($versions as $version)
                <article class="rounded-lg bg-white p-6 shadow-sm">

                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-gray-500">
                                Campaign #{{ $version->campaign_id }} · Version {{ $version->version_number }}
                            </p>

                            <h2 class="mt-1 text-xl font-bold">
                                {{ $version->title }}
                            </h2>

                            <p class="mt-1 text-sm text-gray-600">
                                Created by {{ $version->campaign->user?->name ?? 'Unknown user' }}
                                · Submitted {{ $version->created_at?->format('d-m-Y H:i') }}
                            </p>
                        </div>

                        <span class="rounded bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-800">
                            Pending review
                        </span>
                    </div>

                    @if ($version->campaign->currentVersion)
                        <div class="mt-5 rounded-md border border-gray-200 bg-gray-50 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Currently published version {{ $version->campaign->currentVersion->version_number }}
                            </p>
                            <p class="mt-1 font-semibold">
                                {{ $version->campaign->currentVersion->title }}
                            </p>
                            <p class="mt-2 whitespace-pre-line text-sm leading-6 text-gray-600">
                                {{ $version->campaign->currentVersion->description ?: 'No description.' }}
                            </p>
                        </div>
                    @else
                        <p class="mt-4 text-sm text-gray-600">
                            This is the first version of this campaign. It has not been published before.
                        </p>
                    @endif

                    @if ($version->description)
                        <div class="mt-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Submitted version {{ $version->version_number }}
                            </p>
                            <p class="mt-2 whitespace-pre-line text-sm leading-6">
                                {{ $version->description }}
                            </p>
                        </div>
                    @endif

                    <div class="mt-4 flex flex-wrap gap-2 text-xs">
                        @if ($version->allows_donations)
                            <span class="rounded bg-yellow-100 px-3 py-2 font-semibold">Donations accepted</span>
                        @endif

                        @if ($version->allows_participation)
                            <span class="rounded bg-sky-100 px-3 py-2 font-semibold">Physical participation</span>
                        @endif

                        @if ($version->allows_donations)
                            <span class="rounded bg-gray-100 px-3 py-2 font-semibold">
                                Goal: € {{ number_format((float) $version->goal_amount, 2, ',', '.') }}
                            </span>
                        @endif
                    </div>

                    @if ($version->media->isNotEmpty())
                        <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3">
                            @foreach ($version->media as $media)
                                @if ($media->media_type === 'image')
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($media->file_path) }}"
                                        alt="Campaign media"
                                        class="h-36 w-full rounded object-cover"
                                    >
                                @else
                                    <video controls preload="metadata" class="h-36 w-full rounded bg-black object-contain">
                                        <source
                                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($media->file_path) }}"
                                            type="{{ $media->mime_type }}"
                                        >
                                    </video>
                                @endif
                            @endforeach
                        </div>
                    @endif

                    <div class="mt-6 flex flex-wrap gap-3">
                        <form
                            method="POST"
                            action="{{ route('admin.campaign-versions.approve', $version) }}"
                            onsubmit="return confirm('Approve and publish version {{ $version->version_number }}?');"
                        >
                            @csrf
                            <button
                                type="submit"
                                class="rounded-md bg-green-700 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800"
                            >
                                Approve version
                            </button>
                        </form>

                        <form
                            method="POST"
                            action="{{ route('admin.campaign-versions.reject', $version) }}"
                            onsubmit="return confirm('Reject this campaign version?');"
                        >
                            @csrf
                            <button
                                type="submit"
                                class="rounded-md bg-red-100 px-4 py-2 text-sm font-semibold text-red-800 hover:bg-red-200"
                            >
                                Reject version
                            </button>
                        </form>
                    </div>

                </article>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $versions->links() }}
        </div>
    @endif

</main>

</body>
</html>
