

<style>
    .banner-img{
        width: 500px;
        margin-right: 30px;
        opacity:70%;
    }
</style>

<header class="site-header">
    <img class="banner-img" src="{{ asset('Images/waveforbanner.png') }}" alt="Wave for banner">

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
                    <li><a @class(['link', 'active' => request()->is('contact*')]) href="/contact">Contact</a></li>
                    <li><a @class(['link', 'active' => request()->is('about*')]) href="/about">About</a></li>

                </ul>
            </nav>

        <div class="header-actions">
            <a class="profile-button" href="/profile"><img class="profile-img" src="{{ asset('Images/profile-icon.png') }}" alt="profile icon"></a>
            <a class="donate-button" href="/donate">Donate →</a>
        </div>
    </div>
</header>

