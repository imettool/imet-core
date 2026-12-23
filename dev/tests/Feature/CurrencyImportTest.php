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
use Illuminate\Support\Facades\DB;
use ImetCore\Helpers\Database;
use ImetCore\Models\Imet\Imet;
use ImetCore\Models\Imet\ImetOecm;
use ImetCore\Models\Imet\ImetV1;
use ImetCore\Models\Imet\ImetV2;

uses(RefreshDatabase::class);

function createCurrencyForm(string $version): int
{
    $schema = $version === Imet::IMET_OECM ? Database::OECM_SCHEMA : Database::IMET_SCHEMA;

    return (int) DB::table(Database::getTable($schema, 'forms'))
        ->insertGetId(['version' => $version, 'Year' => 2023], 'FormID');
}

/**
 * Older versions had the English and French currency names swapped: the assessments (and their JSON) store the ISO code
 * only, so the import must neither depend on the names nor change the code.
 */
test('the import of an old JSON keeps the currency ISO code', function (string $version, string $form, string $module, string $currency): void {
    $form_id = createCurrencyForm($version);

    $imported = $form::importModules([$module::getShortClassName() => [['Currency' => $currency]]], $form_id, '2.13.14');

    expect($imported)->toBe([$module::getShortClassName()])
        ->and($module::query()->where('FormID', $form_id)->pluck('Currency')->all())->toBe([$currency]);
})->with([
    'v1 CTX resources' => [Imet::IMET_V1, ImetV1\Imet::class, ImetV1\Modules\Context\FinancialResources::class],
    'v1 CTX available' => [Imet::IMET_V1, ImetV1\Imet::class, ImetV1\Modules\Context\FinancialAvailableResources::class],
    'v1 CTX budget lines' => [Imet::IMET_V1, ImetV1\Imet::class, ImetV1\Modules\Context\FinancialResourcesBudgetLines::class],
    'v1 CTX partners' => [Imet::IMET_V1, ImetV1\Imet::class, ImetV1\Modules\Context\FinancialResourcesPartners::class],
    'v2 CTX resources' => [Imet::IMET_V2, ImetV2\Imet::class, ImetV2\Modules\Context\FinancialResources::class],
    'v2 CTX available' => [Imet::IMET_V2, ImetV2\Imet::class, ImetV2\Modules\Context\FinancialAvailableResources::class],
    'v2 CTX budget lines' => [Imet::IMET_V2, ImetV2\Imet::class, ImetV2\Modules\Context\FinancialResourcesBudgetLines::class],
    'v2 CTX partners' => [Imet::IMET_V2, ImetV2\Imet::class, ImetV2\Modules\Context\FinancialResourcesPartners::class],
    'oecm CTX resources' => [Imet::IMET_OECM, ImetOecm\Imet::class, ImetOecm\Modules\Context\FinancialResources::class],
])->with(['USD', 'MAD']);

test('the v2 import sets the currency of CTX 3.2.1 in the related modules', function (): void {
    $form_id = createCurrencyForm(Imet::IMET_V2);
    $modules = [
        ImetV2\Modules\Context\FinancialAvailableResources::class,
        ImetV2\Modules\Context\FinancialResourcesBudgetLines::class,
        ImetV2\Modules\Context\FinancialResourcesPartners::class,
    ];

    ImetV2\Imet::importModules([
        'FinancialResources' => [['Currency' => 'USD']],
        'FinancialAvailableResources' => [['BudgetType' => 'total']],
        'FinancialResourcesBudgetLines' => [['Currency' => null, 'Line' => 'fuel']],
        'FinancialResourcesPartners' => [['Currency' => 'EUR', 'Partner' => 'WWF']],
    ], $form_id, '2.13.14');

    foreach ($modules as $module) {
        expect($module::query()->where('FormID', $form_id)->pluck('Currency')->all())->toBe(['USD']);
    }
});
