<?php

declare(strict_types=1);

test('an error of a field inside a group links from the error summary to that field', function (): void {
    $page = visit('/')
        ->click('label:has(#contact-form-is-decision-maker-field-no-option)')
        ->click('#form-contact button[type="submit"]')
        ->click('[x-ref="errorSummary"] a[href="#contact-form-decision-maker-name-field"]');

    $page->assertScript('document.activeElement.id', 'contact-form-decision-maker-name-field')
        ->assertNoJavaScriptErrors();
});

test('a value that fails a native constraint shows the server error in the field and the error summary', function (): void {
    $page = visit('/')
        ->click('label:has(#contact-form-is-decision-maker-field-no-option)')
        ->type('#contact-form-decision-maker-email-field', 'not-an-email')
        ->click('#form-contact button[type="submit"]');

    $page->assertSeeIn('ui-field:has(#contact-form-decision-maker-email-field) ui-field-error', 'must be a valid email address')
        ->assertVisible('[x-ref="errorSummary"] a[href="#contact-form-decision-maker-email-field"]')
        ->assertNoJavaScriptErrors();
});

test('changing the value of a field removes its error from the field and the error summary', function (): void {
    $page = visit('/')
        ->click('#form-contact button[type="submit"]')
        ->assertVisible('ui-field:has(#contact-form-name-field) ui-field-error')
        ->assertVisible('[x-ref="errorSummary"] a[href="#contact-form-name-field"]');

    $page->type('#contact-form-name-field', 'Ada Lovelace')
        ->keys('#contact-form-name-field', 'Tab');

    $page->assertNotPresent('ui-field:has(#contact-form-name-field) ui-field-error')
        ->assertNotPresent('[x-ref="errorSummary"] a[href="#contact-form-name-field"]')
        ->assertNoJavaScriptErrors();
});
