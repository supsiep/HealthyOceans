<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My actions') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                @if ($campaigns->isEmpty())
                    <p class="text-gray-700">{{ __("You haven't created or joined any actions yet.") }}</p>
                @else
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($campaigns as $campaign)
                            <article class="rounded-lg border border-gray-200 p-5">
                                <div class="flex items-start justify-between gap-3">
                                    <h3 class="font-semibold text-lg text-gray-900">
                                        <a href="{{ route('campaigns.show', $campaign) }}" class="hover:underline">
                                            {{ $campaign->title }}
                                        </a>
                                    </h3>
                                    <span class="shrink-0 rounded bg-gray-100 px-2 py-1 text-xs text-gray-700">
                                        {{ $campaign->user_id === auth()->id() ? __('Created by you') : __('Joined') }}
                                    </span>
                                </div>

                                @if ($campaign->status !== 'approved')
                                    <p class="mt-2 text-sm text-gray-600">
                                        {{ ucfirst(str_replace('_', ' ', $campaign->status)) }}
                                    </p>
                                @endif
                            </article>
                        @endforeach
                    </div>

                    <div class="mt-6">
                        {{ $campaigns->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
