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
    'variability' => 'Variabilità',
    'scaling_up' => 'Scaling up',
    'conclusions' => 'Conclusioni',
    'title' => 'Rapporto di analisi scaling up per ',
    'average_contribution_management' => 'Contributo medio degli elementi del ciclo di gestione',
    'governance_management' => 'Governance e gestione',
    'key_conservation_elements' => 'Elementi chiave di conservazione',
    'climate_change_ecosystem' => 'Cambiamento climatico e servizi ecosistemici',
    'comments' => 'Commenti',
    'comment_entire_section' => "Aggiungi commenti per l'intera sezione",
    'scaling_legend' => 'Visualizzazione dei valori per categorie',
    'add_analysis' => "Aggiungi all'analisi",
    'error_wrong' => 'Si è verificato un errore',
    'error_connection' => 'Qualcosa è andato storto, controllare la connessione Internet.',
    'average_explained' => "* Media calcolata sull'insieme delle aree protette che partecipano all'esercizio di scaling up",
    'ranking_rescaled_indicators' => 'Classifica degli indicatori riscalati a 0-100',
    'ranking_info_indicators' => "* I punteggi nel pop-up rappresentano il contributo all'indicatore sintetico",
    'average_protected_areas' => '* Senza AP selezionate, i punteggi sono la media di tutte le AP. Con AP selezionate, i punteggi medi si riferiscono alle AP selezionate.',
    'source' => 'Fonte',
    'download_files' => 'Scarica',
    'custom_names' => 'Nomi delle aree protette',
    'apply' => 'Applica',
    'no_value' => 'Nessun valore',
    'to' => 'a',
    'less_or_equal_to_zero' => 'Minore o uguale a 0',
    'size_of_square' => 'La dimensione del quadrato è proporzionale alla somma di output e outcome',
    'select_all' => 'Seleziona tutto',
    'reset' => 'Reimposta',
    'more_than_one_file' => 'Non è possibile scaricare un solo file',
    'navigation_menu' => 'Menu di navigazione',
    'name' => 'Nome',
    'category' => 'Categoria',
    'short_name' => 'Codice colore e nome breve',
    'add_choices' => 'Aggiungi scelte',
    'add_all' => 'Aggiungi tutto',
    'close' => 'Chiudi',
    'remove_all' => 'Rimuovi tutto',
    'average' => 'Media',
    'sections' => [
        'first' => 'Localizzazione delle aree protette selezionate',
        'second' => 'Informazioni generali sulle aree protette',
        'third' => 'Elementi chiave di conservazione',
        'fourth' => 'Punteggi complessivi di efficacia della gestione',
        'fifth' => 'Raggruppamento',
        'sixth' => 'Analisi per elementi del ciclo di gestione',
        'seventh' => "Confronto di un'area protetta all'interno di una rete di aree protette",
        'eighth' => 'Sintesi delle analisi di gestione',
        'ninth' => 'Informazioni digitali per le aree protette',
        'list_of_names' => 'Elenco delle aree protette',
    ],
    'element_diagrams' => [
        'context' => [
            'main' => [
                'header' => '6.1 Contesto di gestione',
                'title' => '6.1.1 Punteggi complessivi del contesto di gestione',
                'radar' => '6.1.1.3 Visualizzazione radar degli indicatori del contesto di gestione',
                'ranking' => '6.1.1.1 Classifica degli indicatori del contesto di gestione',
                'average_contribution' => '6.1.1.2 Contributo medio e variabilità degli indicatori del contesto di gestione',
                'datatable' => '6.1.1.4 Tabella dei dati degli indicatori del contesto di gestione',
            ],
            'context_value_and_importance' => [
                'title' => '6.1.2 Sotto-indicatori di Valore e importanza (tutti gli indicatori riscalati a 0-100)',
                'radar' => '6.1.2.3 Visualizzazione radar dei sotto-indicatori di Valore e importanza',
                'ranking' => '6.1.2.1 Classifica dei sotto-indicatori di Valore e importanza',
                'average_contribution' => '6.1.2.2 Contributo medio e variabilità dei sotto-indicatori di Valore e importanza',
                'datatable' => '6.1.2.4 Tabella dei dati dei sotto-indicatori di Valore e importanza',
                'datatable_average' => 'Sotto-indicatori di Valore e importanza',
            ],
        ],
        'threats' => [
            'threats' => [
                'title' => '6.1.3 Indicatore delle minacce',
                'radar' => '6.1.3.3 Visualizzazione radar dei sotto-indicatori delle minacce per ciascuna area protetta',
                'ranking' => '6.1.3.1 Contributo medio di ciascuna categoria di minaccia al livello complessivo delle minacce',
                'average_contribution' => '6.1.3.2 Punteggio medio e variabilità dei sotto-indicatori delle categorie di minacce',
                'datatable' => '6.1.3.4 Classifica delle categorie di minacce (sotto-indicatori)',
            ],
        ],
        'planning' => [
            'main' => [
                'header' => '6.2 Pianificazione',
                'radar' => '6.2.3 Visualizzazione radar degli indicatori di Pianificazione',
                'ranking' => '6.2.1 Classifica degli indicatori di Pianificazione',
                'average_contribution' => '6.2.2 Punteggio medio e variabilità degli indicatori di Pianificazione',
                'datatable' => '6.2.4 Tabella dei dati degli indicatori di Pianificazione',
            ],
        ],
        'inputs' => [
            'main' => [
                'header' => '6.3 Input',
                'radar' => '6.3.3 Visualizzazione radar degli indicatori di Input',
                'ranking' => '6.3.1 Classifica degli indicatori di Input',
                'average_contribution' => '6.3.2 Contributo medio e variabilità degli indicatori di Input',
                'datatable' => '6.3.4 Tabella dei dati degli indicatori di Input',
            ],
        ],
        'process' => [
            'process_sub_indicators' => [
                'header' => '6.4 Processi',
                'title' => '6.4.1 Sei sotto-elementi dei Processi',
                'radar' => '6.4.1.3 Visualizzazione radar dei sotto-elementi dei Processi',
                'ranking' => '6.4.1.1 Classifica dei sotto-elementi dei Processi',
                'average_contribution' => '6.4.1.2 Punteggio medio e variabilità dei sotto-elementi dei Processi',
                'datatable' => '6.4.1.4 Tabella dei dati dei sotto-elementi dei Processi',
            ],
            'process_internal_management_systems_processes' => [
                'title' => 'PR A: Sistemi e processi di gestione interni',
                'radar' => 'Visualizzazione radar dei Sistemi e processi di gestione interni',
                'ranking' => 'Classifica dei Sistemi e processi di gestione interni',
                'average_contribution' => 'Punteggio medio e variabilità degli indicatori dei Sistemi e processi di gestione interni',
                'datatable' => 'Tabella dei dati dei Sistemi e processi di gestione interni',
                'datatable_average' => 'Sistemi e processi di gestione interni',
            ],
            'process_management_protection_values' => [
                'title' => 'PR B: Gestione / Protezione dei valori',
                'radar' => 'Visualizzazione radar della Gestione / Protezione dei valori',
                'ranking' => 'Classifica della Gestione / Protezione dei valori',
                'average_contribution' => 'Punteggio medio e variabilità degli indicatori di Gestione/Protezione dei valori',
                'datatable' => 'Tabella dei dati della Gestione / Protezione dei valori',
                'datatable_average' => 'Gestione / Protezione dei valori',
            ],
            'process_stakeholders_relationships' => [
                'title' => 'PR C: Relazioni con gli stakeholder',
                'radar' => 'Visualizzazione radar delle Relazioni con gli stakeholder',
                'ranking' => 'Classifica delle Relazioni con gli stakeholder',
                'average_contribution' => 'Punteggio medio e variabilità degli indicatori delle Relazioni con gli stakeholder',
                'datatable' => 'Tabella dei dati delle Relazioni con gli stakeholder',
                'datatable_average' => 'Relazioni con gli stakeholder',
            ],
            'process_tourism_management' => [
                'title' => 'PR D: Gestione del turismo',
                'ranking' => 'Classifica della Gestione del turismo',
                'average_contribution' => 'Punteggio medio e variabilità degli indicatori di Gestione del turismo',
                'datatable' => 'Tabella dei dati della Gestione del turismo',
                'datatable_average' => 'Gestione del turismo',
            ],
            'process_monitoring_and_research' => [
                'title' => 'PR E: Monitoraggio e ricerca',
                'ranking' => 'Classifica di Monitoraggio e ricerca',
                'average_contribution' => 'Punteggio medio e variabilità degli indicatori di Monitoraggio e ricerca',
                'datatable' => 'Tabella dei dati di Monitoraggio e ricerca',
                'datatable_average' => 'Monitoraggio e ricerca',
            ],
            'process_effects_of_climate_change' => [
                'title' => 'PR F: Gestione degli effetti del cambiamento climatico e dei servizi ecosistemici',
                'ranking' => 'Classifica degli indicatori di Gestione degli effetti del cambiamento climatico e dei servizi ecosistemici',
                'average_contribution' => 'Punteggio medio e variabilità degli indicatori di Gestione degli effetti del cambiamento climatico e dei servizi ecosistemici',
                'datatable' => 'Tabella dei dati di Gestione degli effetti del cambiamento climatico e dei servizi ecosistemici',
                'datatable_average' => 'Gestione degli effetti del cambiamento climatico e dei servizi ecosistemici',
            ],

        ],
        'outputs' => [
            'main' => [
                'header' => '6.5 Output',
                'radar' => '6.5.3 Visualizzazione radar degli indicatori di Output',
                'ranking' => '6.5.1 Classifica degli indicatori di Output',
                'average_contribution' => '6.5.2 Punteggio medio e variabilità degli indicatori di Output',
                'datatable' => '6.5.4 Tabella dei dati degli indicatori di Output',
            ],
        ],
        'outcomes' => [
            'main' => [
                'header' => '6.6 Outcome',
                'radar' => '6.6.3 Visualizzazione radar degli indicatori di Outcome',
                'ranking' => '6.6.1 Classifica degli indicatori di Outcome',
                'average_contribution' => '6.6.2 Punteggio medio e variabilità degli indicatori di Outcome',
                'datatable' => '6.6.4 Tabella dei dati degli indicatori di Outcome',
            ],
        ],
    ],
    'general_info' => [
        'country' => 'Paesi',
        'network' => 'Rete di',
        'transbondary_name' => "Nome dell'area transfrontaliera - Paesaggio",
        'category_protected_area' => 'Categoria/e di aree protette',
        'main_values' => 'Principali valori della rete – area transfrontaliera - paesaggio',
        'total_surface_protected' => 'Superficie totale delle aree protette',
        'total_surface_landscape' => 'Superficie totale del paesaggio',
        'agency' => 'Ente - Enti',
        'ecoregions' => 'Ecoregioni',
        'vision' => 'Aree protette con una visione',
        'mission' => 'Aree protette con una missione',
        'objectives' => 'Aree protette con obiettivi',
    ],
    'additional_options' => [
        'management_effectiveness_analysis' => "8.1 Analisi dell'efficacia della gestione",
        'summary_key_elements_affecting_management_elements' => '8.2 Sintesi degli elementi chiave che incidono sulla gestione',
    ],
    'grouping' => [
        'title' => '5.1 Raggruppamento',
        'add_country' => 'Aggiungi per paese',
        'reset' => 'Reimposta',
        'add_group' => 'Aggiungi gruppo',
        'render_radar' => 'Genera radar',
        'render_scatter' => 'Genera scatter plot',
        'scatter_plot' => '5.3 Visualizzazione dei gruppi con uno scatter plot',
        'radar' => '5.2 Visualizzazione dei gruppi con un radar',
        'group' => 'Gruppo',
    ],
    'management_context' => [
        'key_species' => 'Specie chiave',
        'animal_species_chart' => 'Specie animali',
        'plant_species_chart' => 'Specie vegetali',
        'habitats_chart' => 'Habitat',
        'threats_charts' => 'Minacce',
        'values_sensitive_chart' => 'Valori sensibili al cambiamento climatico',
        'ecosystem_services_chart' => 'Servizi ecosistemici importanti',
        'animal_species' => 'Specie animali (bandiera, minacciate, endemiche, ...)',
        'occurrences_species' => 'Specie animali chiave presenti in due o più aree protette ',
        'occurrences_plants' => 'specie vegetali chiave presenti in due o più aree protette ',
        'occurrences_habitats' => 'habitat presenti in due o più aree protette ',
        'occurrences_climate' => 'Valori chiave sensibili al cambiamento climatico presenti in due o più aree protette ',
        'occurrences_ecosystem_services' => 'I dieci ecosistemi più importanti presenti in due o più aree protette ',
        'occurrences_threats' => 'Le cinque minacce più importanti presenti in due o più aree protette',
        'plants_species' => 'Specie vegetali (bandiera, minacciate, endemiche, ...)',
        'terrestrial_marine_habitats' => 'Habitat terrestri e marini - land-cover, land-change e land-take',
        'climate_change' => 'Valori chiave sensibili al cambiamento climatico',
        'ecosystem_services' => 'Servizi ecosistemici',
        'comments_threats' => 'Commenti sulle minacce',
        'comments_ecosystem' => 'Commenti sui servizi ecosistemici',
        'comments_climate' => 'Commenti sul cambiamento climatico',
        'comments_terrestrial' => 'Commenti sugli habitat terrestri e marini - land-cover, land-change e land-take',
        'comments_plants_species' => 'Commenti sulle specie vegetali chiave',
        'comments_animal_species' => 'Commenti sulle specie chiave',
        'label_threats' => 'Minacce',
        'comment_on_management_context' => 'Commenti sul contesto di gestione (elementi chiave della gestione)',
    ],
    'protected_area_coverage_and_connectivity' => [
        'titolo',
        'chart' => 'Copertura del paese da parte di aree protette e aree protette connesse (connettività)',
        'total_land_area' => 'Superficie terrestre totale [km2]',
        'protected_land_area' => 'Superficie terrestre protetta [km2]',
        'terrestrial_coverage' => 'Copertura terrestre [%]',
        'total_marine_area' => 'Superficie marina totale [km2]',
        'protected_marine_area' => 'Superficie marina protetta [km2]',
        'marine_coverage' => 'Copertura marina [%]',
        'protected_connected_land' => 'Superficie terrestre protetta connessa [%]',
    ],
    'land_degradation' => [
        'indicators' => [
            'title' => 'Degrado del suolo',
            'chart' => 'Degrado del suolo',
            'no_biomas' => 'Assenza di biomassa [km2]',
            'persistent_severe' => 'Grave calo persistente della produttività [km2]',
            'persistent_moderate' => 'Calo moderato persistente della produttività [km2]',
            'stable_stressed' => 'Stabile, ma sotto stress; forti variazioni interannuali persistenti della produttività [km2]',
            'stable_productivity' => 'Produttività stabile [km2]',
            'persistent_increase' => 'Aumento persistente della produttività [km2]',
        ],
        'bar_indicators' => [
            'no_biomas' => 'Assenza di biomassa [km2]',
            'persistent_severe' => 'Grave calo persistente della produttività [km2]',
            'persistent_moderate' => 'Calo moderato persistente della produttività [km2]',
            'persistent_strong' => 'Stabile, ma sotto stress; forti variazioni interannuali persistenti della produttività [km2]',
            'stable_productivity' => 'Produttività stabile [km2]',
            'persistent_increase' => 'Aumento persistente della produttività [km2]',
        ],
    ],
    'relative_performance_effectiveness_bar_average' => [
        'titles' => [
            'context_sub_indicators' => 'Contributo medio dei sei sotto-indicatori a Valore e importanza',
            'context' => 'Contributo medio degli indicatori principali al Contesto di gestione',
            'planning' => 'Contributo medio degli indicatori di Pianificazione',
            'inputs' => 'Contributo medio degli indicatori di Input',
            'process' => 'Contributo medio degli indicatori di Processo',
            'process_sub_indicators' => 'Contributo medio dei sei sotto-elementi degli indicatori di Processo',
            'outputs' => 'Contributo medio degli indicatori di Output',
            'outcomes' => 'Contributo medio degli indicatori di Outcome',
        ],
        'legends' => [
            'context_sub_indicators' => 'Sotto-indicatori di Valore e importanza',
            'context_indicators' => 'indicatori del Contesto di gestione',
            'planning_indicators' => 'Indicatori di Pianificazione',
            'inputs_indicators' => 'Indicatori di Input',
            'process_indicators' => 'Indicatori di Processo',
            'process_sub_indicators' => 'Sotto-elementi degli indicatori di Processo',
            'outputs_indicators' => 'Indicatori di Output',
            'outcomes_indicators' => 'Indicatori di Outcome',
        ],
    ],
    'protected_area' => [
        'name' => 'Nome',
        'gis_area' => 'Superficie [km2]',
        'nature' => 'Tipo',
    ],
    'map' => [
        'fields' => [
            'area_prot_terr_perc' => 'Superficie terrestre protetta',
            'protconn' => 'Superficie terrestre protetta connessa',
        ],
    ],
    'overall' => [
        'imet_indicator_ranking' => "Classifica in base all'indicatore IMET",
        'radar_visualization' => 'Visualizzazione radar degli indicatori sintetici IMET',
        'scatter_visualization' => "Visualizzazione scatter plot dell'indicatore sintetico IMET",
        'average_contribution' => 'Punteggio medio e variabilità degli indicatori sintetici IMET',
        'synthetic_indicators' => 'Tabella dei dati degli indicatori sintetici IMET',
    ],
    'scale' => [
        'negative_positive' => ' - scala (min: -100, max: 100)',
        'zero_negative' => ' - scala (min: -100, max: 0)',
    ],
    'legends' => [
        'PRA' => [
            'PR A',
        ],
        'PRB' => [
            'PR B',
        ],
        'PRC' => [
            'PR C',
        ],
        'PRD' => [
            'PR D',
        ],
        'PRE' => [
            'PR E',
        ],
        'PRF' => [
            'PR F',
        ],
    ],
    'guidance' => [
        'info' => [
            'ranking' => "I seguenti istogrammi mostrano i valori delle diverse dimensioni dell'efficacia della gestione e degli indicatori o criteri per area protetta.",
            'average_contribution' => 'Questo grafico a barre mostra la media e la variabilità degli indicatori per le aree protette selezionate.',
            'radar' => 'Selezionare le aree protette da visualizzare nel radar facendo clic sui loro nomi. La tabella dei dati apparirà automaticamente. Essa fornisce una panoramica dei punteggi IMET per ciascuna delle aree protette scelte per il radar.',
            'scatter_plot' => "Questo scatter plot utilizza gli assi orizzontale e verticale nonché la dimensione del quadrato per mostrare i valori degli indicatori IMET. La visualizzazione mostra solo le aree protette selezionate all'inizio di questa sezione.",
            'datatable' => "La tabella fornisce una panoramica dei punteggi IMET per ciascun indicatore per l'insieme delle aree protette selezionate. È possibile ordinare ogni colonna dal valore più basso al più alto, dal più alto al più basso o in ordine alfabetico. L'opzione di ordinamento è disponibile per tutte le tabelle dei dati.",
            'group_radar' => "L'analisi visualizza l'efficacia della gestione in ciascuno dei gruppi tramite un radar e una tabella dei dati.",
            'group_scatter' => 'La visualizzazione mostra un diagramma tridimensionale che utilizza gli assi orizzontale e verticale nonché la dimensione per rappresentare contemporaneamente i valori di tre variabili per ciascun gruppo. Mostra inoltre la tabella dei dati.',
        ],
        'threats' => [
            'datatable' => 'I grafici a barre forniscono il punteggio delle aree protette per una data categoria di minaccia.',
        ],
        'special_information' => ['intro' => "<b>Pulsante ‘Aggiungi all'analisi’</b> <br/><br/>Usare ‘Aggiungi all'analisi’ per salvare la visualizzazione e i propri commenti negli appunti. <br/><br/><b>Ulteriori indicazioni</b>: è possibile salvare una tabella specifica facendo clic sul pulsante ‘Aggiungi all'analisi’. La tabella viene salvata come immagine, accessibile tramite la piccola finestra che appare sul lato destro dello schermo per tutte le analisi di scaling up. Posizionando il puntatore del mouse sulla piccola finestra si accede a un'anteprima delle immagini salvate. La finestra pop-up consente di (1) stampare le immagini in formato PDF facendo clic sull'icona bianca della stampante, (2) fare clic con il pulsante destro sull'immagine per copiarla in documenti Word, Excel o PowerPoint, (3) eliminare le immagini facendo clic sul pulsante rosso del cestino. Attenzione: il pulsante rosso del cestino elimina tutte le immagini salvate! Per eliminare una singola immagine, usare l'icona X visualizzata nella parte superiore dell'immagine."],

        'custom_names' => [
            'intro' => "Per una maggiore leggibilità e una migliore visualizzazione dei valori, si consiglia di rinominare le aree protette utilizzate nell'analisi. La lunghezza suggerita non dovrebbe superare i 12 caratteri, spazi inclusi.",
            'info' => "<b>Ulteriori indicazioni</b>: questo elenco presenta le aree protette selezionate per l'analisi di scaling up. Per una migliore leggibilità e visibilità è possibile abbreviare i nomi delle aree protette, in modo che tutte le visualizzazioni siano più chiare e facili da leggere. Il nome abbreviato sarà utilizzato per il resto delle analisi di scaling up. La sostituzione dei nomi non modifica il file IMET originale. A sinistra sono visualizzati i nomi completi delle aree protette selezionate, come nei rispettivi file IMET originali; a destra è possibile fornire le versioni abbreviate. Si suggerisce di non superare i 12 caratteri, spazi inclusi. Ad esempio, “Moyen-Bafing National Park” può essere rinominato “Moyen-Bafing” (12 caratteri con spazi) o “M.Bafing” (8 caratteri). Una volta assegnati i nuovi nomi, convalidarli facendo clic sul pulsante ‘applica’."],
        'list_of_pas' => [
            'intro' => 'La sezione 1 elenca i nomi originali e abbreviati delle aree protette. Mostra inoltre automaticamente il colore assegnato, utilizzato per le successive rappresentazioni visive.',
            'info' => "<b>Ulteriori indicazioni</b>: la funzione ‘Aggiungi all'analisi’ aggiunge agli appunti l'immagine con le sue dimensioni attuali."],
        'map' => [
            'intro' => "La mappa mostra la posizione delle aree protette scelte per l'analisi. Può essere ingrandita o ridotta. Le aree protette selezionate sono visualizzate in rosso, ma alcune potrebbero non comparire (se nel database non sono disponibili informazioni adeguate).",
            'info' => "<b>Ulteriori indicazioni</b>: la sezione 1 fornisce la posizione delle aree protette, evidenziate in rosso sulla mappa. È possibile che lo scaling up corrente non mostri tutte le aree protette selezionate perché non dispongono di un ID WDPA o perché sono troppo piccole per essere visibili. La mappa può essere ingrandita o ridotta. La funzione ‘Aggiungi all'analisi’ salva l'immagine nella dimensione scelta."],
        'general_elements' => [
            'intro' => "La sezione 2 mostra le informazioni generali sulle aree protette selezionate per l'analisi di scaling up",
            'info' => "<b>Ulteriori indicazioni</b>: nella sezione 2, le sottosezioni Visione, Missione e Obiettivi mostrano solo le aree protette per le quali queste informazioni sono disponibili. Tuttavia, per accedere alle informazioni relative a una specifica area protetta è necessario aprire il file IMET dell'area stessa."],
        'key_elements' => [
            'intro' => 'Questa sezione riporta gli elementi chiave di conservazione (fare clic sul simbolo della freccia) indicati per le aree protette selezionate.',
            'info' => "<b>Ulteriori indicazioni</b>: la sezione 3 presenta 5 gruppi di elementi chiave di conservazione delle aree protette selezionate, visualizzati su istogrammi. Fare clic sul piccolo triangolo a sinistra di ciascun elemento chiave per aprire gli istogrammi. Ogni elemento chiave può essere salvato singolarmente con il pulsante ‘Aggiungi all'analisi’."],
        'overall' => [
            'intro' => "Questa sezione consente l'analisi dei punteggi complessivi per tutte o alcune delle aree protette selezionate. ",
            'info' => "<b>Ulteriori indicazioni</b>: la sezione 4 consente l'analisi di tutte o alcune delle aree protette selezionate per lo scaling up. Le aree protette possono essere selezionate singolarmente facendo clic sulla relativa casella oppure in un unico passaggio facendo clic sul pulsante “Seleziona tutto”. Una volta selezionate le aree protette, si attiva l'analisi facendo clic sul pulsante “Applica”.<br/><br/> Questa analisi non va confusa con l'analisi di Raggruppamento (sezione 5). In questa sezione è possibile selezionare tutte o alcune aree protette, ma almeno due. Vengono mostrati gli indicatori sintetici degli elementi del ciclo di gestione, raggruppati in 5 diverse analisi: (1) Classifica dell'indicatore IMET con un istogramma, (2) Punteggio medio e variabilità con un grafico a barre con baffi, (3) Visualizzazione radar, (4) Visualizzazione scatter plot, (5) Tabella dei dati, in cui è possibile ordinare ogni colonna dal valore più basso al più alto, dal più alto al più basso o in ordine alfabetico.",
            'table' => "<b>Suggerimento: analisi complessiva di gruppi di aree protette</b><br/><br/>Se l'analisi riguarda molte aree protette con un'elevata variabilità dei punteggi di efficacia della gestione, il clustering consente di circoscrivere (e raggruppare) i risultati. In questo caso è possibile usare la sezione 5 ’Punteggi complessivi di efficacia della gestione’ per analizzare gruppi diversi selezionando solo le aree protette appartenenti a un particolare gruppo."],
        'grouping' => [
            'intro' => " Il raggruppamento consente di circoscrivere l'analisi dei risultati IMET a “famiglie” di aree protette con la massima omogeneità di valori e, al tempo stesso, la massima divergenza di valori rispetto alle altre famiglie. ",
            'info' => "<b>Ulteriori indicazioni</b>: la sezione 5 analizza le prestazioni delle aree protette per gruppi. Il clustering mira a creare gruppi di aree protette con la massima omogeneità possibile dei punteggi per i sei elementi del ciclo di gestione all'interno di un gruppo e la massima eterogeneità possibile tra i gruppi. Per questo motivo suggeriamo di iniziare organizzando i gruppi di aree protette in base al loro indice IMET: ad esempio, il gruppo di tutte le aree protette con punteggio IMET superiore a 60, quelle tra 40 e 60 e quelle inferiori a 40. La scelta della combinazione dipende dall'eterogeneità dei valori dell'indice. È possibile trascinare ciascuna area protetta nel riquadro bianco selezionato. È possibile creare altri gruppi con il pulsante “+Aggiungi gruppo” o eliminare un gruppo facendo clic sull'icona del cestino. Una volta creati i gruppi, sono disponibili due opzioni di analisi con due diverse visualizzazioni: radar e scatter plot. Salvare separatamente “Genera radar” e “Genera scatter plot” al termine di ciascuna analisi: lo scaling up non consente di salvare entrambe le analisi contemporaneamente."],
        'analysis_per_element' => [
            'intro' => "Questa sezione fornisce un'analisi più dettagliata di tutti gli indicatori appartenenti ai sei elementi del ciclo di gestione. L'analisi è orientata a rispondere a domande specifiche o a sviluppare piani d'azione specifici nelle aree protette selezionate. Per ogni sezione è possibile selezionare tutte o solo alcune delle aree protette inizialmente scelte per l'analisi di scaling up.",
            'info' => "<b>Ulteriori indicazioni</b>: la sezione 6 presenta tutti gli indicatori appartenenti ai sei elementi del ciclo di gestione. Questa analisi può essere utilizzata per rispondere a domande specifiche (come ‘Quali minacce sono più comuni?’ ‘Come vengono integrati gli effetti del cambiamento climatico nella gestione delle aree protette?’) o per sviluppare piani d'azione specifici volti a migliorare determinati aspetti (come l'applicazione della legge, la gestione del turismo, ecc.) nelle aree protette selezionate. In totale, la sezione 6 contiene quattordici analisi, tutte organizzate secondo la stessa struttura logica delle analisi della sezione 4 ‘Punteggi complessivi di efficacia della gestione’. Tale organizzazione facilita l'uso dello strumento di scaling up.<br/><br/> La sezione 6, come la sezione 4, consente di analizzare tutte o solo alcune (ma almeno due) delle aree protette selezionate per lo scaling up. Per questo motivo le analisi iniziano con un'opzione per selezionare le aree protette visualizzate nella tabella di selezione. Le aree protette possono essere selezionate singolarmente facendo clic sulla casella a sinistra del nome dell'area protetta oppure globalmente facendo clic sul pulsante ‘Seleziona tutto’.<br/><br/> Una volta selezionate le aree protette e fatto clic sul pulsante ‘Applica’, l'analisi viene attivata."],
        'context' => [
            'main' => [
                'intro' => 'Questa sottosezione consente di analizzare il Contesto di gestione e i suoi tre indicatori: C1 Valore e importanza, C2 Sostegno e vincoli esterni e C3 Minacce. È possibile eseguire tre diversi tipi di analisi: (1) complessiva (vedi 6.1.1), (2) Contesto di gestione (vedi 6.1.2), (3) Minacce (vedi 6.1.3).',
            ],
            'overall_scores' => [
                'intro' => 'Questa sottosezione presenta gli indicatori del Contesto di gestione in uno dei quattro tipi di visualizzazione disponibili: (1) Classifica, (2) Grafico a barre dei punteggi e della variabilità degli indicatori del Contesto di gestione, (3) Radar, (4) Tabella dei dati. Selezionare le aree protette da visualizzare nel radar facendo clic sui loro nomi. La tabella dei dati verrà generata automaticamente. La selezione manuale consente di effettuare confronti tra aree protette (vedi raggruppamento). <br/><br/>È possibile ordinare ogni colonna della tabella dei dati dal valore più basso al più alto, dal più alto al più basso o in ordine alfabetico.'],
            'context_value_and_importance' => [
                'intro' => "Questa sottosezione presenta gli indicatori del Contesto di gestione in uno dei quattro tipi di visualizzazione disponibili: (1) Classifica, (2) Grafico a barre dei punteggi medi e della variabilità all'interno delle sottocategorie del Contesto di gestione, (3) Radar, (4) Tabella dei dati. Selezionare le aree protette da visualizzare nel radar facendo clic sui loro nomi. La tabella dei dati verrà generata automaticamente. La selezione manuale consente di effettuare confronti tra aree protette (vedi raggruppamento). <br/><br/>È possibile ordinare ogni colonna della tabella dei dati dal valore più basso al più alto, dal più alto al più basso o in ordine alfabetico."],
            'threats' => [
                'intro' => "Questa sottosezione fornisce un'analisi approfondita delle minacce presenti nelle aree protette analizzate.",
                'info' => "<b>Ulteriori indicazioni</b>: presenta (1) Radar dei sotto-indicatori delle minacce per ciascuna area protetta (per identificare le minacce più rilevanti per ciascuna area protetta), (2) Contributo medio delle sottocategorie di minacce al punteggio complessivo delle minacce (per identificare le minacce più pertinenti nel gruppo di aree protette), (3) Punteggio medio e variabilità dei sotto-indicatori delle categorie di minacce (per identificare quanto è diversificato l'impatto di ciascuna minaccia nel gruppo di aree protette), (4) Classifica per sotto-indicatori delle categorie di minacce per tutte le dodici categorie (per identificare le aree protette più colpite). Il ‘Radar delle minacce’ mostra una visualizzazione opposta a quella di tutti gli altri radar: i valori delle minacce più importanti sono quelli più vicini al centro del radar."],
        ],
        'planning' => [
            'main' => [
                'intro' => 'La sottosezione consente di analizzare la Pianificazione e i suoi sei indicatori.',
                'info' => "<b>Ulteriori indicazioni</b>: questa sottosezione presenta gli indicatori di Pianificazione in uno dei quattro tipi di visualizzazione disponibili: (1) Classifica, (2) Grafico a barre dei punteggi medi e della variabilità degli indicatori di Pianificazione, (3) Radar, (4) Tabella dei dati. L'analisi ‘Radar degli indicatori’ richiede la selezione delle aree protette per il radar e la corrispondente tabella dei dati. La selezione manuale consente di effettuare confronti tra aree protette (vedi raggruppamento).<br/><br/> È possibile ordinare ogni colonna della tabella dei dati dal valore più basso al più alto, dal più alto al più basso o in ordine alfabetico."],
        ],
        'inputs' => [
            'main' => [
                'intro' => 'La sottosezione consente di analizzare gli Input e i loro cinque indicatori.',
                'info' => "<b>Ulteriori indicazioni</b>: questa sottosezione presenta gli indicatori di Input in uno dei quattro tipi di visualizzazione disponibili: (1) Classifica, (2) Grafico a barre dei punteggi medi e della variabilità degli indicatori di Input, (3) Radar, (4) Tabella dei dati. L'analisi ‘Radar degli indicatori’ richiede la selezione delle aree protette per il radar e la corrispondente tabella dei dati. La selezione manuale consente di effettuare confronti tra aree protette (vedi raggruppamento).<br/><br/> È possibile ordinare ogni colonna della tabella dei dati dal valore più basso al più alto, dal più alto al più basso o in ordine alfabetico."]],
        'process' => [
            'main' => [
                'intro' => 'La sottosezione consente di analizzare i Processi, i loro sei sotto-elementi e i diciotto indicatori correlati.',
                'info' => "<b>Ulteriori indicazioni</b>: questa sottosezione presenta gli indicatori dei Processi in uno dei quattro tipi di visualizzazione disponibili: (1) Classifica, (2) Grafico a barre dei punteggi medi e della variabilità dei sei sotto-elementi dei Processi, (3) Radar, (4) Tabella dei dati. L'analisi ‘Radar degli indicatori’ richiede la selezione delle aree protette per il radar e la corrispondente tabella dei dati. La selezione manuale consente di effettuare confronti tra aree protette (vedi raggruppamento).<br/><br/> È possibile ordinare ogni colonna della tabella dei dati dal valore più basso al più alto, dal più alto al più basso o in ordine alfabetico. Una volta selezionate le aree protette, fare clic sul pulsante ‘Applica’ per attivare l'analisi."],
            'overall' => [
                'intro' => 'Sei sotto-elementi del Processo',
                'info' => ''],
            'PRA' => ['intro' => 'PR A: Sistemi e processi di gestione interni', 'info' => ''],
            'PRB' => ['intro' => 'PR B: Gestione / Protezione dei valori', 'info' => ''],
            'PRC' => ['intro' => 'PR C: Relazioni con gli stakeholder', 'info' => ''],
            'PRD' => ['intro' => 'PR D: Gestione del turismo', 'info' => ''],
            'PRE' => ['intro' => 'PR E: Monitoraggio e ricerca', 'info' => ''],
            'PRF' => ['intro' => 'PR F: Gestione degli effetti del cambiamento climatico e dei servizi ecosistemici', 'info' => ''],
        ],
        'outputs' => [
            'main' => [
                'intro' => 'La sottosezione consente di analizzare gli Output e i loro 3 indicatori.',
                'info' => "<b>Ulteriori indicazioni</b>: questa sottosezione presenta gli indicatori di Output in uno dei quattro tipi di visualizzazione disponibili: (1) Classifica, (2) Grafico a barre del contributo dei punteggi e della variabilità degli indicatori di Output, (3) Radar, (4) Tabella dei dati. L'analisi ‘Radar degli indicatori’ richiede la selezione delle aree protette per il radar e la corrispondente tabella dei dati. La selezione manuale consente di effettuare confronti tra aree protette (vedi raggruppamento).<br/><br/> È possibile ordinare ogni colonna della tabella dei dati dal valore più basso al più alto, dal più alto al più basso o in ordine alfabetico. <br/><br/><br/>Una volta selezionate le aree protette, fare clic sul pulsante ‘Applica’ per attivare l'analisi."]],
        'outcomes' => [
            'main' => [
                'intro' => 'La sottosezione consente di analizzare gli Outcome e i loro 3 indicatori.',
                'info' => "<b>Ulteriori indicazioni</b>: questa sottosezione presenta gli indicatori di Outcome in uno dei quattro tipi di visualizzazione disponibili: (1) Classifica, (2) Grafico a barre dei punteggi medi e della variabilità degli indicatori di Outcome, (3) Radar, (4) Tabella dei dati. L'analisi ‘Radar degli indicatori’ richiede la selezione delle aree protette per il radar e la corrispondente tabella dei dati. La selezione manuale consente, se necessario, di effettuare confronti tra aree protette (vedi raggruppamento).<br/><br/> È possibile ordinare ogni colonna della tabella dei dati dal valore più basso al più alto, dal più alto al più basso o in ordine alfabetico.<br/><br/><br/> Una volta selezionate le aree protette, fare clic sul pulsante ‘Applica’ per attivare l'analisi."]],
        'relative_performance' => [
            'intro' => "Questa sezione consente di confrontare i punteggi dei 6 elementi del ciclo di gestione di un'area protetta con il valore medio di tutte le aree protette.",
            'info' => "<b>Ulteriori indicazioni</b>: la sezione presenta due diversi tipi di analisi che confrontano la situazione di un'area protetta con la situazione media delle altre aree protette: (1) Vista radar delle medie degli indicatori sintetici IMET per tutte le aree protette e per l'area selezionata, (2) Tabella dei dati delle medie degli indicatori sintetici IMET di tutte le aree protette e dell'area selezionata. La sezione non consente di confrontare un'area protetta con altre aree protette selezionate per l'analisi di scaling up."],
        'additional_options' => [
            'main' => [
                'intro' => "La sezione 8 contiene due sottosezioni che aiutano a sintetizzare gli aspetti della gestione: (1) Analisi dell'efficacia della gestione, (2) Sintesi degli elementi chiave che incidono sugli elementi della gestione.",
                'info' => ''],
            'management_effectiveness' => [
                'intro' => "Considerando tutte le analisi fornite nelle sezioni precedenti, fornire per ciascuna delle sei dimensioni distinte dell'efficacia della gestione una sintesi o un commento sui principali risultati.",
                'info' => "<b>Ulteriori indicazioni</b>: la valutazione PAME si basa sull'idea che la gestione delle aree protette segua un processo suddiviso in sei fasi distinte (che rappresentano gli elementi dell'efficacia della gestione): (1) inizia con l'esame del contesto e la definizione di una visione per la gestione del sito (nel contesto dello stato e delle pressioni esistenti), (2) prosegue con la pianificazione, (3) l'allocazione delle risorse (input), (4) le azioni di gestione (processi), che (5) portano alla produzione di beni e servizi (output) e (6) generano impatti o outcome. "],
            'specific_actions_mention' => [
                'intro' => 'Tutte le analisi disponibili nelle sezioni precedenti possono essere utilizzate per elaborare una sintesi o un commento sui seguenti temi: 1) governance e gestione, 2) elementi chiave di conservazione, 3) cambiamento climatico e servizi ecosistemici, 4) minacce.',
                'info' => "<b>Ulteriori indicazioni</b>: con riferimento a tutti gli elementi dell'area protetta identificati durante la valutazione (cfr. 8.2 ‘Analisi dell'efficacia della gestione’), fornire – se pertinenti – ulteriori considerazioni (sinergie, partenariati, iniziative, ecc.)"],
        ],
    ],
];
