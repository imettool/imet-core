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

    'NonWdpaPaDef' => [
        '1' => "soddisfa le definizioni di area protetta dell'IUCN e/o della CBD",
        '0' => 'soddisfa la definizione di area conservata della CBD',
    ],

    'NonWdpaDesignType' => [
        'Nazionale',
        'Regionale',
        'Internazionale',
        'Non applicabile',
    ],

    'NonWdpaTypology' => [
        '2' => 'prevalentemente o interamente marina',
        '1' => 'costiera: marina e terrestre',
        '0' => 'prevalentemente o interamente terrestre',
    ],

    'NonWdpaStatus' => [
        'Proposta',
        'Iscritta',
        'Adottata',
        'Designata',
        'Istituita',
    ],

    'OwnershipType' => [
        'state' => 'Stato',
        'communal' => 'Comunità',
        'individual_landowners' => 'Singoli proprietari terrieri',
        'for_profit_organizations' => 'Organizzazioni a scopo di lucro',
        'nonprofit_organizations' => 'Organizzazioni senza scopo di lucro',
        'joint_ownership' => 'Proprietà congiunta',
        'multiple_ownership' => 'Proprietà multipla',
        'contested' => 'Contesa',
        'not_reported' => 'Non riportato',
    ],

    'PaType' => [
        'terrestrial' => 'Terrestre',
        'marine_and_coastal' => 'Marino e costiero',
        'oecm_terrestrial' => 'Aree conservate - Terrestri',
        'oecm_marine' => 'Aree conservate - Marine',
        'icca_terrestrial' => 'Territori e aree conservati da popoli indigeni e comunità locali (ICCA) - Terrestri',
        'icca_marine' => 'Territori e aree conservati da popoli indigeni e comunità locali (ICCA) - Marini',
    ],

    'IUCNDesignation' => [
        'IA' => 'IA Riserva naturale integrale',
        'IB' => 'IB Area wilderness',
        'II' => 'II Parco nazionale',
        'III' => 'III Monumento o elemento naturale',
        'IV' => 'IV Area di gestione di HABITAT/specie',
        'V' => 'V Paesaggio marino protetto',
        'VI' => 'VI Area protetta con uso sostenibile delle risorse naturali',
        'not_reported' => 'Non riportato',
    ],

    'MarineDesignation' => [
        'Zona no-entry',
        'Zona no-take',
        'AMP multiuso - Zone cuscinetto per usi tradizionali',
        'AMP multiuso - Zone cuscinetto per attività educative e/o ricreative',
        'AMP multiuso - Altro',
        'Riserve marine',
        'Rifugi faunistici',
        'Zona di gestione della pesca',
        'Altro',
    ],

    'EcoType' => [
        'Deserto',
        'Savane',
        'Miombo',
        'Boschi radi',
        'Foresta secca',
        'Foresta tropicale',
        'Alta montagna',
        'lago / fiume',
        'Zona umida',
        'Mangrovie',
        'Costa',
        'Mare/Oceano',
    ],

    'InstitutionType' => [
        'Accademico',
        'Confessionale',
        'Indipendente',
        'ONG / associazione senza scopo di lucro',
        'Organizzazione internazionale',
        'Privato',
        'Progetto / Programma',
        'Pubblico (statale)',
        'Altro',
    ],

    'PartnershipsType' => [
        'finanziario',
        'scientifico',
        'ricerca',
        'sponsorizzazione',
        'gemellaggio',
        'competenze specialistiche',
        'fornitura di servizi',
        'concessione (es. turismo)',
        'collaborazione',
        'PPP (partenariato pubblico/privato)',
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

    'TerrestrialOrMarine' => [
        'terrestrial' => 'Terrestre',
        'marine' => 'Marino',
    ],

    'SpecialDesignation' => [
        'ASEAN Heritage Parks (ASEAN)',
        'Siti Alliance for Zero Extinction (AZE)',
        'Convenzione di Barcellona',
        'Hotspot di biodiversità',
        'Endemic Bird Areas',
        'High Biodiversity Wilderness Area',
        'Siti IUCN importanti per la biodiversità di acqua dolce',
        'Important Bird Areas (IBA)',
        'Important Plant Areas (IPA)',
        'Key Biodiversity Areas (KBA)',
        'Natura 2000',
        'Aree marine protette OSPAR',
        'Zone umide Ramsar',
        'Species Grid',
        'UNESCO MAB',
        'Siti del Patrimonio mondiale',
    ],

    'SpeciesReliability' => [
        'High' => 'Alto',
        'Medium' => 'Medio',
        'Poor' => 'Scarso',
    ],

    'DocumentedConnectivity' => [
        'no_connectivity' => 'Nessuna connettività / fortemente isolata',
        'limited_connectivity' => 'Connettività limitata (collegamenti strutturali frammentati o deboli)',
        'moderate_connectivity' => 'Connettività moderata (continuità ecologica parziale)',
        'strong_connectivity' => 'Connettività forte (rete ecologica integrata)',
    ],
    'EvidenceOfConnectivity' => [
        'no_information' => 'Nessuna informazione / non valutato',
        'only_anecdotal' => 'No, solo informazioni aneddotiche',
        'some_indications' => 'Sì, alcune indicazioni (monitoraggio limitato, osservazioni locali o studi una tantum)',
        'strong_evidence' => 'Sì, prove solide (marcatura, telemetria, studi genetici, monitoraggio a lungo termine o modelli di dispersione larvale)',
    ],
    'EvidencesListConnectivity' => [
        'habitat_mapping' => 'Mappatura degli habitat',
        'corridor_analysis' => 'Analisi dei corridoi',
        'species_monitoring' => 'Monitoraggio delle specie',
        'telemetry' => 'Studi di telemetria o marcatura',
        'genetic_studies' => 'Studi genetici',
        'marine_current_models' => 'Modelli delle correnti marine',
        'landscape_fragmentation_analysis' => 'Analisi della frammentazione del paesaggio',
        'scientific_publications' => 'Pubblicazioni scientifiche',
        'transboundary_agreements' => 'Accordi transfrontalieri',
        'ecological_knowledge' => 'Conoscenze ecologiche locali o tradizionali',
        'staff_observations' => 'Osservazioni di guardaparco / personale',
        'other' => 'Altro',
    ],
    'ConnectivityIntegrationInManagementPlan' => [
        'not_considered' => 'Non considerata',
        'mentioned_not_operationalised' => 'Menzionata ma non resa operativa',
        'partially_integrated' => 'Parzialmente integrata (protezione dei corridoi, zone cuscinetto, azioni di ripristino)',
        'fully_integrated' => 'Pienamente integrata a scala di paesaggio terrestre/marino (approccio di rete ecologica)',
    ],

    'SupportingEvidence' => [
        'no_information' => 'Nessuna informazione / non valutato',
        'only_anecdotal' => 'No, solo informazioni aneddotiche',
        'some_indicators' => 'Sì, alcune indicazioni (dati limitati o studio una tantum)',
        'strong_evidence' => 'Sì, prove solide (studi mirati / monitoraggio a lungo termine)',
    ],
    'SupportingKeyObservations' => [
        'monitoring_data' => 'Dati di monitoraggio (ecologici)',
        'scientific_study' => 'Studio / rapporto scientifico',
        'local_knowledge' => 'Conoscenze locali / tradizionali',
        'ranger_observations' => 'Osservazioni di guardaparco / personale',
        'other' => 'Altro',
    ],
    'SupportingPerceivedSpeciesChange' => [
        'many_fewer' => 'Molte meno specie / meno diversificato',
        'slightly_fewer' => 'Leggermente meno specie',
        'slightly_more' => 'Leggermente più specie / più diversificato',
        'many_more' => 'Molte più specie / molto più diversificato',
    ],
    'SupportingPerceivedSizeChange' => [
        'much_smaller' => 'Molto più piccolo',
        'slightly_smaller' => 'Leggermente più piccolo',
        'slightly_larger' => 'Leggermente più grande',
        'much_larger' => 'Molto più grande',
    ],
    'ProvisioningEvidence' => [
        'no_information' => 'Nessuna informazione / non valutato',
        'only_anecdotal' => 'No, solo informazioni aneddotiche',
        'some_indicators' => 'Sì, alcune indicazioni (dataset limitati, studio una tantum, osservazioni parziali)',
        'strong_evidence' => 'Sì, prove solide (monitoraggio a lungo termine, studi mirati, dati CPUE ripetuti)',
    ],
    'ProvisioningKeyObservations' => [
        'fisheries_monitoring' => 'Dati di monitoraggio della pesca (catture per uscita, tendenze della CPUE, misure delle taglie)',
        'scientific_reports' => "Rapporti scientifici o tecnici sulla resa della pesca in prossimità dell'AP",
        'local_knowledge' => 'Conoscenze locali / tradizionali dei pescatori sulle tendenze delle catture',
        'staff_observations' => "Osservazioni di funzionari della pesca o del personale dell'AP in prossimità dei confini",
        'market_records' => 'Registri dei mercati o dei punti di sbarco (quantità, composizione in specie)',
        'other' => 'Altro',
    ],
    'ProvisioningPerceivedCatchChange' => [
        'much_lower' => 'Molto inferiore',
        'slightly_lower' => 'Leggermente inferiore',
        'slightly_higher' => 'Leggermente superiore',
        'much_higher' => 'Molto superiore',
    ],
    'ProvisioningPerceivedSpillover' => [
        'worse' => "No, l'AMP ha chiaramente peggiorato le catture",
        'no_effect' => "L'AMP ha avuto un effetto minimo o nullo sulle catture",
        'somewhat_better' => "L'AMP ha contribuito in parte a migliorare le catture",
        'clearly_better' => "L'AMP ha chiaramente contribuito a migliorare le catture",
    ],

    'Habitats' => [
        'artificial' => 'Artificiale - piantagioni, giardini, pascoli',
        'desert' => 'Deserto – caldo, freddo, temperato',
        'forest_temperate_boreal' => 'Foresta - boreale e temperata',
        'forest_dry' => 'Foresta - subtropicale/tropicale secca',
        'forest_moist_lowland' => 'Foresta - subtropicale/tropicale umida di pianura',
        'forest_moist_montane' => 'Foresta - subtropicale/tropicale umida montana',
        'grassland_dry_moist' => 'Prateria - subtropicale/tropicale secca o umida',
        'grassland_temperate' => 'Prateria - temperata',
        'marine_coastal' => 'Marino - costiero',
        'marine_coral_reefs' => 'Marino - barriere coralline',
        'marine_intertidal' => 'Marino - intertidale',
        'marine_oceanic' => 'Marino - oceanico e oceano profondo',
        'marine_pelagic' => 'Marino - pelagico',
        'marine_subtidal' => 'Marino - subtidale',
        'rocky' => 'Aree rocciose - montagne, falesie',
        'savanna_dry' => 'Savana - secca',
        'savanna_moist' => 'Savana - umida',
        'shrubland_temperate_boreal' => 'Arbusteto - boreale e temperato',
        'shrubland_dry_moist' => 'Arbusteto - subtropicale/tropicale secco o umido',
        'shrubland_high_altitude' => 'Arbusteto - subtropicale/tropicale di alta quota',
        'swamp' => 'Palude - subtropicale/tropicale',
        'wetlands_lakes' => 'Zone umide (interne) - lago',
        'wetlands_rivers' => 'Zone umide (interne) - fiumi, torrenti, cascate',
        'wetlands_shrub' => 'Zone umide (interne) - zone umide a prevalenza di arbusti',
    ],

    'EstimatedStatus' => [
        'scarce' => 'Scarso',
        'below_optimum' => "Al di sotto dell'optimum",
        'optimum' => 'Optimum',
        'exceeding_optimum' => "Al di sopra dell'optimum",
    ],

    'EcosystemServicesImportance' => [
        'null' => null,        // need to force string keys
        '0' => 'Locale',
        '1' => 'Più ampia',
    ],

];
