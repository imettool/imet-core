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

use ImetCore\Models\Imet\Imet;
use ImetCore\Services\Scores\ImetScores;
use ImetCore\Services\Scores\OecmScores;

test('the synthetic indicator of the scores has a label in every language', function (string $scores, string $version, string $locale, string $label): void {
    expect($scores::get_scores_labels($version, $locale)['synthetic_indicator'])->toBe($label);
})->with([
    'v2' => [ImetScores::class, Imet::IMET_V2],
    'oecm' => [OecmScores::class, Imet::IMET_OECM],
])->with([
    ['en', 'Synthetic Indicator'],
    ['fr', 'Indicateur synthétique'],
    ['sp', 'Indicador sintético'],
    ['pt', 'Indicador sintético'],
    ['it', 'Indicatore sintetico'],
]);
