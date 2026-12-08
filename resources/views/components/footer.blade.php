<footer>
    <div class="footer-container">

        <div class="footer-nav">
            <div class="flex-1">
                <a href="/">
                    <img class="logo-img" src="{{ asset('Images/healthy-oceans-logo-blauw.png') }}" alt="Logo of Healthy Oceans">
                </a>
            </div>
            <ul class="footer-list flex-1">
                <li><a @class(['footer-link', 'active' => request()->is('/')]) href="/">Home</a></li>
                <li><a @class(['footer-link', 'active' => request()->is('about*')]) href="/about">About</a></li>
                <li><a @class(['footer-link', 'active' => request()->is('contact*')]) href="/contact">Contact</a></li>
            </ul>
            <div class="flex-1"></div>
        </div>

{{--        <div class="line"></div>--}}
        <hr>
        <div class="footer-info">
            <div class="newsletter">
                <h4>Newsletter</h4>
                <p class="footer-text">Subscribe to our newsletter to stay updated on the latest news and events.</p>
                <form class="footer-form" action="/newsletter">
                    <input class="footer-input" type="email" placeholder="Your email" required>
                    <button class="footer-button" type="submit">Subscribe</button>
                </form>
            </div>
            <div class="social-media">
                <ul class="socials-list">
                    <li><a href="https://www.facebook.com/"><img class="socials-icon" src="{{ asset('Images/facebook-icon.png') }}" alt="Facebook"></a></li>
                    <li><a href="https://www.linkedin.com/"><img class="socials-icon" src="{{ asset('Images/linkedin-icon.png') }}" alt="LinkedIn"></a></li>
                    <li><a href="https://www.instagram.com/"><img class="socials-icon" src="{{ asset('Images/instagram-icon.png') }}" alt="Instagram"></a></li>
                </ul>
                <p class="socials-text">Follow our socials!</p>
                <div class="flex-1"></div>
                <a href="/">
                <p id="copyright">&copy; 2026 Healthy Oceans. All rights reserved.</p>
                </a>
            </div>
            <div class="footer-donate">
                <a class="footer-donate-button" href="/donate">Donate</a>
            </div>
        </div>
    </div>
</footer>
