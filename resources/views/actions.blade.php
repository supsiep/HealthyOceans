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
         ],
         [
             'title' => 'Collect clothing',
             'description' => 'Collect clothing to raise money for the ocean.',
             'image' => 'clothing.png'
         ],
         [
             'title' => 'Kayak for the sea',
             'description' => 'Kayak 8 km to raise money for the ocean.',
             'image' => 'kayak.png'
         ],
         [
             'title' => 'Collecting plastic bottles',
             'description' => 'Collect plastic bottles to help clean our oceans.',
             'image' => 'bottle.png'
         ],
     ];
@endphp

<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
</head>

<style>
    * {
        font-family: 'figtree', sans-serif;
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

    <div class="hero-image">
        <div class="flex flex-col mb-4">
            <h1 class="text-5xl text-[#003755]"><strong>Take Action</strong></h1>
            <h1 class="text-5xl text-[#65D1FF]"><strong>Together.</strong></h1>
        </div>

        <div class="mb-8 font-semibold">
            <p>Together, we can protect our oceans and preserve marine life.</p>
            <p>Take action today and help create a cleaner, healthier future.</p>
        </div>

        <div>
            <a href="" class="p-3 rounded-md bg-[#FCDA64] text-blue-950"><strong>View community posts</strong></a>
        </div>

        <div class="grid grid-cols-3 gap-6 mt-16">
            @foreach($actions as $action)
                <div class="bg-[#003755] rounded-md overflow-hidden pb-5 ">
                    <img class="w-full h-48 object-cover" src="{{ asset('images/' . $action['image']) }}"
                         alt="{{ $action['title'] }}">

                    <div class="flex">
                        <div class="p-3 text-[#FCDA64]">
                            <h2 class="text-lg font-bold">{{ $action['title'] }}</h2>
                            <p class="text-sm text-white">{{ $action['description'] }}</p>
                        </div>

                        <div class="flex justify-end mt-6 pr-5 ml-auto">
                            <a href="" class="w-12 h-12  rounded-full bg-[#00C7D9] flex items-center justify-center">
                                <span class="text-white text-4xl font-light leading-none">›</span>
                            </a>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>

    </div>

</x-app-layout>

