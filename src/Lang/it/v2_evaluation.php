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

    '_Objectives' => [
        'title' => 'Definizione degli obiettivi',
        'fields' => [
            'Element' => 'Elemento/Indicatore',
            'Status' => 'Baseline',
            'Objective' => 'Stato ottimale o favorevole',
            'comments' => 'Commenti',
        ],
    ],

    'ImportanceClassification' => [
        'title' => 'Designazioni',
        'fields' => [
            'Aspect' => 'Criteri – Concetto misurato – Variabile',
            'EvaluationScore' => 'Integrazione',
            'SignificativeClassification' => 'Designazione internazionale di grande rilievo',
            'IncludeInStatistics' => 'Da considerare prioritario nella gestione?',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                '0' => 'nessuna integrazione',
                '1' => 'integrazione bassa',
                '2' => 'integrazione moderata',
                '3' => 'integrazione elevata',
            ],
        ],
        'module_subTitle' => 'Valore e importanza - Designazioni',
        'module_info_EvaluationQuestion' => [
            "L'area protetta ha incluso nella propria gestione i valori e l'importanza delle designazioni nazionali, regionali o internazionali?",
        ],
        'module_info_Rating' => [
            "Valutare l'integrazione dei valori e dell'importanza delle designazioni (designazione nazionale e designazione internazionale, es. sito del Patrimonio mondiale o sito Ramsar) nella gestione dell'area protetta",
        ],
    ],

    'ObjectivesClassification' => [
        'module_info' => "Stabilire e descrivere gli obiettivi per <b>le attuali designazioni nazionali, regionali o internazionali </b> dell'area protetta<br /> Gli obiettivi inseriti di seguito saranno utilizzati per migliorare la gestione e, più specificamente, per le fasi di pianificazione, mobilitazione delle risorse (input) e processo, nonché per il monitoraggio delle attività di gestione dell'area protetta.",
    ],

    'ImportanceSpecies' => [
        'title' => 'Specie chiave',
        'fields' => [
            'Aspect' => 'Criteri – Concetto misurato – Variabile',
            'EvaluationScore' => 'Integrazione',
            'SignificativeSpecies' => 'Specie altamente rappresentativa',
            'IncludeInStatistics' => 'Dovrebbe essere una priorità nella gestione?',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'groups' => [
            'group0' => 'Identificare le specie animali (bandiera, minacciate, endemiche, …) scelte come specie chiave',
            'group1' => 'Identificare le specie vegetali (bandiera, minacciate, endemiche, …) scelte come specie chiave',
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                '0' => 'nessuna integrazione',
                '1' => 'integrazione bassa',
                '2' => 'integrazione moderata',
                '3' => 'integrazione elevata',
            ],
        ],
        'module_subTitle' => 'Valore e importanza - Specie (bandiera, minacciate, endemiche, sfruttate, invasive, ecc.)',
        'module_info_EvaluationQuestion' => [
            "L'area protetta ha chiaramente identificato e integrato le specie chiave nella propria gestione?",
        ],
        'module_info_Rating' => [
            "Valutare il livello di integrazione di 3-10 specie chiave nella gestione dell'area protetta (sulla base di un'analisi del Contesto di intervento, punti 4.1 e 4.2, riportati automaticamente di seguito). (La rappresentatività o l'elevata rappresentatività di una specie chiave corrisponde al grado in cui essa: (i) rappresenta una forte caratteristica naturale di un habitat, ecosistema o bioma; (ii) influenza un processo ecologico o una comunità oppure (iii) incide su una politica di gestione mirata alla specie)",
        ],
        'warning_on_save' => 'ATTENZIONE!! <br /> Qualsiasi modifica potrebbe causare la perdita di dati nei seguenti
            moduli di valutazione (se già compilati):<br /><i>I1</i>, <i>PR7</i> e <i>O/C2</i>',
    ],

    'ObjectivesSpecies' => [
        'module_info' => "Stabilire e descrivere gli obiettivi per le <b>specie (bandiera, minacciate, endemiche, sfruttate, invasive e per le quali i dati sono insufficienti) </b> nell'area protetta<br /> Gli obiettivi inseriti di seguito saranno utilizzati per migliorare la gestione e, più specificamente, per le fasi di pianificazione, mobilitazione delle risorse (input) e processo, nonché per il monitoraggio delle attività di gestione dell'area protetta.<br />Le soglie di performance GL per questi elementi di conservazione corrispondono alla Componente 4 - Criterio 4.1 - Indicatore generico 4.1.1 o 4.1.2.",
    ],

    'ImportanceHabitats' => [
        'title' => 'Habitat terrestri e marini (land-cover, land-change e land-take)',
        'fields' => [
            'Aspect' => 'Criteri – Concetto misurato – Variabile',
            'EvaluationScore' => 'Integrazione',
            'EvaluationScore2' => 'Valore/importanza regionale e globale',
            'IncludeInStatistics' => 'Dovrebbe essere una priorità nella gestione?',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                '0' => 'nessuna integrazione',
                '1' => 'integrazione bassa',
                '2' => 'integrazione moderata',
                '3' => 'integrazione elevata',
            ],
            'EvaluationScore2' => [
                '1' => 'valore/importanza basso',
                '2' => 'valore/importanza moderato',
                '3' => 'valore/importanza elevato',
            ],
        ],
        'module_subTitle' => 'Valore e importanza - Habitat terrestri e marini - land-cover, land-change e land-take',
        'module_info_EvaluationQuestion' => [
            "L'area protetta ha chiaramente identificato e integrato nella propria gestione gli habitat terrestri e marini più importanti e le relative dimensioni di land-cover, land-change e land-take?",
        ],
        'module_info_Rating' => [
            "Valutare il livello di integrazione nella gestione dell'area protetta di 3-10 tra gli habitat più rappresentativi e importanti e le relative dimensioni di land-cover, land-change e land-take (sulla base dell'analisi del Contesto di intervento, punto 4.3, riportato automaticamente di seguito). (Il valore/importanza regionale e globale degli habitat è il grado in cui essi: (i) rappresentano a livello regionale o globale l'ambiente naturale di piante o animali chiave; (ii) influenzano un processo ecologico o una comunità e (iii) incidono su una politica di gestione mirata all'habitat)",
        ],
        'warning_on_save' => 'ATTENZIONE!! <br /> Qualsiasi modifica potrebbe causare la perdita di dati nei seguenti
            moduli di valutazione (se già compilati):<br /><i>I1</i>, <i>PR7</i> e <i>O/C2</i>',
    ],

    'ObjectivesHabitats' => [
        'module_info' => "Stabilire e descrivere gli obiettivi per il <b>mantenimento degli habitat terrestri e marini e delle relative dimensioni di land-cover, land-change e land-take</b> dell'area protetta<br /> Gli obiettivi inseriti di seguito saranno utilizzati per migliorare la gestione e, più specificamente, per le fasi di pianificazione, mobilitazione delle risorse (input) e processo, nonché per il monitoraggio delle attività di gestione dell'area protetta.<br />Le soglie di performance GL per questi elementi di conservazione corrispondono alla Componente 4 - Criterio 4.1 - Indicatore generico 4.1.1 o 4.1.2.",
    ],

    'ImportanceClimateChange' => [
        'title' => 'Cambiamento climatico',
        'fields' => [
            'Aspect' => 'Criteri – Concetto misurato – Variabile',
            'EvaluationScore' => 'Integrazione',
            'IncludeInStatistics' => 'Dovrebbe essere una priorità nella gestione?',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area protetta",
                '0' => 'nessuna integrazione',
                '1' => 'integrazione bassa',
                '2' => 'integrazione moderata',
                '3' => 'integrazione elevata',
            ],
        ],
        'module_subTitle' => 'Valore e importanza - Cambiamento climatico',
        'module_info_EvaluationQuestion' => [
            "L'area protetta ha chiaramente identificato e integrato nella propria gestione gli elementi chiave più vulnerabili al cambiamento climatico, al fine di adottare le migliori misure di adattamento disponibili?",
        ],
        'module_info_Rating' => [
            "Valutare il livello di integrazione nella gestione dell'area protetta degli elementi chiave più vulnerabili al cambiamento climatico (sulla base dell'analisi del Contesto di intervento, punto CTX6.1, riportato automaticamente di seguito)",
        ],
        'warning_on_save' => 'ATTENZIONE!! <br /> Qualsiasi modifica potrebbe causare la perdita di dati nei seguenti
            moduli di valutazione (se già compilati):<br /><i>I1</i>, <i>PR7</i>, <i>PR17</i> e <i>O/C2</i>',
    ],

    'ObjectivesClimateChange' => [
        'module_info' => "Stabilire e descrivere gli obiettivi relativi agli <b> effetti più significativi del cambiamento climatico</b> sull'area protetta<br /> Gli obiettivi inseriti di seguito saranno utilizzati per migliorare la gestione e, più specificamente, per le fasi di pianificazione, mobilitazione delle risorse (input) e processo, nonché per il monitoraggio delle attività di gestione dell'area protetta.<br />Le soglie di performance GL per questi elementi di conservazione corrispondono alla Componente 4 - Criterio 4.1 - Indicatore generico 4.1.1 o 4.1.2, considerando gli effetti del cambiamento climatico come condizione da migliorare per prevenire la perdita del valore.",
    ],

    'ImportanceEcosystemServices' => [
        'title' => 'Servizi ecosistemici',
        'fields' => [
            'Aspect' => 'Criteri – Concetto misurato – Variabile',
            'EvaluationScore' => 'Punteggio',
            'IncludeInStatistics' => 'Dovrebbe essere una priorità nella gestione?',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area protetta",
                '0' => 'nessuna integrazione',
                '1' => 'integrazione bassa',
                '2' => 'integrazione moderata',
                '3' => 'integrazione elevata',
            ],
        ],
        'module_subTitle' => 'Valore e importanza - Servizi ecosistemici',
        'module_info_EvaluationQuestion' => [
            "L'area protetta ha chiaramente identificato e integrato nella propria gestione i servizi ecosistemici più importanti per il benessere umano?",
        ],
        'module_info_Rating' => [
            "Valutare il livello di integrazione dei servizi ecosistemici più importanti nella gestione dell'area protetta (sulla base dell'analisi del Contesto di intervento, punto CTX7.1, riportato automaticamente di seguito)",
        ],
        'warning_on_save' => 'ATTENZIONE!! <br /> Qualsiasi modifica potrebbe causare la perdita di dati nei seguenti
            moduli di valutazione (se già compilati):<br /><i>I1</i>, <i>PR7</i>, <i>PR18</i> e <i>O/C2</i>',
    ],

    'ObjectivesEcosystemServices' => [
        'module_info' => "Stabilire e descrivere gli obiettivi per <b>preservare i servizi ecosistemici</b> nell'area protetta<br /> Gli obiettivi inseriti di seguito saranno utilizzati per migliorare la gestione e, più specificamente, per le fasi di pianificazione, mobilitazione delle risorse (input) e processo, nonché per il monitoraggio delle attività di gestione dell'area protetta.<br />Le soglie di performance GL per questi elementi di conservazione corrispondono alla Componente 4 - Criterio 4.2 - Indicatore generico 4.2.1 per i servizi ecosistemici relativi ai valori di approvvigionamento, regolazione e supporto e al Criterio 4.3 - Indicatore generico 4.3.1 per i servizi ecosistemici relativi ai valori culturali.",
    ],

    'SupportsAndConstraints' => [
        'title' => 'Vincoli/conflitti o sostegno/conformità esterni',
        'fields' => [
            'Aspect' => 'Criteri – Concetto misurato – Variabile',
            'EvaluationScore' => 'Influenza/potere degli stakeholder',
            'IncludeInStatistics' => 'Dovrebbe essere una priorità nella gestione?',
            'EvaluationScore2' => 'Livello del vincolo/conflitto o del sostegno/conformità',
            'Score' => 'Valutazione',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'groups' => [
            'group0' => 'Comunità locale',
            'group1' => 'Governo',
            'group2' => 'Donatori, scienziati, ricercatori e ONG',
            'group3' => 'Operatori economici',
        ],
        'predefined_values' => [
            'group0' => [
                'Autorità tradizionali',
                'Popoli indigeni',
                'Comunità che vivono vicino al parco o al suo interno',
                'Comunità che non vivono vicino al parco o al suo interno',
                'Rightholder',
                'Proprietari terrieri',
                'Utilizzatori locali delle risorse naturali',
                'Utilizzatori locali di prodotti forestali non legnosi (NTFP)',
                'Gruppi sottorappresentati o svantaggiati',
            ],
            'group1' => [
                'Governo centrale',
                'Governo locale',
                'Consiglio territoriale / dipartimentale e comunale',
                'Autorità delle aree protette',
                "Servizi territoriali locali per l'ambiente",
                'Rappresentanti delle popolazioni locali (rappresentanti parlamentari, ecc.)',
                'Forze armate (forza di polizia paramilitare e marina)',
            ],
            'group2' => [
                'ONG per i diritti sociali',
                'ONG ambientaliste',
                'Scienziati / Ricercatori',
                'Donatori',
            ],
            'group3' => [
                'Operatori turistici privati',
                'Operatori forestali',
                'Operatori della pesca',
            ],
        ],

        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => 'questo stakeholder non è coinvolto nel processo',
                '1' => 'Influenza/potere basso',
                '2' => 'Influenza/potere moderato',
                '3' => 'Influenza/potere elevato',
            ],
            'EvaluationScore2' => [
                '-3' => 'Vincoli/conflitti gravi',
                '-2' => 'Vincoli/conflitti moderati',
                '-1' => 'Vincoli/conflitti minori',
                '0' => 'Nessun vincolo/conflitto, ma nemmeno un ruolo di sostegno',
                '+1' => 'Sostegno/conformità minore',
                '+2' => 'Sostegno/conformità moderato',
                '+3' => 'Sostegno/conformità forte',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "La gestione dell'area protetta è soggetta a vincoli/conflitti o beneficia di fattori di sostegno/conformità derivanti dal contesto politico, istituzionale e sociale esterno?",
            "<i>Il contesto politico, istituzionale e civile può ostacolare (vincoli/conflitti esterni) o facilitare (sostegno/conformità esterni) le attività di conservazione dell'area protetta. I vincoli/conflitti o il sostegno/conformità da parte del contesto politico, istituzionale e civile esterno possono essere misurati in base alla loro intensità e all'influenza/potere degli stakeholder nell'ostacolare o sostenere l'area protetta.</i>",
        ],
        'module_info_Rating' => [
            "Valutare i più importanti vincoli/conflitti o fattori di sostegno/conformità derivanti dal contesto politico, istituzionale e civile esterno nella gestione dell'area protetta",
        ],
    ],

    'ObjectivesSupportsAndConstraints' => [
        'module_info' => "Stabilire e descrivere gli obiettivi per i <b>vincoli/conflitti o fattori di sostegno/conformità</b> per l'area protetta<br /> Gli obiettivi inseriti di seguito saranno utilizzati per migliorare la gestione e, più specificamente, per le fasi di pianificazione, mobilitazione delle risorse (input) e processo, nonché per il monitoraggio delle attività di gestione dell'area protetta.<br />Le soglie di performance GL per questi elementi di conservazione corrispondono alla Componente 4 - Criterio 4.1 - Indicatore generico 4.1.1 o 4.1.2.",
    ],

    'Menaces' => [
        'title' => 'Minacce',
        'fields' => [
            'Aspect' => 'Valutazione delle minacce (riportata automaticamente da CTX 5.1)',
            'IncludeInStatistics' => 'Dovrebbe essere una priorità nella gestione?',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'module_info_EvaluationQuestion' => [
            "L'area protetta ha chiaramente identificato e integrato nella propria gestione le minacce che potrebbero incidere sulla biodiversità, sul patrimonio culturale o sui servizi ecosistemici dell'area?",
        ],
        'module_info_Rating' => [
            "Valutare il livello di integrazione delle minacce più importanti nella gestione dell'area protetta sulla base dell'analisi del calcolatore delle minacce al punto CTX 5.1 del Contesto di intervento, riportata automaticamente di seguito.",
        ],
        'warning_on_save' => 'ATTENZIONE!! <br /> Qualsiasi modifica potrebbe causare la perdita di dati nei seguenti
            moduli di valutazione (se già compilati):<br /><i>I1</i>, <i>PR7</i> e <i>O/C2</i>',
    ],

    'ObjectivesMenaces' => [
        'module_info' => "Definire obiettivi e indicatori target di conservazione per <b>le minacce più importanti cui è esposta</b> l'area protetta<br /> Gli obiettivi inseriti di seguito saranno utilizzati per migliorare la gestione e, più specificamente, per le fasi di pianificazione, mobilitazione delle risorse (input) e processo, nonché per il monitoraggio delle attività di gestione dell'area protetta.<br />Le soglie di performance GL per questi elementi di conservazione corrispondono alla Componente 4 - Criterio 4.1 - Indicatore generico 4.1.1 o 4.1.2, considerando le minacce come condizione da migliorare per prevenire la perdita del valore.",
    ],

    'RegulationsAdequacy' => [
        'title' => 'Adeguatezza delle disposizioni giuridiche e normative',
        'fields' => [
            'Regulation' => 'Criteri – Concetto misurato – Variabile',
            'EvaluationScore' => 'Adeguatezza',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'predefined_values' => [
            'Istituzione e designazione (es. parco nazionale)',
            "Chiarezza della delimitazione giuridica dell'area protetta (es. confini naturali come i fiumi, confini non naturali, diritti consuetudinari, enclave, ecc.).",
            "Regolamento interno per la gestione dell'area protetta",
            'Ratifica e applicazione delle convenzioni internazionali (CITES, CBD, Nagoya, CMS, Patrimonio mondiale, RAMSAR, ecc.)',
            'Leggi sulle aree protette e sulla conservazione',
            'Leggi sulla gestione delle risorse naturali (complementari alle leggi sulla conservazione)',
            'Leggi e convenzioni sulla ricerca in materia di biodiversità e risorse naturali',
            'Leggi sui diritti fondiari',
            'Diritto consuetudinario',
            'Accordi volontari, compresi i partenariati pubblico-privati (che possono includere, ad es., programmi volontari di biodiversity offset)',
            "Imposte, oneri, tariffe d'uso (es. biglietti d'ingresso ai parchi marini)",
            'Certificazione, etichettatura ecologica (es. MSC Marine Stewardship Council)',
            "Chiusure spaziali e temporali della pesca; limiti al numero e alle dimensioni delle imbarcazioni (controlli degli input); altre restrizioni o divieti d'uso (es. CITES)",
            'Standard (es. MARPOL per le navi); divieti di pesca con la dinamite o di attrezzi da pesca',
            'Limiti di cattura o quote (controlli degli output)',
            'Licenze, es. acquacoltura e parchi eolici offshore',
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area protetta",
                '0' => 'Del tutto inadeguato',
                '1' => 'Piuttosto inadeguato',
                '2' => 'Adeguato',
                '3' => 'Pienamente adeguato',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "Le attuali disposizioni giuridiche e normative sono adeguate alle attività di conservazione e di gestione delle risorse naturali nell'area protetta?",
            "<i>Una legislazione e disposizioni normative adeguate sono alla base di un quadro di governance e gestione efficace e solido per l'area protetta e, soprattutto, per garantirne la sostenibilità a lungo termine per le generazioni presenti e future</i>",
        ],
        'module_info_Rating' => [
            "Identificare e valutare l'adeguatezza delle attuali disposizioni giuridiche e normative per la conservazione e la gestione delle risorse naturali nell'area protetta",
        ],
    ],

    'DesignAdequacy' => [
        'title' => "Progettazione e configurazione dell'area protetta",
        'fields' => [
            'Values' => 'Criteri – Concetto misurato – Variabile',
            'EvaluationScore' => 'Adeguatezza',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'predefined_values' => [
            'Dimensione (superficie)',
            "Configurazione o forma dell'area protetta",
            "Rapporto confini/superficie, valore basato sull'analisi del contesto di intervento, punto CTX 2",
            "Zona di confine (aree vicine ai confini, immediatamente all'esterno dell'area protetta, con regole speciali sull'uso delle risorse)",
            "Zone cuscinetto (aree che circondano un'area protetta, in cui si adottano una gestione speciale dell'uso delle risorse e misure speciali di sviluppo per accrescere il valore di conservazione dell'area protetta)",
            'Corridoi',
            'Integrità del bacino idrografico',
            'Zona no-use',
            'Zona no-take',
            'Zone cuscinetto per usi tradizionali',
            'Zone cuscinetto per attività educative e/o ricreative',
            'Zona multiuso',
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area protetta",
                '0' => 'Del tutto inadeguato',
                '1' => 'Piuttosto inadeguato',
                '2' => 'Adeguato',
                '3' => 'Pienamente adeguato',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "La progettazione e la configurazione dell'area protetta sono adeguate a proteggere specie, habitat e altri valori e a mantenere i processi naturali (es. bacini idrografici)?",
            "Metodologia di riferimento. La progettazione e la configurazione (configurazione spaziale o forma) influenzano la gestione degli ecosistemi, della biodiversità e degli altri valori di un'area protetta. Progettare aree protette per tutelare i valori è complesso e non tutte le aree protette hanno una progettazione e una configurazione ottimali per rappresentare e mantenere i propri ecosistemi, la biodiversità e gli altri valori. L'attuale configurazione spaziale dell'area protetta dovrebbe essere valutata rispetto all'obiettivo di conservarne i valori chiave. L'analisi dovrebbe mostrare se la progettazione e la configurazione sono adeguate a proteggere pienamente ecosistemi rappresentativi, biodiversità e altri valori, o se debba essere proposta, ove fattibile, una configurazione migliore.",
        ],
        'module_info_Rating' => [
            "Valutare se la progettazione e la configurazione dell'area protetta (sulla base dell'analisi del Contesto di intervento, punto CTX2) sono adeguate a garantire che i suoi valori chiave siano protetti e possano essere ben gestiti.",
        ],
    ],

    'BoundaryLevel' => [
        'title' => "Demarcazione dell'area protetta",
        'fields' => [
            'Boundaries' => 'Grado di segnalazione dei confini',
            'BoundariesComments' => 'Commenti/Spiegazione',
            'Adequacy' => 'Adeguatezza dei confini',
            'EvaluationScore' => 'Adeguatezza',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'predefined_values' => [
            'Corrispondenza dei confini segnalati con lo status giuridico',
            'Adeguatezza dei confini segnalati',
            'Confini segnalati da elementi naturali (es. fiumi)',
            'Confini chiaramente demarcati, non ambigui e quindi facilmente interpretabili (es. cartelli, pali, segnali, recinzioni, boe, ecc.)',
            'Riconoscimento dei confini da parte delle autorità',
            'Riconoscimento dei confini da parte delle comunità/degli utilizzatori',
            'Approccio collaborativo che coinvolge agenzie nazionali e stakeholder pertinenti nella demarcazione dei confini',
            'Pubblicazione di informazioni sulla demarcazione dei confini',
            'Demarcazione e definizione di confini legali coerenti con le norme e, se necessario, con il diritto internazionale',
            'Demarcazione mediante la fonte ufficiale dei dati di riferimento',
            'Confini registrati con coordinate geografiche (gradi, minuti, secondi)',
            "Demarcazione delle zone d'uso dell'AP (zonizzazione)",
            'Demarcazione dei confini, o di parte di essi, che sono mobili [es. rive, fiumi, ecc.] e che possono richiedere una revisione',
            "Demarcazione tramite elementi naturali con un'indicazione chiara (es. dati sulle maree o sulle piene dei fiumi – livello medio di bassa marea, livello medio di alta marea, ecc.)",
        ],
        'ratingLegend' => [
            'Boundaries' => [
                '0' => '0–15%',
                '1' => '16–30%',
                '2' => '31–45%',
                '3' => '46–60%',
                '4' => '61–75%',
                '5' => '76–90%',
                '6' => '91–100%',
            ],
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area protetta",
                '0' => 'Del tutto inadeguato (0-30% del fabbisogno)',
                '1' => 'Piuttosto inadeguato (31-60% del fabbisogno)',
                '2' => 'Adeguato (61-90% del fabbisogno)',
                '3' => 'Pienamente adeguato (91-100% del fabbisogno)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "I confini dell'area protetta sono segnalati e adeguati?",
            "La demarcazione fisica di un'area protetta è in genere un obbligo di legge. La demarcazione dei confini risponde all'esigenza di segnalare il limite dell'area protetta stabilito dalla legislazione specifica. La demarcazione delle aree protette è utile dal punto di vista giuridico, poiché consente di definire esattamente dove applicare uno specifico quadro normativo (ad es. l'applicazione di sanzioni). Va tuttavia notato che, per quanto utile, la demarcazione non è di per sé una misura di protezione sufficiente e che la conoscenza e l'accettazione dei confini dell'area protetta da parte degli stakeholder sono necessarie per la conservazione.",
        ],
        'module_info_Rating' => [
            'Valutare  <ol type="A"><li>il grado di segnalazione dei confini dell\'area protetta</li><li>l\'adeguatezza della demarcazione dei confini per la gestione dell\'area protetta</li></ol>',
        ],
    ],

    'ManagementPlan' => [
        'title' => 'Piano di gestione',
        'fields' => [
            'PlanExistence' => 'A) Esiste un piano di gestione?',
            'PlanUptoDate' => 'Il piano di gestione è aggiornato?',
            'PlanApproved' => 'Il piano di gestione è stato approvato?',
            'PlanImplemented' => 'Il piano di gestione è attuato?',
            'VisionAdequacy' => 'B) Adeguatezza della visione, della missione e degli obiettivi del piano di gestione alle esigenze di conservazione',
            'PlanAdequacyScore' => 'C) Adeguatezza in termini di chiarezza e applicabilità',
            'Comments' => 'Commenti / Spiegazione',
        ],
        'ratingLegend' => [
            'VisionAdequacy' => [
                '0' => 'La visione, la missione e gli obiettivi del piano di gestione sono del tutto inadeguati',
                '1' => 'La visione, la missione e gli obiettivi del piano di gestione sono piuttosto inadeguati',
                '2' => 'La visione, la missione e gli obiettivi del piano di gestione sono adeguati',
                '3' => 'La visione, la missione e gli obiettivi del piano di gestione sono pienamente adeguati',
            ],
            'PlanAdequacyScore' => [
                '0' => "La chiarezza e l'applicabilità della visione, della missione e degli obiettivi sono del tutto inadeguate (0-30% del fabbisogno)",
                '1' => "La chiarezza e l'applicabilità della visione, della missione e degli obiettivi sono piuttosto inadeguate (31-60% del fabbisogno)",
                '2' => "La chiarezza e l'applicabilità della visione, della missione e degli obiettivi sono adeguate (61-90% del fabbisogno)",
                '3' => "La chiarezza e l'applicabilità della visione, della missione e degli obiettivi sono pienamente adeguate (91-100% del fabbisogno)",
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "Esiste un piano di gestione, ed è adeguato e concretamente attuabile per l'area protetta?",
            "Il piano di gestione è un documento che definisce l'approccio e le finalità della gestione, insieme a un quadro per il processo decisionale, applicabili a una specifica area protetta per un determinato periodo di tempo. Fondamentali per il successo del piano sono la più ampia consultazione possibile degli stakeholder e lo sviluppo di obiettivi che possano essere concordati e rispettati da tutti coloro che hanno un interesse nell'uso e nella sopravvivenza dell'area in questione (da IUCN: Guidelines for Management Planning of Protected Areas, 2008).",
        ],
        'module_info_Rating' => [
            "Valutare: A) lo stato del piano di gestione, B) l'adeguatezza della visione, della missione e degli obiettivi indicati nel piano e C) l'adeguatezza del piano di gestione alle esigenze di conservazione",
        ],
    ],

    'WorkPlan' => [
        'title' => "Piano di lavoro/d'azione (terrestre) o piano di monitoraggio (AMP)",
        'fields' => [
            'PlanExistence' => "A) Esiste un piano di lavoro/d'azione o un piano di monitoraggio? Sì/no",
            'PlanUptoDate' => "Il piano di lavoro/d'azione o di monitoraggio è aggiornato (copre il periodo corrente)? Sì/no",
            'PlanApproved' => "Il piano di lavoro/d'azione o di monitoraggio è stato ufficialmente approvato? Sì/no",
            'PlanImplemented' => "Il piano di lavoro/d'azione o di monitoraggio è in fase di attuazione? Sì/no",
            'VisionAdequacy' => "B) Adeguatezza delle attività e dei risultati del piano di lavoro/d'azione o di monitoraggio rispetto agli obiettivi del piano di gestione",
            'PlanAdequacyScore' => "C) Adeguatezza in termini di chiarezza e applicabilità delle attività e dei risultati stabiliti del piano di lavoro/d'azione o di monitoraggio",
            'Comments' => 'Commenti/Spiegazione',
        ],
        'ratingLegend' => [
            'VisionAdequacy' => [
                '0' => "Le attività e i risultati del piano di lavoro/d'azione o di monitoraggio sono del tutto inadeguati rispetto agli obiettivi del piano di gestione (0-30% del fabbisogno)",
                '1' => "Le attività e i risultati del piano di lavoro/d'azione o di monitoraggio sono inadeguati rispetto agli obiettivi del piano di gestione (31-60% del fabbisogno)",
                '2' => "Le attività e i risultati del piano di lavoro/d'azione o di monitoraggio sono adeguati rispetto agli obiettivi del piano di gestione (61-90% del fabbisogno)",
                '3' => "Le attività e i risultati del piano di lavoro/d'azione o di monitoraggio sono pienamente adeguati rispetto agli obiettivi del piano di gestione (91-100% del fabbisogno)",
            ],
            'PlanAdequacyScore' => [
                '0' => "La chiarezza e l'applicabilità delle attività e dei risultati attesi sono del tutto inadeguate",
                '1' => "La chiarezza e l'applicabilità delle attività e dei risultati attesi sono piuttosto inadeguate ",
                '2' => "La chiarezza e l'applicabilità delle attività e dei risultati attesi sono adeguate",
                '3' => "La chiarezza e l'applicabilità delle attività e dei risultati attesi sono pienamente adeguate",
            ],
        ],
        'module_info_Rating' => "Valutare: A) lo stato del piano di lavoro/d'azione o di monitoraggio, B) l'adeguatezza delle attività e dei risultati del piano di lavoro/d'azione o di monitoraggio rispetto agli obiettivi del piano di gestione e C) l'adeguatezza in termini di chiarezza e applicabilità delle attività e dei risultati stabiliti del piano di lavoro/d'azione o di monitoraggio",
        'module_info_EvaluationQuestion' => [
            "Esiste un piano di lavoro/d'azione o di monitoraggio, ed è adeguato e concretamente attuabile per l'area protetta?",
            "Un piano di lavoro/d'azione o di monitoraggio è un piano dettagliato che delinea le azioni o attività concrete da svolgere (e da chi, dove e quando) per conseguire gli output e gli outcome stabiliti nel piano di gestione dell'area protetta. Consente di monitorare i progressi nel conseguimento degli output e degli outcome dell'area protetta. Il piano di lavoro/d'azione o di monitoraggio copre generalmente un periodo prestabilito (es. anno solare) e crea un legame all'interno del team, poiché ogni membro è consapevole del proprio ruolo individuale; fornisce inoltre le informazioni necessarie a garantire il successo dell'area protetta nei suoi sforzi di conservazione.",
        ],
    ],

    'Objectives' => [
        'title' => "Obiettivi dell'area protetta",
        'fields' => [
            'Objective' => 'Obiettivo',
            'EvaluationScore' => 'Adeguatezza',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'predefined_values' => [
            'Stato e protezione della biodiversità come valore globale',
            'Specie animali – bandiera, minacciate, endemiche, … –',
            'Specie vegetali – bandiera, minacciate, endemiche, … –',
            "Mitigazione delle minacce dirette e indirette all'area protetta",
            "Servizi ecosistemici – Approvvigionamento (uso sostenibile di cibo, prodotti ittici, materiali, qualità dell'acqua, ecc.)",
            'Servizi ecosistemici – Regolazione (uso sostenibile di protezione dalle tempeste e delle coste, erosione idrica, ecc.)',
            'Servizi ecosistemici – Culturali (uso sostenibile di turismo, pesca tradizionale, ecc.)',
            'Servizi ecosistemici – Supporto (aree marine di riproduzione - habitat nursery, ecc.)',
            'Adattamento al cambiamento climatico',
            'Governance',
            "Sostegno all'economia locale",
            'Sostegno agli aspetti sociali',
            'Turismo e uso antropico',
            'Sistemi di gestione – personale, finanze, acquisti',
            'Infrastrutture e attrezzature',
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area protetta",
                '0' => 'Del tutto inadeguato (0-30% del fabbisogno)',
                '1' => 'Piuttosto inadeguato (31-60% del fabbisogno)',
                '2' => 'Adeguato (61-90% del fabbisogno)',
                '3' => 'Pienamente adeguato (91-100% del fabbisogno)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "Gli obiettivi stabiliti per l'area protetta sono adeguati?",
            "La gestione delle aree protette viene attuata sempre più spesso secondo l'approccio della ‘gestione per obiettivi’. Tale approccio è considerato proattivo, ossia concepito per conseguire un insieme specifico di risultati, anziché reattivo, ossia limitato a rispondere ai problemi quando si presentano. Le finalità e gli obiettivi dell'area protetta devono essere chiaramente compresi. Dovrebbero essere ben definiti e formulati in modo da facilitare il monitoraggio, ma anche riferirsi ai valori chiave dell'area protetta (ossia specie o ecosistemi importanti) o ai principali ambiti di attività di gestione (es. turismo, educazione). In questo strumento distinguiamo in modo netto tra outcome e output.<ul><li>Gli OUTCOME si riferiscono a cambiamenti relativi a FINALITÀ / OBIETTIVI, ossia finalità / obiettivi a lungo termine o visioni espressi nel piano di gestione. Tali finalità / obiettivi sono generalmente enunciati specifici relativi ai valori chiave dell'area protetta (ossia specie o servizi ecosistemici importanti) o ai principali ambiti di attività di gestione (es. turismo, educazione).</li><li>Gli OUTPUT si riferiscono alla realizzazione di ATTIVITÀ a breve termine, generalmente misurate in modo quantitativo, che contribuiscono insieme ad altri risultati al raggiungimento delle finalità a lungo termine o di obiettivi specifici.</li></ul>",
        ],
        'module_info_Rating' => [
            "Valutare l'adeguatezza degli obiettivi del piano di gestione per gli elementi chiave dell'area protetta, sulla base dell'analisi del contesto di intervento, punti CTX1.5, CTX 4, 5, 6, 7, e del contesto di gestione, punti da C 1.1 a C 1.5)",
        ],
    ],

    'ObjectivesPlanification' => [
        'module_info' => "Stabilire e descrivere gli obiettivi per la <b>pianificazione</b> dell'area protetta<br /> Gli obiettivi inseriti di seguito saranno utilizzati per migliorare la gestione e, più specificamente, per le fasi di pianificazione, mobilitazione delle risorse (input) e processo, nonché per il monitoraggio delle attività di gestione dell'area protetta.<br />Le soglie di performance GL per questi elementi di conservazione corrispondono alla Componente ## - Criterio ## - Indicatore generico ##.",
    ],

    'InformationAvailability' => [
        'title' => 'Informazioni di base',
        'fields' => [
            'Element' => 'Punteggio – Concetto misurato – Variabili',
            'EvaluationScore' => 'Disponibilità',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'groups' => [
            'group0' => 'Specie animali (bandiera, minacciate, endemiche, …)',
            'group1' => 'Specie vegetali (bandiera, minacciate, endemiche, …)',
            'group2' => "Habitat e relative dimensioni di land cover - use - take all'interno e all'esterno dell'area protetta",
            'group3' => "Minacce all'area protetta",
            'group4' => "Effetti del cambiamento climatico sugli elementi chiave dell'area protetta",
            'group5' => "Servizi ecosistemici forniti dall'area protetta",
            'group6' => "Designazioni dell'area protetta",
            'group7' => "Vincoli/conflitti o sostegno/conformità esterni relativi all'area protetta",
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                '0' => 'Nessuna o poche informazioni disponibili a supporto della gestione (0-30% del fabbisogno)',
                '1' => 'Informazioni disponibili scarse e insufficienti a supportare la gestione (31-60% del fabbisogno)',
                '2' => 'Informazioni disponibili ma moderatamente sufficienti a supportare la gestione (61-90% del fabbisogno)',
                '3' => 'Informazioni disponibili e ampiamente sufficienti a supportare la gestione (90-100% del fabbisogno)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "Disponete di informazioni sufficienti e mirate a supporto del processo decisionale nella gestione dell'area protetta?",
            "Una gestione efficace delle aree protette richiede conoscenze e informazioni sufficienti a orientare il processo decisionale. La gestione di un'area protetta necessita di analisi solide per sintetizzare e strutturare le informazioni pertinenti, al fine di trovare soluzioni a sfide gestionali concrete. Dati e informazioni di buona qualità sono un prerequisito per un'analisi solida e, senza tali informazioni, non può esserci una buona gestione",
        ],
        'module_info_Rating' => [
            "Analizzare la disponibilità di informazioni a supporto della gestione degli elementi chiave dell'area protetta, sulla base dell'analisi del contesto di intervento, punti CTX 4; 5; 6; 7",
        ],
    ],

    'Staff' => [
        'title' => 'Personale attuale',
        'fields' => [
            'Theme' => 'Criteri – Concetto misurato – Variabile',
            'StaffNumberAdequacy' => 'Adeguatezza del numero di addetti',
            'StaffCapacityAdequacy' => 'Adeguatezza delle capacità del personale',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'StaffNumberAdequacy' => 'Adeguatezza del numero di addetti',
        'ratingLegend' => [
            'StaffNumberAdequacy' => [
                '0' => 'Quasi nessun addetto (tra 0 e 20% del numero richiesto)',
                '1' => 'Personale insufficiente per le attività di gestione essenziali (tra 21 e 40% del numero richiesto)',
                '2' => 'Personale insufficiente per svolgere molte attività di gestione (tra 41 e 60% del numero richiesto)',
                '3' => 'Personale sufficiente per svolgere molte attività, ma non tutte (tra 61 e 80% del numero richiesto)',
                '4' => 'Numero di addetti adeguato a svolgere tutte le attività (tra 81 e 100% del numero richiesto)',
            ],
            'StaffCapacityAdequacy' => [
                '0' => 'Nessuna capacità del personale (0-30% del fabbisogno)',
                '1' => 'Capacità del personale insufficienti (31-60% del fabbisogno)',
                '2' => 'Capacità del personale in linea di principio adeguate, ma da migliorare ulteriormente (61-90% del fabbisogno)',
                '3' => 'Capacità del personale sufficienti (91-100% del fabbisogno)',

            ],
        ],
        'module_info_EvaluationQuestion' => [
            "Il personale è sufficiente a soddisfare le esigenze di gestione dell'area protetta?",
            "Un personale qualificato, competente, motivato e adeguato (nel numero) è fondamentale per il successo delle aree protette. Il fabbisogno di personale è chiaramente correlato alle dimensioni, al tipo, alla densità della vegetazione e alle pressioni e minacce (ossia alla densità umana) di un'area protetta. Ad esempio, le aree protette più piccole e più boscose tendono a richiedere, per la loro protezione, relativamente più personale rispetto alle aree protette di savana, più grandi e aperte, il che comporta costi del personale più elevati. La valutazione si basa sulle informazioni contenute nel piano di gestione o nell'organigramma ufficiale del personale",
        ],
        'module_info_Rating' => [
            "Valutare: A) l'adeguatezza del numero di dipendenti (i risultati sono calcolati automaticamente in base alla valutazione effettuata in CTX 3.1.1), B) l'adeguatezza delle capacità del personale",
        ],
    ],

    'BudgetAdequacy' => [
        'title' => 'Budget attuale',
        'fields' => [
            'EvaluationScore' => 'Adeguatezza del budget attuale',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                '0' => 'Nessun budget (0% del fabbisogno)',
                '1' => 'Inadeguato anche per le attività di gestione essenziali (tra 1 e 25% del fabbisogno)',
                '2' => 'Inadeguato per molte attività di gestione (26-50% del fabbisogno)',
                '3' => 'Adeguato per le attività di gestione essenziali (tra 51 e 70% del fabbisogno)',
                '4' => 'Adeguato per molte attività, ma non tutte (tra 71% e 90% del fabbisogno)',
                '5' => 'Adeguato per tutte le attività (91% o più del fabbisogno)',

            ],
        ],
        'module_info_EvaluationQuestion' => [
            "Il budget attuale è adeguato a una corretta gestione dell'area protetta?",
            "Le aree protette preparano i propri budget operativi ogni anno o per più anni. I principali documenti di pianificazione finanziaria e di budget sono necessari per migliorare l'efficienza e l'efficacia operativa. Il miglioramento si ottiene utilizzando misure di performance e analisi dei processi",
        ],
        'module_info_Rating' => [
            "Valutare l'adeguatezza dei finanziamenti dell'anno in corso dell'area protetta rispetto alle esigenze di conservazione (sulla base dell'analisi del contesto di intervento, punto CTX 3.2)",
        ],
    ],

    'BudgetSecurization' => [
        'title' => 'Garanzia del budget',
        'fields' => [
            'Percentage' => 'A) Valutare in percentuale la "Sicurezza dei finanziamenti futuri"',
            'EvaluationScore' => 'B) Valutare in anni il "Periodo di sicurezza dei finanziamenti futuri"',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'ratingLegend' => [
            'Percentage' => [
                '0' => "Il fabbisogno finanziario di base per la gestione dell'area protetta non è garantito (0–20% del fabbisogno garantito)",
                '1' => "Il fabbisogno finanziario di base per la gestione dell'area protetta è garantito in misura molto debole (21–40% del fabbisogno garantito)",
                '2' => "Il fabbisogno finanziario di base per la gestione dell'area protetta è garantito in misura debole (41-60% del fabbisogno garantito)",
                '3' => "Il fabbisogno finanziario di base per la gestione dell'area protetta è parzialmente garantito (61–75% del fabbisogno garantito)",
                '4' => "Il fabbisogno finanziario di base per la gestione dell'area protetta è relativamente ben garantito (76-90% del fabbisogno garantito)",
                '5' => "Il fabbisogno finanziario di base per la gestione dell'area protetta è garantito (> 90% del fabbisogno garantito)",
            ],
            'EvaluationScore' => [
                '0' => "Il fabbisogno finanziario di base per la gestione dell'area protetta è garantito solo per 1 anno (anno in corso)",
                '1' => "Il fabbisogno finanziario di base per la gestione dell'area protetta è garantito per 2 anni (anno in corso +1 anno)",
                '2' => "Il fabbisogno finanziario di base per la gestione dell'area protetta è garantito per 3 anni (anno in corso +2 anni)",
                '3' => "Il fabbisogno finanziario di base per la gestione dell'area protetta è garantito per 4 o più anni (anno in corso +3 anni e oltre)",
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "Quanta parte del budget necessario è garantita, e per quanto tempo, per coprire le esigenze di base della gestione dell'area protetta?",
            'Un budget sicuro e affidabile è fondamentale per la pianificazione e la gestione delle aree protette, in particolare per le attività su larga scala e a lungo termine. È opportuno effettuare una valutazione realistica del fabbisogno per garantire che tutti i costi associati al piano di lavoro o di gestione possano essere interamente coperti, tenendo presente che alcuni obiettivi richiederanno diversi anni per essere raggiunti. Quando le risorse non sono disponibili, il gestore deve decidere come dare priorità alle attività in termini di tempi e investimenti.',
        ],
        'module_info_Rating' => [
            "Valutare: A) la sicurezza dei finanziamenti e B) il periodo di sicurezza dei finanziamenti per i prossimi anni rispetto alle esigenze di conservazione nell'area protetta",
        ],
    ],

    'ManagementEquipmentAdequacy' => [
        'title' => 'Infrastrutture, attrezzature e strutture',
        'fields' => [
            'Equipment' => 'Criteri – Concetto misurato – Variabile',
            'EvaluationScore' => 'A) Adeguatezza di infrastrutture, attrezzature e strutture (CTX 3.3)',
            'Importance' => "B) Fabbisogno attuale di disponibilità per la gestione dell'area protetta",
            'Comments' => 'Commenti/Spiegazione',
        ],
        'adequacy' => 'Adeguatezza di infrastrutture, attrezzature e strutture',
        'ratingLegend' => [
            'EvaluationScore' => [
                '0' => 'Del tutto inadeguato (0-30% del fabbisogno)',
                '1' => 'Piuttosto inadeguato (31-60% del fabbisogno)',
                '2' => 'Adeguato (61-90% del fabbisogno)',
                '3' => 'Pienamente adeguato (91-100% del fabbisogno)',
            ],
            'Importance' => [
                '0' => 'Normale',
                '1' => 'Alto',
                '2' => 'Molto alto',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "Le infrastrutture, le attrezzature e le strutture dell'area protetta sono adeguate alle esigenze di gestione?",
            "Le infrastrutture, le attrezzature e le strutture sono importanti per garantire e migliorare l'efficienza e l'efficacia operativa dell'area protetta. La loro analisi può fornire una base per la ricerca di finanziamenti aggiuntivi. I donatori dovrebbero essere incoraggiati a contribuire al raggiungimento e al mantenimento di livelli adeguati di infrastrutture, attrezzature e strutture per la gestione delle aree protette",
        ],
        'module_info_Rating' => [
            "Valutare: A) l'adeguatezza di infrastrutture, attrezzature e strutture (risultati calcolati automaticamente sulla base dell'analisi del contesto di intervento, punto CTX 3.3), B) il fabbisogno attuale di disponibilità di specifiche infrastrutture, attrezzature e strutture per l'area protetta",
        ],
    ],

    'ObjectivesIntrants' => [
        'module_info' => "Stabilire e descrivere gli obiettivi per gli <b>input</b> dell'area protetta<br /> Gli obiettivi inseriti di seguito saranno utilizzati per migliorare la gestione e, più specificamente, per le fasi di pianificazione, mobilitazione delle risorse (input) e processo, nonché per il monitoraggio delle attività di gestione dell'area protetta.<br />Le soglie di performance GL per questi elementi di conservazione corrispondono alla Componente ## - Criterio ## - Indicatore generico ##.",
    ],

    'StaffCompetence' => [
        'title' => 'Programma di formazione e capacity building del personale',
        'fields' => [
            'Theme' => 'Criteri – Concetto misurato – Variabile',
            'EvaluationScore' => "A) Adeguatezza dell'analisi delle capacità / dei bisogni del personale e della progettazione del programma di formazione",
            'PercentageLevel' => 'B) Adeguatezza delle attività di capacity building del personale',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                '0' => 'Del tutto inadeguato',
                '1' => 'Piuttosto inadeguato',
                '2' => 'Adeguato',
                '3' => 'Pienamente adeguato',
            ],
            'PercentageLevel' => [
                '0' => 'Attività di capacity building del personale del tutto inadeguate',
                '1' => 'Attività di capacity building del personale piuttosto inadeguate',
                '2' => 'Attività di capacity building del personale adeguate, ma da migliorare',
                '3' => 'Attività di capacity building del personale pienamente adeguate (sufficienti e aggiornate)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "L'area protetta attua un programma adeguato di formazione e capacity building che risponda alle esigenze del personale per il raggiungimento degli obiettivi di gestione?",
            "Un personale qualificato, competente e motivato è fondamentale per il successo delle aree protette. La formazione del personale è sempre più riconosciuta come componente vitale di una gestione efficiente delle aree protette. L'obiettivo principale della formazione è accrescere la capacità del personale di adattarsi a nuove sfide, utilizzando, se necessario, approcci innovativi. L'analisi di questo punto tiene conto dell'adeguatezza (A) della progettazione del programma di formazione (compresi analisi, risorse e progettazione) e (B) delle attività di capacity building (compresi lo sviluppo e l'erogazione della formazione) rispetto alle capacità e ai bisogni del personale per le esigenze di gestione dell'area protetta",
        ],
        'module_info_Rating' => [
            "Per le diverse categorie / funzioni del personale (es. dirigenti, guardaparco, ecc.) valutare l'adeguatezza: (A) della progettazione del programma di formazione e (B) delle attività di capacity building del personale",
        ],
    ],

    'HRmanagementPolitics' => [
        'title' => 'Politiche e procedure di gestione delle risorse umane',
        'fields' => [
            'Conditions' => 'Criteri – Concetto misurato – Variabile',
            'EvaluationScore' => 'Adeguatezza delle politiche e procedure di gestione delle risorse umane ',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'predefined_values' => [
            'Retribuzione e benefit',
            'Procedure di reclutamento basate sul merito',
            'Assegnazione delle mansioni',
            'Assegnazione della sede di lavoro',
            'Salute, sicurezza e protezione',
            'Possibilità di carriera e promozione',
            'Equità di genere ed etnica',
            'Regole per ridurre favoritismi e discriminazioni',
            'Formazione e sviluppo',
            'Gestione dei rapporti con i dipendenti',
            'Sistemi informativi delle risorse umane',
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area protetta",
                '0' => 'Del tutto inadeguato (0-30% del fabbisogno)',
                '1' => 'Piuttosto inadeguato (31-60% del fabbisogno)',
                '2' => 'Adeguato (61-90% del fabbisogno)',
                '3' => 'Pienamente adeguato (91-100% del fabbisogno)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "L'area protetta ha adottato politiche, procedure e linee guida adeguate di gestione delle risorse umane per il reclutamento, la promozione, la retribuzione, le prestazioni, la valutazione e la formazione del personale, i suoi doveri e il codice di condotta?",
            "Le politiche sulle risorse umane definiscono l'approccio e le misure da adottare nella gestione del personale. Forniscono inoltre linee guida per la gestione delle risorse umane su vari aspetti quali reclutamento, promozione, retribuzione, prestazioni, valutazione e formazione, ma anche doveri del personale, codice di condotta, procedure disciplinari, ecc. La definizione di politiche, procedure e linee guida chiare può contribuire a dimostrare, sia internamente sia esternamente, che l'area protetta soddisfa i requisiti di equità, diversità, etica e formazione, nonché gli impegni di conformità normativa e di buona governance delle risorse umane nei confronti dei dipendenti dell'area protetta",
        ],
        'module_info_Rating' => [
            "Valutare l'adeguatezza delle disposizioni delle politiche, procedure e linee guida di gestione delle risorse umane per l'area protetta",
        ],
    ],

    'HRmanagementSystems' => [
        'title' => 'Condizioni di lavoro e motivazione del personale',
        'fields' => [
            'Conditions' => 'Criteri – Concetto misurato – Variabile',
            'EvaluationScore' => 'Adeguatezza della motivazione del personale ',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'predefined_values' => [
            'Obiettivi chiari e specifici per gli incarichi',
            'Lealtà e integrità di dirigenti e responsabili',
            'Feedback e coaching da parte di dirigenti e responsabili',
            'Stimolo e motivazione a svolgere le attività',
            'Feedback sulle attività svolte',
            'Autonomia per svolgere adeguatamente i compiti',
            'Coinvolgimento del personale nelle decisioni relative al proprio lavoro e alle proprie mansioni',
            'Retribuzione adeguata (salari, premi e previdenza sociale)',
            'Condizioni di lavoro adeguate (attrezzature di lavoro, divise, ecc.)',
            'Motivazione da parte delle autorità politiche, amministrative e militari',
            'Motivazione da parte delle autorità giudiziarie',
            'Motivazione da parte delle comunità locali',
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area protetta",
                '0' => 'Del tutto inadeguato (0-30% del fabbisogno)',
                '1' => 'Piuttosto inadeguato (31-60% del fabbisogno)',
                '2' => 'Adeguato (61-90% del fabbisogno)',
                '3' => 'Pienamente adeguato (91-100% del fabbisogno)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "La gestione dell'area protetta utilizza misure / approcci / strumenti adeguati per garantire la motivazione del personale?",
            "Per un'area protetta, un personale motivato è essenziale per ottenere successi nella conservazione. Le condizioni di lavoro e la motivazione influenzano fortemente la capacità del personale di svolgere il proprio lavoro. Dirigenti e responsabili devono comprendere la necessità di offrire un ambiente di lavoro che crei e mantenga la motivazione del personale a conseguire risultati di conservazione",
        ],
        'module_info_Rating' => [
            "Valutare l'adeguatezza delle misure / degli approcci / degli strumenti di motivazione del personale nell'area protetta",
        ],
    ],

    'GovernanceLeadership' => [
        'title' => "Orientamento gestionale dell'area protetta",
        'fields' => [
            'EvaluationScoreGovernace' => "A) Adeguatezza della comunicazione della direzione sulla missione e sui valori dell'area protetta",
            'EvaluationScoreLeadership' => "B) Adeguatezza dell'approccio orientato ai risultati della direzione",
            'Comments' => 'Commenti/Spiegazione',
        ],
        'ratingLegend' => [
            'EvaluationScoreGovernace' => [
                '0' => "La comunicazione sulla visione, sulla missione e sui valori dell'area protetta per influenzare prestazioni, sostegno e feedback del personale è assente o estremamente limitata (tra 0 e 25% del fabbisogno)",
                '1' => "La comunicazione sulla missione, sulla visione e sui valori dell'area protetta per influenzare prestazioni, sostegno e feedback del personale non è abbastanza chiara (tra 26 e 50% del fabbisogno)",
                '2' => "La comunicazione sulla visione, sulla missione e sui valori dell'area protetta per influenzare prestazioni, sostegno e feedback del personale è chiara ma non completa (tra 51 e 75% del fabbisogno)",
                '3' => "La comunicazione sulla visione, sulla missione e sui valori dell'area protetta per influenzare prestazioni, sostegno e feedback del personale è completa (tra 76 e 100% del fabbisogno)",
            ],
            'EvaluationScoreLeadership' => [
                '0' => "La direzione non è orientata ai risultati nel perseguire la visione, la missione e la conservazione dei valori dell'area protetta",
                '1' => "La direzione è scarsamente orientata ai risultati nel perseguire la visione, la missione e la conservazione dei valori dell'area protetta",
                '2' => "La direzione è generalmente orientata ai risultati nel perseguire la visione, la missione e la conservazione dei valori dell'area protetta",
                '3' => "La direzione è fortemente orientata ai risultati nel perseguire la visione, la missione e la conservazione dei valori dell'area protetta",
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "La direzione dell'area protetta fornisce indirizzi e orientamenti adeguati per intraprendere ed eseguire i compiti?",
            "La direzione dell'area protetta dovrebbe fornire indirizzi e orientamenti adeguati per tutte le attività relative al lavoro d'ufficio e sul campo, all'uso delle risorse, alla stewardship, all'applicazione della legge, al monitoraggio, ecc. La valutazione dell'orientamento gestionale dovrebbe stabilire se esso sia ancora pertinente, efficace e attuale o se siano necessari cambiamenti. Talvolta possono essere necessari adeguamenti per garantire che la direzione fornisca indirizzi adeguati alla realizzazione degli output e degli outcome attesi",
        ],
        'module_info_Rating' => "Valutare l'adeguatezza: (A) della comunicazione della direzione sulla missione e sui valori dell'area protetta e (B) dell'approccio orientato ai risultati della direzione",
    ],

    'AdministrativeManagement' => [
        'title' => 'Gestione del budget e delle finanze',
        'fields' => [
            'Aspect' => 'Criteri - Concetto misurato – Variabili',
            'EvaluationScore' => 'Punteggio: predisposizione degli elementi di base della gestione del budget e delle finanze',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'predefined_values' => [
            'Coerenza: le politiche e i sistemi finanziari rimangono coerenti nel tempo',
            'Accountability: siete in grado di spiegare e dimostrare a tutti i funzionari / stakeholder come avete utilizzato le risorse e che cosa avete realizzato',
            "Trasparenza: l'organizzazione è trasparente riguardo al proprio lavoro e alle proprie finanze e mette le informazioni a disposizione di tutti i funzionari/stakeholder",
            "Integrità: le persone dell'organizzazione operano con onestà e correttezza",
            "Gestione finanziaria responsabile: l'organizzazione ha buona cura delle risorse finanziarie ricevute e garantisce che siano utilizzate per lo scopo previsto.",
            "Standard contabili: il sistema dell'organizzazione per la tenuta delle registrazioni e della documentazione finanziaria segue standard contabili esterni riconosciuti",
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area protetta",
                '0' => 'Mai',
                '1' => 'Raramente',
                '2' => 'A volte',
                '3' => 'Spesso',
                '4' => 'Sempre',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "Il budget e le risorse finanziarie sono gestiti bene, in modo da soddisfare le esigenze di gestione essenziali e prioritarie dell'area protetta?",
            "La gestione del budget e delle finanze di un'area protetta dovrebbe essere solida, in modo da consentire un'adeguata definizione del budget, la ripartizione dei costi delle posizioni tra i programmi, previsioni dinamiche e dettagliate di tali costi, l'integrazione della pianificazione strategica con i dati di misurazione delle performance, ecc. La gestione del budget e delle finanze è più della semplice tenuta della contabilità: è una parte essenziale della pianificazione, dell'organizzazione, del controllo e del monitoraggio delle risorse finanziarie per conseguire gli obiettivi di conservazione dell'area protetta. Una gestione efficace del budget e delle finanze è possibile solo se si dispone di un solido piano di gestione e di lavoro, con politiche e strategie chiare e un insieme di obiettivi concordati.",
        ],
        'module_info_Rating' => [
            'Valutare la predisposizione degli elementi di base necessari per una buona pratica di gestione del budget e delle finanze. (Non esiste un unico modello di sistema di gestione del budget e delle finanze adatto a tutte le organizzazioni, ma vi sono alcuni elementi di base che devono essere presenti per una buona pratica)',
        ],
    ],

    'EquipmentMaintenance' => [
        'title' => 'Manutenzione di infrastrutture, attrezzature e strutture',
        'fields' => [
            'Equipment' => 'Criteri - Concetto misurato – Variabili',
            'EvaluationScore' => 'Punteggio: adeguatezza della manutenzione',
            'AdequacyLevel' => 'Valore da CTX 3.3',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area protetta",
                '0' => 'Del tutto inadeguato (0-30% del fabbisogno)',
                '1' => 'Piuttosto inadeguato (31-60% del fabbisogno)',
                '2' => 'Adeguato (61-90% del fabbisogno)',
                '3' => 'Pienamente adeguato (91-100% del fabbisogno)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "Le infrastrutture, le attrezzature e le strutture dell'area protetta sono mantenute adeguatamente?",
            "La manutenzione preventiva è la manutenzione ordinaria e ricorrente effettuata su infrastrutture, attrezzature e strutture per mantenerne il funzionamento regolare ed efficiente e contribuire a prolungarne la vita. Infrastrutture, attrezzature e strutture mal mantenute non solo si usurano più rapidamente, ma sprecano risorse e compromettono profondamente la capacità dell'area protetta di conseguire gli obiettivi di conservazione. L'area protetta dovrebbe adoperarsi per prevenire entrambe le situazioni attraverso un programma di manutenzione adeguato",
        ],
        'module_info_Rating' => [
            "Valutare il livello di manutenzione di infrastrutture, attrezzature e strutture rispetto alle esigenze di gestione dell'area protetta (sulla base dell'analisi del contesto di intervento, punto CTX 3.3)",
        ],
    ],

    'ManagementActivities' => [
        'title' => "Gestione dei valori chiave e delle minacce dell'area protetta con azioni specifiche",
        'fields' => [
            'Activity' => 'Criteri - Concetto misurato – Variabile',
            'EvaluationScore' => 'Adeguatezza delle azioni di gestione',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'groups' => [
            'group0' => 'Specie animali (bandiera, minacciate, endemiche, …)',
            'group1' => 'Specie vegetali (bandiera, minacciate, endemiche, …)',
            'group2' => "Habitat più importanti e relative dimensioni dell'area protetta",
            'group4' => "Gestione per mitigare le minacce all'area protetta",
            'group5' => 'Vincoli/conflitti o sostegno/conformità esterni',
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area protetta",
                '0' => 'Del tutto inadeguato (0-30% del fabbisogno)',
                '1' => 'Piuttosto inadeguato (31-60% del fabbisogno)',
                '2' => 'Adeguato (61-90% del fabbisogno)',
                '3' => 'Pienamente adeguato (91-100% del fabbisogno)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "Sono in atto azioni di gestione specifiche per i valori chiave e le minacce dell'area protetta?",
            "L'obiettivo primario della gestione delle aree protette è la conservazione/il ripristino dei valori naturali e dei valori culturali associati. Per preservare questi valori e ridurre al minimo le minacce più significative, i gestori dovrebbero identificare e utilizzare le linee guida, le misure e le best practice di gestione disponibili. Le azioni possono comprendere la conservazione/il ripristino di specie animali e vegetali e di habitat e la gestione di varie minacce (nota: per le azioni di gestione relative all'adattamento al cambiamento climatico e ai servizi ecosistemici vedi PR 17 e PR 18). Esempi di azioni: gestione di animali o piante, gestione dell'ambiente fisico, gestione degli incendi, interventi di rivegetazione, controllo delle specie invasive, gestione delle risorse culturali, riduzione delle minacce, ecc.",
        ],
        'module_info_Rating' => [
            "Elencare tre o più valori chiave, minacce e altri elementi chiave e valutare l'adeguatezza delle relative azioni di gestione (sulla base dell'analisi del contesto di intervento, punti CTX 4 e 5)",
        ],
    ],
    'LawEnforcementImplementation' => [
        'title' => 'Gestione dei pattugliamenti dei guardaparco (law enforcement)',
        'fields' => [
            'Element' => 'Criteri – Concetto misurato – Variabile',
            'Adequacy' => 'Adeguatezza della gestione dei pattugliamenti dei guardaparco',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'groups' => [
            'group0' => 'Gestione dei pattugliamenti terrestri dei guardaparco',
            'group1' => 'Gestione dei pattugliamenti marini dei guardaparco',
        ],
        'predefined_values' => [
            'group0' => [
                'Gestione strategica proattiva',
                'Sorveglianza collaborativa (protezione ottenuta combinando applicazione della legge e collaborazione con le comunità)',
                'Procedure operative standard (SOP)',
                'Procedure operative di emergenza',
                'Procedure di intervento rapido',
                'Non collaborativa (tecnologia: dati digitali, monitoraggio aereo, ecc. rispetto a scarse prestazioni della tecnologia, guardaparco qualificati)',
                'Tattiche adattabili e diversificate (es. tipi complementari di pattugliamento, come punti di osservazione, pattugliamenti con veicoli/imbarcazioni, appostamenti, ecc.)',
                'Strategie di applicazione della legge che combinano la tecnologia con i pattugliamenti marini (es. monitoraggio satellitare e pattugliamenti con veicoli/imbarcazioni)',
                'Processo decisionale efficiente per le procedure operative standard e di emergenza',
                "Gestione delle unità d'élite (guardaparco/scout con le migliori prestazioni)",
                'Sala di controllo operativo',
                "Avamposti/picchetti - all'interno del parco",
                "Avamposti/picchetti - all'esterno del parco",
                'Pattugliamenti di più giorni',
                'Uso delle informazioni SMART-MIST-RBM per il briefing e il debriefing dei pattugliamenti di law enforcement',
            ],
            'group1' => [
                'Strategie di applicazione della legge che combinano la tecnologia con i pattugliamenti marini (monitoraggio satellitare e idrofoni, sensori elettronici, ecc.)',
                'Uso di sensori visivi ed elettronici di base per i pattugliamenti marini (radar, ottico/infrarosso)',
                'Protezione ottenuta combinando applicazione della legge e collaborazione con le comunità',
                'Uso della sorveglianza collaborativa (copertura in tempo reale e su vaste aree, bassi investimenti rispetto a intervalli di tempo e costi ricorrenti, regolamenti e incentivi, ricetrasmettitori disattivati)',
                'Uso della sorveglianza non collaborativa (tecnologia: radar, ottico/infrarosso, monitoraggio radio rispetto a scarse prestazioni della tecnologia, personale qualificato)',
                "Integrazione tra sistemi di sorveglianza collaborativi e non collaborativi nell'area protetta.",
                'Pattugliamenti di controllo effettuati di notte e in altri orari casuali',
                'Partecipazione regolare a formazione specializzata (formazione di base International Maritime Organization –IMO-, lettura e uso delle carte nautiche, ricerca e soccorso, corso di manutenzione di base dei motori fuoribordo, ecc.)',
                'Aggiornamento e distribuzione continui di una semplice scheda informativa che illustri zonizzazione, regolamenti, restrizioni e multe o sanzioni',
            ],
        ],
        'ratingLegend' => [
            'Adequacy' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area protetta",
                '0' => 'Del tutto inadeguato (0-30%)',
                '1' => 'Piuttosto inadeguato (31-60%)',
                '2' => 'Adeguato (61-90%)',
                '3' => 'Pienamente adeguato (91-100%)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "Quanto sono adeguate la gestione e l'attuazione del law enforcement tramite i pattugliamenti dei guardaparco orientati a garantire la protezione a lungo termine della biodiversità?",
            "La gestione dei pattugliamenti dei guardaparco è un'attività essenziale di law enforcement per far rispettare le norme giuridiche esistenti, volte a garantire la protezione a lungo termine della biodiversità e degli altri valori dell'area protetta. Una gestione efficace delle aree protette richiede l'applicazione della legge a tutti i livelli: pattugliamenti dei guardaparco, intelligence e sistemi di giustizia penale efficaci. Questa fase dell'analisi riguarda il processo di gestione dei pattugliamenti dei guardaparco",
            "(Nota: è disponibile un modulo IMET specifico per un'analisi più approfondita del law enforcement)",
        ],
        'module_info_Rating' => [
            "Valutare l'adeguatezza degli elementi della gestione dei pattugliamenti dei guardaparco orientati a garantire la protezione a lungo termine della biodiversità e degli altri valori",
        ],
    ],

    'IntelligenceImplementation' => [
        'title' => 'Intelligence, indagini, istruzione dei casi e azioni legali (law enforcement)',
        'fields' => [
            'Element' => 'Criteri – Concetto misurato – Variabile',
            'Adequacy' => 'Adeguatezza della gestione di: A) intelligence e indagini; B) gestione delle prove, istruzione dei casi e azioni legali',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'groups' => [
            'group0' => "A) Gestione dell'intelligence e delle indagini - Terrestre",
            'group0b' => "A) Gestione dell'intelligence e delle indagini - Marino e costiero",
            'group1' => 'B) Gestione delle prove, istruzione dei casi e azioni legali - Terrestre',
            'group1b' => 'B) Gestione delle prove, istruzione dei casi e azioni legali - Marino e costiero',
        ],
        'predefined_values' => [
            'group0' => [
                'Unità di intelligence e indagine che orientano e supportano le azioni di pattugliamento dei guardaparco',
                'Organizzazione del sistema di informatori ',
                "Supporto informatico all'intelligence",
                'Sistema di organizzazione e analisi dei dati di intelligence',
                "Collaborazione tra agenzie (es. pubblici ministeri all'interno del servizio faunistico o unità specializzata nel perseguimento dei crimini contro la fauna selvatica)",
                'Collaborazione tra agenzie e ONG (es. EAGLE Network, Africa centrale/occidentale)',
            ],
            'group0b' => [
                'Unità di intelligence e indagine che orientano e supportano le operazioni di pattugliamento marino',
                'Individuazione e sanzione delle attività illegali (come pesca e prelievo)',
                "Conoscenza dei requisiti di legge per l'abbordaggio",
                "Protocolli di abbordaggio: ispezioni, documenti richiesti, cosa controllare e cercare, documentazione dell'ispezione",
                'Interrogatorio e confronto con equipaggi sospetti su attività illegali',
                'Rapporto di abbordaggio standardizzato utilizzato in modo coerente e corretto',
                "Livello di sicurezza personale durante l'abbordaggio",
                'Uso di un modello di valutazione del rischio (GAR -GREEN-AMBER-RED o equivalente/altro)',
                'Uso di un database per registrare e tracciare le informazioni sulle violazioni',
                'Collaborazione con ONG specializzate in diritto marittimo, applicazione della legge, ecc. (es. Environmental Law Institute (ELI) Ocean Program)',
            ],
            'group1' => [
                'Gestione della scena del crimine',
                'Raccolta e gestione delle prove',
                'Preparazione del verbale di arresto o del rapporto sul caso',
                'Perseguimento dei sospetti',
                'Monitoraggio dei casi e dei trasgressori',
                'Sentenze ottenute in tribunale',
            ],
            'group1b' => [
                'Workshop di formazione per giudici, procuratori e avvocati su norme e regolamenti in materia di mare e pesca',
                'Capacità di sequestrare e trattenere le imbarcazioni dopo una violazione',
                "Capacità di limitare la navigazione entro i confini dell'AMP mediante il rilascio di autorizzazioni",
                'Sequestro di attrezzi da pesca',
                "Capacità di applicare la sospensione temporanea dei permessi di navi, membri dell'equipaggio o armatori",
                'Capacità di revocare le licenze operative di navi, armatori, agenti, personale marittimo o pescatori',
            ],
        ],
        'ratingLegend' => [
            'Adequacy' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area protetta",
                '0' => 'Del tutto inadeguato (0-30%)',
                '1' => 'Piuttosto inadeguato (31-60%)',
                '2' => 'Adeguato (61-90%)',
                '3' => 'Pienamente adeguato (91-100%)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            'Quanto è adeguata la gestione di intelligence / indagini / istruzione dei casi / azioni legali orientata a garantire la protezione a lungo termine della biodiversità?',
            "La gestione dell'intelligence e delle indagini, così come l'istruzione dei casi e le azioni legali, sono attività essenziali di law enforcement per far rispettare le norme giuridiche esistenti, volte a garantire la protezione a lungo termine della biodiversità e degli altri valori dell'area protetta. Una gestione efficace delle aree protette richiede l'applicazione della legge a tutti i livelli: pattugliamenti dei guardaparco, intelligence e sistemi di giustizia penale efficaci. Questa fase dell'analisi è orientata alla valutazione: (A) della gestione dell'intelligence e delle indagini e (B) della gestione delle prove, dell'istruzione dei casi e dell'avvio di azioni legali",
        ],
        'module_info_Rating' => [
            "Valutare l'adeguatezza della gestione di intelligence / indagini / istruzione dei casi / azioni legali orientata a garantire la protezione a lungo termine della biodiversità e degli altri valori",
        ],
    ],

    'StakeholderCooperation' => [
        'title' => 'Cooperazione con gli stakeholder',
        'fields' => [
            'Element' => 'Criteri – Concetto misurato – Variabile',
            'Cooperation' => 'Grado di cooperazione',
            'MPInvolvement' => 'P',
            'MPIImplementation' => 'PM',
            'BAInvolvement' => 'B/A',
            'EEInvolvement' => 'IEC',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'groups' => [
            'group0' => 'Comunità locale',
            'group1' => 'Governo',
            'group2' => 'Scienziati, ricercatori, donatori e ONG',
            'group3' => 'Operatori economici',
            'group4' => 'Altro',
        ],
        'predefined_values' => [
            'group0' => [
                'Autorità tradizionali',
                'Popolazioni indigene',
                'Comunità che vivono vicino al parco o al suo interno',
                'Rightholder',
                'Proprietari terrieri',
                'Utilizzatori locali delle risorse naturali',
                'Utilizzatori locali di prodotti forestali non legnosi NTFP',
                'Gruppi sottorappresentati o svantaggiati',
                'Popolazione esterna alla zona cuscinetto',
            ],
            'group1' => [
                'Governo centrale',
                'Governo locale',
                'Consiglio territoriale / dipartimentale e comunale',
                'Autorità delle aree protette',
                'Servizi territoriali locali',
                'Rappresentanti delle popolazioni locali (rappresentanti parlamentari, ecc.)',
                'Forze armate (forza di polizia paramilitare e marina)',
            ],
            'group2' => [
                'ONG per i diritti sociali',
                'ONG ambientaliste',
                'Scienziati / Ricercatori',
                'Donatori',
            ],
            'group3' => [
                'Operatori turistici privati',
                'Operatori forestali',
                'Operatori della pesca',
            ],
        ],
        'ratingLegend' => [
            'Cooperation' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area protetta",
                '0' => 'Nessuna cooperazione',
                '1' => 'Cooperazione molto scarsa',
                '2' => 'Cooperazione moderata',
                '3' => 'Cooperazione molto elevata',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "Gli stakeholder contribuiscono alla gestione dell'area protetta per sviluppare comprensione e sostegno al raggiungimento dei suoi obiettivi?",
            "In molte aree protette, alcuni o tutti gli stakeholder pertinenti cooperano in modo sostanziale al processo decisionale della gestione relativo alle attività e alla loro attuazione all'interno o all'esterno dell'area protetta. Questa cooperazione può comportare accordi formali o informali. Il livello di cooperazione degli stakeholder in un'area protetta dipende da vari fattori, ma in particolare dalla natura degli stakeholder, dalle pressioni e altre influenze che ne derivano e dalla biodiversità e dai servizi ecosistemici dell'area protetta. Questa fase dell'analisi valuta come alcuni o tutti gli stakeholder pertinenti siano coinvolti nella gestione dell'area protetta in quattro ambiti: (P) pianificazione; (PM) pianificazione e gestione (B/A) benefici/assistenza (IEC) informazione, educazione e comunicazione per la comprensione e il coinvolgimento delle comunità. Il livello ottimale di coinvolgimento e cooperazione degli stakeholder dovrebbe essere determinato individualmente per ciascuna area protetta, poiché ogni area protetta è unica",
        ],
        'module_info_Rating' => [
            "Selezionare (A) gli ambiti in cui gli stakeholder sono coinvolti nella gestione dell'area protetta e valutare (B) il livello di cooperazione:<ul><li><b>P</b>: pianificazione della gestione</li><li><b>PM</b>: attuazione del piano di gestione</li><li><b>B/A</b>: benefici/assistenza</li><li><b>IEC</b>: educazione ambientale, sensibilizzazione e coinvolgimento delle comunità</li></ul>",
        ],
    ],

    'AssistanceActivities' => [
        'title' => 'Benefici/assistenza per le comunità locali',
        'fields' => [
            'Activity' => 'Criteri – Concetto misurato – Variabile',
            'EvaluationScore' => 'Adeguatezza delle attività volte a fornire benefici/assistenza',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'groups' => [
            'group0' => 'Elementi del tenore di vita materiale',
            'group1' => 'Elementi del tenore di vita immateriale',
        ],
        'predefined_values' => [
            'group0' => [
                "Sostegno alle attività locali (es. servizi ecosistemici - gestione dell'approvvigionamento, adattamento al cambiamento climatico, ecc.)",
                'Sostegno alle imprese locali (es. trasformazione di prodotti agricoli, della pesca, forestali, ecc.)',
                'Sostegno ai canali di finanziamento locali',
                'Sostegno alla produzione alimentare e alla piccola agricoltura',
                'Acquisto di prodotti agricoli o ittici per il turismo e il personale',
                'Sostegno alle imprese turistiche',
                "Sostegno ai prodotti tradizionali e all'artigianato per i turisti",
                'Sostegno alla risoluzione dei conflitti uomo-fauna selvatica - indennizzi',
                "Sostegno all'impiego di personale locale nel turismo",
                'Sostegno ai fornitori di servizi locali',
                'Distribuzione dei proventi del turismo',
                'Fornitura di risorse naturali in caso di necessità (es. acqua, fibre, ecc. dalle aree protette durante le crisi o contributo di materiali per edifici sociali come ospedali, scuole, ecc.)',
                "Impiego di popolazione locale nell'area protetta",
                'Impiego di guardaparco provenienti dalla regione',
                'Fornitura di energia elettrica, allacciamento elettrico',
                "Fornitura d'acqua - allacciamento",
                'Sostegno alla costruzione, manutenzione e miglioramento delle strade esterne',
                'Sostegno alla risoluzione dei conflitti uomo-fauna selvatica – indennizzi',
                'Sostegno alla pesca su piccola scala',
                'Sostegno alla costruzione di rimesse per imbarcazioni',
                'Sostegno alla costruzione di parcheggi per imbarcazioni',
            ],
            'group1' => [
                "Rafforzamento della sicurezza nell'area",
                "Riduzione dei conflitti e rafforzamento della gestione e dell'uso sostenibili dei servizi ecosistemici (di approvvigionamento e culturali)",
                'Fornitura di infrastrutture educative (es. edifici)',
                'Fornitura di servizi educativi (insegnamento)',
                'Fornitura di infrastrutture sanitarie (es. edifici, acqua potabile)',
                'Fornitura di servizi sanitari (assistenza sanitaria)',
                'Accesso gratuito al parco',
                'Fornitura di servizi culturali (interazione fisica – intellettuale – emblematica – spirituale con i servizi ecosistemici)',
                'Facilitazione della risoluzione di problemi sociali',
                "Rafforzamento dell'identità e del senso di appartenenza al luogo delle comunità locali",
            ],
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area protetta",
                '0' => 'Del tutto inadeguato (0-30%)',
                '1' => 'Piuttosto inadeguato (31-60%)',
                '2' => 'Adeguato (61-90%)',
                '3' => 'Pienamente adeguato (91-100%)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "L'area protetta svolge attività/programmi volti a fornire benefici/assistenza adeguati alle comunità? ",
            'La gestione delle aree protette si è allontanata dal paradigma storico della protezione totale, in base al quale i progressi nella conservazione erano generalmente considerati a scapito degli interessi delle comunità locali. È ormai ampiamente riconosciuto che le aree protette dovrebbero contribuire allo sviluppo sostenibile e al benessere economico delle comunità vicine. Gli outcome socio-economici positivi delle aree protette sono importanti, ma possono anche essere necessari per garantire che le aree protette continuino a produrre solidi outcome ecologici. In molti casi di studio in tutto il mondo, la mancanza di benefici/assistenza adeguati per le comunità locali è stata collegata al fallimento degli outcome di conservazione delle iniziative sulle aree protette. Di conseguenza, gli standard internazionali di best practice promuovono una valutazione delle aree protette che tenga conto sia degli outcome ecologici sia di quelli socio-economici (Fonti UNESCO - IUCN).',
        ],
        'module_info_Rating' => [
            "Valutare l'adeguatezza delle attività/del programma che l'area protetta svolge per fornire benefici/assistenza alle comunità",
        ],
    ],

    'EnvironmentalEducation' => [
        'title' => 'Educazione ambientale e sensibilizzazione del pubblico',
        'fields' => [
            'Activity' => 'Criteri – Concetto misurato – Variabile',
            'EvaluationScore' => 'Adeguatezza delle attività di educazione ambientale e sensibilizzazione del pubblico',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'predefined_values' => [
            'Programmi di conservazione comunitaria',
            "Programmi di sensibilizzazione nei villaggi intorno all'area protetta",
            "Programmi di sensibilizzazione tra i residenti al di fuori dei villaggi intorno all'area protetta",
            'Programma di educazione ambientale nelle scuole',
            "Programmi radiofonici sull'area protetta (es. su stazioni radio comunitarie)",
            "Programmi televisivi sull'area protetta",
            'Conferenze e dibattiti sulla conservazione',
            "Visite guidate nell'area protetta per le comunità locali",
            'Materiale di educazione ambientale distribuito alle scuole',
            'Operazioni di raccolta rifiuti e pulizia',
            'Sensibilizzazione del pubblico (es. ecomuseo)',
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area protetta",
                '0' => 'Del tutto inadeguato (0-30%)',
                '1' => 'piuttosto inadeguato (31-60%)',
                '2' => 'adeguato (61-90%)',
                '3' => 'pienamente adeguato (91-100%)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "L'area protetta svolge attività/programmi di educazione ambientale e sensibilizzazione del pubblico specificamente collegati alle esigenze e agli obiettivi di conservazione/gestione delle risorse naturali?",
            "L'educazione ambientale può svolgere un ruolo efficace nel creare consapevolezza della necessità di proteggere e preservare l'ambiente e di migliorare la qualità della vita umana. Può aiutare le persone a trovare un equilibrio tra i propri bisogni vitali e quelli dell'ambiente naturale che fornisce servizi ecosistemici (di approvvigionamento, regolazione, culturali e di supporto) alle comunità all'interno e all'esterno, vicine e lontane dall'area protetta (tenendo conto della designazione specifica dell'area protetta). L'educazione ambientale comprende l'istruzione e la formazione, formali e informali, che accrescono la capacità umana di partecipare alla gestione ambientale e alla soluzione di crisi e sfide ambientali, compreso il cambiamento climatico. Ciò può essere ottenuto aumentando la consapevolezza e cambiando efficacemente la prospettiva delle persone sull'ambiente",
        ],
        'module_info_Rating' => [
            "Valutare l'adeguatezza delle attività/dei programmi di educazione ambientale e sensibilizzazione del pubblico sostenuti dall'area protetta",
        ],
    ],

    'VisitorsManagement' => [
        'title' => 'Gestione delle strutture e dei servizi per i visitatori',
        'fields' => [
            'Aspect' => 'Criteri – Concetto misurato – Variabile',
            'EvaluationScore' => 'Adeguatezza delle strutture e dei servizi per i visitatori',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'predefined_values' => [
            "Procedure di gestione del turismo correlate agli obiettivi/outcome favorevoli dei valori dell'area protetta",
            'Esistenza di obiettivi specifici per la gestione del turismo e dei visitatori',
            'Sensibilizzazione sulle conseguenze delle attività ecoturistiche',
            'Uso della zonizzazione per gestire diverse opportunità ricreative preservando i valori importanti',
            'Diversificazione del turismo attraverso la promozione dei valori biofisici, culturali e sociali',
            'Impegno di stakeholder e rightholder a stabilire consenso e partenariato per la realizzazione delle attività turistiche',
            'Benefici economici garantiti per le aree protette',
            'Strategia e programmi di informazione e comunicazione a sostegno della sostenibilità dei programmi turistici',
            'Gestione di alloggio, ristorazione e attività ricreative',
            'Gestione del trasporto e della sicurezza dei visitatori',
            'Alloggio, ristorazione e attività ricreative per persone con disabilità ',
            'Gamma di esperienze disponibili per i visitatori',
            "Guide turistiche nell'area protetta",
            'Sviluppo costante delle attrazioni turistiche',
            "Sense of place (preservare o migliorare il carattere specifico dell'area naturale)",
            'Dati di monitoraggio del turismo',
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area protetta",
                '0' => 'Del tutto inadeguato (0-30%)',
                '1' => 'Piuttosto inadeguato (31-60%)',
                '2' => 'Adeguato (61-90%)',
                '3' => 'Pienamente adeguato (91-100%)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "L'area protetta gestisce (progetta, realizza, mantiene e migliora) le strutture e i servizi per i visitatori necessari al turismo ambientale?",
            'Il turismo nelle aree protette è un settore ampio e in crescita. Il turismo è un servizio ecosistemico fondamentale che può contribuire direttamente e indirettamente alle aree protette come strategia globale di conservazione, compreso il raggiungimento degli Aichi target relativi a conservazione, sviluppo delle comunità e sensibilizzazione del pubblico (CBD, 2012). Il turismo è un fenomeno complesso e le sue interazioni con le aree protette avvengono in contesti storici, culturali e geografici unici, che coinvolgono molteplici valori e stakeholder. Una gestione efficace del turismo nelle aree protette richiede la conoscenza e la comprensione dei contesti di sostenibilità ambientale, sociale ed economica, una gestione compatibile delle strutture e dei servizi per i visitatori e la comprensione di come essi cambiano nel tempo',
        ],
        'module_info_Rating' => [
            "Valutare l'adeguatezza della gestione, da parte dell'area protetta, delle strutture e dei servizi per i visitatori per il turismo ambientale",
        ],
    ],

    'VisitorsImpact' => [
        'title' => "Gestione dell'impatto dei visitatori",
        'fields' => [
            'Impact' => 'Criteri – Concetto misurato – Variabile',
            'EvaluationScore' => "Adeguatezza della gestione dell'impatto dei visitatori",
            'Comments' => 'Commenti/Spiegazione',
        ],
        'predefined_values' => [
            'Azioni per determinare, monitorare e gestire il livello accettabile di impatto dei visitatori',
            "Azioni per ridurre al minimo i cambiamenti indotti dall'uomo (trasporti, alloggi e attività ricreative)",
            "Processo di gestione che bilancia gli obiettivi di conservazione con le attività a scopo di lucro [es. (1) realizzazione di un centro visitatori e di sentieri, (2) limitazione dell'uso per proteggere la biodiversità in un habitat specifico]",
            'Raccolta e comunicazione dei dati di monitoraggio del turismo e delle evidenze sugli impatti per aumentare il coinvolgimento del pubblico e la consapevolezza dei visitatori',
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area protetta",
                '0' => 'Del tutto inadeguato (0-30%)',
                '1' => 'piuttosto inadeguato (31-60%)',
                '2' => 'adeguato (61-90%)',
                '3' => 'pienamente adeguato (91-100%)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "L'area protetta gestisce e mitiga adeguatamente gli impatti dei visitatori?",
            "Promuovere la fruizione ricreativa e il turismo in modo che i visitatori possano conoscere e apprezzare un'area protetta, senza danneggiare i valori per i quali è stata istituita, può essere difficile. I visitatori possono avere un impatto negativo sia sulle risorse sia sull'esperienza di altri visitatori, o possono anche violare inconsapevolmente norme culturali. Un adeguato monitoraggio, una gestione e una mitigazione adeguate degli impatti dei visitatori sono fondamentali per le strategie di gestione del turismo sostenibile, ma vengono spesso trascurati una volta avviato il piano. Senza un'adeguata conoscenza degli effetti delle attività turistiche sull'ambiente naturale del sito e sulle comunità circostanti è impossibile stabilire se la gestione dell'ecoturismo dell'area protetta abbia successo",
        ],
        'module_info_Rating' => "Valutare la gestione dell'impatto dei visitatori sull'area protetta (turismo ambientale)",
    ],

    'NaturalResourcesMonitoring' => [
        'title' => 'Sistemi di monitoraggio delle risorse naturali e culturali',
        'fields' => [
            'Aspect' => 'Criteri – Concetto misurato – Variabile',
            'EvaluationScore' => 'Adeguatezza del monitoraggio',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'predefined_values' => [
            'Progettazione del monitoraggio e sua applicazione sul campo (es. monitoraggio svolto da guardaparco, ricercatori, ecc.)',
            'Capacità istituzionali e risorse tecniche per il monitoraggio',
            "Sicurezza del salvataggio e dell'archiviazione dei dati di monitoraggio",
            "Uso dei dati di monitoraggio per introdurre cambiamenti nella gestione dell'area protetta",
            'Monitoraggio dei principali obiettivi di conservazione',
            'Monitoraggio delle specie (bandiera, minacciate, endemiche, …) ',
            'Monitoraggio degli habitat e delle relative dimensioni di land cover, land use, land take',
            'Monitoraggio degli ecosistemi di acqua dolce (laghi, fiumi, stagni e ruscelli)',
            "Monitoraggio del tenore di vita materiale delle popolazioni nell'area protetta e nella sua zona cuscinetto",
            "Monitoraggio del tenore di vita immateriale delle popolazioni nell'area protetta e nella sua zona cuscinetto",
            "Monitoraggio delle minacce all'area protetta",
            'Monitoraggio degli impatti dei visitatori',
            "Monitoraggio dei servizi ecosistemici forniti dall'area protetta",
            "Monitoraggio degli effetti del cambiamento climatico sugli elementi chiave dell'area protetta",
            'Raccolta e analisi dei dati sulla gestione dei pattugliamenti (es. SMART-MIST, Ranger-Based Monitoring – RBM)',
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area protetta",
                '0' => 'Del tutto inadeguato (0-30%)',
                '1' => 'piuttosto inadeguato (31-60%)',
                '2' => 'adeguato (61-90%)',
                '3' => 'pienamente adeguato (91-100%)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "I sistemi di monitoraggio sono adeguati a monitorare efficacemente la biodiversità e le risorse naturali e culturali dell'area protetta?",
            "Il successo di un programma di monitoraggio dipende dall'analisi dei principali obiettivi di conservazione dell'area protetta, al fine di stabilire criteri e indicatori di monitoraggio specifici. Sotto l'influenza di forze determinanti negative e minacce (crescita demografica ed economica, fenomeni naturali, ecc.), le attività umane esercitano pressione sull'area protetta. Questa pressione si traduce in un cambiamento, un disturbo o un degrado dei valori e delle risorse dell'area protetta. Per anticipare i potenziali problemi e pianificare i migliori interventi nell'area protetta è indispensabile una solida comprensione delle tendenze ambientali e dei servizi ecosistemici (biodiversità, approvvigionamento idrico, approvvigionamento alimentare, qualità delle foreste, minacce, ecc.)",
        ],
        'module_info_Rating' => [
            "Valutare l'adeguatezza dei sistemi di monitoraggio esistenti per la biodiversità e le risorse naturali e culturali dell'area protetta",
        ],
    ],

    'ResearchAndMonitoring' => [
        'title' => 'Ricerca e monitoraggio ecologico a lungo termine',
        'fields' => [
            'Program' => 'Criteri – Concetto misurato – Variabile',
            'EvaluationScore' => 'Adeguatezza della ricerca e del monitoraggio a lungo termine',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'predefined_values' => [
            "Ruolo della ricerca e del monitoraggio ecologico a lungo termine nella gestione dell'area protetta",
            'Fondi/strutture e capacità istituzionali e/o esterni per promuovere e coordinare le attività di ricerca.',
            'Accessibilità e sicurezza dei dati della ricerca',
            'Supporto alla gestione fornito dai dati della ricerca e del monitoraggio ecologico a lungo termine',
            'Ricerca e monitoraggio ecologico a lungo termine delle specie (bandiera, minacciate, endemiche, ecc.)',
            'Ricerca e monitoraggio ecologico a lungo termine degli habitat e delle relative dimensioni di land cover, land use, land take',
            'Ricerca e monitoraggio ecologico a lungo termine degli ecosistemi di acqua dolce (laghi, fiumi, stagni e ruscelli)',
            "Ricerca e monitoraggio a lungo termine del benessere umano delle comunità nell'area protetta e nelle zone cuscinetto",
            "Ricerca e monitoraggio a lungo termine delle minacce all'area protetta",
            "Ricerca e monitoraggio ecologico a lungo termine dei servizi ecosistemici forniti dall'area protetta",
            "Ricerca e monitoraggio ecologico a lungo termine degli effetti del cambiamento climatico sugli elementi chiave dell'area protetta",
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area protetta",
                '0' => 'Del tutto inadeguato (0-30%)',
                '1' => 'Piuttosto inadeguato (31-60%)',
                '2' => 'Adeguato (61-90%)',
                '3' => 'Pienamente adeguato (91-100%)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "L'area protetta coordina o avvia attività di ricerca e monitoraggio ecologico a lungo termine, e ha accesso ai risultati della ricerca e li utilizza nella propria gestione?",
            "Lo scopo della ricerca e del biomonitoraggio in un'area protetta è ottenere informazioni sull'evoluzione a lungo termine di determinate componenti dei suoi ecosistemi, per prevedere problemi futuri e pianificare interventi di gestione. Un'indagine dovrebbe selezionare le aree nonché le specie, gli habitat, le acque, ecc. per valutare la salute ambientale dei valori e dell'importanza dell'area protetta. Le misure funzionali potrebbero essere applicate sempre più spesso come approccio complementare per monitorare l'integrità ecologica dell'area protetta",
        ],
        'module_info_Rating' => [
            "Valutare l'adeguatezza delle azioni / applicazioni di ricerca a supporto della gestione dell'area protetta",
        ],
    ],

    'ClimateChangeMonitoring' => [
        'title' => "Gestione dell'adattamento agli effetti del cambiamento climatico",
        'fields' => [
            'Program' => 'Criteri – Concetto misurato – Variabile',
            'EvaluationScore' => 'Punteggio: adeguatezza delle misure di adattamento',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'predefined_values' => [
            "Gestione dell'adattamento delle specie (es. traslocazione di specie, ecc.)",
            "Gestione dell'adattamento degli habitat e delle relative dimensioni di land cover – use – take all'interno e all'esterno dell'area protetta (evitare la frammentazione forestale, il suolo nudo, ecc.)",
            "Gestione dell'adattamento dei servizi ecosistemici",
            'Riduzione dei fattori di stress che amplificano gli impatti climatici (es. aumentare la connettività, controllare le specie invasive, ecc.)',
            'Mantenimento o ripristino dei processi e delle funzioni degli ecosistemi per promuovere la resilienza (es. ripristinare la vegetazione degradata, ecc.)',
            "Protezione di ecosistemi intatti e connessi (es. rimuovere gli ostacoli nei corsi d'acqua; evitare l'interruzione dei corridoi, ecc.)",
            "Protezione di aree che offriranno habitat futuri a specie costrette a spostarsi (es. stabilire partenariati per proteggere habitat critici all'esterno dell'area protetta per le specie chiave interessate dagli effetti del cambiamento climatico)",
            "Identificazione e protezione dei rifugi climatici (es. ridurre l'uso e il disturbo antropico nei rifugi, ecc.)",
            'Gestione delle reti ecologiche per promuovere la resilienza ecologica agli impatti climatici',
            "Partecipazione a una pianificazione dell'adattamento a scala di paesaggio terrestre e marino che si estende oltre i confini delle singole aree protette",
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area protetta",
                '0' => 'Del tutto inadeguato (0-30%)',
                '1' => 'piuttosto inadeguato (31-60%)',
                '2' => 'adeguato (61-90%)',
                '3' => 'pienamente adeguato (91-100%)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "Come gestisce l'area protetta l'adattamento agli effetti del cambiamento climatico?",
            "La risposta al cambiamento climatico può essere suddivisa in “mitigazione” (azioni che riducono la quantità di anidride carbonica e di altri gas serra nell'atmosfera) e “adattamento” (un adeguamento dei sistemi umani o naturali al clima che cambia). Sebbene le aree protette siano in grado di catturare e immagazzinare carbonio nei propri ecosistemi e di ridurre le emissioni delle proprie attività, la gestione si concentra generalmente sull'adattamento agli effetti del cambiamento climatico",
        ],
        'module_info_Rating' => [
            "Valutare l'adeguatezza delle azioni di gestione relative all'adattamento al cambiamento climatico",
        ],
    ],

    'EcosystemServices' => [
        'title' => 'Gestione dei servizi ecosistemici',
        'fields' => [
            'Intervention' => 'Criteri – Concetto misurato – Variabile',
            'EvaluationScore' => 'Adeguatezza della gestione dei servizi ecosistemici',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'categories' => [
            'title1' => 'Approvvigionamento',
            'title2' => 'Regolazione',
            'title3' => 'Culturali',
            'title4' => 'Supporto',
        ],
        'groups' => [
            'group0' => 'Gestione per la nutrizione (es. acqua, cibo, foraggio, piante medicinali, pesca, ecc.)',
            'group1' => 'Gestione per i materiali (es. riforestazione per la produzione di legname, NTFP per uso sostenibile, altri materiali da estrazione)',
            'group2' => "Gestione per l'energia (es. energia idroelettrica)",
            'group3' => 'Gestione per il flusso di materiali di scarto e sostanze tossiche (es. filtrazione e decomposizione di rifiuti organici e inquinanti nelle acque)',
            'group4' => 'Gestione per il mantenimento delle condizioni biologiche, chimiche e fisiche (es. impollinazione, mitigazione dei danni causati da disastri naturali)',
            'group5' => 'Gestione per un livello elevato di interazioni fisiche (es. conservazione ex situ)',
            'group6' => 'Gestione per un livello elevato di interazioni intellettuali (es. ricerca)',
            'group7' => "Gestione per livelli elevati di interazioni spirituali e/o emblematiche tra l'area protetta e gli stakeholder (es. riti tradizionali)",
            'group8' => 'Gestione per habitat sostenibili (impollinazione delle colture, insetti, ecc.)',
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area protetta",
                '0' => 'Del tutto inadeguato (0-30%)',
                '1' => 'piuttosto inadeguato (31-60%)',
                '2' => 'adeguato (61-90%)',
                '3' => 'pienamente adeguato (91-100%)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "L'area protetta promuove la conservazione e la valorizzazione dei servizi ecosistemici che fornisce?",
            "I servizi ecosistemici sono i molteplici e vari benefici che gli esseri umani traggono gratuitamente dall'ambiente naturale e da ecosistemi correttamente funzionanti. Sono raggruppati in quattro grandi categorie: (1) servizi di approvvigionamento, come la produzione di cibo e acqua; (2) servizi di regolazione, come il controllo del clima e delle malattie; (3) servizi culturali, come i benefici spirituali e ricreativi; e (4) servizi di supporto, come i cicli dei nutrienti, l'impollinazione delle colture o gli habitat che forniscono tutto ciò di cui una singola pianta o un singolo animale ha bisogno per sopravvivere: cibo, acqua e riparo [Millennium Ecosystem Assessment (MA)]",
        ],
        'module_info_Rating' => [
            "Valutare l'adeguatezza delle azioni di gestione che promuovono la conservazione/valorizzazione dei servizi ecosistemici forniti dall'area protetta",
        ],
    ],

    'ObjectivesProcessus' => [
        'module_info' => "Stabilire e descrivere gli obiettivi relativi <b>al processo di attuazione della pianificazione</b> dell'area protetta<br /> Gli obiettivi inseriti di seguito saranno utilizzati per migliorare la gestione e, più specificamente, per le fasi di pianificazione, mobilitazione delle risorse (input) e processo, nonché per il monitoraggio delle attività di gestione dell'area protetta.<br />Le soglie di performance GL per questi elementi di conservazione corrispondono alla Componente ## - Criterio ## - Indicatore generico ##.",
    ],

    'WorkProgramImplementation' => [
        'title' => "Attuazione delle attività del piano di lavoro/d'azione",
        'fields' => [
            'MainCategory' => 'Categoria principale',
            'Category' => 'Categorie di attività',
            'Activity' => 'Attività',
            'TargetedActivity' => 'Attività prevista',
            'EvaluationScore' => 'Livello di attuazione',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                '0' => "Livello di attuazione nullo o molto basso delle attività previste dell'anno precedente (tra 0 e 25%)",
                '1' => "Livello di attuazione basso delle attività previste dell'anno precedente (tra 26 e 50%)",
                '2' => "Livello di attuazione moderato delle attività previste dell'anno precedente (tra 51 e 75%)",
                '3' => "Livello di attuazione elevato delle attività previste dell'anno precedente (tra 76 e 100%)",
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "In che misura l'area protetta ha attuato le principali attività del piano di lavoro?",
            "L'attuazione è la realizzazione, o esecuzione, del piano di lavoro/d'azione annuale o pluriennale relativo alle attività dell'area protetta. In quanto tale, è l'azione che deve seguire qualsiasi attività preliminare di pianificazione, gestione e conservazione. Quando attua un piano di lavoro, l'area protetta può realizzare in modo sostenibile azioni mirate di gestione e conservazione",
        ],
        'module_info_Rating' => [
            "Valutare il livello di attuazione delle principali attività del piano di lavoro/d'azione dell'anno precedente (nel campo dei commenti indicare l'anno di riferimento se si utilizza un piano di lavoro/d'azione pluriennale)",
            '<b>Categoria di attività</b>: es. law enforcement, sviluppo di strutture sociali, educazione ambientale, gestione del turismo, ecc.',
            '<b>Attività</b> = azione appartenente a una delle principali categorie di attività, eseguita per raggiungere uno scopo particolare',
            "In assenza di un piano di lavoro/d'azione è possibile fare riferimento alle categorie e alle attività dell'elemento Processi: Gestione e protezione degli elementi chiave; Relazioni con gli stakeholder; Turismo; Monitoraggio e ricerca; Cambiamento climatico e servizi ecosistemici",
        ],
    ],

    'AreaDomination' => [
        'title' => "Controllo dell'area",
        'fields' => [
            'Patrol' => 'A) Superficie coperta dai pattugliamenti',
            'RapidIntervention' => 'B) Capacità di intervento rapido',
            'AirVehicles' => 'C.1) Mezzi speciali disponibili e adeguati per la sorveglianza',
            'Planes' => "C.2) Mezzi speciali disponibili e adeguati per l'intervento rapido",
            'Comments' => 'Commenti/Spiegazione',
        ],
        'ratingLegend' => [
            'Patrol' => [
                '0' => 'La superficie coperta dai pattugliamenti è minima (da 0 a 25% della superficie)',
                '1' => 'La superficie coperta dai pattugliamenti è limitata (da 26 a 50% della superficie)',
                '2' => 'La superficie coperta dai pattugliamenti è discreta (da 51 a 75% della superficie)',
                '3' => 'La superficie coperta dai pattugliamenti è molto buona (più del 76% della superficie)',
            ],
            'RapidIntervention' => [
                '0' => "La capacità di intervento rapido nell'area protetta è minima (da 0 a 25% della superficie)",
                '1' => "La capacità di intervento rapido nell'area protetta è limitata (da 26 a 50% della superficie)",
                '2' => "La capacità di intervento rapido nell'area protetta è discreta (da 51 a 75% della superficie)",
                '3' => "La capacità di intervento rapido nell'area protetta è molto buona (più del 76% della superficie)",
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "Qual è l'attuale livello di controllo dell'area protetta?",
            "Il controllo dell'area si riferisce alla capacità della direzione del parco di garantire una presenza in una determinata area, ad esempio tramite pattugliamenti regolari, interventi rapidi o sorveglianza aerea. Ove necessario, questa presenza deve essere imposta con frequenza ed efficacia per affrontare minacce quali il bracconaggio o le attività illegali. Lo scopo di un elevato controllo dell'area è prevenire o ridurre al minimo le attività illegali che incidono sulla biodiversità e sui valori culturali o storici, e far rispettare la protezione dell'area protetta e dei suoi confini",
        ],
        'module_info_Rating' => [
            "Valutare il controllo dell'area in base alla percentuale della superficie dell'area protetta in cui la direzione è presente o può essere presente tramite (A) pattugliamenti; (B) interventi rapidi; (C) uso di mezzi speciali",
        ],
    ],

    'AreaDominationMPA' => [
        'title' => "Applicazione della legge nell'AMP",
        'fields' => [
            'Activity' => 'Gamma di attività soggette ad analisi',
            'Patrol' => 'Superficie coperta dai pattugliamenti',
            'RapidIntervention' => 'Capacità di intervento rapido',
            'DetectionRemoteSensing' => 'Rilevamento tramite strumenti di telerilevamento (es. vessel monitoring systems VMS)',
            'SpecialMeansRapidIntervention' => "Mezzi speciali a supporto dell'intervento rapido",
        ],
        'groups' => [
            'group0' => 'Santuario',
            'group1' => 'Aree no-take / Riserva marina',
            'group2' => 'Zone cuscinetto per usi tradizionali',
            'group3' => 'Zone cuscinetto per attività educative e/o ricreative',
            'group4' => 'Controlli in banchina per le imbarcazioni che arrivano in porto',
        ],
        'predefined_values' => [
            'group0' => [
                'Tutte le attività/gli usi vietati',
            ],
            'group1' => [
                'Attività vietate (es. pesca o estrazione di qualsiasi tipo, ancoraggio, navigazione, scarico, ecc.)',
                'Attività consentite (es. ricerca e monitoraggio, ecc.)',
            ],
            'group2' => [
                'Attività vietate (es. pesca illegale e determinati metodi di pesca legali, ancoraggio, scarico)',
                'Attività consentite (es. pesca tradizionale e navigazione limitate e specificate, nuoto e immersioni, ormeggio a boe, ricerca, ecc.) ',
            ],
            'group3' => [
                'Attività consentite (es. pesca tradizionale e navigazione limitate e specificate, nuoto e immersioni, ormeggio a boe, ricerca ed educazione, ecc.)',
            ],
            'group4' => [
                'Attività utilizzate per raccogliere informazioni che possano far luce sui modelli di comportamento illecito. Le strategie in banchina dovrebbero essere adattate per promuovere i controlli più appropriati nelle AMP di grandi dimensioni o per affrontare i problemi di applicazione della legge nelle AMP più piccole e vicine alla costa.',
            ],
        ],
        'ratingLegend' => [
            'Patrol' => [
                '0' => 'La superficie coperta dai pattugliamenti è minima (da 0 a 25% della superficie)',
                '1' => 'La superficie coperta dai pattugliamenti è limitata (da 26 a 50% della superficie)',
                '2' => 'La superficie coperta dai pattugliamenti è discreta (da 51 a 75% della superficie)',
                '3' => 'La superficie coperta dai pattugliamenti è molto buona (più del 76% della superficie)',
            ],
            'RapidIntervention' => [
                '0' => "La capacità di intervento rapido nell'area protetta è minima (da 0 a 25% della superficie)",
                '1' => "La capacità di intervento rapido nell'area protetta è limitata (da 26 a 50% della superficie)",
                '2' => "La capacità di intervento rapido nell'area protetta è discreta (da 51 a 75% della superficie)",
                '3' => "La capacità di intervento rapido nell'area protetta è molto buona (più del 76% della superficie)",
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "Qual è l'attuale livello di applicazione della legge nell'AMP?",
            "L'applicazione della legge nell'AMP si riferisce alla capacità della direzione del parco di garantire una presenza in una determinata area, ad esempio tramite pattugliamenti regolari, interventi rapidi, sorveglianza aerea o rilevamento tramite strumenti di telerilevamento. Ove necessario, questa presenza deve essere imposta con frequenza ed efficacia per affrontare minacce quali il bracconaggio o le attività illegali. Lo scopo di un'elevata applicazione della legge nell'AMP è prevenire o ridurre al minimo le attività illegali che incidono sulla biodiversità e sui valori culturali o storici, e far rispettare la protezione dell'area protetta e dei suoi confini",
        ],
        'module_info_Rating' => [
            "Valutare il controllo dell'area in base alla percentuale della superficie dell'area protetta in cui la direzione è presente o può essere presente tramite (A) pattugliamenti; (B) interventi rapidi; (C) uso di mezzi speciali",
        ],
    ],

    'AchievedObjectives' => [
        'title' => 'Raggiungimento degli obiettivi di conservazione a lungo termine della gestione',
        'fields' => [
            'Objective' => 'Principali finalità/obiettivi a lungo termine',
            'EvaluationScore' => 'Livello di raggiungimento degli obiettivi',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                '0' => 'livello di raggiungimento nullo o molto basso (tra 0 e 25%).',
                '1' => 'livello di raggiungimento basso (tra 26 e 50%)',
                '2' => 'livello di raggiungimento moderato (tra 51 e 75%)',
                '3' => 'livello di raggiungimento elevato (tra 76 e 100%)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "In che misura l'area protetta ha raggiunto i principali obiettivi del piano di gestione?",
            "(Sulla base dell'analisi del contesto di intervento, punto CTX1.5 Visione – Missione – Obiettivi, o dell'elemento Pianificazione, punto P6 - Obiettivi dell'area protetta)",
            "La gestione delle aree protette viene attuata sempre più spesso secondo i principi della ‘gestione per obiettivi’. Le finalità e gli obiettivi di un'area protetta devono essere chiaramente compresi affinché la gestione abbia successo sulla base di risultati misurabili. In questo strumento distinguiamo in modo netto tra outcome e output:<ul><li>Gli OUTCOME si riferiscono a cambiamenti relativi a FINALITÀ / OBIETTIVI a lungo termine o alla visione espressi nel piano di gestione. Tali finalità / obiettivi sono generalmente enunciati specifici relativi ai valori chiave dell'area protetta (ossia specie o servizi ecosistemici importanti) o ai principali ambiti di attività di gestione (es. turismo, educazione).</li><li>Gli OUTPUT si riferiscono alla realizzazione di ATTIVITÀ a breve termine, generalmente misurate in modo quantitativo, che contribuiscono insieme ad altri risultati al raggiungimento delle finalità a lungo termine e di obiettivi specifici. Riteniamo che l'uso di molti target di conservazione di basso livello sia un ostacolo al conseguimento di prestazioni di conservazione di alto livello</li></ul>",
        ],
        'module_info_Rating' => [
            "Valutare il livello di raggiungimento delle principali finalità / dei principali obiettivi a lungo termine relativi ai valori chiave dell'area protetta o ai principali ambiti del piano di gestione",
        ],
    ],

    'KeyConservationTrend' => [
        'title' => "Condizioni e tendenze degli elementi chiave di conservazione dell'area protetta",
        'fields' => [
            'Element' => 'Elemento chiave di conservazione',
            'Condition' => 'Impatto della minaccia (situazione attuale):',
            'Trend' => "Tendenza dell'impatto (evoluzione della minaccia)",
            'Reliability' => 'Affidabilità delle informazioni',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'groups' => [
            'group0' => 'Condizioni di conservazione e tendenze delle specie animali chiave',
            'group1' => 'Condizioni di conservazione e tendenze delle specie vegetali chiave',
            'group2' => 'Condizioni di conservazione e tendenze degli habitat e delle relative dimensioni di land cover-use–take',
            'group3' => "Situazione e tendenze delle minacce all'area protetta",
            'group4' => 'Adattamento al cambiamento climatico',
            'group5' => "Condizioni di conservazione e tendenze dei servizi ecosistemici dell'area protetta ",
        ],
        'ratingLegend' => [
            'Condition' => [
                '-3' => 'Impatto molto elevato (critico, diffuso, forte influenza sugli outcome di conservazione)',
                '-2' => 'Impatto elevato',
                '-1' => 'Impatto moderato',
                '+1' => 'Impatto molto basso (sporadico, localizzato)',
                '+2' => 'Impatto trascurabile',
                '+3' => 'Nessun impatto osservabile',
            ],
            'Trend' => [
                '-3' => 'Impatto in rapido aumento (rapido peggioramento)',
                '-2' => 'Impatto in aumento',
                '-1' => 'Impatto in leggero aumento / quasi stabile (lato negativo)',
                '+1' => 'Impatto in leggera diminuzione / quasi stabile (lato positivo)',
                '+2' => 'Impatto in diminuzione',
                '+3' => 'Impatto in rapida diminuzione (rapido miglioramento)',
            ],
            'Reliability' => [
                'High' => 'certezza quasi completa sui valori di condizione e tendenza',
                'Medium' => 'qualche possibilità di errore sui valori di condizione e tendenza',
                'Poor' => 'elevata incertezza sui valori di condizione e tendenza',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "Qual è l'impatto attuale di ciascuna minaccia sugli elementi chiave di conservazione dell'area protetta e come sta cambiando tale impatto nel tempo?",
            "A questa domanda occorre rispondere valutando: <br/>
            1. la gravità attuale (Impatto) della minaccia e <br/>
            2. la direzione del cambiamento (Tendenza dell'impatto) in base a osservazioni, dati e azioni di gestione recenti.",
        ],
        'module_info_Rating' => [
            "A) le condizioni e B) le tendenze degli elementi chiave di conservazione dell'area protetta (sulla base del Contesto 1 e 3 e degli elementi di Processo PR7 – Gestione dei valori e degli elementi chiave dell'area protetta con azioni specifiche, PR 17 adattamento al cambiamento climatico e PR18 – Gestione dei servizi ecosistemici) <br/>
             B. Tendenza dell'impatto (evoluzione della minaccia): valutare come sta cambiando la gravità della minaccia, sulla base di dati e azioni di gestione recenti. Valori negativi = la minaccia sta peggiorando. Valori positivi = la minaccia si sta riducendo.",
        ],
    ],

    'LifeQualityImpact' => [
        'title' => 'Effetti sulla qualità della vita degli stakeholder locali',
        'fields' => [
            'Element' => 'Criteri – Concetto misurato – Variabile',
            'EvaluationScore' => 'Effetti',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'groups' => [
            'group0' => 'Elementi del tenore di vita materiale',
            'group1' => 'Elementi del tenore di vita immateriale',

        ],
        'predefined_values' => [
            'group0' => [
                "Attività locali rafforzate (produzione alimentare, agricoltura su piccola scala, pesca su piccola scala, artigianato, servizi per l'area protetta, ecc.)",
                "Sostegno alle imprese locali (fornitura di energia, fornitura d'acqua, commercio, strade tra i villaggi, rimesse per imbarcazioni, parcheggi per imbarcazioni, ecc.)",
                'Proventi del turismo',
                'Conflitto uomo-fauna selvatica',
                'Impiego di popolazione locale',
                'Servizi ecosistemici di approvvigionamento',
            ],
            'group1' => [
                'Protezione di persone, strutture e infrastrutture e stabilità sociale',
                'Mantenimento della quantità e qualità dei servizi ecosistemici di approvvigionamento',
                "Contributo all'istruzione",
                'Contributo al miglioramento della salute pubblica locale',
                'Mantenimento del valore emblematico e spirituale del territorio locale',
                "Mantenimento o rafforzamento dell'identità della comunità (culturale, tradizionale, spirituale, ecc.)",
                'Conflitti tra utilizzatori delle risorse naturali',
            ],
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area protetta",
                '-3' => 'Effetti altamente dannosi',
                '-2' => 'Effetti dannosi',
                '-1' => 'Effetti leggermente dannosi',
                '0' => 'Neutro',
                '+1' => 'Effetti leggermente favorevoli',
                '+2' => 'Effetti favorevoli',
                '+3' => 'Effetti altamente favorevoli',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "La gestione dell'area protetta ha effetti positivi o negativi sulla qualità della vita degli stakeholder locali?",
            "I cambiamenti attuali e futuri dell'ambiente e della disponibilità di risorse essenziali possono influire sulla qualità della vita attraverso gli impatti su consumi, reddito e ricchezza (tenore di vita materiale) e su benessere, salute e relazioni sociali e culturali (tenore di vita immateriale). La gestione dell'area protetta dovrebbe prestare grande attenzione agli effetti sulla qualità della vita degli stakeholder locali",
        ],
        'module_info_Rating' => [
            "Valutare gli effetti delle attività operative dell'area protetta sugli stakeholder locali.",
        ],
    ],
    'steps' => [
        'context' => "Questo ambito del ciclo di gestione sintetizza le evidenze del Contesto di intervento (CTX) per stabilire le priorità operative. Ogni elemento di conservazione – come specie chiave, habitat, vulnerabilità al cambiamento climatico e servizi ecosistemici legali – dovrebbe essere valutato in base al suo attuale livello di integrazione nella gestione o al suo potenziale di diventare oggetto di nuovi obiettivi (CX). Le informazioni sono importate direttamente dal CTX (es. specie chiave, habitat e punteggi delle minacce), importate e classificate per facilitare la valutazione (es. minacce e servizi ecosistemici), oppure valutate in modo specifico quando sono coinvolti fattori esterni (C2: sostegno/vincoli esterni). Gli elementi contrassegnati come ‘Da considerare prioritario nella gestione’ vengono trasferiti agli ambiti successivi (Pianificazione, Input, Processi, Output e Outcome) per una valutazione dettagliata. Gli obiettivi con numerazione CX che ne derivano costituiscono un riferimento affidabile per la pianificazione, la definizione del budget, l'attuazione e il monitoraggio.",
        'planning' => "Questo ambito valuta l'adeguatezza del quadro di pianificazione dell'area protetta per la sua gestione e l'effettiva integrazione delle priorità e degli elementi di conservazione identificati nel Contesto di gestione. Valuta in che misura gli strumenti di pianificazione giuridici, istituzionali e operativi siano orientati ai risultati e forniscano indicazioni chiare su come raggiungere gli obiettivi di gestione. L'analisi si concentra sulla coerenza e sull'adeguatezza degli strumenti esistenti, quali il quadro giuridico, la progettazione spaziale e i piani di gestione e di lavoro, e sulla loro capacità di integrare valori prioritari, minacce e fattori esterni.",
        'inputs' => "L'ambito degli Input valuta le risorse che consentono alle aree protette di tradurre i piani in azioni efficaci. Ciò comprende la valutazione della disponibilità, dell'adeguatezza e dell'affidabilità delle informazioni, delle risorse umane, delle risorse finanziarie, delle attrezzature e dei mezzi operativi necessari alla gestione. L'analisi verifica se il sito ha accesso ai dati necessari, se il numero e le competenze del personale sono sufficienti, se il budget e i finanziamenti sono prevedibili e se le infrastrutture e la logistica supportano le operazioni quotidiane. La valutazione identifica le eventuali lacune che potrebbero ostacolare l'attuazione, nonché i punti di forza che potrebbero facilitare risposte di gestione efficienti e tempestive. L'esame dell'ambito degli Input consente ai gestori di identificare il fabbisogno di risorse fondamentali e di garantire che le condizioni per una gestione efficace siano presenti prima di valutare processi e risultati.",
        'process' => "L'ambito dei Processi esamina le funzioni di gestione fondamentali che traducono le intenzioni in azioni concrete. È il motore operativo del ciclo di gestione. Sulla base delle priorità identificate nel contesto, degli obiettivi definiti in fase di pianificazione e delle risorse valutate negli input, i team di gestione del sito svolgono le attività quotidiane che generano output e, nel tempo, influenzano gli outcome. <br/><br/>In IMET questo ambito è analizzato attraverso sei sotto-elementi: sistemi di gestione interni; protezione e law enforcement; relazioni con gli stakeholder; gestione del turismo; monitoraggio e ricerca; gestione del cambiamento climatico e dei servizi ecosistemici. Nel loro insieme, questi sotto-elementi offrono una visione dettagliata di quanto il sistema di gestione funzioni nella pratica in modo coerente ed efficace. La valutazione dei Processi evidenzia i punti di forza organizzativi e identifica i colli di bottiglia operativi. Chiarisce inoltre dove sono necessari miglioramenti nel coordinamento, nelle procedure o nell'attuazione affinché gli interventi pianificati producano i risultati attesi.",
        'outputs' => "L'ambito degli Output rileva i risultati tangibili derivanti dall'attuazione delle attività pianificate su un periodo annuale o pluriennale. Gli output rappresentano ciò che il team di gestione realizza attraverso le proprie azioni, come interventi di ripristino completati, pattugliamenti effettuati, incontri con le comunità, infrastrutture mantenute o dati di monitoraggio raccolti. Riflettono il grado di raggiungimento degli obiettivi di gestione annuali o pluriennali, a loro volta allineati alla visione di conservazione a più lungo termine dell'area protetta. <br/><br/>L'analisi degli output verifica non solo il volume di lavoro svolto, ma anche la sua pertinenza e coerenza con le priorità definite nei piani di gestione. Ciò aiuta a determinare se i processi e le risorse mobilitate stiano producendo efficacemente i risultati attesi a breve e medio termine. Valutando gli output, i gestori possono comprendere le prestazioni di attuazione, adeguare le strategie operative e rafforzare il legame tra intenzioni pianificate e outcome di conservazione a lungo termine.",
        'outcomes' => "L'ambito degli Outcome valuta gli effetti e gli impatti a medio e lungo termine della gestione sull'area protetta e sulle comunità circostanti. Vengono esaminate tre dimensioni: in che misura l'area protetta sta progredendo verso i propri obiettivi di conservazione a lungo termine; lo stato e la tendenza degli elementi di conservazione prioritari; e l'impatto positivo o negativo della gestione sul benessere delle popolazioni locali che vivono intorno al sito. <br/><br/>A differenza degli Output, che riflettono le realizzazioni a breve termine, gli Outcome rilevano cambiamenti reali negli ecosistemi, nelle specie, nelle risorse naturali e nei mezzi di sussistenza umani derivanti da un'azione di gestione costante. IMET valuta se i target di conservazione si stiano muovendo nella giusta direzione, se i valori ecologici chiave si stiano stabilizzando o recuperando, e se la presenza e la gestione dell'area protetta abbiano un effetto positivo o negativo sulla qualità della vita delle comunità. Questo ambito fornisce pertanto evidenze essenziali per la gestione adattativa, collegando le prestazioni di attuazione ai più ampi impatti ecologici e sociali che definiscono il successo a lungo termine.",
    ],
    'removed_op2' => '<b>Nota</b>: nelle versioni precedenti, la distinzione tra i risultati di O/P1 e O/P2 si è rivelata difficile nella pratica, poiché queste componenti sono strettamente interconnesse. Di conseguenza, <b>O/P2 è stato rimosso</b> come categoria analitica separata. La numerazione originale di O/P3 e O/P4 è stata mantenuta per garantire la coerenza con le versioni precedenti di IMET.',
];
