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
        <p class="donated-p">{{number_format($totalDonations, 2, ',', ' ')}} euro</p>
    </section>
    <section class="subscription-section">
        <div class="profile-content">
            <h2 class="profile-h2">Subscription</h2>
            <div class="profile-container">
                <div class="subscription-info">
                    <h3 class="profile-h3">Why subscribe?</h3>
                    <p>By subscribing, you’re making a small monthly contribution to protecting our oceans. No need to go through the donation process every time. Your support is automatic. By making your recurring donation you help us to launch more projects, protect marine life, reduce ocean pollution and create a healthier ocean for future generations. Together we can make a lasting difference. All subscriptions bring us one step closer to a healthier ocean.</p>
                </div>
                <div class="subscription-actions">
                    <div class="subscription-action-component">
                        <h3 class="profile-h3">Your subscription!</h3>
                        <p>You can handle your subscription without trouble in the Subscription Manager. There, you can change your donation amount whenever you like. You can also switch between yearly gifts at any time.</p>
                    </div>
                    <hr class="vertical-line">
                    <div class="subscription-action-component">
                        <p>you currently donate</p>
                        <p>10 euro's per month <span>Thank you!</span></p>
                        <a class="profile-nav" href="/subscription/manage">Manage Subscription</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-footer></x-footer>
</body>
</html>
