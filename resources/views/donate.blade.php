<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donate</title>
    @vite('resources/css/app.css')
</head>
<body class="donation-page">
<main class="donation-hero" style="--donation-background: url('{{ asset('walvis2.png') }}')">
    <h1>
        <span>Help Keep Our</span><br>Oceans Healthy.</h1>

    <p> Your donation fuels real action - from restoring
        <br>marine habitats to reducing ocean pollution
        <br>and protecting marine</p>

    <form id="donation-form">

        <fieldset aria-label="Donation frequency">
            <label>
                <input type="radio" name="frequency" value="one-time" checked>
                One time
            </label>

            <label>
                <input type="radio" name="frequency" value="monthly">
                Monthly
            </label>
        </fieldset>

        <div id="donor-details">
            <div class="name-fields">
                <div>
                    <label for="first-name"> First name</label>
                    <input id="first-name" name="first_name" type="text" required>
                </div>
                <div>
                    <label for="last-name"> Last name</label>
                    <input id="last-name" name="last_name" type="text" required>
                </div>
            </div>
            <label for="email"> Email address</label>
            <input id="email" name="email" type="email" required>
        </div>

        <label for="amount">Donation amount (€)</label>
        <input id="amount" type="number" min="1" step="1">

        <label for="donate-area"> Donation area</label>
        <select id="area" name="area" required>
            <option value="">Choose a focus area</option>
            <option value="habitats">Restoring marine habitats</option>
            <option value="pollution">Reducing ocean pollution</option>
            <option value="wildlife">Protecting marine wildlife</option>
        </select>

        <label fpr="message">Message (optional)</label>
        <textarea id="message" name="message"></textarea>

        <div class="payment-and-actions">
            <div class="payment-methods">
                <p>Payment methods</p>

                <div class="payment-icons">
                    <img src="{{ asset('ideal wero logo.png') }}" alt="iDEAL / Wero">
                    <img src="{{ asset('mastercard.svg.png') }}" alt="Mastercard">
                    <img src="{{ asset('applepay.png') }}" alt="Apple Pay">
                    <img src="{{ asset('visa.png') }}" alt="Visa">
                </div>
            </div>

            <div class="donation-actions">
                <button type="submit">Donate</button>

                <label class="anonymous-toggle">
                    <input id="anonymous" name="anonymous" type="checkbox">
                    Donate anonymously
                </label>
            </div>
        </div>
    </form>
</main>

<script>
    const anonymousCheckbox = document.getElementById('anonymous');
    const donorDetails = document.getElementById('donor-details');
    const personalFields = donorDetails.querySelectorAll('input');

    anonymousCheckbox.addEventListener('change', function(){
        donorDetails.hidden = this.checked;

        personalFields.forEach(function (field){
            field.disabled = anonymousCheckbox.checked;
        });
    });

    document.getElementById('donation-form').addEventListener('submit', function (event){
        event.preventDefault();

        const amount = document.getElementById('amount').value;
        console.log('Donation amount:', amount);
    });
</script>
</body>
</html>
