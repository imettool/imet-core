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

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use ImetCore\Middleware\SetLocale;
use Symfony\Component\HttpFoundation\Response;

function requestWithLang(?string $lang): void
{
    new SetLocale()->handle(
        Request::create('/', 'GET', $lang === null ? [] : ['lang' => $lang]),
        fn (): Response => new Response,
    );
}

test('every language of the selector can be activated and is kept in session', function (): void {
    foreach (array_keys(trans('imet-core::common.languages')) as $lang) {
        requestWithLang($lang);
        expect(App::getLocale())->toBe($lang);

        App::setLocale('en');
        requestWithLang(null);
        expect(App::getLocale())->toBe($lang);
    }

    expect(Session::get('locale'))->toBe('it');
});

test('an unknown language is ignored', function (string $lang): void {
    requestWithLang('it');
    requestWithLang($lang);

    expect(App::getLocale())->toBe('it')
        ->and(Session::get('locale'))->toBe('it');
})->with(['xx', 'es', 'IT', '']);
