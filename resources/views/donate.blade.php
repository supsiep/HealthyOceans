<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donate</title>
    @vite('resources/css/app.css')
</head>
<body class="donation-page">

<h1>Help keep our oceans healthy</h1>

<form id="donation-form">

    <label for="amount">Donation amount (€)</label>
    <input id="amount" type="number" min="1" step="1">

    <div id="donor-details">
        <label for="first-name"> First name</label>
        <input id="first-name" name="first_name" type="text" required>

        <label for="last-name"> Last name</label>
        <input id="last-name" name="last_name" type="text" required>

        <label for="email"> Email adress</label>
        <input id="email" name="email" type="email" required>
    </div>

    <label for="donate-area"> Donation area</label>
    <select id="area" name="area" required>
        <option value="">Choose a focus area</option>
        <option value="habitats">Restoring marine habitats</option>
        <option value="pollution">Reducing ocean pollution</option>
        <option value="wildlife">Protecting marine wildlife</option>
    </select>

    <label fpr="message">Message (optional)</label>
    <textarea id="message" name="message"></textarea>

    <label> <input id="anonymous" name="anonymous" type="checkbox"> Donate anonymously</label>

    <button type="submit">Donate</button>

    <fieldset>
        <legend>Donation frequency</legend>

        <label>
            <input type="radio" name="frequency" value="one-time" checked>
            One time
        </label>

        <label>
            <input type="radio" name="frequency" value="monthly">
            Monthly
        </label>
    </fieldset>
</form>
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
