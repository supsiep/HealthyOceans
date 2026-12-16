<?php

return [
    'about' => [
        'title' => 'About HealthyOceans',
        'questions' => [
            [
                'question' => 'What is HealthyOceans?',
                'answer' => 'HealthyOceans is a community of people who want cleaner seas and healthier marine habitats. Here you can discover local actions and share your own ideas for protecting the ocean.',
                'link' => ['route' => 'about', 'label' => 'Read about our mission'],
            ],
            [
                'question' => 'What is the goal of HealthyOceans?',
                'answer' => 'Our goal is to help more people understand what affects ocean health and take practical steps together, from reducing everyday waste to organising a beach cleanup.',
            ],
            [
                'question' => 'How does HealthyOceans help protect the oceans?',
                'answer' => 'We give people a place to share conservation projects and invite others to help. A local group can use an action page to explain a problem, describe their plan and tell volunteers how to get involved.',
            ],
            [
                'question' => 'How can I make a difference without donating money?',
                'answer' => 'You can give your time, skills or local knowledge. Help at a cleanup, share an action with friends or ask your school or workplace to cut down on single-use plastic.',
                'link' => ['route' => 'campaigns.index', 'label' => 'Explore community actions'],
            ],
            [
                'question' => 'Who can get involved with HealthyOceans?',
                'answer' => 'You can help on your own, with family or as part of a club, school or workplace. For a particular event, ask the organiser about age, access and supervision before you go.',
            ],
            [
                'question' => 'Why is protecting our oceans important?',
                'answer' => 'The ocean helps regulate our climate and provides food and livelihoods for people around the world. Protecting coastal habitats also gives marine animals places to feed, shelter and raise their young.',
            ],
        ],
    ],
    'participation' => [
        'title' => 'Actions and participation',
        'questions' => [
            [
                'question' => 'How do I start an action?',
                'answer' => 'Log in and choose “Start action” on the Community page. Add a title and a fundraising target above €0, then submit it for review.',
                'link' => ['route' => 'campaigns.create', 'label' => 'Start an action'],
            ],
            [
                'question' => 'How do I join an action?',
                'answer' => 'Contact the organiser directly. The form does not save sign-ups or send confirmation emails.',
                'link' => ['route' => 'campaigns.index', 'label' => 'Browse actions'],
            ],
            [
                'question' => 'What types of actions can I organise?',
                'answer' => 'Try a beach or riverside cleanup, a school project to reduce plastic waste or a sponsored walk to raise awareness. Pick a goal that people in your community can help with.',
            ],
            [
                'question' => 'Do I need experience to participate in an action?',
                'answer' => 'Many tasks, such as counting litter or welcoming volunteers, are suitable for beginners. Ask the organiser which roles fit your experience and whether you need any training.',
            ],
            [
                'question' => 'Is participating in an action free?',
                'answer' => 'The website doesn’t collect participation fees. Ask the organiser about any event costs, such as equipment hire or transport.',
            ],
            [
                'question' => 'Can I join multiple actions?',
                'answer' => 'You can help with as many projects as fit your schedule. Arrange each one separately with the organiser, as the website does not track your sign-ups.',
            ],
            [
                'question' => 'Can I bring friends or family to an action?',
                'answer' => 'Check with the organiser first so they can plan for group size and equipment. If children are coming, ask about suitable tasks and adult supervision.',
            ],
            [
                'question' => 'What should I bring to a beach cleanup?',
                'answer' => 'Wear sturdy, closed-toe shoes and bring gloves, drinking water and sun protection. Ask the organiser whether you need a bucket, bags or a litter picker.',
                'link' => ['url' => 'https://coastal.ca.gov/publiced/neighborhoodcleanups.html', 'label' => 'California Coastal Commission cleanup tips'],
            ],
            [
                'question' => 'Can I leave an action after joining?',
                'answer' => 'If your plans change, tell the organiser as soon as you can. There is no online sign-up to cancel on HealthyOceans.',
            ],
            [
                'question' => 'How do I find actions near me?',
                'answer' => 'Look for local place names in action descriptions on the Community page. There’s no location filter, and the Join page shows the same location and date for every action. Confirm both with the organiser before travelling.',
                'link' => ['route' => 'campaigns.index', 'label' => 'Visit the Community page'],
            ],
        ],
    ],
    'impact' => [
        'title' => 'Environmental impact',
        'questions' => [
            [
                'question' => 'How does participating in an action help the environment?',
                'answer' => 'Removing litter from a riverbank can stop it from washing out to sea. Recording what you find can also help your community decide which sources of waste to tackle first.',
            ],
            [
                'question' => 'Can small actions really make a difference?',
                'answer' => 'Yes. Removing one plastic bag from a stream keeps it from drifting downstream. If you see the same litter regularly, ask your local group to help find out where it comes from.',
            ],
            [
                'question' => 'Why is plastic pollution harmful to marine life?',
                'answer' => 'Seabirds, turtles and fish can mistake plastic for food. Swallowed plastic can injure them or block their digestive system, making it harder to get the nutrients they need.',
                'link' => ['url' => 'https://marinedebris.noaa.gov/why-marine-debris-problem/ingestion', 'label' => 'Read about plastic and wildlife at NOAA'],
            ],
            [
                'question' => 'What can I do in my daily life to protect the oceans?',
                'answer' => 'Start with something you throw away often. Try a reusable lunch box, carry a shopping bag or choose refillable products. Keep litter out of drains and waterways, even if you live far from the sea.',
            ],
            [
                'question' => 'How should waste collected during a cleanup be disposed of?',
                'answer' => 'Take filled bags to the organiser’s collection point. Sort recyclables according to local rules and put other ordinary litter in the designated bins. Leave hazardous items for trained responders.',
            ],
        ],
    ],
    'donations' => [
        'title' => 'Donations',
        'questions' => [
            [
                'question' => 'What happens with my donation?',
                'answer' => 'The form records your donation as pending. No money changes hands.',
                'link' => ['route' => 'donate', 'label' => 'View the donation form'],
            ],
            [
                'question' => 'Can I donate every month?',
                'answer' => '“Monthly” saves your preference. It does not start a subscription or charge you.',
            ],
            [
                'question' => 'Do I need to donate to participate in actions?',
                'answer' => 'No. Your time and skills are valuable on their own. You can help organise a cleanup, sort litter or spread the word without donating money.',
            ],
            [
                'question' => 'How does my donation contribute to ocean conservation?',
                'answer' => 'You can choose marine habitat restoration, pollution reduction or wildlife protection as your preferred cause. The form records your choice without transferring funds to a project.',
            ],
            [
                'question' => 'Is there a minimum donation amount?',
                'answer' => 'The donation form accepts amounts from €1. You can support community actions without entering an amount or using the form.',
            ],
            [
                'question' => 'What payment methods are accepted?',
                'answer' => 'The website does not process payments. The iDEAL/Wero, Mastercard, Apple Pay and Visa logos on the form are for display only.',
            ],
        ],
    ],
    'organising' => [
        'title' => 'Organising actions',
        'questions' => [
            [
                'question' => 'Why does my action need to be approved?',
                'answer' => 'Only approved actions appear in the public Community list. While yours is pending, you can still see it when you log in.',
            ],
            [
                'question' => 'What happens after I submit an action?',
                'answer' => 'Your action appears in your Community list as “Under review”. The website has no built-in approval process or automatic approval date, so publication is not guaranteed.',
                'link' => ['route' => 'campaigns.index', 'label' => 'View community actions'],
            ],
            [
                'question' => 'What makes a good action description?',
                'answer' => 'Explain what you want to change and what volunteers will do. Include the date, meeting point, accessibility, equipment and a way to confirm attendance. For a cleanup, say who will provide gloves and where to take filled bags.',
            ],
            [
                'question' => 'Can I edit my action after creating it?',
                'answer' => 'You can’t edit a submitted action on the website. Check the details before submitting and email HealthyOceans if you spot a mistake later.',
                'link' => ['route' => 'contact.show', 'label' => 'Find our contact details'],
            ],
            [
                'question' => 'Can I cancel an action I organise?',
                'answer' => 'There’s no cancel button on the website. Tell participants directly, update any announcements you shared and email HealthyOceans about the listing.',
            ],
            [
                'question' => 'Can I see who has joined my action?',
                'answer' => 'HealthyOceans does not collect sign-ups or show a participant list. If you need a headcount, ask volunteers to confirm with you directly.',
            ],
            [
                'question' => 'What are my responsibilities as an action organiser?',
                'answer' => 'Plan the activity, check local requirements and explain how people can take part safely. Share any changes with volunteers and arrange where collected waste will go before a cleanup starts.',
            ],
            [
                'question' => 'What happens if an action does not meet the community guidelines?',
                'answer' => 'HealthyOceans has no published process for handling guideline concerns. If a listing seems unsafe or misleading, email the team with a link and explain what concerns you.',
                'link' => ['route' => 'contact.show', 'label' => 'Find our email address'],
            ],
        ],
    ],
    'accounts' => [
        'title' => 'Accounts and privacy',
        'questions' => [
            [
                'question' => 'Do I need an account?',
                'answer' => 'You can browse public actions without an account. Log in to start your own action.',
                'link' => ['route' => 'login', 'label' => 'Log in'],
            ],
            [
                'question' => 'How do I create an account?',
                'answer' => 'Enter your name and email address, choose and confirm a password, then select “Register”. Registration can currently fail even with valid details. If that happens, you can still browse public actions and email us for help.',
                'link' => ['route' => 'register', 'label' => 'Create an account'],
            ],
            [
                'question' => 'What should I do if I forget my password?',
                'answer' => 'Request a reset link using your account email address. Delivery depends on whether the site is set up to send email. If no link arrives, check your spam folder or email HealthyOceans for help.',
                'link' => ['route' => 'password.request', 'label' => 'Request a password reset'],
            ],
            [
                'question' => 'Can I update my personal information?',
                'answer' => 'Yes. Log in and open “My profile” to change your name or email address. You can also update your password there.',
                'link' => ['route' => 'profile.edit', 'label' => 'Open my profile'],
            ],
            [
                'question' => 'How is my personal information used?',
                'answer' => 'Your email address is used for login and password resets, and your name appears on public actions you create. The donation form saves your name and email unless you choose “Donate anonymously”. If you’re logged in, even an anonymous donation is linked to your account.',
            ],
        ],
    ],
    'safety' => [
        'title' => 'Community and safety',
        'questions' => [
            [
                'question' => 'What are the community guidelines?',
                'answer' => 'There’s no separate guidelines page at the moment. As a starting point, treat others with respect, share accurate details, ask before posting photos of people and give wildlife plenty of space.',
            ],
            [
                'question' => 'What should I do if I encounter dangerous waste during a cleanup?',
                'answer' => 'Leave sharp, hazardous or unknown items where they are and keep others away. Tell the organiser and report the location to the local authorities. If anyone is in immediate danger, call local emergency services.',
                'link' => ['url' => 'https://marinedebris.noaa.gov/marine-debris-handling-guidelines', 'label' => 'NOAA guidance on marine debris'],
            ],
            [
                'question' => 'What happens if the weather makes an outdoor action unsafe?',
                'answer' => 'Stop the activity and move to safety. If you hear thunder, go inside a substantial building or a fully enclosed hard-topped vehicle straight away. Check directly with the organiser about any change of plans.',
                'link' => ['url' => 'https://www.weather.gov/safety/lightning-tips', 'label' => 'National Weather Service lightning safety tips'],
            ],
            [
                'question' => 'How can I report inappropriate content or behaviour?',
                'answer' => 'There’s no report button on the site. Email HealthyOceans with a short description of what happened and a link to the relevant action if you have one.',
                'link' => ['route' => 'contact.show', 'label' => 'Find our contact details'],
            ],
            [
                'question' => 'How can I contact HealthyOceans?',
                'answer' => 'Email info@healthyoceans.org directly. The contact page lists this address, but its message form does not send emails.',
                'link' => ['url' => 'mailto:info@healthyoceans.org', 'label' => 'Email HealthyOceans'],
            ],
        ],
    ],
];
