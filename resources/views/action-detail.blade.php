
<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
</head>

<style>
    * {
        font-family: 'figtree', sans-serif;
    }
    .hero-image {
        width: 100%;
        min-height: 700px;
        box-sizing: border-box;
        background-image: url('/images/background-schils.png');
        background-size: cover;
        background-position: center 15%;
        background-repeat: no-repeat;
        padding: 55px 4.5%;
    }

    .action-info {
        display: flex;
        align-items: flex-start;
        gap: 430px;
        margin-top: 32px;
    }

    .info-details {
        flex: 1;
        min-width: 0;
    }

    .info-row {
        display: grid;
        grid-template-columns: 24px 1fr auto;
        align-items: center;
        gap: 0 8px;
        margin-bottom: 8px;
    }

    .info-row img {
        width: 20px;
        height: 20px;
        object-fit: contain;
    }

    .video-image {
        width: 530px;
        height: 330px;
        object-fit: cover;
        border-radius: 5px;
    }
</style>

<x-app-layout>

    <div class="hero-image">
        <div class="header">
            <div class="flex flex-col mb-2">
                <h1 class="text-5xl text-[#003755]"><strong>Run 15KM for</strong></h1>
                <h1 class="text-5xl text-[#65D1FF]"><strong>Healthy Oceans</strong></h1>
            </div>

            <div class="mb-8 font-semibold">
                <p>Challenge yourself, get active</p>
                <p> and make a real difference for our oceans</p>
            </div>

            <div>
                <a href="" class="p-3 rounded-md bg-[#FCDA64] text-[#003755]"><strong>Join action</strong></a>
            </div>
        </div>

        <div class="action-info">
            <div class="action-info">

                <div class="info-details">

                    <h2 class="text-xl text-[#65D1FF] mb-4"><strong>About the action</strong></h2>
                <div class="mb-8">
                    <p class="text-m mb-3">
                        Challenge yourself and run 15 kilometers to make a
                    </p>

                    <p class="text-m mb-3">
                        difference for our oceans! Every kilometer helps
                    </p>

                    <p class="textsm mb-3">
                        raise awareness and support ocean conservation.

                    <p class="text-m mb-3">
                        Get moving, collect donations and help us
                    </p> create a healthier ocean for future generations.
                    </p>
                </div>


                    <h2 class="text-lg text-[#003755] font-bold mb-2">
                        Practical information
                    </h2>

                    <div class="info-row">
                        <img src="{{ asset('images/foot.png') }}">
                        <p>Distance</p>
                        <p>15KM</p>
                    </div>

                    <div class="info-row">
                        <img src="{{ asset('images/clock.png') }}">
                        <p>Time</p>
                        <p>10:00 AM</p>
                    </div>

                    <div class="info-row">
                        <img src="{{ asset('images/person.png') }}">
                        <p>Participation</p>
                        <p>Free</p>
                    </div>

                </div>

                <div>
                    <img class="video-image" src="{{ asset('images/video.png') }}">
                </div>

            </div>
        </div>

        <form method="post" enctype="multipart/form-data" action="{{}}">

            <div class="flex">
            <div class="flex flex-col gap-2 mt-8">
                <label for="firstname">Firstname</label>
                <input type="text" name="firstname" id="firstname">
            </div>

            <div class="flex flex-col gap-2 mt-8">
                <label for="lastname">Lastname</label>
                <input type="text" name="lastname" id="lastname">
            </div>
            </div>

            <div class="flex flex-col gap-2 mt-8">
                <label for="email">Email</label>
                <input type="text" name="email" id="email">
            </div>

            <div class="flex">
                <div class="flex flex-col gap-2 mt-8">
                    <label for="numberr">Number</label>
                    <input type="text" name="number" id="number">
                </div>
                <div class="flex flex-col gap-2 mt-8">
                    <label for="regio">Regio</label>
                    <input type="text" name="regio" id="regio">
                </div>
            </div>




        </form>

    </div>
</x-app-layout>
