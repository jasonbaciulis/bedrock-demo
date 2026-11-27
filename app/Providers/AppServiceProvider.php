<?php

declare(strict_types=1);

namespace App\Providers;

use App\MutatorPlugins\AnnounceNewTabLinks;
use Illuminate\Support\ServiceProvider;
use JackSleight\StatamicBardMutator\Facades\Mutator;
use Statamic\Facades\Icon;
use Statamic\Forms\Fieldtypes\LongAnswer;
use Statamic\Forms\Fieldtypes\ShortAnswer;

final class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->registerStatamicIcons();
        $this->registerFormFieldConfig();

        Mutator::plugin(AnnounceNewTabLinks::class);
    }

    private function registerStatamicIcons(): void
    {
        Icon::register('heroicons', base_path('resources/svg/heroicons/outline'));
    }

    private function registerFormFieldConfig(): void
    {
        LongAnswer::appendConfigField('character_limit', [
            'display' => __('Character Limit'),
            'instructions' => __('statamic::fieldtypes.text.config.character_limit'),
            'type' => 'integer',
        ]);

        ShortAnswer::appendConfigField('autocomplete', [
            'display' => __('Autocomplete'),
            'instructions' => __('statamic::fieldtypes.text.config.autocomplete'),
            'type' => 'select',
            'clearable' => true,
            'options' => [
                'additional-name', 'address-level1', 'address-level2', 'address-level3', 'address-level4',
                'address-line1', 'address-line2', 'address-line3', 'bday', 'bday-day', 'bday-month', 'bday-year',
                'cc-additional-name', 'cc-csc', 'cc-exp', 'cc-exp-month', 'cc-exp-year', 'cc-family-name',
                'cc-given-name', 'cc-name', 'cc-number', 'cc-type', 'country', 'country-name', 'current-password',
                'email', 'family-name', 'given-name', 'honorific-prefix', 'honorific-suffix', 'language', 'name',
                'new-password', 'nickname', 'off', 'on', 'organization', 'organization-title', 'photo',
                'postal-code', 'sex', 'street-address', 'tel', 'tel-area-code', 'tel-country-code',
                'tel-extension', 'tel-local', 'tel-local-prefix', 'tel-local-suffix', 'tel-national',
                'transaction-amount', 'transaction-currency', 'url', 'username',
            ],
        ]);
    }
}
