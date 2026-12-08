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

    <main>
        <section class="profile-action-section">
            <div class="profile-content">
                <h2 class="profile-h2">Your actions</h2>
            </div>
        </section>
    </main>

    <x-footer></x-footer>
</body>
</html>
