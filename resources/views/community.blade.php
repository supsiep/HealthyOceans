<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Healthy Oceans') }}</title>

    @vite(['resources/css/app.css', 'resources/css/community.css', 'resources/js/community-test.js'])
</head>

<body class="">
    <x-header></x-header>
    <main class="">
        <section class="hero" style="--hero-image: url('{{ asset('Images/stingray.png') }}');">
            <div class="hero-content">
                <p>Community</p>
                <h1>Share. Learn. <span>Inspire</span></h1>
                <p>Connect with creators, get inspired by others, and bring your idea’s tp life with Healthy oceans.
                </p>
                <a href="#" class="start-action">Start action</a>
            </div>
        </section>

        <section class="community">
            <div class="community-layout">
                <aside class="categories">
                    <div class="filter">
                        <button class="filter-button">
                            <img src="{{ asset('Images/filter.png') }}" alt="Filter">
                        </button>
                    </div>

                    <div class="category-tabs">
                        <div class="category-list">
                            <button class="category-button">
                                <img src="{{ asset('Images/people-filled.png') }}" alt="">
                                <span>All Posts</span>
                                <p>12389</p>
                            </button>

                            <button class="category-button">
                                <img src="{{ asset('Images/people-outline.png') }}" alt="">
                                <span>Following</span>
                                <p>89</p>
                            </button>

                            <button class="category-button">
                                <img src="{{ asset('Images/calendar.png') }}" alt="">
                                <span>Events</span>
                                <p>13</p>
                            </button>

                            <button class="category-button">
                                <img src="{{ asset('Images/camera.png') }}" alt="">
                                <span>Video Projects</span>
                                <p>7</p>
                            </button>
                        </div>
                    </div>
                </aside>

                <main class="posts">
                    <div class="make-posts">
                        <div class="make-post-header">
                            <img src="/" alt="Profile Picture">
                        </div>
                        <form id="post-form">
                            <div class="make-post-actions">
                                <input id="post-content" type="text" placeholder="Share your idea..." required>

                                <label for="image-upload" class="action-button">
                                    <img class="paperclip" src="{{ asset('Images/paperclip.png') }}" alt="Attach image">
                                </label>

                                <input id="image-upload" type="file" accept="image/*" hidden>

                                <button type="submit" class="action-button-post">
                                    Share
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="sorting">
                        <button class="sort-button">Trending</button>
                        <button class="sort-button">Latest</button>
                        <button class="sort-button">Most Liked</button>
                    </div>

                    <div id="posts-list"></div>
                </main>
            </div>
        </section>
    </main>
    <x-footer></x-footer>
</body>

</html>
