<?php

/*
 * Copyright (C) 2026 European Union
 * This program is free software: you can redistribute it and/or modify it under the terms of the
 * EUROPEAN UNION PUBLIC LICENCE v. 1.2 as published by the European Union.
 * This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY; without even the implied
 * warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the EUROPEAN UNION PUBLIC LICENCE v. 1.2 for
 * further details. You should have received a copy of the EUROPEAN UNION PUBLIC LICENCE v. 1.2. along with this program.
 * If not, see <https://joinup.ec.europa.eu/collection/eupl/eupl-text-eupl-12 >.
 */

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\App;
use ImetCore\Models\Country;
use ImetCore\Models\Currency;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    App::setLocale('it');
});

test('every country has an Italian name', function (): void {
    expect(Country::query()->count())->toBeGreaterThan(0)
        ->and(Country::query()->whereNull('name_it')->orWhere('name_it', '')->pluck('iso3')->all())->toBe([]);
});

test('the country name follows the Italian locale', function (string $iso3, string $name): void {
    expect(Country::query()->findOrFail($iso3)->name)->toBe($name);
})->with([
    'plain' => ['DEU', 'Germania'],
    'with apostrophe' => ['CIV', "Costa d'Avorio"],
    'fake country' => ['AWY', 'Molto Molto Lontano'],
]);

test('every currency has an Italian name', function (): void {
    expect(Currency::query()->count())->toBeGreaterThan(0)
        ->and(Currency::query()->whereNull('name_it')->orWhere('name_it', '')->pluck('iso')->all())->toBe([]);
});

test('the currency list follows the Italian locale', function (): void {
    expect(Currency::selectionList())
        ->toHaveKey('USD', 'Dollaro statunitense')
        ->toHaveKey('XAF', "Franco CFA dell'Africa centrale");
});
