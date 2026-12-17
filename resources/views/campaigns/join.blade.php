@php
    $image = $campaign->media->firstWhere('media_type', 'image');
    $progress = $details['bottlesCollected'] / $details['bottlesGoal'] * 100;
@endphp

    <!DOCTYPE html>
<html lang="nl">
<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join {{ $campaign->title }} | Healthy Oceans</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans">
<x-header></x-header>
<div class="w-full border-b-4 border-[#003755]"></div>

<main class="w-full bg-white bg-cover bg-center bg-no-repeat pb-16" style="background-image: url('{{ asset('Images/aquagolven.png') }}')">
    <div class="w-full">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-8">
            <h1 class="text-5xl font-bold leading-tight text-[#003755]">
                Join action<br>
                <span class="text-[#70E9FF]">Make a</span> difference.
            </h1>
            <div class="mt-3 h-1 w-4/12 max-w-full rounded-full bg-[#FCDA64]"></div>

            <div class="mt-6 flex flex-wrap justify-between gap-3">
                <a href="{{ route('campaigns.show', $campaign) }}"
                   class="rounded-md bg-[#003755] px-5 py-3 text-sm font-bold text-[#FCDA64] transition hover:bg-[#004b70]">← Back to action</a>
                <a href="{{ route('campaigns.index') }}" class="rounded-md bg-[#003755] px-5 py-3 text-sm font-bold text-[#FCDA64] transition hover:bg-[#004b70]">View all actions →</a>
            </div>
        </div>
    </div>

    <div class="mx-auto mt-2 max-w-7xl px-4 sm:px-8">
        <div class="grid items-start gap-10 lg:grid-cols-2">
            <div>
                <div class="flex flex-wrap items-center gap-3">
                    <h2 class="text-3xl font-bold text-[#003755]">{{ $campaign->title }}</h2>
                    @if ($details['category'])
                        <span class="rounded-full bg-[#dbeff8] px-3 py-1 text-sm font-semibold text-[#003755]">{{ $details['category'] }}</span>
                    @endif
                </div>

                @if ($campaign->description)
                    <p class="mt-3 whitespace-pre-line text-[#003755]">{{ $campaign->description }}</p>
                @endif

                @if ($image)
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($image->file_path) }}" alt="{{ $campaign->title }}" class="mt-6 aspect-[16/9] w-full rounded-lg object-cover shadow">
                @endif

                <div class="mt-4 rounded-lg bg-white p-5 shadow-md">
                    <h3 class="text-2xl font-semibold text-[#65D1FF]">How it works</h3>
                    <ol class="mt-2 list-decimal space-y-1 pl-5 text-[#003755]">
                        <li>Fill in the form.</li>
                        <li>Share your personal page with friends and family.</li>
                        <li>Take part on the day and help the ocean.</li>
                    </ol>
                </div>
            </div>

            <div>
                <div class="rounded-lg bg-[#003755] p-6 text-white shadow-lg">
                    <h2 class="text-3xl font-semibold">Join this action</h2>
                    <p class="mt-1 text-sm">Takes less than a minute.</p>
                    <form onsubmit="return false;" class="mt-5 space-y-5">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="first_name" class="mb-2 block font-semibold">First name</label>
                                <input id="first_name" name="first_name" type="text" placeholder="User" value="{{ auth()->user()?->name }}" class="w-full rounded-md border-0 bg-white px-3 py-2 text-[#003755] placeholder-gray-400">
                            </div>
                            <div>
                                <label for="last_name" class="mb-2 block font-semibold">Last name</label>
                                <input id="last_name" name="last_name" type="text" placeholder="Example" class="w-full rounded-md border-0 bg-white px-3 py-2 text-[#003755] placeholder-gray-400">
                            </div>
                        </div>

                        <div>
                            <label for="email" class="mb-2 block font-semibold">Email</label>
                            <input id="email" name="email" type="email" placeholder="user@example.com" value="{{ auth()->user()?->email }}" class="w-full rounded-md border-0 bg-white px-3 py-2 text-[#003755] placeholder-gray-400">
                        </div>

                        <div>
                            <label for="phone" class="mb-2 block font-semibold">Phone number (optional)</label>
                            <input id="phone" name="phone" type="tel" inputmode="numeric" pattern="\+?[0-9]{10,15}" class="w-full rounded-md border-0 bg-white px-3 py-2 text-[#003755]">
                        </div>

                        <label class="flex items-center gap-2 text-xs">
                            <input type="checkbox" name="terms" class="rounded">
                            <span>I agree to the <a href="#" class="text-[#FCDA64] underline">terms</a> and the <a href="#" class="underline text-[#FCDA64]">privacy policy</a>.</span>
                        </label>
                        <button type="submit" class="w-full rounded-md bg-[#FCDA64] py-3 text-sm font-semibold text-[#003755] transition hover:bg-[#f5cd3f]">Join this action →</button>
                        <p class="text-center text-sm text-white/70">You get a confirmation by email.</p>
                    </form>

                    @guest
                        <div class="mt-6 border-t border-white/20 pt-4 text-center text-sm font-semibold">
                            Already have an account?
                            <a href="{{ route('login') }}" class="text-[#FCDA64] underline">Log in</a><br>No account yet? <a href="{{ route('register') }}" class="text-[#FCDA64] underline">Sign up</a>
                        </div>
                    @endguest
                </div>

                <div class="mt-6 grid grid-cols-3 gap-4">
                    <div class="rounded-md bg-[#dbeff8] p-4 shadow-sm">
                        <p class="text-sm text-[#003755]">Date</p>
                        <p class="mt-1 text-lg font-semibold leading-snug text-[#003755]">{{ $details['date'] }}</p>
                    </div>
                    <div class="rounded-md bg-[#dbeff8] p-4 shadow-sm">
                        <p class="text-sm text-[#003755]">Location</p>
                        <p class="mt-1 text-lg font-semibold leading-snug text-[#003755]">{{ $details['location'] }}</p>
                    </div>
                    <div class="rounded-md bg-[#dbeff8] p-4 shadow-sm">
                        <p class="text-sm text-[#003755]">Distance</p>
                        <p class="mt-1 text-lg font-semibold leading-snug text-[#003755]">{{ $details['distance'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-10 rounded-lg bg-white p-5 shadow-md">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <p class="text-2xl font-semibold text-[#003755]">{{ $details['bottlesCollected'] }} bottles collected</p>
                <p class="text-[#003755]">Goal: {{ $details['bottlesGoal'] }} bottles</p>
            </div>
            <div class="mt-3 h-2 w-full rounded-full bg-[#dbeff8]">
                <div class="h-2 rounded-full bg-[#003755]" style="width: {{ $progress }}%"></div>
            </div>
            <p class="mt-2 text-sm text-[#003755]"><span class="font-bold text-[#f26b1d]">{{ $details['signedUp'] }}</span> people signed up</p>
        </div>

    </div>
</main>

<x-footer></x-footer>
</body>
</html>
