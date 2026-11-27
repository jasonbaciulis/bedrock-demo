<?php

declare(strict_types=1);

use Statamic\Facades\Antlers;
use Statamic\Facades\Form;
use Statamic\View\State\StateManager;

dataset('form fieldtypes', [
    'short_answer', 'name', 'email', 'phone', 'website', 'long_answer', 'number',
    'dropdown', 'dictionary', 'checkboxes', 'multi_choice', 'yes_no', 'upload', 'toggle',
]);

afterEach(function (): void {
    // A render outside a response leaves `{{ once }}` marked as done, so a later browser test would lose the number input script.
    StateManager::resetState();
});

/**
 * @param  array<string, mixed>  $config
 */
function renderFormField(string $fieldtype, array $config = []): string
{
    $form = Form::make('aria_test')->formFields(['fields' => [[
        'handle' => 'email',
        'field' => [
            'type' => $fieldtype,
            'display' => 'Email',
            'options' => [['key' => 'yes', 'value' => 'Yes']],
            'dictionary' => 'countries',
            ...$config,
        ],
    ]]]);

    return (string) Antlers::parse(
        '{{ form:create :in="form" js="alpine" }}{{ fields }}{{ partial:components.ui.form.field }}{{ /fields }}{{ /form:create }}',
        ['form' => $form],
        trusted: true,
    );
}

test('a form field is described by its instructions and its error', function (string $fieldtype): void {
    $html = renderFormField($fieldtype, ['instructions' => 'Use your work address.']);

    expect($html)
        ->toContain(":aria-describedby=\"['aria-test-form-email-field-instructions', '', (form.invalid('email')) && 'aria-test-form-email-field-error'].filter(Boolean).join(' ') || false");
})->with('form fieldtypes');

test('a form field without instructions or a character limit is described only by its error', function (string $fieldtype): void {
    $html = renderFormField($fieldtype);

    expect($html)
        ->toContain(":aria-describedby=\"['', '', (form.invalid('email')) && 'aria-test-form-email-field-error'].filter(Boolean).join(' ') || false");
})->with('form fieldtypes');

test('the field wrapper renders the instructions of a form field exactly once', function (string $fieldtype): void {
    $html = renderFormField($fieldtype, ['instructions' => 'Use your work address.', 'instructions_position' => 'above']);

    expect(mb_substr_count($html, 'id="aria-test-form-email-field-instructions"'))->toBe(1);
})->with('form fieldtypes');

test('the field wrapper renders a field that collects no value without a label or an error', function (string $fieldtype): void {
    $html = renderFormField($fieldtype, ['text' => 'Read this first.']);

    expect($html)
        ->not->toContain('for="aria-test-form-email-field"')
        ->not->toContain("form.invalid('email')");
})->with(['heading', 'paragraph', 'banner', 'spacer']);

test('a text field with a character limit is described by the limit', function (string $fieldtype): void {
    $html = renderFormField($fieldtype, ['character_limit' => 100]);

    expect($html)->toContain("'aria-test-form-email-field-character-limit'");
})->with(['short_answer', 'long_answer']);
