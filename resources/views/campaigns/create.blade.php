<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Actie aanmaken</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
    <main class="mx-auto max-w-2xl px-4 py-8 sm:px-6">
        <div class="mb-6 flex items-center justify-between gap-4">
            <h1 class="text-2xl font-bold">Actie aanmaken</h1>
            <a href="{{ route('campaigns.index') }}" class="text-sm text-blue-700 hover:underline">
                Terug naar acties
            </a>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-md border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                <p class="font-semibold">Controleer je invoer:</p>
                <ul class="mt-2 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('campaigns.store') }}" enctype="multipart/form-data"
              class="space-y-5 rounded-lg border border-gray-200 bg-white p-5">
            @csrf

            <div>
                <label for="title" class="block text-sm font-medium">Titel</label>
                <input id="title" name="title" type="text" value="{{ old('title') }}" maxlength="255" required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium">Beschrijving</label>
                <textarea id="description" name="description" rows="5" maxlength="10000"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description') }}</textarea>
                @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="goal_amount" class="block text-sm font-medium">Streefbedrag (€)</label>
                <input id="goal_amount" name="goal_amount" type="number" value="{{ old('goal_amount') }}"
                       min="0.01" max="99999999.99" step="0.01" required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @error('goal_amount') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="media" class="block text-sm font-medium">Foto's of video's (optioneel)</label>
                <input id="media" name="media[]" type="file" multiple
                       accept=".jpg,.jpeg,.png,.webp,.mp4,.mov,.webm,image/jpeg,image/png,image/webp,video/mp4,video/quicktime,video/webm"
                       class="mt-1 block w-full text-sm">
                <p class="mt-1 text-xs text-gray-500">Maximaal 5 bestanden. JPG, PNG, WEBP, MP4, MOV of WEBM. Maximaal 50 MB per bestand.</p>
                @error('media') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                @error('media.*') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                Actie indienen
            </button>
        </form>
    </main>
</body>
</html>
