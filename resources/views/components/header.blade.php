<header>
    <img class="banner-img" src="{{ asset('Images/waveforbanner.png') }}" alt="Wave for banner">

    <div class="header-container">
        <div class="header-info">
            <img class="logo-img" src="{{ asset('Images/healthy-oceans-logo-blauw.png') }}" alt="Logo of Healthy Oceans">
            <h1>Home</h1>
        </div>

            <nav class="header-nav">
                <ul>
                    <li><a class="link" href="{{ route('community') }}">community</a></li>
                    <li><a class="link" href="/contact">Contact</a></li>
                    <li><a class="link" href="/about">About</a></li>

                </ul>
            </nav>

        <div class="header-actions">
            <a class="profile-button" href="/profile"><img class="profile-img" src="{{ asset('Images/profile-icon.png') }}" alt="profile icon"></a>
            <a class="donate-button" href="/donate">Donate -></a>
        </div>
    </div>
</header>

