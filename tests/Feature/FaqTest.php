<?php

use Dom\HTMLDocument;

it('shows all FAQ questions once with the answers initially collapsed', function () {
    $response = $this->get(route('faq'));

    $response->assertOk()->assertSeeText('Frequently Asked Questions');
    $page = HTMLDocument::createFromString($response->getContent(), LIBXML_NOERROR);
    $questions = $page->querySelectorAll('main details:not([open]) > summary');

    expect($questions)->toHaveCount(45);
    expect($page->querySelectorAll('#faq-results .faq-group:not([hidden])'))->toHaveCount(7);
    expect($page->querySelectorAll('#faq-results details:not([hidden]) .faq-answer'))->toHaveCount(45);
    expect($page->querySelector('main details details'))->toBeNull();
    expect($page->querySelector('#faq-search[type="search"][aria-controls="faq-results"]'))->not->toBeNull();
});

it('offers a filter for every FAQ topic and selects All by default', function () {
    $response = $this->get('/faq');

    $response->assertOk();
    $page = HTMLDocument::createFromString($response->getContent(), LIBXML_NOERROR);
    $selected = $page->querySelectorAll('.faq-topics button[aria-pressed="true"]');
    $topics = $page->querySelectorAll('.faq-topics button[aria-pressed="false"]');

    expect($selected)->toHaveCount(1);
    expect($selected->item(0)->textContent)->toBe('All');
    expect($topics)->toHaveCount(7);

    foreach ($topics as $topic) {
        $heading = $page->getElementById($topic->getAttribute('value'));
        expect($heading)->not->toBeNull();
        expect(trim($topic->textContent))->toBe($heading->textContent);
    }
});

it('explains sign-up and payment limits and directs guests to the right pages', function () {
    $response = $this->get(route('faq'));

    $response->assertOk()
        ->assertSeeText('does not save sign-ups or send confirmation emails')
        ->assertSeeText('does not start a subscription')
        ->assertSeeText('does not process payments')
        ->assertSee(route('campaigns.create'))
        ->assertSee(route('password.request'))
        ->assertSeeText('Still have a question?')
        ->assertSee('href="'.route('contact.show').'">Contact us', false);
});

it('links to the FAQ from the contact page', function () {
    $response = $this->get(route('contact.show'));

    $response->assertOk()
        ->assertSee('href="'.route('faq').'">FAQ page', false)
        ->assertSee('href="'.route('faq').'">Check our FAQ', false);
});
