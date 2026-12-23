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

    'Designation' => [
        'title' => 'Designazioni',
        'fields' => [
            'Aspect' => 'Criteri – Concetto misurato – Variabile',
            'EvaluationScore' => 'Integrazione',
            'SignificativeClassification' => 'Designazione di grande rilievo',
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
        ],
        'module_subTitle' => 'Valore e importanza - Designazioni',
        'module_info_EvaluationQuestion' => [
            "Valutare l'integrazione dei valori e dell'importanza delle designazioni (designazione nazionale e designazioni internazionali, es. sito del Patrimonio mondiale o sito Ramsar) per la gestione dell'area conservata",
        ],
        'warning_on_save' => 'ATTENZIONE!! <br /> Qualsiasi modifica potrebbe causare la perdita di dati nei seguenti moduli (se già compilati): <i>I1, PR6</i>',
    ],

    'KeyElements' => [
        'title' => "Elementi chiave dell'area conservata",
        'fields' => [
            'Aspect' => 'Elemento / servizio chiave',
            'Importance' => 'Importanza',
            'EvaluationScore' => 'Integrazione',
            'IncludeInStatistics' => 'Dovrebbe essere una priorità nella gestione?',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'groups' => [
            'group0' => 'Servizi ecosistemici',
            'group1' => 'Elementi chiave della biodiversità',
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                '0' => 'nessuna integrazione',
                '1' => 'integrazione bassa',
                '2' => 'integrazione moderata',
                '3' => 'integrazione elevata',
            ],
        ],
        'module_subTitle' => 'Elementi chiave animali, piante, habitat (protetti, sfruttati, in via di scomparsa, invasivi, ecc.) e servizi (approvvigionamento, controllo, culturali, supporto)',
        'module_info_EvaluationQuestion' => [
            "L'area conservata ha dato priorità agli elementi chiave nella propria gestione? La valutazione dovrebbe esaminare la necessità di
            dare priorità agli elementi chiave nella gestione e nella governance dell'area conservata. La valutazione utilizza una classifica basata sulle analisi di SA1, SA2 e C3.1.1.",
        ],
        'module_info_Rating' => [
            "Valutare la necessità di dare priorità agli elementi chiave nella gestione e nella governance dell'area conservata",
        ],
        'from_group' => 'Dalla categoria',
        'key_elements_importance_composition' => "Composizione dell'importanza: :imp_dir (da :num_dir stakeholder diretti) + :imp_ind (da :num_ind stakeholder indiretti)",
        'num_stakeholders' => 'Indicato da :num_dir stakeholder diretti e :num_ind stakeholder indiretti',
        'ranking' => 'Classifica',
        'warning_on_save' => 'ATTENZIONE!! <br /> Qualsiasi modifica potrebbe causare la perdita di dati nei seguenti moduli (se già compilati): <i>P6, I1, PR6</i>',
    ],

    'SupportsAndConstraints' => [
        'title' => 'Vincoli o sostegno da parte degli stakeholder',
        'fields' => [
            'Stakeholder' => 'Stakeholder',
            'Weight' => 'Coinvolgimento dello stakeholder (0-100)',
            'ConstraintLevel' => 'Livello del vincolo/conflitto o del sostegno/conformità',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'groups' => [
            'group0' => 'Utilizzatori diretti',
            'group1' => 'Utilizzatori indiretti',
        ],
        'ratingLegend' => [
            'ConstraintLevel' => [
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
            "I vincoli/conflitti o il sostegno/conformità da parte degli stakeholder possono essere misurati in base alla loro intensità nell'ostacolare o sostenere l'area conservata",
        ],
        'module_info_Rating' => [
            "Valutare i più importanti vincoli/conflitti o fattori di sostegno/conformità derivanti dal contesto politico, istituzionale e sociale nella gestione dell'area conservata",
        ],
    ],

    'SupportsAndConstraintsIntegration' => [
        'title' => 'Integrazione dei vincoli o del sostegno degli stakeholder nella gestione e nella governance',
        'fields' => [
            'Stakeholder' => 'Stakeholder',
            'Integration' => 'Integrazione',
            'IncludeInStatistics' => 'Dovrebbe essere una priorità nella gestione?',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'groups' => [
            'group0' => 'Utilizzatori diretti',
            'group1' => 'Utilizzatori indiretti',
        ],
        'ratingLegend' => [
            'Integration' => [
                '0' => 'nessuna integrazione',
                '1' => 'integrazione bassa',
                '2' => 'integrazione moderata',
                '3' => 'integrazione elevata',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "La valutazione esamina la necessità di dare priorità alla riduzione dei vincoli di gestione o alla massimizzazione
            del sostegno degli stakeholder nella gestione dell'area conservata. La valutazione utilizza la classifica basata sull'integrazione
            dei punteggi di vincolo/conflitto (C2.1) o sostegno/conformità degli stakeholder con i valori di coinvolgimento degli stakeholder
            nella gestione dell'area conservata (SA1 del contesto di intervento).",
        ],
        'module_info_Rating' => [
            "Valutare l'attuale integrazione nella gestione dei vincoli o del sostegno degli stakeholder",
        ],
        'ranking' => 'Classifica (C2.1)',
        'warning_on_save' => 'ATTENZIONE!! <br /> Qualsiasi modifica potrebbe causare la perdita di dati nei seguenti moduli (se già compilati): <i>I1, PR6</i>',
    ],

    'ThreatsBiodiversity' => [
        'title' => "Analisi delle minacce agli elementi chiave della biodiversità dell'area conservata",
        'fields' => [
            'Criteria' => 'Criteri',
            'Impact' => 'Impatto/ Gravità',
            'Extension' => 'Scala/ Estensione',
            'Duration' => 'Durata/ Irreversibilità',
            'Trend' => 'Tendenza',
            'Probability' => 'Probabilità della minaccia in futuro',
            'Note' => 'Nota',
        ],
        'groups' => [
            'group0' => 'Animali',
            'group1' => 'Piante',
            'group2' => 'Habitat',
        ],
        'ratingLegend' => [
            'Impact' => [
                '0' => 'Lieve',
                '1' => 'Moderato',
                '2' => 'Alto',
                '3' => 'Grave',
            ],
            'Extension' => [
                '0' => 'Localizzato <5%',
                '1' => 'Sparso 5-15%',
                '2' => 'Ampiamente diffuso 15-50%',
                '3' => 'Ovunque >50%',
            ],
            'Duration' => [
                '0' => 'Breve termine < 5 anni',
                '1' => 'Medio termine 5-20 anni',
                '2' => 'Molto lungo termine 20-100 anni',
                '3' => 'Permanente >100 anni',
            ],
            'Trend' => [
                '-2' => 'In diminuzione',
                '-1' => 'In leggera diminuzione',
                '0' => 'Nessun cambiamento',
                '1' => 'In leggero aumento',
                '2' => 'In aumento',
            ],
            'Probability' => [
                '0' => 'Molto basso',
                '1' => 'Basso',
                '2' => 'Media',
                '3' => 'Alto',
            ],
        ],
        'module_info' => 'Valutare il livello delle minacce che incidono sugli elementi chiave della biodiversità identificati in CTX4.1, CTX4.2, CTX4.3',
    ],

    'Threats' => [
        'title' => "Analisi delle minacce all'area conservata",
        'fields' => [
            'Value' => 'Valori',
            'Impact' => 'Impatto/ Gravità',
            'Extension' => 'Scala/ Estensione',
            'Duration' => 'Durata/ Irreversibilità',
            'Trend' => 'Tendenza',
            'Probability' => 'Probabilità della minaccia in futuro',
        ],
        'ratingLegend' => [
            'Impact' => [
                '0' => 'Lieve',
                '1' => 'Moderato',
                '2' => 'Alto',
                '3' => 'Grave',
            ],
            'Extension' => [
                '0' => 'Localizzato <5%',
                '1' => 'Sparso 5-15%',
                '2' => 'Ampiamente diffuso 15-50%',
                '3' => 'Ovunque >50%',
            ],
            'Duration' => [
                '0' => 'Breve termine < 5 anni',
                '1' => 'Medio termine 5-20 anni',
                '2' => 'Molto lungo termine 20-100 anni',
                '3' => 'Permanente >100 anni',
            ],
            'Trend' => [
                '-2' => 'In diminuzione',
                '-1' => 'In leggera diminuzione',
                '0' => 'Nessun cambiamento',
                '1' => 'In leggero aumento',
                '2' => 'In aumento',
            ],
            'Probability' => [
                '0' => 'Molto basso',
                '1' => 'Basso',
                '2' => 'Media',
                '3' => 'Alto',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "L'area conservata ha chiaramente identificato nella propria gestione le minacce che potrebbero incidere sulla biodiversità, sul patrimonio culturale o sui servizi ecosistemici dell'area?",
        ],
        'module_info_Rating' => [
            "Valutare il livello delle minacce più importanti nella gestione dell'area conservata sulla base dell'analisi del calcolatore delle minacce al punto SA 2 del Contesto di intervento, riportata automaticamente di seguito",
        ],
        'num_stakeholders' => 'Indicato da :num_dir stakeholder diretti e :num_ind stakeholder indiretti',
    ],

    'ThreatsIntegration' => [
        'title' => 'Integrazione delle minacce',
        'fields' => [
            'Threat' => 'Minaccia',
            'Integration' => 'Integrazione',
            'IncludeInStatistics' => 'Dovrebbe essere una priorità nella gestione?',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'ratingLegend' => [
            'Integration' => [
                '0' => 'nessuna integrazione',
                '1' => 'integrazione bassa',
                '2' => 'integrazione moderata',
                '3' => 'integrazione elevata',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "La valutazione esamina la necessità di dare priorità alle minacce per ridurne al minimo gli effetti e l'impatto sulla gestione
            dell'area conservata. La valutazione utilizza una classifica basata sull'analisi delle minacce di SA.2 e C3.1.2",
        ],
        'module_info_Rating' => [
            "Valutare l'attuale integrazione delle minacce nella gestione dell'area conservata",
        ],
        'ranking' => 'Classifica (C3.1)',
        'warning_on_save' => 'ATTENZIONE!! <br /> Qualsiasi modifica potrebbe causare la perdita di dati nei seguenti moduli (se già compilati): <i>I1, PR6</i>',
    ],

    'RegulationsAdequacy' => [
        'title' => 'Adeguatezza delle disposizioni giuridiche e normative',
        'fields' => [
            'Regulation' => 'Criteri – Concetto misurato – Variabile',
            'EvaluationScore' => 'Adeguatezza',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'predefined_values' => [
            'Istituzione e designazione (es. area conservata, foresta comunitaria)',
            "Chiarezza della delimitazione giuridica dell'area conservata (es. confini naturali come i fiumi, confini non naturali, diritti consuetudinari, enclave).",
            "Regolamento interno per la gestione dell'area conservata",
            'Ratifica e applicazione delle convenzioni internazionali (CITES, CBD, Nagoya, CMS, Patrimonio mondiale, RAMSAR, ecc.)',
            "Norme stabilite a livello locale sull'area conservata e sulla conservazione (chiusure spaziali e temporali di raccolta, caccia e pesca; quote, limiti e controlli sul numero e sulle dimensioni delle imbarcazioni; divieti di metodi o attrezzi di raccolta-caccia-pesca, ecc.)",
            'Leggi ambientali nazionali (gestione delle risorse naturali, conservazione, area conservata)',
            'Altre leggi nazionali (diritti fondiari e di proprietà, imposte, diritto commerciale, ecc.)',
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area conservata",
                '0' => 'Del tutto inadeguato',
                '1' => 'Piuttosto inadeguato',
                '2' => 'Adeguato',
                '3' => 'Pienamente adeguato',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "Le attuali disposizioni giuridiche e normative sono adeguate alle attività di conservazione e di gestione delle risorse naturali nell'area conservata?",
            "<i>Una legislazione e disposizioni normative adeguate sono alla base di un quadro di governance e gestione efficace e solido per l'area conservata e, soprattutto, per garantirne la sostenibilità a lungo termine per le generazioni presenti e future</i>",
        ],
        'module_info_Rating' => [
            "Identificare e valutare l'adeguatezza delle attuali disposizioni giuridiche e normative per la conservazione e la gestione delle risorse naturali nell'area conservata",
        ],
    ],

    'DesignAdequacy' => [
        'title' => "Progettazione e configurazione dell'area conservata",
        'fields' => [
            'Values' => 'Criteri – Concetto misurato – Variabile',
            'EvaluationScore' => 'Adeguatezza',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'predefined_values' => [
            'Dimensione (superficie)',
            "Configurazione o forma dell'area conservata",
            "Integrazione della zona di confine (all'esterno dell'area conservata, con regole speciali sull'uso delle risorse per l'integrità del bacino idrografico, corridoi per la fauna selvatica, attività di raccolta-caccia-pesca, ecc.)",
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area conservata",
                '0' => 'Del tutto inadeguato',
                '1' => 'Piuttosto inadeguato',
                '2' => 'Adeguato',
                '3' => 'Pienamente adeguato',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "La progettazione e la configurazione dell'area conservata sono adeguate alla gestione e alla governance sostenibili dei suoi elementi chiave?",
            "L'analisi dovrebbe mostrare se la progettazione e la configurazione sono adeguate alla gestione e alla governance sostenibili degli elementi chiave, o se debba essere proposta, ove fattibile, una configurazione migliore.",
        ],
        'module_info_Rating' => [
            "Valutare se la progettazione e la configurazione dell'area conservata (sulla base dell'analisi del Contesto di intervento, punto CTX2) sono adeguate a garantire che i suoi elementi chiave possano essere ben gestiti.",
        ],
    ],

    'BoundaryLevel' => [
        'title' => "Demarcazione dell'area conservata",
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
                'N/A' => "questo elemento non è correlato alla gestione dell'area conservata",
                '0' => 'Del tutto inadeguato (mancanza di corrispondenza con lo status giuridico / demarcazione casuale, 0-30% del fabbisogno)',
                '1' => 'Piuttosto inadeguato (corrispondenza inadeguata con lo status giuridico / demarcazione ambigua, 31-60% del fabbisogno)',
                '2' => 'Adeguato (corrispondenza abbastanza adeguata con lo status giuridico / demarcazione non chiara, 61-90% del fabbisogno)',
                '3' => 'Pienamente adeguato (piena corrispondenza con lo status giuridico / demarcazione chiara, 91-100% del fabbisogno)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "I confini dell'area conservata sono segnalati e adeguati?",
            "La demarcazione delle aree conservate è utile dal punto di vista giuridico, poiché consente di definire esattamente dove possono essere applicati i controlli specifici per l'area conservata (es. monitoraggio e sanzioni in caso di uso non sostenibile degli elementi chiave).",
        ],
        'module_info_Rating' => [
            'Valutare  <ol type="A"><li>il grado di segnalazione dei confini delle aree conservate</li><li>l\'adeguatezza della demarcazione dei confini per la gestione dell\'area conservata</li></ol>',
        ],
    ],

    'ManagementPlan' => [
        'title' => 'Piano di gestione',
        'fields' => [
            'PlanExistence' => 'A) Esiste un piano di gestione?',
            'PrintedCopy' => "L'ente di gestione dispone di una copia stampata?",
            'KnowledgePercentage' => 'Percentuale di membri o dipendenti ai quali è stato illustrato il piano',
            'PlanUptoDate' => 'Il piano di gestione è aggiornato?',
            'PlanApproved' => 'Il piano di gestione è stato approvato?',
            'PlanImplemented' => 'Il piano di gestione è stato attuato?',
            'PlanAdequacyScore' => 'B) Adeguatezza in termini di chiarezza e applicabilità del piano di gestione',
            'Comments' => 'Commenti / Spiegazione',
        ],
        'ratingLegend' => [
            'KnowledgePercentage' => [
                '0' => 'meno del 10%',
                '1' => '10–50%',
                '2' => '51%-80%',
                '3' => "più dell'80%",
            ],
            'PlanAdequacyScore' => [
                '0' => "La chiarezza e l'applicabilità della visione, della missione e degli obiettivi sono del tutto inadeguate (0-30% del fabbisogno)",
                '1' => "La chiarezza e l'applicabilità della visione, della missione e degli obiettivi sono piuttosto inadeguate (31-60% del fabbisogno)",
                '2' => "La chiarezza e l'applicabilità della visione, della missione e degli obiettivi sono adeguate (61-90% del fabbisogno)",
                '3' => "La chiarezza e l'applicabilità della visione, della missione e degli obiettivi sono pienamente adeguate (91-100% del fabbisogno)",
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "Esiste un piano di gestione? Se sì, è adeguato e concretamente attuabile per l'area conservata?",
            "Il piano di gestione è un documento che definisce l'approccio e le finalità della gestione. Fondamentali per il successo del piano sono la più ampia consultazione possibile degli stakeholder e lo sviluppo di obiettivi che possano essere concordati e rispettati da tutti coloro che hanno un interesse nell'uso e nella sopravvivenza dell'area in questione (da IUCN/WDPA: Guidelines for recognising and reporting other effective area-based conservation measures, 2017)",
        ],
        'module_info_Rating' => [
            "Valutare: A) lo stato del piano di gestione, B) l'adeguatezza in termini di chiarezza e applicabilità:",
        ],
    ],

    'WorkPlan' => [
        'title' => 'Piano di lavoro',
        'fields' => [
            'PlanExistence' => 'A) Esiste un piano di lavoro? Sì/no',
            'PrintedCopy' => "L'ente di gestione dispone di una copia stampata?",
            'KnowledgePercentage' => 'Percentuale di membri o dipendenti ai quali è stato illustrato il piano',
            'PlanUptoDate' => 'Il piano di lavoro è aggiornato (copre il periodo corrente)? Sì/no',
            'PlanApproved' => 'Il piano di lavoro è stato ufficialmente approvato? Sì/no',
            'PlanImplemented' => 'Il piano di lavoro o di monitoraggio è in fase di attuazione? Sì/no',
            'PlanAdequacyScore' => "B) Adeguatezza in termini di chiarezza e applicabilità delle attività e dei risultati stabiliti del piano di lavoro/d'azione o di monitoraggio",
            'Comments' => 'Commenti/Spiegazione',
        ],
        'ratingLegend' => [
            'KnowledgePercentage' => [
                '0' => 'meno del 10%',
                '1' => '10–50%',
                '2' => '51%-80%',
                '3' => "più dell'80%",
            ],
            'PlanAdequacyScore' => [
                '0' => "La chiarezza e l'applicabilità delle attività e dei risultati attesi sono del tutto inadeguate",
                '1' => "La chiarezza e l'applicabilità delle attività e dei risultati attesi sono piuttosto inadeguate ",
                '2' => "La chiarezza e l'applicabilità delle attività e dei risultati attesi sono adeguate",
                '3' => "La chiarezza e l'applicabilità delle attività e dei risultati attesi sono pienamente adeguate",
            ],
        ],
        'module_info_Rating' => "Valutare: A) lo stato del piano di lavoro, B) la chiarezza e l'applicabilità delle attività e dei risultati stabiliti nel piano di lavoro",
        'module_info_EvaluationQuestion' => [
            "Esiste un piano di lavoro? Se sì, è adeguato e concretamente attuabile per l'area conservata?",
            "Un piano di lavoro descrive le attività specifiche da attuare e consente di monitorare i progressi nel conseguimento degli output dell'area conservata. Fornisce le informazioni necessarie per misurare il successo dell'area conservata nei suoi sforzi di conservazione (outcome).",
        ],
    ],

    'Objectives' => [
        'title' => "Obiettivi dell'area conservata",
        'fields' => [
            'Objective' => 'Obiettivo',
            'Existence' => 'Esistente nel piano di gestione',
            'EvaluationScore' => 'Adeguatezza',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'groups' => [
            'group0' => 'Adeguatezza degli obiettivi del piano di gestione per gli elementi chiave',
            'group1' => 'Obiettivi futuri per gli elementi chiave considerati prioritari nella gestione, riportati automaticamente dal Contesto di gestione',
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area conservata",
                '0' => 'Del tutto inadeguato (0-30% del fabbisogno)',
                '1' => 'Piuttosto inadeguato (31-60% del fabbisogno)',
                '2' => 'Adeguato (61-90% del fabbisogno)',
                '3' => 'Pienamente adeguato (91-100% del fabbisogno)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "Gli obiettivi stabiliti per l'area conservata sono adeguati?",
            "Le finalità e gli obiettivi dell'area conservata devono essere chiaramente compresi. Dovrebbero essere ben definiti e formulati in modo da facilitare il monitoraggio, ma anche riferirsi ai valori chiave dell'area conservata (ossia specie o ecosistemi importanti) o ai principali ambiti di attività di gestione (es. turismo, educazione).",
        ],
        'module_info_Rating' => [
            "Valutare l'adeguatezza degli obiettivi del piano di gestione per gli elementi chiave dell'area conservata, sulla base degli obiettivi esistenti nel piano di gestione e nel Contesto di gestione",
        ],
        'warning_on_save' => 'ATTENZIONE!! <br /> Qualsiasi modifica potrebbe causare la perdita di dati nei seguenti moduli (se già compilati): <i>O/C1</i>',
    ],

    'ObjectivesContext' => [
        'module_info' => "Stabilire e descrivere gli obiettivi di conservazione per il Contesto di gestione dell'area conservata. Gli obiettivi elencati di seguito
            saranno utilizzati per migliorare la gestione e, più specificamente, per le fasi di pianificazione, mobilitazione delle risorse (input)
            e processo, nonché per il monitoraggio delle attività di gestione dell'area conservata.",
    ],

    'ObjectivesPlanification' => [
        'module_info' => "Stabilire e descrivere gli obiettivi di conservazione per la pianificazione dell'area conservata<br />Gli obiettivi elencati di seguito saranno utilizzati per migliorare la gestione e, più specificamente, per le fasi di pianificazione, mobilitazione delle risorse (input) e processo, nonché per il monitoraggio delle attività di gestione dell'area conservata.",
    ],

    'InformationAvailability' => [
        'title' => 'Informazioni di base',
        'fields' => [
            'Element' => 'Punteggio – Concetto misurato – Variabili',
            'EvaluationScore' => 'Disponibilità di informazioni',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                '0' => 'Nessuna o poche informazioni disponibili a supporto della gestione (0-30% del fabbisogno)',
                '1' => 'Informazioni disponibili molto limitate - insufficienti a supportare la gestione (31-60% del fabbisogno)',
                '2' => 'Informazioni disponibili ma moderatamente sufficienti a supportare la gestione (61-90% del fabbisogno)',
                '3' => 'Informazioni disponibili e ampiamente sufficienti a supportare la gestione (90-100% del fabbisogno)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "Disponete di informazioni sufficienti e pertinenti a supporto del processo decisionale dell'area conservata?",
            'Una gestione efficace delle aree conservate richiede conoscenze e informazioni sufficienti a orientare il processo decisionale. Senza informazioni una buona gestione è altamente improbabile.',
        ],
        'module_info_Rating' => [
            "Valutare la disponibilità delle informazioni necessarie a supportare la gestione degli elementi chiave dell'area conservata considerati prioritari nella gestione, riportati automaticamente dal Contesto di gestione",
        ],
    ],

    'CapacityAdequacy' => [
        'title' => 'Capacità di gestione e governance',
        'fields' => [
            'Member' => 'Membro',
            'Weight' => 'Coinvolgimento',
            'Adequacy' => 'Adeguatezza',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'groups' => [
            'group0' => "Composizione e personale o membri dell'ente di gestione (riportati automaticamente da CTX 3.1.2)",
            'group1' => "Stakeholder coinvolti nella gestione o nell'uso delle risorse naturali (riportati automaticamente da SA.1 e SA.2).",
        ],
        'ratingLegend' => [
            'Adequacy' => [
                '0' => 'Capacità del personale nulle o molto basse (0-30% del fabbisogno)',
                '1' => 'Capacità del personale insufficienti (31-60% del fabbisogno)',
                '2' => 'Capacità del personale adeguate, ma da migliorare ulteriormente (61-90% del fabbisogno)',
                '3' => 'Capacità del personale del tutto sufficienti (91-100% del fabbisogno)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "L'ente o gli enti responsabili della gestione e della governance hanno capacità sufficienti per gestire e governare l'area conservata?",
        ],
        'module_info_Rating' => [
            'Risorse umane qualificate, competenti, motivate e adeguate sono fondamentali per il successo delle aree conservate.',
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
            "Il budget attuale è adeguato a una corretta gestione dell'area conservata?",
            "Le aree conservate preparano i propri budget operativi ogni anno o per più anni. I principali documenti di pianificazione finanziaria e di budget sono necessari per migliorare l'efficienza e l'efficacia operativa.",
        ],
        'module_info_Rating' => [
            "Valutare l'adeguatezza dei finanziamenti dell'anno in corso dell'area conservata rispetto alle esigenze di conservazione (sulla base dell'analisi del contesto di intervento, punto CTX 3.2)",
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
                '0' => "Il fabbisogno finanziario di base per la gestione dell'area conservata non è garantito (0–20% del fabbisogno garantito)",
                '1' => "Il fabbisogno finanziario di base per la gestione dell'area conservata è garantito in misura molto debole (21–40% del fabbisogno garantito)",
                '2' => "Il fabbisogno finanziario di base per la gestione dell'area conservata è garantito in misura debole (41-60% del fabbisogno garantito)",
                '3' => "Il fabbisogno finanziario di base per la gestione dell'area conservata è parzialmente garantito (61–75% del fabbisogno garantito)",
                '4' => "Il fabbisogno finanziario di base per la gestione dell'area conservata è relativamente ben garantito (76-90% del fabbisogno garantito)",
                '5' => "Il fabbisogno finanziario di base per la gestione dell'area conservata è garantito (> 90% del fabbisogno garantito)",
            ],
            'EvaluationScore' => [
                '0' => "Il fabbisogno finanziario di base per la gestione dell'area conservata è garantito solo per 1 anno (anno in corso)",
                '1' => "Il fabbisogno finanziario di base per la gestione dell'area conservata è garantito per 2 anni (anno in corso +1 anno)",
                '2' => "Il fabbisogno finanziario di base per la gestione dell'area conservata è garantito per 3 anni (anno in corso +2 anni)",
                '3' => "Il fabbisogno finanziario di base per la gestione dell'area conservata è garantito per 4 o più anni (anno in corso +3 anni e oltre)",
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "Quanta parte del budget necessario è garantita, e per quanto tempo, per coprire le esigenze di base della gestione dell'area conservata?",
            'Un budget sicuro e affidabile è fondamentale per la pianificazione e la gestione delle aree conservate, per le attività su larga scala e a lungo termine.',
        ],
        'module_info_Rating' => [
            "Valutare: A) la sicurezza dei finanziamenti e B) il periodo di sicurezza dei finanziamenti per i prossimi anni rispetto alle esigenze di conservazione nell'area conservata",
        ],
    ],

    'ManagementEquipmentAdequacy' => [
        'title' => 'Infrastrutture, attrezzature e strutture',
        'fields' => [
            'Equipment' => 'Criteri – Concetto misurato – Variabile',
            'Adequacy' => 'A) Adeguatezza di infrastrutture, attrezzature e strutture (CTX 3.3)',
            'PresentNeeds' => "B) Fabbisogno attuale di disponibilità per la gestione dell'area conservata",
            'Comments' => 'Commenti/Spiegazione',
        ],
        'adequacy' => 'Adeguatezza di infrastrutture, attrezzature e strutture',
        'ratingLegend' => [
            'Adequacy' => [
                '0' => 'Del tutto inadeguato (0-30% del fabbisogno)',
                '1' => 'Piuttosto inadeguato (31-60% del fabbisogno)',
                '2' => 'Adeguato (61-90% del fabbisogno)',
                '3' => 'Pienamente adeguato (91-100% del fabbisogno)',
            ],
            'PresentNeeds' => [
                '0' => 'Normale',
                '1' => 'Alto',
                '2' => 'Molto alto',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "Le infrastrutture, le attrezzature e le strutture dell'area conservata sono adeguate alle esigenze di gestione? Le infrastrutture, le attrezzature e le strutture sono importanti per garantire e migliorare l'efficienza e l'efficacia operativa dell'area conservata.",
        ],
        'module_info_Rating' => [
            "Valutare: A) l'adeguatezza di infrastrutture, attrezzature e strutture (risultati calcolati automaticamente sulla base dell'analisi del contesto di intervento, punto CTX 3.3), B) il fabbisogno attuale di disponibilità di specifiche infrastrutture, attrezzature e strutture per l'area conservata",
        ],
    ],

    'ObjectivesIntrants' => [
        'module_info' => "Stabilire e descrivere gli obiettivi di conservazione per gli input dell'area conservata<br />Gli obiettivi elencati di seguito saranno utilizzati per migliorare la gestione e, più specificamente, per le fasi di pianificazione, mobilitazione delle risorse (input) e processo, nonché per il monitoraggio delle attività di gestione dell'area conservata.",
    ],

    'ObjectivesProcessus' => [
        'module_info' => "Stabilire e descrivere gli obiettivi di conservazione relativi al processo di attuazione dell'area conservata. Gli obiettivi inseriti di seguito saranno utilizzati per migliorare la gestione e, più specificamente, per le fasi di pianificazione, mobilitazione delle risorse (input) e processo, nonché per il monitoraggio delle attività di gestione dell'area conservata.",
    ],

    'StaffCompetence' => [
        'title' => 'Competenze/formazione del personale',
        'fields' => [
            'Member' => 'Criteri – Concetto misurato – Variabile',
            'Weight' => 'Coinvolgimento',
            'Adequacy' => "Adeguatezza delle attività di capacity building per l'ente di gestione dell'area conservata",
            'Comments' => 'Commenti/Spiegazione',
        ],
        'groups' => [
            'group0' => "Composizione e personale o membri dell'area conservata",
            'group1' => "Stakeholder coinvolti nella gestione e nell'uso delle risorse naturali dell'area conservata",
        ],
        'ratingLegend' => [
            'Adequacy' => [
                '0' => 'Attività di capacity building del tutto inadeguate',
                '1' => 'Attività di capacity building in parte adeguate',
                '2' => 'Attività di capacity building adeguate, ma da migliorare',
                '3' => 'Attività di capacity building pienamente adeguate (sufficienti e aggiornate)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "L'ente specifico o la combinazione di enti responsabili della gestione e della governance dell'area conservata attua programmi adeguati
            di formazione e capacity building che rispondano ai bisogni dei propri membri per il raggiungimento degli obiettivi dell'area conservata?",
            'Una forza lavoro qualificata, competente e motivata è fondamentale per il successo delle aree conservate',
        ],
        'module_info_Rating' => [
            "Valutare l'adeguatezza delle attività di capacity building per i membri dell'ente specifico o della combinazione di enti responsabili della gestione e della governance dell'area conservata (identificati in CTX 3.1.2 e CTX 5 – Utilizzatori diretti)",
        ],

    ],

    'HRmanagementPolitics' => [
        'title' => 'Politiche e procedure HR',
        'fields' => [
            'Conditions' => 'Criteri – Concetto misurato – Variabile',
            'EvaluationScore' => 'Adeguatezza delle politiche e procedure di gestione delle risorse umane ',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'predefined_values' => [
            'Retribuzione e benefit per i dipendenti',
            'Compensi per compiti basati sulla partecipazione',
            'Assegnazione di mansioni o compiti',
            'Salute, sicurezza e protezione',
            'Equità di genere ed etnica',
            "Gestione dei rapporti con gli stakeholder nell'assegnazione dei compiti da svolgere",
            "Regole per ridurre favoritismi e discriminazioni nell'assegnazione dei compiti",
            "Equità nell'accountability per le attività svolte",
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area conservata",
                '0' => 'Del tutto inadeguato (0-30% del fabbisogno)',
                '1' => 'Piuttosto inadeguato (31-60% del fabbisogno)',
                '2' => 'Adeguato (61-90% del fabbisogno)',
                '3' => 'Pienamente adeguato (91-100% del fabbisogno)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "L'ente specifico o la combinazione di enti responsabili della gestione e della governance dell'area conservata ha adottato politiche di gestione adeguate per motivare e trattenere le proprie risorse umane?",
        ],
        'module_info_Rating' => [
            "Valutare l'adeguatezza delle disposizioni delle politiche di gestione delle risorse umane",
            'Adeguatezza delle politiche di gestione delle risorse umane:',
        ],
        'module_info' => "Disposizioni delle politiche di gestione delle risorse umane dell'ente specifico o della combinazione di enti responsabili della gestione e della governance dell'area conservata (identificati in SA 1 o CTX 3.1.1):",
    ],

    'AdministrativeManagement' => [
        'title' => 'Budget e finanze',
        'fields' => [
            'Aspect' => 'Criteri - Concetto misurato – Variabili',
            'EvaluationScore' => 'Punteggio: predisposizione degli elementi di base della gestione del budget e delle finanze',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'predefined_values' => [
            'Accountability: siete in grado di spiegare e dimostrare a tutti gli stakeholder come avete utilizzato le risorse e che cosa avete realizzato',
            "Trasparenza: l'organizzazione è trasparente riguardo al proprio lavoro e alle proprie finanze e mette le informazioni a disposizione di tutti gli stakeholder",
            "Integrità: le persone dell'organizzazione operano con onestà e correttezza",
            "Gestione finanziaria responsabile: l'organizzazione ha buona cura delle risorse finanziarie ricevute e garantisce che siano utilizzate per lo scopo previsto",
            "Standard contabili: il sistema dell'organizzazione per la tenuta delle registrazioni e della documentazione finanziaria segue standard contabili esterni riconosciuti",
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area conservata",
                '0' => 'Mai',
                '1' => 'Raramente',
                '2' => 'A volte',
                '3' => 'Spesso',
                '4' => 'Sempre',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "Il budget e le risorse finanziarie sono gestiti bene, in modo da soddisfare le esigenze di gestione essenziali e prioritarie dell'area conservata?",
            "La gestione del budget e delle finanze di un'area conservata dovrebbe essere solida, in modo da consentire un'adeguata definizione del budget e allocazione delle risorse. Una gestione efficace del budget e delle finanze è possibile solo se si dispone di un solido piano di gestione e di lavoro con obiettivi chiari.",
        ],
        'module_info_Rating' => [
            'Valutare la predisposizione degli elementi di base necessari per una buona pratica di gestione del budget e delle finanze.',
        ],
    ],

    'EquipmentMaintenance' => [
        'title' => 'Manutenzione delle infrastrutture',
        'fields' => [
            'Equipment' => 'Criteri - Concetto misurato – Variabili',
            'EvaluationScore' => 'Punteggio: adeguatezza della manutenzione',
            'AdequacyLevel' => 'Valore da CTX 3.3',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area conservata",
                '0' => 'Del tutto inadeguato (0-30% del fabbisogno)',
                '1' => 'Piuttosto inadeguato (31-60% del fabbisogno)',
                '2' => 'Adeguato (61-90% del fabbisogno)',
                '3' => 'Pienamente adeguato (91-100% del fabbisogno)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "Le infrastrutture, le attrezzature e le strutture dell'area conservata sono mantenute adeguatamente?",
            "Infrastrutture, attrezzature e strutture mal mantenute non solo si usurano più rapidamente, ma sprecano risorse e compromettono profondamente la capacità dell'area conservata di raggiungere gli obiettivi.",
        ],
        'module_info_Rating' => [
            "Valutare il livello di manutenzione di infrastrutture, attrezzature e strutture rispetto alle esigenze di gestione dell'area conservata (sulla base dell'analisi del contesto di intervento, punto CTX 3.3)",
        ],
    ],

    'ManagementActivities' => [
        'title' => 'Gestione degli elementi chiave',
        'fields' => [
            'Activity' => 'Criteri - Concetto misurato – Variabile',
            'EvaluationScore' => 'Adeguatezza delle azioni di gestione',
            'InManagementPlan' => 'Azione inclusa nel piano di gestione',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'groups' => [
            'group0' => "Elementi chiave dell'area conservata",
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area conservata",
                '0' => 'Del tutto inadeguato (0-30% del fabbisogno)',
                '1' => 'Piuttosto inadeguato (31-60% del fabbisogno)',
                '2' => 'Adeguato (61-90% del fabbisogno)',
                '3' => 'Pienamente adeguato (91-100% del fabbisogno)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "Esistono azioni di gestione specifiche per gli elementi chiave dell'area conservata?",
            "Per garantire una gestione sostenibile degli elementi chiave dell'area conservata, gli stakeholder/le associazioni di gestione dovrebbero valutare le pratiche; le azioni possono comprendere la conservazione/il ripristino di specie animali (es. api) e vegetali (es. farmacopea), la gestione degli incendi, interventi di rivegetazione, il controllo delle specie invasive, la gestione delle risorse culturali, il contenimento delle minacce, ecc.",
        ],
        'module_info_Rating' => [
            "Sulla base dell'elenco degli elementi chiave identificati nel Contesto di intervento SA 2 e considerati prioritari nell'analisi di gestione C1, C2, C3.2 e C4, valutare l'adeguatezza delle relative pratiche e azioni di gestione.",
        ],
    ],

    'LawEnforcementImplementation' => [
        'title' => 'Risoluzione di questioni controverse',
        'fields' => [
            'Element' => 'Criteri – Concetto misurato – Variabile',
            'Adequacy' => 'Adeguatezza',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'groups' => [
            'group0' => 'Attività di controllo terrestri e marine',
            'group1' => 'Azioni in risposta ad attività illegali o per la risoluzione di questioni controverse',
        ],
        'predefined_values' => [
            'group0' => [
                'Organizzazione e gestione delle unità/dei gruppi di controllo',
                'Numero di unità/gruppi di controllo al mese',
                'Uso del controllo collaborativo ottenuto attraverso la collaborazione con gli stakeholder',
                'Organizzazione delle unità/dei gruppi di controllo in collaborazione con agenti forestali e marittimi e funzionari giurati',
                'Unità/gruppi di controllo dotati di mezzi diversificati (es. tipi di pattugliamento come punti di osservazione, a piedi, in bicicletta, in moto, unità/gruppi con veicoli/imbarcazioni, ecc.)',
                'Uso di GPS o altri strumenti di supporto per il briefing e il debriefing delle unità/dei gruppi di controllo',
                'Applicazione del controllo da parte di unità/gruppi operanti di notte o in orari non programmati',
                'Aggiornamento e uso continui di una semplice scheda informativa che illustri zonizzazione, controlli, restrizioni e attività illegali',
            ],
            'group1' => [
                'Unità specifica o amministratore / guardiano che orienta e supporta le unità/i gruppi di controllo contro le attività illegali o nelle questioni controverse',
                'Organizzazione di un sistema di informatori che orienta e supporta le unità/i gruppi di controllo contro le attività illegali o nelle questioni controverse',
                "Sistema per l'avvio di azioni legali contro le attività illegali",
                'Sentenze ottenute in tribunale',
                'Sistema per risolvere le questioni controverse',
                'Decisioni ottenute secondo le regole tradizionali',
                "Collaborazione con ONG specializzate in diritto terrestre e marittimo, applicazione della legge, ecc. (diritti, regole, ecc.) sulla sostenibilità della gestione degli elementi chiave dell'area conservata",
            ],
        ],
        'ratingLegend' => [
            'Adequacy' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area conservata",
                '0' => 'Del tutto inadeguato (0-30%)',
                '1' => 'Piuttosto inadeguato (31-60%)',
                '2' => 'Adeguato (61-90%)',
                '3' => 'Pienamente adeguato (91-100%)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "Quanto sono adeguati il controllo e le azioni contro le attività illegali volti a garantire la sostenibilità della gestione degli elementi chiave dell'area conservata?",
            "Il controllo (attività di osservazione e raccolta dati) è un'attività essenziale per far rispettare le norme giuridiche, tradizionali e specifiche esistenti e garantire la gestione a lungo termine degli elementi chiave dell'area conservata.",
        ],
        'module_info_Rating' => [
            "Valutare l'adeguatezza degli elementi della gestione dei pattugliamenti dei guardaparco orientati a garantire la protezione a lungo termine della biodiversità e degli altri valori",
            "Valutare le azioni contro le attività illegali o per la risoluzione di questioni controverse ai fini della sostenibilità della gestione degli elementi chiave dell'area conservata",
        ],
    ],

    'StakeholderCooperation' => [
        'title' => 'Collaborazione degli stakeholder',
        'fields' => [
            'Element' => 'Criteri – Concetto misurato – Variabile',
            'Weight' => 'Coinvolgimento dello stakeholder (0-100)',
            'Cooperation' => 'Grado di cooperazione',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'groups' => [
            'group0' => 'Utilizzatori diretti',
            'group1' => 'Utilizzatori indiretti',
        ],
        'ratingLegend' => [
            'Cooperation' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area conservata",
                '0' => 'Nessuna cooperazione - Nessuna rappresentanza o consultazione degli stakeholder, nessun coinvolgimento, nessuna considerazione delle conoscenze e delle prospettive locali',
                '1' => 'Cooperazione molto scarsa - Rappresentanza o consultazione degli stakeholder sporadica, coinvolgimento minimo, conoscenze e prospettive locali poco considerate',
                '2' => 'Cooperazione moderata - Rappresentanza o consultazione degli stakeholder moderata, coinvolgimento occasionale, una certa considerazione delle conoscenze e delle prospettive locali',
                '3' => 'Cooperazione molto elevata - Rappresentanza o consultazione degli stakeholder ben consolidata, ampio coinvolgimento, piena considerazione delle conoscenze e delle prospettive locali',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "Esistono misure per migliorare la cooperazione degli stakeholder nella governance e nella gestione dell'area conservata?",
            "La valutazione mira a determinare in che misura esistano misure volte a garantire la cooperazione e l'effettiva partecipazione degli stakeholder, che contribuiscono alla legittimità e all'efficacia della governance dell'area conservata.",
        ],
        'module_info_Rating' => [
            "Valutare il grado di coinvolgimento e partecipazione degli stakeholder, il loro impegno e l'integrazione delle conoscenze e delle prospettive locali nella governance e nella gestione dell'area conservata",
        ],
    ],

    'AssistanceActivities' => [
        'title' => 'Benefici per le comunità locali',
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
                'Sostegno alla sicurezza alimentare (piccola agricoltura, pesca su piccola scala, raccolta, caccia, ecc.)',
                'Sostegno alle imprese locali (trasformazione della produzione agroalimentare, pesca, costruzione di rimesse per imbarcazioni, parcheggi per imbarcazioni, prodotti forestali, ecc.)',
                'Sostegno alle imprese turistiche (distribuzione dei proventi del turismo, prodotti tradizionali e artigianato per i turisti, prodotti agricoli o ittici, ecc.)',
                'Sostegno ai canali di finanziamento locali',
                'Sostegno alla risoluzione dei conflitti uomo-fauna selvatica - indennizzi',
                "Sostegno all'impiego di risorse umane locali nell'area conservata, nel turismo, ecc.",
                'Sostegno ai fornitori di servizi locali',
                'Fornitura di risorse naturali in caso di necessità (es. acqua, fibre, ecc. dalle aree conservate durante le crisi o contributo di materiali per edifici sociali come ospedali, scuole)',
                "Fornitura di energia elettrica, allacciamento elettrico, fornitura d'acqua – allacciamento, costruzione, manutenzione e miglioramento delle strade, ecc.",
            ],
            'group1' => [
                "Riduzione dei conflitti e rafforzamento della gestione e dell'uso sostenibili degli elementi chiave dell'area conservata (di approvvigionamento e culturali)",
                'Fornitura di infrastrutture educative e sanitarie (es. edifici, acqua potabile)',
                'Fornitura di servizi educativi (insegnamento) e sanitari (assistenza sanitaria)',
                "Fornitura di servizi culturali (interazione fisica – intellettuale – emblematica – spirituale con i servizi dell'area conservata)",
                'Facilitazione della risoluzione di problemi sociali',
                "Rafforzamento dell'identità e del senso di appartenenza al luogo dei popoli indigeni e delle comunità locali (IPLC)",
                "Riduzione dei conflitti e rafforzamento della gestione e dell'uso sostenibili degli elementi chiave dell'area conservata (di approvvigionamento e culturali)",
                'Fornitura di infrastrutture educative e sanitarie (es. edifici, acqua potabile)',
                'Fornitura di servizi educativi (insegnamento) e sanitari (assistenza sanitaria)',
                "Fornitura di servizi culturali (interazione fisica – intellettuale – emblematica – spirituale con i servizi dell'area conservata)",
                'Facilitazione della risoluzione di problemi sociali',
                "Rafforzamento dell'identità e del senso di appartenenza al luogo dei popoli indigeni e delle comunità locali (IPLC)",
            ],
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area conservata",
                '0' => 'Del tutto inadeguato (0-30%)',
                '1' => 'Piuttosto inadeguato (31-60%)',
                '2' => 'Adeguato (61-90%)',
                '3' => 'Pienamente adeguato (91-100%)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "L'area conservata svolge attività/programmi volti a fornire benefici/assistenza adeguati alle comunità?",
            'Le aree conservate dovrebbero contribuire allo sviluppo sostenibile e al benessere economico degli stakeholder. Di conseguenza, gli standard internazionali di best practice promuovono una valutazione delle aree conservate che tenga conto sia degli outcome ecologici sia di quelli socio-economici (Fonti UNESCO - IUCN).',
        ],
        'module_info_Rating' => [
            "Valutare l'adeguatezza delle attività/del programma che l'area conservata svolge per fornire benefici/assistenza agli stakeholder.",
        ],
    ],

    'EnvironmentalEducation' => [
        'title' => 'Educazione ambientale',
        'fields' => [
            'Activity' => 'Criteri – Concetto misurato – Variabile',
            'EvaluationScore' => 'Adeguatezza delle attività di educazione ambientale e sensibilizzazione del pubblico',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'predefined_values' => [
            "Programmi di conservazione per gli stakeholder dell'area conservata",
            "Programmi di sensibilizzazione degli stakeholder dell'area conservata",
            "Programmi di sensibilizzazione di stakeholder diversi da quelli dell'area conservata",
            "Programma di educazione ambientale nelle scuole del paesaggio dell'area conservata",
            "Programmi radiofonici - televisivi sull'area conservata (es. su stazioni radio comunitarie)",
            "Conferenze e dibattiti sull'area conservata",
            "Visite guidate nell'area conservata per gli stakeholder",
            'Operazioni di raccolta rifiuti e pulizia',
            'Sensibilizzazione del pubblico (es. ecomusei)',
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area conservata",
                '0' => 'Del tutto inadeguato (0-30%)',
                '1' => 'piuttosto inadeguato (31-60%)',
                '2' => 'adeguato (61-90%)',
                '3' => 'pienamente adeguato (91-100%)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "L'area conservata svolge attività/programmi di educazione ambientale e sensibilizzazione del pubblico specificamente collegati alle esigenze e agli obiettivi di conservazione/gestione degli elementi chiave?",
            "L'educazione ambientale può aiutare le persone a trovare un equilibrio tra i propri bisogni vitali e quelli dell'ambiente naturale che fornisce servizi (di approvvigionamento, regolazione, culturali e di supporto) agli stakeholder all'interno e all'esterno, vicini e lontani dall'area conservata (tenendo conto della designazione specifica dell'area conservata). Ciò può essere ottenuto aumentando la consapevolezza e cambiando efficacemente la prospettiva degli stakeholder sull'area conservata",
        ],
        'module_info_Rating' => [
            "Valutare l'adeguatezza delle attività/dei programmi di educazione ambientale e sensibilizzazione del pubblico sostenuti dall'area conservata",
        ],
    ],

    'VisitorsManagement' => [
        'title' => 'Gestione del turismo',
        'fields' => [
            'Aspect' => 'Criteri – Concetto misurato – Variabile',
            'EvaluationScore' => 'Adeguatezza delle strutture e dei servizi per i visitatori',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'predefined_values' => [
            'Esistenza di obiettivi specifici per la gestione del turismo e dei visitatori',
            'Esistenza di procedure di gestione del turismo',
            'Sensibilizzazione sulle conseguenze delle attività ecoturistiche',
            "Azioni per ridurre al minimo i cambiamenti indotti dall'uomo (trasporti, alloggi e attività ricreative)",
            'Diversificazione del turismo attraverso la promozione dei valori biofisici, culturali e sociali',
            'Benefici economici garantiti per la gestione e la governance delle aree conservate',
            'Gestione di alloggio, ristorazione e attività ricreative (anche per persone con disabilità)',
            "Guide turistiche nell'area conservata",
            'Dati di monitoraggio del turismo',
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area conservata",
                '0' => 'Del tutto inadeguato (0-30%)',
                '1' => 'Piuttosto inadeguato (31-60%)',
                '2' => 'Adeguato (61-90%)',
                '3' => 'Pienamente adeguato (91-100%)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "L'area conservata gestisce (progetta, realizza, mantiene e migliora) le strutture e i servizi per i visitatori necessari e l'impatto del turismo ambientale?",
            "Il turismo avviene in contesti storici, culturali e geografici unici, che coinvolgono molteplici valori e stakeholder dell'area conservata. Una gestione efficace del turismo nelle aree conservate richiede la conoscenza e la comprensione dei contesti di sostenibilità ambientale, sociale ed economica e una gestione compatibile delle strutture e dei servizi per i visitatori.",
        ],
        'module_info_Rating' => [
            "Valutare l'adeguatezza della gestione delle strutture e dei servizi per i visitatori e dell'impatto del turismo ambientale e culturale sull'area conservata",
        ],
    ],

    'NaturalResourcesMonitoring' => [
        'title' => 'Monitoraggio e ricerca',
        'fields' => [
            'Aspect' => 'Criteri – Concetto misurato – Variabile',
            'EvaluationScore' => 'Adeguatezza del monitoraggio',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'predefined_values' => [
            "Uso dei dati di monitoraggio per introdurre cambiamenti nella gestione e nella governance dell'area conservata",
            'Monitoraggio degli elementi chiave',
            "Monitoraggio delle minacce all'area conservata",
            'Monitoraggio del tenore di vita materiale e immateriale degli stakeholder',
            'Ricerca sugli elementi chiave',
            'Ricerca sul tenore di vita materiale e immateriale degli stakeholder',
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area conservata",
                '0' => 'Del tutto inadeguato (0-30%)',
                '1' => 'piuttosto inadeguato (31-60%)',
                '2' => 'adeguato (61-90%)',
                '3' => 'pienamente adeguato (91-100%)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "I sistemi di monitoraggio e ricerca sono adeguati a monitorare efficacemente gli elementi chiave dell'area conservata?",
            "Per anticipare i potenziali problemi e pianificare i migliori interventi è indispensabile una solida comprensione delle tendenze degli elementi chiave ambientali e dei servizi dell'area conservata, quali biodiversità, approvvigionamento (acqua, cibo, ecc.), qualità delle foreste, minacce, ecc.",
        ],
        'module_info_Rating' => [
            "Valutare l'adeguatezza dei sistemi di monitoraggio e ricerca esistenti per gli elementi chiave dell'area conservata",
        ],
    ],

    'WorkProgramImplementation' => [
        'title' => "Attuazione delle attività del piano di lavoro/d'azione",
        'fields' => [
            'Category' => 'Categorie di attività',
            'Activity' => 'Attività',
            'TargetedActivity' => 'Attività prevista',
            'EvaluationScore' => 'Livello di attuazione',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                '0' => "Livello di attuazione nullo o molto basso delle attività previste per l'ultimo anno (tra 0 e 25%)",
                '1' => "Livello di attuazione basso delle attività previste per l'ultimo anno (tra 26 e 50%)",
                '2' => "Livello di attuazione moderato delle attività previste per l'ultimo anno (tra 51 e 75%)",
                '3' => "Livello di attuazione elevato delle attività previste per l'ultimo anno (tra 76 e 100%)",
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "In che misura l'area conservata ha attuato le principali attività del piano di lavoro/d'azione?",
            "L'attuazione è la realizzazione, o esecuzione, del piano di lavoro/d'azione annuale o pluriennale relativo alle attività dell'area conservata",
        ],
        'module_info_Rating' => [
            "Valutare il livello di attuazione delle priorità definite nel piano di lavoro/d'azione dell'anno precedente (nel campo dei commenti indicare l'anno di riferimento se si utilizza un piano di lavoro/d'azione pluriennale)",
            '<b>Categoria di attività</b>: gestione degli elementi chiave, controllo, educazione ambientale, gestione del turismo, ecc.',
            '<b>Attività</b>: azione appartenente a una delle principali categorie di attività, eseguita per raggiungere uno scopo particolare',
            "In assenza di un piano di lavoro/d'azione è possibile fare riferimento alle categorie e alle attività dell'elemento Processi: Gestione e protezione degli elementi chiave; Relazioni con gli stakeholder; Turismo; Monitoraggio e ricerca; ecc.",
        ],
    ],

    'ManagementGovernance' => [
        'title' => "Controllo dell'area",
        'fields' => [
            'Patrol' => 'A) Superficie coperta dal controllo',
            'Comments' => 'Commenti/Spiegazione',
        ],
        'ratingLegend' => [
            'Patrol' => [
                '0' => 'La superficie coperta dal controllo è minima (da 0 a 25% della superficie)',
                '1' => 'La superficie coperta dal controllo è limitata (da 26 a 50% della superficie)',
                '2' => 'La superficie coperta dal controllo è discreta (da 51 a 75% della superficie)',
                '3' => 'La superficie coperta dal controllo è molto buona (più del 76% della superficie)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "Qual è l'attuale livello di controllo della gestione e della governance degli elementi chiave dell'area conservata?",
            "La capacità di garantire il controllo e la raccolta di informazioni sugli elementi chiave considerati prioritari nella gestione e nella governance dell'area conservata previene o riduce al minimo le attività illegali o le questioni controverse.",
        ],
        'module_info_Rating' => [
            "Valutare il controllo degli elementi chiave considerati prioritari nella gestione e nella governance dell'area conservata.",
        ],
    ],

    'AchievedObjectives' => [
        'title' => "Raggiungimento degli obiettivi a lungo termine della gestione e della governance dell'area conservata",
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
            "In che misura l'area conservata ha raggiunto i principali obiettivi del proprio piano di gestione e governance?
                (Sulla base dell'analisi del contesto di intervento, punto CTX1.5 Visione – Obiettivi, o degli elementi di
                Pianificazione, punto P6 – Obiettivi esistenti del piano di gestione).",
            "Le finalità e gli obiettivi di un'area conservata devono essere chiaramente compresi affinché la gestione abbia successo sulla base di risultati misurabili. ",
        ],
        'module_info_Rating' => [
            "Valutare il livello di raggiungimento delle principali finalità / dei principali obiettivi a lungo termine relativi agli elementi chiave dell'area conservata.",
        ],
    ],

    'KeyElementsImpact' => [
        'title' => 'Effetti sugli elementi chiave di conservazione',
        'fields' => [
            'KeyElement' => 'Elemento chiave di conservazione',
            'StatusSH' => 'Stato',
            'TrendSH' => 'Tendenza',
            'EffectSH' => 'Effetto',
            'ReliabilitySH' => 'Affidabilità delle informazioni',
            'CommentsSH' => 'Commenti/Spiegazione',
            'StatusER' => 'Stato',
            'TrendER' => 'Tendenza',
            'EffectER' => 'Effetto',
            'ReliabilityER' => 'Affidabilità delle informazioni',
            'CommentsER' => 'Commenti/Spiegazione',
        ],
        'from_sa' => 'Dagli stakeholder',
        'from_external_source' => 'Da fonti esterne',
        'groups' => [
            'group0' => 'Specie animali chiave',
            'group1' => 'Specie vegetali chiave',
            'group2' => 'Habitat chiave',
        ],
        'module_info_EvaluationQuestion' => [
            "La gestione e la governance esercitano effetti positivi o negativi sugli elementi chiave di conservazione dell'area conservata?",
            "Uno degli obiettivi principali dell'area conservata è produrre outcome positivi e duraturi per la conservazione in situ
            della biodiversità. Il confronto tra le valutazioni degli utilizzatori diretti, quelle degli utilizzatori indiretti e i dati tecnici sullo stesso elemento chiave consente un'analisi e un'interpretazione dettagliate dei risultati, evidenziando
            osservazioni specifiche, discrepanze, aree di convergenza e possibili raccomandazioni per modifiche o per l'adozione
            di best practice. I risultati del confronto tra la valutazione interna e i dati esterni sugli stessi elementi
            chiave di conservazione possono essere riportati nella sezione dei commenti.",
        ],
        'module_info_Rating' => [
            "Garantire una doppia analisi di A) stato e B) tendenze degli elementi chiave di conservazione dell'area conservata, in base ai dati degli stakeholder e di fonti esterne",
        ],
        'ratingLegend' => [
            'StatusSH' => [
                '-2' => 'In diminuzione',
                '-1' => 'In leggera diminuzione',
                '0' => 'Nessun cambiamento',
                '+1' => 'In leggero aumento',
                '+2' => 'In aumento',
            ],
            'TrendSH' => [
                '-2' => 'In diminuzione',
                '-1' => 'In leggera diminuzione',
                '0' => 'Nessun cambiamento',
                '+1' => 'In leggero aumento',
                '+2' => 'In aumento',
            ],
        ],
    ],

    'LifeQualityImpact' => [
        'title' => 'Impatti sulle comunità locali',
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
                'Sicurezza alimentare (piccola agricoltura, pesca su piccola scala, raccolta, caccia, ecc.)',
                'Imprese locali (trasformazione della produzione agroalimentare, pesca, costruzione di rimesse per imbarcazioni, parcheggi per imbarcazioni, prodotti forestali, ecc.)',
                'Risoluzione dei conflitti uomo-fauna selvatica - indennizzi',
                "Impiego di risorse umane locali nell'area conservata, nel turismo, ecc.",
                'Risorse naturali in caso di necessità (es. acqua, fibre, ecc. dalle aree conservate durante le crisi o contributo di materiali per edifici sociali come ospedali, scuole)',
                "Fornitura di energia, allacciamento elettrico, fornitura d'acqua – allacciamento, costruzione, manutenzione e miglioramento delle strade, ecc.",
            ],
            'group1' => [
                "Conflitti e rafforzamento della gestione e dell'uso sostenibili degli elementi chiave dell'area conservata (di approvvigionamento e culturali)",
                'Infrastrutture educative e sanitarie (es. edifici, acqua potabile)',
                'Servizi educativi (insegnamento) e sanitari (assistenza sanitaria)',
                "Servizi culturali (interazione fisica – intellettuale – emblematica – spirituale con i servizi dell'area conservata)",
                'Risoluzione di problemi sociali',
                'Identità e senso di appartenenza al luogo dei popoli indigeni e delle comunità locali (IPLC)',
            ],
        ],
        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area conservata",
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
            "La gestione e la governance dell'area conservata esercitano effetti positivi o negativi sulla qualità della vita degli stakeholder?",
            "La gestione e la governance dell'area conservata dovrebbero prestare grande attenzione agli effetti sulla qualità della vita degli stakeholder locali. La disponibilità di risorse essenziali può influire sulla qualità della vita attraverso gli impatti su consumi, reddito e ricchezza (tenore di vita materiale) e su benessere, salute e relazioni sociali e culturali (tenore di vita immateriale). ",
        ],
        'module_info_Rating' => [
            "Valutare gli effetti della gestione e della governance dell'area conservata sugli stakeholder.",
        ],
    ],

    'EmpowermentGovernance' => [
        'title' => 'Stakeholder, empowerment',
        'fields' => [
            'Conditions' => 'Criteri – Concetto misurato – Variabile',
            'EvaluationScore' => "Adeguatezza dell'empowerment degli stakeholder",
            'Comments' => 'Commenti/Spiegazione',
        ],
        'groups' => [
            'group0' => 'COINVOLGIMENTO',
            'group1' => 'RESPONSABILITÀ',
            'group2' => 'DIREZIONE',
        ],
        'predefined_values' => [
            'group0' => [
                "Rappresentanza: meccanismi esistenti che garantiscono la legittima rappresentanza degli stakeholder nel processo decisionale dell'area conservata",
                'Accettazione: comprensione e riconoscimento dei diritti consuetudinari sui servizi ecosistemici',
                'Accettazione: accettazione sociale della legittimità dei diritti legali sui servizi ecosistemici',
                'Orientamento al consenso: processo decisionale che mantiene un dialogo attivo e cerca il consenso su soluzioni che rispondano, almeno in parte, alle preoccupazioni e agli interessi di tutti',
            ],
            'group1' => [
                'Rispetto degli accordi: monitoraggio del rispetto degli accordi stipulati tra i diversi stakeholder',
                'Equità del rapporto costi-benefici associato alla conservazione: massimizzare i benefici ecologici, sociali, economici e culturali delle aree conservate senza sostenere costi inutili né arrecare danno alle comunità locali',
                "Efficienza della gestione: applicazione della governance esistente dei servizi ecosistemici in modo efficace ed efficiente per produrre i benefici ecologici, sociali, economici e culturali dell'area conservata",
            ],
            'group2' => [
                'Direzione (Visione): sviluppo e applicazione di una visione strategica coerente (prospettiva a lungo termine) basata su valori condivisi e sulla comprensione delle complessità ecologiche, storiche, sociali e culturali',
                'Legalizzazione: promuovere la legalizzazione dei diritti degli stakeholder nella gestione e nella governance dei servizi ecosistemici, massimizzando i benefici ecologici, sociali, economici e culturali delle aree protette e conservate',
                "Rispetto dei valori: sostenere il miglioramento di tutti i valori ecologici, di approvvigionamento, di controllo e culturali dell'area conservata a beneficio delle comunità",
            ],
        ],

        'ratingLegend' => [
            'EvaluationScore' => [
                'N/A' => "questo elemento non è correlato alla gestione dell'area conservata",
                '0' => 'Del tutto inadeguato (0-30% del fabbisogno)',
                '1' => 'Piuttosto inadeguato (31-60% del fabbisogno)',
                '2' => 'Adeguato (61-90% del fabbisogno)',
                '3' => 'Pienamente adeguato (91-100% del fabbisogno)',
            ],
        ],
        'module_info_EvaluationQuestion' => [
            "La gestione dell'area conservata promuove attivamente iniziative di empowerment degli stakeholder per garantirne un maggiore coinvolgimento, ai fini di un'attuazione più efficace e incisiva delle misure di conservazione basate sulle aree?",
            "L'empowerment degli stakeholder è un pilastro della gestione e della governance di un'area conservata e svolge un ruolo centrale nel favorire un coinvolgimento significativo, la responsabilità condivisa e un processo decisionale collaborativo tra stakeholder diversi. Attraverso l'empowerment degli stakeholder, l'area conservata mira a valorizzarne le conoscenze, le prospettive e i contributi collettivi, portando in definitiva a un'attuazione più completa, sostenibile ed efficace delle misure di conservazione basate sulle aree",
        ],
        'module_info_Rating' => [
            "Valutare la promozione di iniziative di empowerment degli stakeholder per un'attuazione più completa, sostenibile ed efficace delle misure di conservazione basate sulle aree",
        ],
    ],
];
