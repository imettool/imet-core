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

use Illuminate\Support\Facades\App;
use ImetCore\Models\Species;

test('the vernacular names follow the locale, then English', function (string $locale, array $expected): void {
    App::setLocale($locale);
    $species = new Species;
    $species->setRawAttributes([
        'vernacular_names_eng' => 'gilthead',
        'vernacular_names_fra' => 'dorade royale',
        'vernacular_names_ita' => 'orata',
    ]);

    expect($species->getVernacularNames())->toBe($expected);
})->with([
    'Italian' => ['it', ['orata', 'gilthead']],
    'French' => ['fr', ['dorade royale', 'gilthead']],
    'English' => ['en', ['gilthead']],
]);

test('a species without Italian name shows the English one', function (): void {
    App::setLocale('it');
    $species = new Species;
    $species->setRawAttributes(['vernacular_names_eng' => 'Brown Bear', 'vernacular_names_ita' => null]);

    expect($species->getVernacularNames())->toBe(['Brown Bear']);
});
