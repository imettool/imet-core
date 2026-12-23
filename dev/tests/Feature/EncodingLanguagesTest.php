<?php

declare(strict_types=1);

/*
 * Copyright (C) 2026 European Union
 * This program is free software: you can redistribute it and/or modify it under the terms of the
 * EUROPEAN UNION PUBLIC LICENCE v. 1.2 as published by the European Union.
 * This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY; without even the implied
 * warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the EUROPEAN UNION PUBLIC LICENCE v. 1.2 for
 * further details. You should have received a copy of the EUROPEAN UNION PUBLIC LICENCE v. 1.2. along with this program.
 * If not, see <https://joinup.ec.europa.eu/collection/eupl/eupl-text-eupl-12 >.
 */

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\App;
use ImetCore\Helpers\SelectionList;
use ImetCore\Models\Imet\ImetOecm;
use ImetCore\Models\Imet\ImetV2;

uses(RefreshDatabase::class);

test('Italian can be chosen as encoding language', function (string $list, string $locale, string $label): void {
    App::setLocale($locale);

    expect(SelectionList::getList($list))
        ->toHaveKeys(['fr', 'en', 'sp', 'pt'])
        ->toHaveKey('it', $label);
})->with(['v2' => 'ImetV2_languages', 'oecm' => 'ImetOECM_languages'])
    ->with([
        'English' => ['en', 'Italian'],
        'French' => ['fr', 'Italien'],
        'Italian' => ['it', 'Italiano'],
    ]);

test('every language of the lists has a label in every locale', function (string $locale): void {
    foreach (['common', 'v2_lists', 'oecm_lists'] as $file) {
        expect(array_keys(trans('imet-core::'.$file.'.languages', [], $locale)))->toBe(['fr', 'en', 'sp', 'pt', 'it']);
    }
})->with(['en', 'fr', 'sp', 'pt', 'it']);

test('v1 cannot be encoded in Italian', function (): void {
    expect(SelectionList::getList('ImetV1_languages'))->not->toHaveKey('it');
});

test('the toggle of the creation modules uses the language list', function (string $module, string $list): void {
    $field = collect((new $module)->module_fields)->firstWhere('name', 'language');

    expect($field['type'])->toBe('toggle-'.$list);
})->with([
    'v2' => [ImetV2\Modules\Context\Create::class, 'ImetV2_languages'],
    'v2 non WDPA' => [ImetV2\Modules\Context\CreateNonWdpa::class, 'ImetV2_languages'],
    'oecm' => [ImetOecm\Modules\Context\Create::class, 'ImetOECM_languages'],
    'oecm non WDPA' => [ImetOecm\Modules\Context\CreateNonWdpa::class, 'ImetOECM_languages'],
]);
