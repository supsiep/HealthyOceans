<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p>{{ __('Welkom terug! Bekijk wat je al hebt gedaan voor Healthy Oceans.') }}</p>
                    <a href="{{ route('history.index') }}" class="mt-4 inline-flex rounded-md bg-[#003755] px-4 py-2 text-sm font-semibold text-white hover:bg-[#004b70]">
                        {{ __('Bekijk mijn geschiedenis') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
