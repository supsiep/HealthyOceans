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

    <section class="profile-action-section">
        <div class="profile-content">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h2 class="profile-h2">Your top 3 actions</h2>
                <a class="profile-nav" href="{{route('profile.actions')}}">View all your actions</a>
            </div>

            <div class="mt-16 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($topCampaigns as $campaign)
                    @php
                        $version = $campaign->currentVersion ?? $campaign->latestVersion;
                        $media = $version?->media->first();
                        $goal = (float) ($version?->goal_amount ?? 0);
                        $raised = (float) ($campaign->raised_amount ?? 0);
                        $progress = $goal > 0 ? min(100, ($raised / $goal) * 100) : 0;
                    @endphp

                    <article class="overflow-hidden rounded-md bg-[#003755] pb-5">
                        <div class="h-52">
                            @if ($media?->media_type === 'image')
                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($media->file_path) }}"
                                    alt="Afbeelding bij {{ $version?->title ?? $campaign->title }}"
                                    class="h-full w-full object-cover"
                                >
                            @else
                                <div class="flex h-full items-center justify-center bg-gray-100 text-sm text-gray-500">
                                    Geen afbeelding beschikbaar
                                </div>
                            @endif
                        </div>

                        <div class="p-4">
                            <h3 class="text-2xl font-bold text-white">
                                {{ $version?->title ?? $campaign->title }}
                            </h3>

                            <p class="mt-2 text-sm leading-6 text-white">
                                {{ \Illuminate\Support\Str::limit($version?->description ?? '', 150) }}
                            </p>

                            <div class="mt-4 flex justify-between gap-2 text-sm">
                    <span class="font-semibold text-[#FCDA64]">
                        € {{ number_format($raised, 2, ',', '.') }} opgehaald
                    </span>
                                <span class="text-white">
                        Doel: € {{ number_format($goal, 2, ',', '.') }}
                    </span>
                            </div>

                            <div class="mt-2 h-2 overflow-hidden rounded-full bg-white/30">
                                <div
                                    class="h-full rounded-full bg-[#00C7D9]"
                                    style="width: {{ $progress }}%"
                                ></div>
                            </div>

                            <div class="mt-4 flex justify-end">
                                <a
                                    href="{{ route('campaigns.show', $campaign) }}"
                                    class="flex h-12 w-12 items-center justify-center rounded-full bg-[#00C7D9] hover:bg-[#65D1FF]"
                                    aria-label="Bekijk {{ $version?->title ?? $campaign->title }}"
                                >
                                    <span class="text-4xl font-light leading-none text-white">›</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <p>Je hebt nog geen acties aangemaakt of je doet nog niet mee aan acties.</p>
                @endforelse
            </div>

        </div>
    </section>

    <section class="donated-section">
        <p class="donated-h2">You helped get rid of </p>
        <p class="donated-p">{{number_format(($totalDonations*50), 2, ',', ' ')}} kg </p>
        <p class="donated-h2">Plastic</p>
        <p class="donated-h2">With <span style="color: var(--yellow)">{{number_format($totalDonations, 2, ',', ' ')}}</span> euros</p>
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

    <section class="profile-data-section">
        <div class="profile-content">
{{--            <span class="profile-span">profile</span>--}}
            <h2 class="profile-h2">Your information</h2>
            <div class="profile-container">
                <div class="profile-info">@include('profile.partials.update-profile-information-form')</div>
                <div class="profile-data">@include('profile.partials.update-password-form')</div>
            </div>
        </div>
    </section>

    <x-footer></x-footer>
</body>
</html>
