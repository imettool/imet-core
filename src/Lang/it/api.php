<?php

declare(strict_types=1);

/*
 * Copyright (C) 2025 European Union
 * This program is free software: you can redistribute it and/or modify it under the terms of the
 * EUROPEAN UNION PUBLIC LICENCE v. 1.2 as published by the European Union.
 * This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY; without even the implied
 * warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the EUROPEAN UNION PUBLIC LICENCE v. 1.2 for
 * further details. You should have received a copy of the EUROPEAN UNION PUBLIC LICENCE v. 1.2. along with this program.
 * If not, see <https://joinup.ec.europa.eu/collection/eupl/eupl-text-eupl-12 >.
 */

return [
    'error_messages' => [
        'no_combination_found' => 'Nessun record trovato per la combinazione di ',
        'mismatch_wdpa_ids_years' => 'Le chiavi wdpa_ids e years non corrispondono. Il numero di chiavi di wdpa_ids deve essere uguale a quello di years!',
        'mismatch_group_ids_years' => 'Le chiavi group e years non corrispondono. Il numero di chiavi di group deve essere uguale a quello di years!',
        'something_went_wrong' => 'Controllare la querystring: qualcosa non è corretto!',
        'ids_and_years' => "wdpa_id : {0} per l'anno: {1}",
        'wdpa_ids_missing' => 'La chiave wdpa_ids è mancante o il valore non è assegnato',
        'group_ids_missing' => 'La chiave group_* è mancante o il valore non è assegnato',
        'multiple_records_found' => 'Trovati più record!',
        'no_records_found' => 'Nessun record trovato!',
        'no_protected_areas_found' => 'Nessun record trovato per le aree protette richieste!',
        'more_than_one_protected_areas_found' => 'Trovato più di un record con lo stesso ID WDPA. Aggiungere il parametro year per filtrare il record richiesto!',
        'page_not_found' => 'Pagina API non trovata',
    ],
];
