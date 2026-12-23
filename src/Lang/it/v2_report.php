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

    'definitions' => 'Definizione dei termini',

    // General elements
    'general_elements' => 'Elementi generali',
    'country' => 'Paese',
    'name' => 'Nome',
    'category' => 'Categoria/e',
    'gazetting' => 'Data di istituzione',
    'surface' => 'Superficie',
    'agency' => 'Ente',
    'biome' => 'Bioma',
    'main_values_protected' => 'Principali valori per i quali sono state istituite le aree protette',
    'vision' => 'Visione',
    'mission' => 'Missione',
    'objectives' => 'Obiettivi',

    // Evaluation elements
    'evaluation_elements' => "Valutazione degli elementi del ciclo di gestione dell'area protetta",

    // Operation recommendations
    'operation_recommendations' => 'Raccomandazioni operative',

    // Planning options
    'planning_options' => 'Dalla diagnosi IMET alle opzioni di pianificazione',
    'planning_options_info' => [
        'general_info' => '<h6 class="font-bold">Dalla diagnosi IMET alle prime opzioni di pianificazione</h6>
            <p>IMET fornisce una diagnosi strutturata dei valori ecologici, delle minacce e dei processi di gestione. Questi risultati
            costituiscono la base di un semplice esercizio iniziale di pianificazione secondo la logica del Conservation Action Planning (CAP, vedi:
            <a target="_blank" href="https://www.conservationstandards.org/wp-content/uploads/2020/10/Cap20Handbook_June2007-3.pdf">https://www.conservationstandards.org/wp-content/uploads/2020/10/Cap20Handbook_June2007-3.pdf)</a>
            di The Nature Conservancy (TNC). Sebbene IMET non sostituisca il CAP, le tabelle seguenti possono essere utilizzate per
            identificare elementi prioritari, minacce e azioni per i piani di gestione, i piani di lavoro annuali e altri strumenti di pianificazione',
    ],

    'annexes' => 'Allegati',
    'forest_cover' => 'Copertura forestale',
    'total_carbon' => 'Carbonio totale',
    'agricultural_pressure' => 'Pressione agricola',
    'forest_cover_percent' => 'Perdita e guadagno di foresta',
    'forest_loss' => 'Perdita di foresta',
    'forest_gain' => 'Guadagno di foresta',
    'min' => 'Min.',
    'max' => 'Max.',
    'mean' => 'Media',
    'std_dev' => 'Dev. std.',
    'sum' => 'Somma',
    'protected_area' => 'Area protetta.',
    'unprotected_buffer' => 'Buffer non protetto di 10 km',

    'ManagementContext' => [
        'title' => 'Contesto di gestione (elementi chiave della gestione)',
        'fields' => [
            'key_species' => 'Specie chiave',
            'habitats' => 'Habitat terrestri e marini - land-cover, land-change e land-take',
            'climate_change' => 'Valori chiave sensibili al cambiamento climatico',
            'ecosystem_services' => 'Servizi ecosistemici',
            'threats' => 'Minacce',
        ],
    ],

    'ManagementEffectivenessAnalysis' => [
        'title' => "Analisi dell'efficacia della gestione (analisi + analisi SWOT)",
        'fields' => [
            'strengths' => 'Punti di forza',
            'weaknesses' => 'Punti di debolezza',
            'opportunities' => 'Opportunità',
            'threats' => 'Minacce',
        ],
        'characteristics_elements' => "Elementi caratteristici dell'area protetta sotto forma di esercizio SWOT",
    ],

    'OperatingRecommendations' => [
        'title' => 'Raccomandazioni operative',
    ],

    'KeyQuestions' => [
        'title' => 'Domande chiave',
        'fields' => [
            'priorities' => 'Quali sono le vostre priorità di gestione/governance?',
            'minimum_budget' => "Qual è il budget operativo minimo per garantire la conservazione dei valori e dell'importanza della vostra area protetta?",
            'additional_funding' => "In caso di finanziamenti aggiuntivi per la gestione dell'area protetta, quali azioni vorreste intraprendere e per quanto tempo?",
        ],
    ],

    // Planning Options: Table A
    'KeyConservationElements' => [
        'title' => 'Tabella A. Elementi chiave di conservazione (KCE), attributi e servizi',
        'fields' => [
            'num_kce' => 'N.',
            'kces' => 'Elementi chiave di conservazione (KCE)',
            'targets_and_es' => 'Target secondari e servizi ecosistemici primari',
            'kea' => 'Attributi ecologici chiave (KEA)',
            'threats' => 'Minacce',
            'note' => 'Note / Giustificazione',
        ],
        'module_info' => "La tabella A aiuta gli utenti IMET a passare dalla diagnosi alla pianificazione, identificando gli elementi ecologici
            più importanti dell'area protetta, i servizi che forniscono, le loro caratteristiche essenziali e le minacce su cui
            intervenire. Ogni colonna svolge un ruolo specifico nello strutturare le prime decisioni di pianificazione.",
        'definitions' => [
            'kces' => '<span class="font-bold italic">Elementi chiave di conservazione (KCE)</span>: elementi ecologici prioritari (ecosistemi, habitat, specie ombrello) che devono essere conservati. Determinano la direzione principale delle azioni di conservazione nell\'area protetta',
            'targets_es' => '<span class="font-bold italic">Target secondari e servizi ecosistemici primari</span>: valori e servizi collegati al KCE attraverso l\'approccio delle specie ombrello, per cui proteggere il KCE significa proteggere anche le specie, gli habitat e i servizi ecosistemici associati',
            'kea' => '<span class="font-bold italic">Attributi ecologici chiave (KEA)</span>: caratteristiche essenziali (superficie, composizione, struttura, dimensione della popolazione) che definiscono l\'integrità del KCE. I KEA indicano ciò che deve essere mantenuto, monitorato e migliorato.',
            'threats' => '<span class="font-bold italic">Minacce</span>: pressioni che incidono direttamente sul KCE e sui suoi KEA (es. bracconaggio, deforestazione, estrazione mineraria). Includere solo le minacce che hanno un impatto reale e misurabile.',
        ],
    ],

    // Planning Options: Table B
    'ThreatsAffectingKCEs' => [
        'title' => 'Tabella B. Minacce che incidono sugli elementi chiave di conservazione',
        'fields' => [
            'threat' => 'Minacce',
            'kce1' => 'KCE 1',
            'kce2' => 'KCE 2',
            'kce3' => 'KCE 3',
            'kce4' => 'KCE 4',
            'kce5' => 'KCE 5',
            'kce6' => 'KCE 6',
            'kce7' => 'KCE 7',
            'kce8' => 'KCE 8',
            'kce9' => 'KCE 9',
            'kce10' => 'KCE 10',
            'impact' => "Valutazione dell'impatto della minaccia",
        ],
        'module_info' => "La tabella B mostra come ciascuna minaccia incide su ogni KCE ed evidenzia dove la gestione dovrebbe concentrare i primi sforzi.
             Collocando le minacce nella prima colonna e indicandone l'impatto sui diversi KCE, la matrice offre una rapida
             panoramica visiva degli elementi di conservazione più esposti e delle pressioni più critiche. Questo passaggio identifica
             le minacce che richiedono per prime l'attenzione della gestione e funge da ponte diretto verso la definizione dei
             miglioramenti necessari e delle attività prioritarie nella tabella C",
        'definitions' => [
            'threats' => '<span class="font-bold italic">Minacce</span>: pressioni o attività umane che incidono negativamente sugli elementi chiave di conservazione (KCE).',
            'kce' => '<span class="font-bold italic">KCE 1–10</span>: colonne utilizzate per indicare se ciascuna minaccia incide sul KCE corrispondente e con quale intensità. ',
        ],
        'ratingLegend' => [
            'impact' => [
                '0' => 'Nessuna minaccia o minaccia troppo bassa per essere considerata',
                '1' => 'Minaccia bassa',
                '2' => 'Minaccia media',
                '3' => 'Minaccia alta',
                '4' => 'Minaccia molto alta',
            ],
        ],
    ],

    // Planning Options: Table C
    'InitialPlanningOptions' => [
        'title' => 'Prime opzioni di pianificazione (tabella di transizione IMET → CAP)',
        'fields' => [
            'conservation_goal' => 'Obiettivo di conservazione (lungo termine)',
            'kea' => 'KEA (attributi da mantenere)',
            'main_threat' => 'Principali minacce da affrontare',
            'improvement' => 'Miglioramenti necessari',
            'activities' => 'Attività (anno prioritario n.)',
            'indicators' => 'Indicatori di monitoraggio',
        ],
        'module_info' => "La tabella C traduce la diagnosi IMET in azioni pratiche di conservazione. Partendo dall'obiettivo di conservazione a lungo termine
            di ciascun elemento chiave di conservazione (KCE), l'utente identifica gli attributi ecologici da mantenere
            e le principali minacce che ostacolano tale obiettivo. Determina poi i miglioramenti necessari per affrontare queste minacce.
            L'analisi orienta quindi la scelta delle attività prioritarie, ossia quelle che hanno maggiori probabilità di ridurre le minacce e rafforzare
            l'integrità del KCE. Infine, vengono definiti semplici indicatori di monitoraggio per seguire i progressi e valutare l'efficacia
            di queste attività. La tabella C fornisce pertanto un collegamento operativo diretto tra i risultati IMET e una pianificazione
            della gestione attuabile",
        'definitions' => [
            'conservation_goal' => '<span class="font-bold italic">Obiettivo di conservazione (lungo termine)</span>: la condizione futura desiderata dell\'elemento chiave di conservazione (KCE) che la gestione mira a raggiungere o mantenere.',
            'kea' => '<span class="font-bold italic">KEA (attributi da mantenere)</span>: le caratteristiche ecologiche essenziali del KCE che devono essere preservate (es. superficie, struttura, dimensione della popolazione).',
            'threats' => '<span class="font-bold italic">Principali minacce da affrontare</span>: le pressioni specifiche che impediscono il raggiungimento dell\'obiettivo di conservazione.',
            'improvements' => '<span class="font-bold italic">Miglioramenti necessari</span>: i cambiamenti necessari nella gestione, nelle condizioni o nella governance per ridurre le minacce e mantenere i KEA',
            'activities' => '<span class="font-bold italic">Attività prioritarie (1–2 anni)</span>: le principali azioni a breve termine che contribuiscono direttamente a ridurre le minacce e a realizzare i miglioramenti.',
            'monitoring' => '<span class="font-bold italic">Indicatori di monitoraggio</span>: variabili semplici e misurabili utilizzate per seguire i progressi verso l\'obiettivo di conservazione e l\'efficacia delle attività.',
        ],
    ],

];
