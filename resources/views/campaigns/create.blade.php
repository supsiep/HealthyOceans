
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Actie aanmaken</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<style>
    * {
        font-family: 'Figtree', sans-serif;
    }

    body {
        margin: 0;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .page-background {
        flex: 1;
        width: 100%;
        box-sizing: border-box;
        background-image: url('/images/zeeschildpad.png');
        background-size: cover;
        background-position: center center;
        background-repeat: no-repeat;
        background-position-y: -100px;
    }
    .form-background {
        background: rgba(255, 255, 255, 0.88);
        backdrop-filter: blur(5px);
        border: 1px solid rgba(101, 209, 255, 0.5);
    }

    .form-input {
        width: 100%;
        border: 1px solid #477b91;
        border-radius: 4px;
        padding: 10px 12px;
        background: rgba(255,255,255,0.55);
        color: #003755;
        outline: none;
        transition: all 0.2s ease;
    }

    .form-input:focus {
        border-color: #00C7D9;
        box-shadow: 0 0 0 2px rgba(0,199,217,0.15);
    }

    .form-input::placeholder {
        color: #7795a5;
    }

    .form-label {
        display: block;
        color: #003755;
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .submit-button {
        background-color: #FCDA64;
        color: #003755;
        transition: all 0.3s ease;
    }

    .submit-button:hover {
        background-color: #f5ca3f;
        transform: translateY(-2px);
    }
</style>

<body class="min-h-screen text-[#003755]">
<x-header></x-header>
<div class="w-full border-b-4 border-[#003755]"></div>

<main class="page-background mx-0 w-full px-[4.5%] py-10">

    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">

        <div>
            <h1 class="text-5xl font-bold text-[#003755]">
                Start <span class="text-[#65D1FF]">action.</span>
            </h1>

            <p class="mt-4 text-sm text-[#003755]">Every action starts with someone who cares.</p>
            <p class="mt-1 text-sm text-[#003755]">Start your own fundraiser and help create cleaner oceans.</p>
            <div class="mt-3 h-1 w-48 rounded-full bg-[#FCDA64]"></div>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('home') }}" class="bg-[#003755] px-4 py-3 text-sm font-semibold rounded-lg text-[#fcda64] transition">← Back to home</a>
            <a href="{{ route('campaigns.index') }}" class="border-2 border-[#003755] px-4 py-3 text-sm font-semibold rounded-lg text-[#003755] transition">View all actions →</a>
        </div>

    </div>

    <div class="form-background w-full max-w-3xl rounded-lg p-6 shadow-lg mt-10">

        @if ($errors->any())
            <div class="mb-5 rounded-md border border-red-200 bg-red-50 p-4 text-sm text-red-800"
                 role="alert">

                <p class="font-semibold">Check the input:</p>

                <ul class="mt-2 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif

        <form method="POST"
              action="{{ route('campaigns.store') }}"
              enctype="multipart/form-data"
              class="space-y-6">

            @csrf

            <div>
                <label for="title" class="form-label">Title</label>

                <input id="title" name="title" type="text" value="{{ old('title') }}" maxlength="255" required class="form-input">

                @error('title')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="form-label">Description</label>

                <textarea id="description" name="description" rows="5" maxlength="10000" class="form-input">{{ old('description') }}</textarea>

                @error('description')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="goal_amount" class="form-label">Target amount (€)</label>
                <input id="goal_amount" name="goal_amount" type="number" value="{{ old('goal_amount') }}" min="0.01" max="99999999.99" step="0.01" required class="form-input">

                @error('goal_amount')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="media" class="form-label">Photos or videos (optional)</label>
                <input id="media" name="media[]" type="file" multiple accept=".jpg,.jpeg,.png,.webp,.mp4,.mov,.webm,image/jpeg,image/png,image/webp,video/mp4,video/quicktime,video/webm" class="block w-full rounded-md border border-[#477b91] bg-white/50 p-3 text-sm text-[#003755] file:mr-4 file:rounded-md file:border-0 file:bg-[#65D1FF] file:px-3 file:py-2 file:font-semibold file:text-[#003755] hover:file:bg-[#00C7D9]">

                <p class="mt-2 text-xs text-[#477b91]">Maximum of 5 files. JPG, PNG, WEBP, MP4, MOV, or WEBM. Maximum of 50 MB per file.</p>

                @error('media')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror

                @error('media.*')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2">
                <button type="submit" class="submit-button rounded-md px-6 py-3 text-sm font-bold shadow-sm">Submit action →</button>
            </div>
        </form>
    </div>
</main>
<x-footer></x-footer>
</body>
</html>

