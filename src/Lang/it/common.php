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

    'id' => 'ID',
    'name' => 'nome',
    'year' => 'anno',
    'country' => 'paese',
    'language' => 'lingua',
    'version' => 'versione',
    'link' => 'link|link',
    'print' => 'stampa',
    'clear' => 'cancella',

    'staff' => [
        'first_name' => 'nome',
        'last_name' => 'cognome',
        'institution' => 'istituzione',
        'function' => 'funzione',
        'confirm_user_info' => 'Conferma le tue informazioni',
    ],

    'protected_area' => [
        'protected_area' => 'area protetta|aree protette',
        'wdpa_id' => 'ID WDPA|ID WDPA',
        'iucn_category' => 'categoria IUCN',
    ],

    'methodology' => 'Domanda di valutazione',
    'criteria' => 'Punteggio',

    'terrestrial' => 'terrestre',
    'marine' => 'marina e costiera',

    'connection_not_available' => 'Connessione non disponibile',
    'no' => 'No',
    'yes' => 'Sì',

    'languages' => [
        'fr' => 'Francese',
        'en' => 'Inglese',
        'sp' => 'Spagnolo',
        'pt' => 'Portoghese',
        'it' => 'Italiano',
    ],
    'switch_language' => 'Cambia la lingua corrente in',

    'imet' => 'Integrated Management Effectiveness Tool',
    'imet_short' => 'IMET',

    'management' => 'Gestione IMET',

    'encoding_language' => 'Lingua di compilazione',
    'encoders_responsible' => 'Compilatori e responsabili',
    'encoders' => 'Compilatori',
    'responsible_internal' => 'Responsabili (team di gestione)',
    'responsible_external' => 'Responsabili (supporto esterno)',

    'supervisors' => 'Supervisori',
    'readonly' => 'Sola lettura',

    'encode' => 'compila',
    'show' => 'mostra',

    'context' => 'contesto',
    'evaluation' => 'valutazione',
    'cross_analysis' => 'analisi incrociata',
    'report' => 'rapporto di analisi',
    'context_long' => 'contesto di intervento',
    'evaluation_long' => 'valutazione della gestione',
    'cross_analysis_long' => 'analisi incrociata',
    'report_long' => 'rapporto di analisi',

    'import_imet' => 'Importa IMET da file',
    'merge_tool' => 'Strumento di unione',
    'destination_form' => 'Scheda di destinazione',
    'set_as_destination_form' => 'Imposta come scheda di destinazione',
    'confirm_merge' => 'Conferma la copia dei dati',
    'upgrade' => 'Aggiorna a IMET v2',
    'upgrade_confirm' => "Confermare l'aggiornamento a IMET v2?<ul><li>Verrà creata una copia della scheda originale.</li><li>Alcuni dati potrebbero non essere convertiti in v2</li>",
    'upgrade_success' => 'Aggiornamento a IMET v2 completato con successo',
    'upgrade_failed' => "Errore durante l'aggiornamento a IMET v2",
    'not_authorized_module' => 'Nessuna autorizzazione a visualizzare queste informazioni',
    'double_check_wdpa' => 'Assicurarsi di selezionare il WDPA corretto',
    'nothing_to_evaluate' => 'Niente da valutare',

    'synthetic_indicator' => 'indicatore sintetico',
    'cross_analysis_info' => "La funzione di analisi incrociata mira a individuare possibili incoerenze nei punteggi IMET. Verifica se i punteggi all'interno di una coppia (o di una terna) di elementi IMET siano significativamente diversi. La soglia per le differenze significative è fissata a 20 punti percentuali per le domande misurate sulla scala (min:0 – max:100). Di seguito sono riportati gli indicatori per i quali, nella vostra valutazione, è stata riscontrata una differenza superiore alla soglia predefinita. Poiché l'analisi incrociata ha solo scopo consultivo, non vengono forniti suggerimenti sulla direzione della discrepanza né sulle possibili modifiche da apportare. Le risposte possono rimanere invariate, ma dovrebbero essere ricontrollate dal team di gestione. È possibile aggiungere ulteriori commenti nelle domande selezionate per spiegare la differenza significativa di punteggio.",
    'nothing_found' => 'Nessun risultato trovato',

    'indexes' => [
        'imet' => 'Indice IMET',
        'context' => 'Indice di contesto',
        'planning' => 'Indice di pianificazione',
        'inputs' => 'Indice degli input',
        'process' => 'Indice dei processi',
        'outputs' => 'Indice degli output',
        'outcomes' => 'Indice degli outcome',
    ],

    'steps_eval' => [
        'context' => 'Contesto di gestione',
        'planning' => 'Pianificazione',
        'inputs' => 'Input',
        'process' => 'Processi',
        'outputs' => 'Output',
        'outcomes' => 'Outcome',
        'objectives' => 'Obiettivi',
        'management_effectiveness' => 'Efficacia della gestione',
        'cross_analysis' => 'Analisi incrociata',
    ],

    'score_info' => [
        'outcomes' => "L'<b>indicatore sintetico</b> non è calcolato come semplice media delle tre componenti (O/C1, O/C2, O/C3).
            È invece <b>ottenuto da una trasformazione dei punteggi grezzi</b>, concepita per riflettere il contributo relativo
            di ciascuna componente alla performance complessiva degli outcome.
            Gli indicatori O/C2 e O/C3 sono espressi su una scala bipolare che va da -100 a +100 e riflettono tendenze ed effetti
            da negativi a positivi. O/C1 è invece espresso su una scala unipolare (da 0 a 100), che rappresenta
            il livello di raggiungimento degli obiettivi di conservazione.
            La trasformazione tiene conto di queste differenze di scala, nonché della distribuzione e dell'equilibrio tra le
            componenti. Di conseguenza, componenti con punteggi grezzi più bassi ma con maggiore importanza strutturale, come gli elementi
            chiave di conservazione o i benefici per gli stakeholder, possono contribuire all'indicatore finale in misura maggiore di quanto
            suggerito dai loro valori iniziali.
            Sebbene O/C1 raggiunga il punteggio massimo, il suo contributo all'indicatore sintetico rimane limitato, mentre
            O/C2 e O/C3 hanno un'influenza maggiore, a riprova dell'importanza delle condizioni ecologiche e degli outcome
            per gli stakeholder nell'efficacia complessiva della conservazione.",
    ],

    'Create' => [
        'title' => 'Crea un nuovo IMET (WDPA)',
        'fields' => [
            'version' => 'Versione IMET',
            'Year' => 'Anno oggetto della valutazione',
            'wdpa_id' => 'area protetta',
            'language' => 'lingua',
            'prefill_prev_year' => "precompila con l'anno precedente",
        ],
    ],

    'CreateNonWdpa' => [
        'title' => 'Crea un nuovo IMET (non WDPA)',
        'fields' => [
            'version' => 'versione',
            'Year' => 'Anno oggetto della valutazione',
            'wdpa_id' => 'area protetta',
            'language' => 'lingua',
            'prefill_prev_year' => "precompila con l'anno precedente",
            'pa_def' => 'definizione',
            'name' => "nome fornito dall'operatore",
            'origin_name' => 'nome nella lingua originale',
            'designation' => 'nome della designazione (es. riserva, parco santuario, ecc.)',
            'designation_eng' => 'designazione in inglese',
            'designation_type' => 'tipo di designazione',
            'marine' => 'tipologia',
            'rep_m_area' => "superficie dell'area marina protetta o conservata [km<sup>2</sup>]",
            'rep_area' => "superficie dell'area protetta o conservata [km<sup>2</sup>]",
            'status' => 'stato',
            'ownership_type' => 'Tipo di proprietà',
            'status_year' => 'anno di istituzione',
            'country' => 'paese',
        ],
        'module_info' => 'Tutti i campi sono obbligatori tranne la superficie.',
        'allowed_international' => 'Valori ammessi per le designazioni di livello internazionale',
        'allowed_regional' => 'Valori ammessi per le designazioni di livello regionale',
        'allowed_national' => 'Nessun valore predefinito per le aree protette designate a livello nazionale',
    ],

    'ResponsablesInterviewers' => [
        'title' => 'Responsabilità della compilazione della scheda: team di gestione e partner',
        'fields' => [
            'Name' => 'nome',
            'Institution' => 'organizzazione',
            'Function' => 'ruolo professionale',
            'Contacts' => 'recapiti',
            'EncodingDate' => 'Data di compilazione',
            'EncodingDuration' => 'Tempo impiegato per la valutazione (ore)',
        ],
    ],

    'ResponsablesInterviewees' => [
        'title' => "Responsabilità della compilazione della scheda: supporto esterno per l'analisi e la valutazione della gestione",
        'fields' => [
            'Name' => 'Nome',
            'Institution' => 'organizzazione',
            'Function' => 'ruolo professionale',
            'Contacts' => 'recapiti',
            'EncodingDate' => 'Data di compilazione',
            'EncodingDuration' => 'Tempo impiegato per la valutazione (ore)',
        ],
    ],

    'dropzone' => [
        'dict_default_message' => 'Trascina qui i file json/zip da caricare',
        'dict_fallback_message' => "Il browser in uso non supporta il caricamento di file tramite drag'n'drop.",
        'dict_fallback_text' => 'Utilizzare il modulo alternativo qui sotto per caricare i file in modo tradizionale.',
        'dict_file_too_big' => 'Il file è troppo grande (__filesize__MiB). Dimensione massima: __maxFilesize__MiB.',
        'dict_invalid_file_type' => 'Non è possibile caricare file di questo tipo.',
        'dict_response_error' => 'Il server ha risposto con il codice __statusCode__.',
        'dict_cancel_upload' => 'Annulla caricamento',
        'dict_upload_canceled' => 'Caricamento annullato',
        'dict_cancel_upload_confirmation' => 'Annullare davvero questo caricamento?',
        'dict_remove_file' => 'Rimuovi file',
        'dictMaxFilesExceeded' => 'È stato superato il numero massimo di file caricabili. Rimuovere alcuni file per poterne caricare altri',
    ],

    'non_existant_wdpa' => [
        'error_message' => "L'ID del sito di questa valutazione non esiste",
        'wdpa_not_exist_anymore' => "L'ID del sito (:site_id) assegnato durante la valutazione non esiste più.",
        'assing_new_id' => 'Assegna nuovo ID del sito',
        'select_new_id' => 'Selezionare un nuovo ID del sito da assegnare alla valutazione.',
    ],

    'species' => [
        'species' => 'specie|specie',
        'common_names' => 'nomi comuni',
        'taxonomy' => [
            'taxonomy' => 'tassonomia',
            'domain' => 'dominio',
            'kingdom' => 'regno',
            'phylum' => 'phylum',
            'class' => 'classe',
            'order' => 'ordine',
            'family' => 'famiglia',
            'genus' => 'genere',
            'species' => 'specie',
            'authority' => 'autorità',
        ],
        'links' => [
            'iucn_red_list' => 'Lista Rossa IUCN',
            'col' => 'Catalogue of Life',
        ],
    ],

];
