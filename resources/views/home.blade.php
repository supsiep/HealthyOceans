@php
    $actions = [
         [
             'title' => 'Swim for the sea',
             'description' => 'Swim 5 km to raise money for the ocean.',
             'image' => 'swim.png'
         ],
         [
             'title' => 'Run 15KM',
             'description' => 'Run 15 km to raise money for the ocean.',
             'image' => 'run.png'
         ],
         [
             'title' => 'Bicycle for the sea',
             'description' => 'Bicycle 10 km to raise money for the ocean.',
             'image' => 'bicycle.png'
         ]
     ];
@endphp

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
<form method="POST" action="{{ route('logout') }}">
    @csrf

    <button type="submit">
        Uitloggen
    </button>
</form>
<div class="w-full border-b-4 border-[#003755]"></div>

<div class="aspect-[3000/600] w-full bg-cover bg-[center_35%] py-10 px-14"
     style="background-image: url('{{ asset('images/banner-home.png') }}')">
    <div class="px-3 py-3">
        <h1 class="text-5xl font-bold text-[#70E9FF]">Healthy oceans.</h1>
        <h1 class="text-5xl font-bold text-[#003755]">A Healthier Planet.</h1>
    </div>
    <p class="max-w-xl px-3 font-semibold text-[#003755] py-3">Our oceans give us life, let’s give something back.
        Together, we can protect marine life, restore ocean
        health, and secure a brighter future for generations to come.</p>
    <a href="/campaigns/create" class="flex items-center">
        <div class="py-3 px-3">
            <button class="bg-[#003755] px-3 py-2 text-[#fff] font-bold text-lg rounded-md">Take action →</button>
        </div>
    </a>
</div>

<div class="bg-[#003755] text-white py-10 px-14 flex items-center justify-between gap-10">
    <div>
        <div class="px-3 py-3">
            <p class="text-[#01CBE1] uppercase font-semibold">Our impact</p>
            <h1 class="text-3xl font-bold">Real Change.<br>
                For Our Oceans.</h1>
        </div>
        <p class="max-w-xl px-3 py-3 font-semibold">From cleaner waters to restored marine habitats, our work is making
            a difference. Together, we can
            reverse ocean decline.</p>
        <a href="/about" class="flex items-center">
            <div class="px-3 py-3">
                <button class="bg-[#FCDA64] px-3 py-2 rounded-md text-[#003755] font-bold text-lg">Read more →
                </button>
            </div>
        </a>
    </div>

    <div class="flex-1 flex justify-end divide-x-2 divide-white/60">
        <div class="flex flex-col items-center text-center px-10">
            <img class="w-24 h-24 object-contain scale-[2.6]" src="{{ asset('images/vis-koraal.png') }}"
                 alt="Vis en koraal">
            <p class="text-4xl font-semibold mt-3">± 4M</p>
            <p class="font-semibold">Marine animals protected</p>
        </div>

        <div class="flex flex-col items-center text-center px-10">
            <img class="w-24 h-24 object-contain scale-[2]" src="{{ asset('images/koraalrif.png') }}" alt="Koraalrif">
            <p class="text-4xl font-semibold mt-3">100+</p>
            <p class="font-semibold">Reefs Restored</p>
        </div>

        <div class="flex flex-col items-center text-center px-10">
            <img class="w-24 h-24 object-contain scale-[2]" src="{{ asset('images/community.png') }}" alt="Community">
            <p class="text-4xl font-semibold mt-3">1M+</p>
            <p class="font-semibold">Users in community</p>
        </div>
    </div>
</div>

<div class="bg-white bg-cover bg-[position:center_bottom_-150px]"
     style="background-image: url('{{ asset('images/aquagolven.png') }}')">
    <div class="pt-10 pb-32 px-14">
        <div class="px-3 py-3 flex justify-between items-center">
            <div>
                <p class="text-[#01CBE1] uppercase font-semibold">Our communities</p>
                <h1 class="text-3xl font-bold text-[#003755]">A Stronger Ocean.</h1>
            </div>
            <a href="/campaigns" class="flex items-center">
                <button class="text-[#01CBE1] border-2 border-[#01CBE1] px-3 py-2 rounded-md text-lg font-semibold">
                    View All Actions →
                </button>
            </a>
        </div>

        <div class="grid grid-cols-3 gap-6 px-3 py-3">
            @foreach($actions as $action)
                <div class="bg-[#003755] rounded-md overflow-hidden pb-5 ">
                    <img class="w-full aspect-[16/9] object-cover" src="{{ asset('images/' . $action['image']) }}"
                         alt="{{ $action['title'] }}">
                    <div class="flex">
                        <div class="p-3 text-[#FCDA64]">
                            <h2 class="text-lg font-bold">{{ $action['title'] }}</h2>
                            <p class="text-sm text-white">{{ $action['description'] }}</p>
                        </div>
                        <div class="flex justify-end mt-6 pr-5 ml-auto">
                            <a href="/campaigns" aria-label="View {{ $action['title'] }}"
                               class="w-12 h-12  rounded-full bg-[#00C7D9] flex items-center justify-center">
                                <span class="text-white text-4xl font-light leading-none">›</span>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</div>
<x-footer></x-footer>
</body>
</html>
