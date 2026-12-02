{{--<x-app-layout>--}}
{{--    <x-slot name="header">--}}
{{--        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">--}}
{{--            {{ __('Profile') }}--}}
{{--        </h2>--}}
{{--    </x-slot>--}}

{{--    <div class="py-12">--}}
{{--        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">--}}
{{--            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">--}}
{{--                <div class="max-w-xl">--}}
{{--                    @include('profile.partials.update-profile-information-form')--}}
{{--                </div>--}}
{{--            </div>--}}

{{--            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">--}}
{{--                <div class="max-w-xl">--}}
{{--                    @include('profile.partials.update-password-form')--}}
{{--                </div>--}}
{{--            </div>--}}

{{--            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">--}}
{{--                <div class="max-w-xl">--}}
{{--                    @include('profile.partials.delete-user-form')--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</x-app-layout>--}}

    <!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body>
    <x-header></x-header>

    <section class="profile-data-section">
        <div class="profile-content">
            <span class="profile-span">profile</span>
            <h2 class="profile-h2">Your information</h2>
            <div class="profile-container">
                <div class="profile-info">@include('profile.partials.update-profile-information-form')</div>
                <div class="profile-data">@include('profile.partials.update-password-form')</div>
            </div>
        </div>
    </section>
    <section class="donated-section">
        <h2 class="donated-h2">you donated</h2>
        <p class="donated-p">323278</p>
    </section>
    <section class="subscription-section">
        <div class="profile-content">
            <h2>Subscription</h2>
            <div class="profile-container">
                <div class="subscription-info">yo</div>
                <div class="subscription-actions">yo</div>
            </div>
        </div>
    </section>

    <x-footer></x-footer>
</body>
</html>
