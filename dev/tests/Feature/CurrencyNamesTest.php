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
use Illuminate\Support\Facades\DB;
use ImetCore\Helpers\Database;
use ImetCore\Models\Currency;
use ImetCore\ServiceProvider;

uses(RefreshDatabase::class);

function runCurrencyNamesFix(): void
{
    (require ServiceProvider::BASE_PATH.'database/migrations/public/2026_12_23_180000_fix_swapped_currency_names.php')->up();
}

test('a new database has the currency names in the right language', function (string $locale, string $name): void {
    App::setLocale($locale);

    expect(Currency::selectionList())->toHaveKey('USD', $name);
})->with([
    'English' => ['en', 'US Dollar'],
    'French' => ['fr', 'dollar des États-Unis'],
]);

test('the migration swaps back the names of an existing database, only once', function (): void {
    $expected = Currency::query()->orderBy('iso')->get()->toArray();

    DB::table(Database::getTable(Database::COMMON_SCHEMA, 'currencies'))->update([
        'name_en' => DB::raw('name_fr'),
        'name_fr' => DB::raw('name_en'),
    ]);
    expect(Currency::query()->findOrFail('USD')->name_fr)->toBe('US Dollar');

    runCurrencyNamesFix();
    expect(Currency::query()->orderBy('iso')->get()->toArray())->toBe($expected);

    runCurrencyNamesFix();
    expect(Currency::query()->orderBy('iso')->get()->toArray())->toBe($expected);
});
