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

use ImetCore\Helpers\SelectionList;
use ImetCore\Models\Imet\ImetV2\Modules\Context\Governance;

test('a list without keys is read with its texts as keys', function (string $listType, string $translation): void {
    $texts = trans($translation);

    expect($texts)->toBeList()
        ->and(SelectionList::getList($listType))->toBe(array_combine($texts, $texts))
        ->and(SelectionList::CacheListInSession($listType))->toBe(array_combine($texts, $texts));
})->with([
    'v1' => ['ImetV1_SpeciesReliability', 'imet-core::v1_lists.SpeciesReliability'],
    'v2' => ['ImetV2_InstitutionType', 'imet-core::v2_lists.InstitutionType'],
    'input type' => ['toggle-ImetV2_NonWdpaStatus', 'imet-core::v2_lists.NonWdpaStatus'],
]);

test('a list with keys is read as it is defined', function (string $listType, string $translation): void {
    expect(SelectionList::getList($listType))->toBe(trans($translation));
})->with([
    'v2 ownership' => ['ImetV2_OwnershipType', 'imet-core::v2_lists.OwnershipType'],
    'v2 numeric keys' => ['ImetV2_EcosystemServicesImportance', 'imet-core::v2_lists.EcosystemServicesImportance'],
    'oecm nested' => ['ImetOECM_SubGovernanceModel', 'imet-core::oecm_lists.SubGovernanceModel'],
]);

test('a list not defined by the package is read from modular-forms', function (): void {
    expect(SelectionList::getList('yes_no'))->toHaveKeys(['true', 'false']);
});

test('the v2 governance import keeps the texts of the predefined lists and drops the others', function (): void {
    $record = Governance::upgradeModule([
        'InstitutionType' => trans('imet-core::v2_lists.InstitutionType')[1],
        'PartnershipsType1' => trans('imet-core::v2_lists.PartnershipsType')[2],
        'PartnershipsType2' => 'Not in the list',
        'PartnershipsType3' => null,
    ]);

    expect($record['InstitutionType'])->toBe(trans('imet-core::v2_lists.InstitutionType')[1])
        ->and($record['PartnershipsType1'])->toBe(trans('imet-core::v2_lists.PartnershipsType')[2])
        ->and($record['PartnershipsType2'])->toBeNull()
        ->and($record['PartnershipsType3'])->toBeNull();
});

test('the v2 governance import checks the values of a JSON array one by one', function (string $imported, ?string $expected): void {
    $record = Governance::upgradeModule([
        'InstitutionType' => $imported,
        'PartnershipsType1' => null,
        'PartnershipsType2' => null,
        'PartnershipsType3' => null,
    ]);

    expect($record['InstitutionType'])->toBe($expected);
})->with([
    'all in the list' => ['["Academic","NGO / ASBL"]', '["Academic","NGO / ASBL"]'],
    'some not in the list' => ['["Not in the list","Academic"]', '["Academic"]'],
    'not an array' => ['1', null],
]);
