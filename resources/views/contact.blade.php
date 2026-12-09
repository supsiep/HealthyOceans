<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Contact Healthy Oceans">
    <title>Contact | Healthy Oceans</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-header />

    <main class="contact-page" style="background-image: url('{{ asset('images/contact-background.png') }}');">
        <section class="contact-hero" aria-labelledby="contact-title">
            <div class="contact-intro">
                <p class="contact-eyebrow">We would love to hear from you</p>
                <h1 id="contact-title">Contact</h1>
                <p>
                    For questions, please view our <a href="#faq">FAQ page</a>.
                    If you cannot find the answer to your question, feel free to
                    send an email through our contact form below.
                </p>
            </div>

            <div class="contact-content">
                <form class="contact-form" method="POST" action="#">
                    @csrf

                    <div class="form-field">
                        <label for="name">Name<span aria-hidden="true">*</span></label>
                        <input id="name" name="name" type="text" placeholder="Your name" required>
                    </div>

                    <div class="form-field">
                        <label for="email">Email<span aria-hidden="true">*</span></label>
                        <input id="email" name="email" type="email" placeholder="Name@gmail.com" required>
                    </div>

                    <div class="form-field">
                        <label for="subject">Subject<span aria-hidden="true">*</span></label>
                        <input id="subject" name="subject" type="text" placeholder="Choose a subject" required>
                    </div>

                    <div class="form-field">
                        <label for="message">Message<span aria-hidden="true">*</span></label>
                        <textarea id="message" name="message" rows="5" placeholder="How can we help?" required></textarea>
                    </div>

                    <button type="submit">Send message <span aria-hidden="true">→</span></button>
                </form>

                <aside class="contact-sidebar" aria-label="Contact information">
                    <section class="contact-card">
                        <h2>Contact us</h2>
                        <p><a href="mailto:info@healthyoceans.org">✉ info@healthyoceans.org</a></p>
                        <p>Our reply time is within 2 days.</p>
                    </section>

                    <section class="contact-card">
                        <h2>Follow us</h2>
                        <nav class="social-links" aria-label="Social media">
                            <a href="#instagram" aria-label="Instagram"><img src="{{ asset('Images/instagram-icon.png') }}" alt=""></a>
                            <a href="#facebook" aria-label="Facebook"><img src="{{ asset('Images/facebook-icon.png') }}" alt=""></a>
                            <a href="#linkedin" aria-label="LinkedIn"><img src="{{ asset('Images/linkedin-icon.png') }}" alt=""></a>
                        </nav>
                    </section>

                    <section id="faq" class="quick-answers">
                        <h2>Quick answers</h2>
                        <p>Your question might already be answered.</p>
                        <a href="#faq">Check our FAQ →</a>
                    </section>
                </aside>
            </div>
        </section>
    </main>

    <x-footer />
</body>
</html>
