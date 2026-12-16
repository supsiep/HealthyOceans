<!DOCTYPE html>
<html lang="nl">
<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Healthy Oceans</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans">
<x-header></x-header>

<div class="w-full border-b-4 border-[#003755]"></div>

<div class="w-full bg-cover bg-[#EDFAFD] bg-[center_35%] py-16 border-b-2 border-blue-300">
<div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-10 items-center">
    <div>
        <h1 class="text-5xl font-bold text-[#65D1FF]">Thank you!</h1>
        <h1 class="text-5xl font-bold text-[#003755]">{{ $user['name'] }}</h1>
        <p class="max-w-xl font-semibold text-[#003755] py-3">
            @if ($donation['was_saved'])
                Your donation has been recorded. No payment was made.
            @else
                Thank you for supporting healthier oceans.
            @endif
        </p>

        @if ($user['email'])
            <p class="max-w-xl font-normal text-[#757575] py-3">Donor email: {{ $user['email'] }}</p>
        @endif
    </div>

    <div class="bg-white rounded-xl shadow-lg px-6 py-5 w-full">
        <h3 class="text-[#003755] font-bold text-3xl mb-4">Your donation</h3>

        <div class="grid grid-cols-2 gap-x-8 gap-y-4 py-2">
            <div>
                <p class="text-[#5B5B5B] text-sm">Amount</p>
                <p class="text-[#003755] text-2xl font-bold">€ {{ number_format($donation['amount'], 2, ',', '.') }}</p>
            </div>

            <div>
                <p class="text-[#5B5B5B] text-sm">Type</p>
                <p class="text-[#003755] text-2xl font-bold">{{ $donation['type'] }}</p>
            </div>

            <div>
                <p class="text-[#5B5B5B] text-sm">Donate area</p>
                <p class="text-[#003755] text-2xl font-bold">{{ $donation['area'] }}</p>
            </div>

            <div>
                <p class="text-[#5B5B5B] text-sm">Date</p>
                <p class="text-[#003755] text-2xl font-bold">{{ $donation['date'] }}</p>
            </div>
        </div>
        <div class="border-t-2 py-2">
            <p class="text-[#003755] text-sm">Your money goes to <b>Healthy Oceans</b>, not to a person.</p>
            <a href="/about">
                <p class="text-[#5B5B5B] underline text-sm">Where does my money go?</p>
            </a>
        </div>
    </div>
</div>
</div>

<div class="bg-[#003755] text-white py-16">
    <div class="max-w-6xl mx-auto px-6 flex flex-col gap-10">
        <div>
            <p class="text-[#FCDA64] uppercase font-semibold">Your impact</p>
            <h1 class="text-3xl font-bold">Real Change.<br>For Our Oceans.</h1>
            <p class="max-w-xl mt-4 font-semibold text-white/90">From cleaner waters to restored marine habitats, our
                work is making a difference. Together, we can reverse ocean decline.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <div class="flex flex-col justify-center gap-2 rounded-xl p-6 bg-[#D4F4FA]">
                <p class="text-[#01CBE1] font-semibold">Your donation equals</p>
                <p class="text-[#003755] text-5xl font-bold">{{ $donation['weight'] }}</p>
                <p class="text-[#003755] text-sm">Plastic removed from the ocean</p>
                <p class="text-[#003755] text-sm">Together with <b
                        class="text-[#01CBE1]">{{ $donation['donations'] }}</b> other users</p>
            </div>

            <div class="md:col-span-2 grid grid-cols-2 gap-2">
                <div class="rounded-l-xl min-h-64 bg-cover bg-center flex items-end"
                     style="background-image: url('{{ asset('images/dirty-ocean.png') }}')">
                    <span class="font-bold text-[#003755] bg-[#FCDA64] px-4 py-1 text-sm">Before</span>
                </div>
                <div class="rounded-r-xl min-h-64 bg-cover bg-center flex items-end"
                     style="background-image: url('{{ asset('images/clean-ocean.png') }}')">
                    <span class="font-bold text-[#003755] bg-[#FCDA64] px-4 py-1 text-sm">After</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="w-full bg-cover bg-[center_35%] border-b-2 border-blue-300 py-16"
     style="background-image: url('{{ asset('images/banner-blue.png') }}')">
<div class="max-w-6xl mx-auto px-6">
    <p class="text-[#01CBE1] uppercase font-semibold">What's next?</p>
    <h2 class="text-3xl font-bold text-[#003755] mb-8">Keep the wave going.</h2>

    <div class="grid md:grid-cols-3 gap-6">
        <a href="/share-impact" class="group flex flex-col gap-3 rounded-xl p-6 min-h-52 bg-[#003755] text-white
                           transition hover:-translate-y-1 hover:shadow-xl">
            <span class="w-10 h-10 rounded-full bg-[#FCDA64] text-[#003755] flex items-center justify-center font-bold">1</span>
            <p class="font-bold text-xl">Share your impact</p>
            <p class="text-white/80 text-sm">Tell friends and family about your donation.</p>
                <span class="mt-auto text-[#01CBE1] font-semibold group-hover:underline">Share now →</span>
        </a>

        <a href="{{ route('campaigns.create') }}" class="group flex flex-col gap-3 rounded-xl p-6 min-h-52 bg-[#003755] text-white
                           transition hover:-translate-y-1 hover:shadow-xl">
            <span class="w-10 h-10 rounded-full bg-[#FCDA64] text-[#003755] flex items-center justify-center font-bold">2</span>
            <p class="font-bold text-xl">Start your own action</p>
            <p class="text-white/80 text-sm">Raise money for the ocean in your own way.</p>
            <span class="mt-auto text-[#01CBE1] font-semibold group-hover:underline">Start an action →</span>
        </a>

        <a href="/campaigns" class="group flex flex-col gap-3 rounded-xl p-6 min-h-52 bg-[#003755] text-white
                           transition hover:-translate-y-1 hover:shadow-xl">
            <span class="w-10 h-10 rounded-full bg-[#FCDA64] text-[#003755] flex items-center justify-center font-bold">3</span>
            <p class="font-bold text-xl">Join the community</p>
            <p class="text-white/80 text-sm">See what others are doing for the sea.</p>
            <span class="mt-auto text-[#01CBE1] font-semibold group-hover:underline">Join now →</span>
        </a>
    </div>
</div>
</div>

<x-footer></x-footer>
</body>
</html>
