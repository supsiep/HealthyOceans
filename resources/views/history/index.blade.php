<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mijn geschiedenis') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto space-y-8 sm:px-6 lg:px-8">
            <section class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold">{{ __('Mijn donaties') }}</h3>
                    @if ($donations->isEmpty())
                        <p class="mt-3 text-gray-600">{{ __('Je hebt nog geen donaties gedaan.') }}</p>
                    @else
                        <ul class="mt-4 divide-y divide-gray-200">
                            @foreach ($donations as $donation)
                                <li class="flex flex-wrap justify-between gap-2 py-4">
                                    <div>
                                        <p class="font-medium">
                                            € {{ number_format((float) $donation->amount, 2, ',', '.') }}
                                            @if ($donation->campaign)
                                                · {{ $donation->campaign->title }}
                                            @elseif ($donation->purpose)
                                                · {{ $donation->purpose }}
                                            @endif
                                        </p>
                                        <p class="text-sm text-gray-600">
                                            {{ $donation->paid_at?->format('d-m-Y') ?? $donation->created_at?->format('d-m-Y') }}
                                        </p>
                                    </div>
                                    <span class="text-sm text-gray-600">{{ ucfirst(str_replace('_', ' ', $donation->status)) }}</span>
                                </li>
                            @endforeach
                        </ul>
                        <div class="mt-4">{{ $donations->links() }}</div>
                    @endif
                </div>
            </section>

            <section class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold">{{ __('Mijn acties') }}</h3>
                    @if ($campaigns->isEmpty())
                        <p class="mt-3 text-gray-600">{{ __('Je hebt nog geen acties aangemaakt.') }}</p>
                    @else
                        <ul class="mt-4 divide-y divide-gray-200">
                            @foreach ($campaigns as $campaign)
                                <li class="flex flex-wrap justify-between gap-2 py-4">
                                    <a href="{{ route('campaigns.show', $campaign) }}" class="font-medium text-[#003755] hover:underline">
                                        {{ $campaign->title }}
                                    </a>
                                    <span class="text-sm text-gray-600">
                                        {{ ucfirst(str_replace('_', ' ', $campaign->status)) }} · {{ $campaign->created_at?->format('d-m-Y') }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                        <div class="mt-4">{{ $campaigns->links() }}</div>
                    @endif
                </div>
            </section>

            <section class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold">{{ __('Mijn badges') }}</h3>
                    @if ($badges->isEmpty())
                        <p class="mt-3 text-gray-600">{{ __('Je hebt nog geen badges verdiend.') }}</p>
                    @else
                        <ul class="mt-4 divide-y divide-gray-200">
                            @foreach ($badges as $badge)
                                <li class="flex flex-wrap justify-between gap-2 py-4">
                                    <div>
                                        <p class="font-medium">{{ $badge->name }}</p>
                                        @if ($badge->description)
                                            <p class="text-sm text-gray-600">{{ $badge->description }}</p>
                                        @endif
                                    </div>
                                    <span class="text-sm text-gray-600">
                                        {{ \Illuminate\Support\Carbon::parse($badge->pivot->awarded_at)->format('d-m-Y') }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                        <div class="mt-4">{{ $badges->links() }}</div>
                    @endif
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
