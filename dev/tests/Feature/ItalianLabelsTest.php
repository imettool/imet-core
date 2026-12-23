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
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Blade;

test('the Italian labels are available to both PHP and JavaScript', function (string $key, string $label): void {
    Artisan::call('view:clear');    // "@translations" writes the labels in the compiled view
    App::setLocale('it');

    expect(trans($key))->toBe($label)
        ->and(Blade::render('@translations'))->toContain(json_encode($label, JSON_THROW_ON_ERROR));
})->with([
    'modular-forms' => ['modular-forms::common.cancel_modifications', 'annulla modifiche'],
    'imet-core' => ['imet-core::common.switch_language', 'Cambia la lingua corrente in'],
]);
