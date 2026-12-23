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

    'languages' => [
        'fr' => 'Francese',
        'en' => 'Inglese',
        'sp' => 'Spagnolo',
        'pt' => 'Portoghese',
        'it' => 'Italiano',
    ],

    'ShortOrLongTerm' => [
        'short' => 'Breve termine',
        'long' => 'Lungo termine',
    ],

    'GovernanceModel' => [
        'government' => 'Governance da parte del governo',
        'shared' => 'Governance condivisa',
        'private' => 'Governance privata',
        'indigenous' => 'Governance da parte di popoli indigeni e comunità locali',
        'not_reported' => 'Non riportato',
    ],

    'SubGovernanceModel' => [
        'government' => [
            'national' => 'Ministero o agenzia federale o nazionale',
            'sub_national' => 'Ministero o agenzia subnazionale',
            'delegated' => 'Gestione delegata dal governo',
            'other' => 'Altro',
        ],
        'shared' => [
            'transboundary' => 'Governance transfrontaliera',
            'collaborative' => 'Governance collaborativa',
            'joint' => 'Governance congiunta',
            'other' => 'Altro',
        ],
        'private' => [
            'individual' => 'Singoli proprietari terrieri',
            'non_profit' => 'Organizzazione senza scopo di lucro',
            'for_profit' => 'Organizzazioni a scopo di lucro',
            'other' => 'Altro',
        ],
        'indigenous' => [
            'indigenous' => 'Popoli indigeni',
            'local_communities' => 'Comunità locali',
            'other' => 'Altro',
        ],
    ],

    'StakeholderType' => [
        'academic' => 'Accademico',
        'confessionnel' => 'Confessionale',
        'independent' => 'Indipendente',
        'ngo' => 'ONG / associazione senza scopo di lucro',
        'internat_orgs' => 'Organizzazione internazionale',
        'private' => 'Privato',
        'project' => 'Progetto / Programma',
        'public' => 'Pubblico (statale)',
        'other' => 'Altro',
    ],

    'ManagementUnique' => [
        'unique' => "Un'entità specifica",
        'multiple' => 'Una combinazione concordata di stakeholder',
    ],

    'ManagementType' => [
        'association' => 'Associazione',
        'community' => 'Comunità e gruppo indigeno',
        'private' => 'Privato',
        'faith_based' => 'Organizzazione religiosa',
        'ngo' => 'ONG',
        'public' => 'organizzazione pubblica',
        'other' => 'altro',
    ],

    'DateOfCreation' => [
        'always_existed' => 'È sempre esistito',
        'not_known' => 'Non noto',
    ],

    'PaType' => [
        'terrestrial' => 'Terrestre e/o di acqua dolce',
        'marine_and_coastal' => 'Marino',
        'mixed' => 'Parzialmente marino e terrestre (o di acqua dolce)',
    ],

    'Habitats' => [
        'artificial_water' => 'Artificiale – Acquatico',
        'artificial_land' => 'Artificiale – Terrestre',
        'caves' => 'Grotte e habitat sotterranei (non acquatici)',
        'desert' => 'Deserti',
        'forest' => 'Foresta (anche mangrovie)',
        'grasslands' => 'Praterie',
        'introduced_veget' => 'Vegetazione introdotta',
        'marine_coastal' => 'Marino costiero/sopralitorale',
        'marine_deep' => 'Fondali oceanici profondi (bentonici e demersali)',
        'marine_intertidal' => 'Marino intertidale',
        'marine_neritic' => 'Marino neritico (anche barriera corallina)',
        'marine_oceanic' => 'Marino oceanico',
        'rocky' => 'Aree rocciose (es. falesie interne, vette montane)',
        'savanna' => 'Savana',
        'shrubland' => 'Arbusteti',
        'wetlands' => 'Zone umide (interne)',
        'other' => 'Altro',
        'unknown' => 'Sconosciuto',
    ],

    'UsesCategories' => [
        'provisioning' => 'Approvvigionamento',
        'cultural' => 'Culturali',
        'regulating' => 'Regolazione',
        'supporting' => 'Supporto',
    ],

    'PopulationStatus' => [
        'scarce' => 'Scarso',
        'below_optimum' => "Al di sotto dell'optimum",
        'optimum' => 'Optimum',
        'exceeding_optimum' => "Al di sopra dell'optimum",
    ],

    'Access' => [
        'no_access' => 'Nessun accesso',
        'limited' => "Accesso limitato (esistenza di criteri o regole d'uso)",
        'open' => "Accesso libero (nessun criterio o regola d'uso) ",
    ],

    'Guidelines' => [
        'poorly_developed' => 'Linee guida e procedure poco sviluppate',
        'moderately_developed' => 'Linee guida e procedure moderatamente sviluppate',
        'well_developed' => 'Linee guida e procedure ben sviluppate',
    ],

    'Threats' => [
        'commercial_residential' => 'Commerciale e residenziale',
        'agriculture_aquaculture' => 'Agricoltura e acquacoltura',
        'energy_mining' => 'Energia ed estrazione mineraria',
        'transport_infrastructure' => 'Trasporti e infrastrutture',
        'extraction' => 'Prelievo di risorse biologiche',
        'human_disturbance' => 'Disturbo / intrusione antropica',
        'changes_natural_system' => 'Cambiamenti nel sistema naturale',
        'invasive_species' => 'Specie invasive / problematiche',
        'pollution' => 'Inquinamento',
        'geological' => 'Fenomeni geologici',
        'climate_change' => 'Cambiamento climatico ed effetti',
        'other' => 'Altre pressioni e minacce',
    ],

    'Reliability' => [
        'high' => 'Alto',
        'medium' => 'Medio',
        'poor' => 'Scarso',
    ],

];
