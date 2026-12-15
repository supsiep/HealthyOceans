<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Create an action</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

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
            background: rgba(255, 255, 255, 0.55);
            color: #003755;
            outline: none;
            transition: all 0.2s ease;
        }

        .form-input:focus {
            border-color: #00C7D9;
            box-shadow: 0 0 0 2px rgba(0, 199, 217, 0.15);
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
</head>

<body class="min-h-screen text-[#003755]">

<x-header></x-header>

<div class="w-full border-b-4 border-[#003755]"></div>

<main class="page-background mx-0 w-full px-[4.5%] py-10">

    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">

        <div>
            <h1 class="text-5xl font-bold text-[#003755]">
                Make an <span class="text-[#65D1FF]">action.</span>
            </h1>

            <p class="mt-4 text-sm text-[#003755]">
                Every action starts with someone who cares.
            </p>

            <p class="mt-1 text-sm text-[#003755]">
                Start your own action and help create cleaner oceans.
            </p>

            <div class="mt-3 h-1 w-48 rounded-full bg-[#FCDA64]"></div>
        </div>

        <a href="{{ route('campaigns.index') }}"
           class="rounded-lg bg-[#003755] px-4 py-3 text-sm font-semibold text-[#FCDA64] transition">
            ← Back to actions
        </a>

    </div>

    <div class="form-background mt-10 w-full max-w-3xl rounded-lg p-6 shadow-lg">

        <!-- Validation errors -->
        @if ($errors->any())

            <div class="mb-5 rounded-md border border-red-200 bg-red-50 p-4 text-sm text-red-800"
                 role="alert">

                <p class="font-semibold">Please check your input:</p>

                <ul class="mt-2 list-inside list-disc">

                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>

        @endif

        <form
            method="POST"
            action="{{ route('campaigns.store') }}"
            enctype="multipart/form-data"
            class="space-y-6"
        >

            @csrf

            <!-- Campaign title -->
            <div>

                <label for="title" class="form-label">
                    Title
                </label>

                <input
                    id="title"
                    name="title"
                    type="text"
                    value="{{ old('title') }}"
                    maxlength="255"
                    required
                    class="form-input"
                >

                @error('title')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror

            </div>


            <!-- Campaign description -->
            <div>

                <label for="description" class="form-label">
                    Description
                </label>

                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    maxlength="10000"
                    class="form-input"
                >{{ old('description') }}</textarea>

                @error('description')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror

            </div>


            <!-- Start date -->
            <div>

                <label for="starts_at" class="form-label">
                    Start date
                </label>

                <p class="mb-2 text-sm text-[#477b91]">
                    The day the action takes place.
                </p>

                <input
                    id="starts_at"
                    name="starts_at"
                    type="date"
                    value="{{ old('starts_at', now()->toDateString()) }}"
                    min="{{ now()->toDateString() }}"
                    required
                    class="form-input"
                >

                @error('starts_at')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror

            </div>


            <!-- Available support options -->
            <fieldset>

                <legend class="form-label">
                    How can people support this action?
                </legend>

                <p class="mb-4 text-sm text-[#477b91]">
                    People should be able to contribute in different ways.
                    Choose one or both options.
                </p>

                <div class="space-y-3">

                    <!-- Donation option -->
                    <input
                        type="hidden"
                        name="allows_donations"
                        value="0"
                    >

                    <label
                        class="flex cursor-pointer items-center gap-3 rounded-md border border-[#477b91] bg-white/50 p-4">

                        <input
                            id="allows_donations_checkbox"
                            name="allows_donations"
                            type="checkbox"
                            value="1"
                            @checked((bool) old('allows_donations', true))
                            class="h-5 w-5 rounded border-[#477b91]"
                        >

                        <span class="text-sm font-semibold">
                            Allow people to donate to this action
                        </span>

                    </label>


                    <!-- Physical participation option -->
                    <input
                        type="hidden"
                        name="allows_participation"
                        value="0"
                    >

                    <label
                        class="flex cursor-pointer items-center gap-3 rounded-md border border-[#477b91] bg-white/50 p-4">

                        <input
                            id="allows_participation_checkbox"
                            name="allows_participation"
                            type="checkbox"
                            value="1"
                            @checked((bool) old('allows_participation', false))
                            class="h-5 w-5 rounded border-[#477b91]"
                        >

                        <span class="text-sm font-semibold">
                            Allow people to participate physically
                        </span>

                    </label>

                </div>

                @error('action_type')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror

            </fieldset>


            <!-- Donation goal -->
            <div
                id="goal-amount-field"
                @if (!old('allows_donations', true)) hidden @endif
            >

                <label for="goal_amount" class="form-label">
                    Target amount (€)
                </label>

                <input
                    id="goal_amount"
                    name="goal_amount"
                    type="number"
                    value="{{ old('goal_amount') }}"
                    min="0.01"
                    max="99999999.99"
                    step="0.01"
                    class="form-input"
                >

                @error('goal_amount')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror

            </div>


            <!-- Location and time, only for physical participation -->
            <div
                id="participation-fields"
                class="space-y-6"
                @if (!old('allows_participation', false)) hidden @endif
            >

                <div>
                    <label for="location" class="form-label">
                        Location
                    </label>

                    <input
                        id="location"
                        name="location"
                        type="text"
                        value="{{ old('location') }}"
                        maxlength="255"
                        class="form-input"
                    >

                    @error('location')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="start_time" class="form-label">
                        Time
                    </label>

                    <input
                        id="start_time"
                        name="start_time"
                        type="time"
                        value="{{ old('start_time') }}"
                        class="form-input"
                    >

                    @error('start_time')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <!-- Media upload -->
            <div>

                <label for="media" class="form-label">
                    Photos or videos (optional)
                </label>

                <input
                    id="media"
                    name="media[]"
                    type="file"
                    multiple
                    accept=".jpg,.jpeg,.png,.webp,.mp4,.mov,.webm,image/jpeg,image/png,image/webp,video/mp4,video/quicktime,video/webm"
                    class="block w-full rounded-md border border-[#477b91] bg-white/50 p-3 text-sm text-[#003755] file:mr-4 file:rounded-md file:border-0 file:bg-[#65D1FF] file:px-3 file:py-2 file:font-semibold file:text-[#003755] hover:file:bg-[#00C7D9]"
                >

                <p class="mt-2 text-xs text-[#477b91]">
                    Maximum of 5 files. JPG, PNG, WEBP, MP4, MOV or WEBM.
                    Maximum of 50 MB per file.
                </p>

                @error('media')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror

                @error('media.*')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror

            </div>


            <!-- Submit button -->
            <div class="pt-2">

                <button
                    type="submit"
                    class="submit-button rounded-md px-6 py-3 text-sm font-bold shadow-sm"
                >
                    Submit action →
                </button>

            </div>

        </form>

    </div>

</main>

<x-footer></x-footer>


<!-- Show or hide donation goal -->
<script>

    const donationCheckbox = document.getElementById('allows_donations_checkbox');

    const goalAmountField = document.getElementById('goal-amount-field');

    const goalAmountInput = document.getElementById('goal_amount');


    // Show or hide the donation goal depending on the checkbox.
    function updateDonationFields() {

        const donationsAllowed = donationCheckbox.checked;

        goalAmountField.hidden = !donationsAllowed;

        goalAmountInput.required = donationsAllowed;
    }


    // Listen for changes to the donation checkbox.
    donationCheckbox.addEventListener('change', updateDonationFields);


    // Set the correct visibility when the page loads.
    updateDonationFields();

    // Show the location and time fields only for physical participation.
    const participationCheckbox = document.querySelector('input[type="checkbox"][name="allows_participation"]');
    const participationFields = document.getElementById('participation-fields');

    function updateParticipationFields() {
        const participationAllowed = participationCheckbox.checked;

        participationFields.hidden = !participationAllowed;

        participationFields.querySelectorAll('input').forEach((input) => {
            input.required = participationAllowed;
        });
    }

    participationCheckbox.addEventListener('change', updateParticipationFields);

    updateParticipationFields();
</script>

</body>
</html>
