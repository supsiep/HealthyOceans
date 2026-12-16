

<style>
    .banner-img{
        width: 500px;
        margin-right: 30px;
        opacity:70%;
    }
</style>

<header class="site-header">
    <div class="banner-clip">
        <img class="banner-img" src="{{ asset('Images/waveforbanner.png') }}" alt="Wave for banner">
    </div>

    <div class="header-container">
        <div class="header-info">
            <a href="/" @class(['flex items-center', 'active' => request()->is('/')])>
                <img class="logo-img" src="{{ asset('Images/healthy-oceans-logo-blauw.png') }}" alt="Logo of Healthy Oceans">
                <h1>Home</h1>
            </a>
        </div>

            <nav class="header-nav">
                <ul>
                    <li><a @class(['link', 'active' => request()->is('campaigns*')]) href="/campaigns">Community</a></li>
                    <li><a @class(['link', 'active' => request()->is('about*')]) href="/about">About</a></li>
                    <li><a @class(['link', 'active' => request()->is('contact*')]) href="/contact">Contact</a></li>
                </ul>
            </nav>

        <div class="header-actions">
            @auth
                <div class="relative shrink-0" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                    <button type="button" class="profile-button" @click="open = !open" :aria-expanded="open" aria-haspopup="true">
                        <img class="profile-img" src="{{ asset('Images/profile-icon.png') }}" alt="Profile menu">
                    </button>

                    <div x-show="open" x-cloak x-transition.origin.top.right
                         class="absolute right-0 z-50 mt-3 w-56 overflow-hidden rounded-lg bg-white text-left shadow-lg ring-1 ring-black/5">
                        <div class="border-b border-gray-100 px-4 py-3">
                            <p class="text-xs text-gray-500">Logged in as</p>
                            <p class="truncate font-bold text-[#003755]">{{ auth()->user()->name }}</p>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm font-semibold text-[#003755] hover:bg-[#eaf6fc]">My profile</a>
                        @can('review-campaigns')
                            <a href="{{ route('admin.campaigns.pending') }}" class="block px-4 py-2 text-sm font-semibold text-[#003755] hover:bg-[#eaf6fc]">Admin panel</a>
                        @endcan
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full px-4 py-2 text-left text-sm font-semibold text-red-600 hover:bg-red-50">Log out</button>
                        </form>
                    </div>
                </div>
            @else
                <a class="login-link" href="{{ route('login') }}">Log in</a>
                <a class="login-link" href="{{ route('register') }}">Sign up</a>
            @endauth
            <a class="donate-button" href="/donate">Donate →</a>
        </div>
    </div>
</header>

