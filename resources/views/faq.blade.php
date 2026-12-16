<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Find ways to protect the ocean, take part in community actions, organise a cleanup and stay safe.">
    <title>FAQ | Healthy Oceans</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans">
    <x-header />

    <main class="faq-page">
        <section class="faq-hero">
            <h1>Frequently Asked Questions</h1>
            <p>Everything you need to know about getting involved and protecting our oceans.</p>
        </section>

        <div class="faq-content">
            <div class="faq-directory">
                <label class="faq-search">
                    <span class="sr-only">Search frequently asked questions and answers</span>
                    <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <circle cx="10" cy="10" r="7" />
                        <path d="m15 15 6 6" />
                    </svg>
                    <input id="faq-search" type="search" placeholder="Search questions or answers..." aria-controls="faq-results">
                </label>

                <div class="faq-topics" role="group" aria-label="Filter questions by topic">
                    <button type="button" value="" aria-pressed="true" aria-controls="faq-results">All</button>
                    @foreach (config('faq') as $id => $category)
                        <button type="button" value="faq-{{ $id }}" aria-pressed="false" aria-controls="faq-results">
                            {{ $category['title'] }}
                        </button>
                    @endforeach
                </div>

                <div class="faq-feedback">
                    <p id="faq-status" role="status" class="sr-only"></p>
                    <button id="faq-clear" type="button" hidden>Clear search</button>
                </div>

                <div id="faq-results">
                    @foreach (config('faq') as $id => $category)
                        <section class="faq-group" aria-labelledby="faq-{{ $id }}">
                            <h2 id="faq-{{ $id }}">{{ $category['title'] }}</h2>
                            @foreach ($category['questions'] as $item)
                                <details class="faq-item">
                                    <summary>
                                        {{ $item['question'] }}
                                        <svg aria-hidden="true" width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m4 7 6 6 6-6" />
                                        </svg>
                                    </summary>
                                    <div class="faq-answer">
                                        <p>{{ $item['answer'] }}</p>
                                        @isset($item['link'])
                                            <a href="{{ $item['link']['url'] ?? route($item['link']['route']) }}">
                                                {{ $item['link']['label'] }} <span aria-hidden="true">→</span>
                                            </a>
                                        @endisset
                                    </div>
                                </details>
                            @endforeach
                        </section>
                    @endforeach
                </div>
            </div>

            <section class="faq-contact">
                <h2>Still have a question?</h2>
                <p>We reply within 2 working days.</p>
                <a href="{{ route('contact.show') }}">Contact us <span aria-hidden="true">→</span></a>
            </section>
        </div>
    </main>

    <x-footer />
</body>
</html>
