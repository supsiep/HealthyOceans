<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Learn more about Healthy Oceans.">
    <title>About | Healthy Oceans</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans">
    <x-header />

    <main class="about-page" style="background-image: url('{{ asset('Images/sea-horse.png') }}'), linear-gradient(135deg, #fff 0%, #e8f7fd 58%, #bdeefa 100%);">
        <section class="about-hero">
            <div class="about-hero-content">
                <h1>About <span>us</span></h1>
                <p>We build a community that makes the ocean healthy again. Together, one action at a time.</p>
                <a class="about-button" href="/contact">Contact us <span aria-hidden="true">→</span></a>
            </div>
        </section>
        <section class="about-section mission-section">
            <h1>Our Mission</h1>
            <div class="mission-grid">
                <div class="mission-card">
                    <p>Our goal is to create a large and involved community to spread awareness about the health of the ocean
                and help improve it. Everyone takes part in the health of the ocean and we want to make it healthy
                again. If you believe in our vision and projects you can help by creating an action. With actions more
                people get involved in bettering the health of the ocean. If more people belief in a future with a
                healthy ocean the sooner we can create that future.
                Help your future by creating an action right now.</p>
                    <a href="/campaigns/create" class="about-button">Start action <span aria-hidden="true">→</span></a>
                </div>
                <img class="mission-image" src="{{ asset('Images/plastic-bottle.png') }}" alt="Plastic bottle floating underwater">
            </div>
        </section>
        <section class="about-section actions-section">
            <h1>What we do</h1>
            <div class="action-cards">
                <div class="action-card">
                    <span class="action-number">1</span>
                    <h2>Raise awareness</h2>
                    <p>We show how the ocean is doing and why it matters</p>
                </div>
                <div class="action-card">
                    <span class="action-number">2</span>
                    <h2>Build a community</h2>
                    <p>People who care meet, share and support each other.</p>
                </div>
                <div class="action-card">
                    <span class="action-number">3</span>
                    <h2>Take action</h2>
                    <p>Start or join a cleanup action near you.</p>
                </div>
            </div>
            <div class="impact-metrics" aria-label="Our impact">
                <div class="impact-metric">
                    <strong>120+</strong>
                    <span>Actions started</span>
                </div>
                <div class="impact-metric">
                    <strong>1M+</strong>
                    <span>Community members</span>
                </div>
                <div class="impact-metric">
                    <strong>15 ton</strong>
                    <span>Waste collected</span>
                </div>
            </div>
            <div class="about-cta-panel">
                <div>
                    <p class="about-eyebrow">Join the movement</p>
                    <h2>Small actions create a healthier ocean.</h2>
                    <p>Find an action near you or start one with your community.</p>
                </div>
                <a class="about-button about-button-light" href="/campaigns">Explore actions <span aria-hidden="true">→</span></a>
            </div>
        </section>
    </main>

    <x-footer />
</body>

</html>
