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

    'Objectives' => [
        'title' => 'Definizione degli obiettivi',
        'fields' => [
            'Element' => 'Elemento/Indicatore',
            'Status' => 'Baseline',
            'Objective' => 'Obiettivo - Stato ottimale o favorevole',
            'Comments' => 'Commenti',
        ],
    ],

    'Objectives1' => [
        'module_info' => "Stabilire e descrivere gli obiettivi per la governance, i partenariati e la designazione dell'area protetta<br /> Gli obiettivi inseriti di seguito saranno utilizzati per migliorare la gestione e, più specificamente, per le fasi di pianificazione, mobilitazione delle risorse (input) e processo, nonché per il monitoraggio delle attività di gestione dell'area protetta",
    ],
    'Objectives2' => [
        'module_info' => "Stabilire e descrivere gli obiettivi per <b>i confini, l'indice di configurazione, l'estensione dei pattugliamenti e dell'applicazione della legge e il contesto territoriale</b> dell'area protetta</b><br /> Gli obiettivi inseriti di seguito saranno utilizzati per migliorare la gestione e, più specificamente, per le fasi di pianificazione, mobilitazione delle risorse (input) e processo, nonché per il monitoraggio delle attività di gestione dell'area protetta",
    ],
    'Objectives3' => [
        'module_info' => "Stabilire e descrivere gli obiettivi per <b>le risorse umane e finanziarie/il sostegno dei partenariati nella gestione</b> dell'area protetta<br /> Gli obiettivi inseriti di seguito saranno utilizzati per migliorare la gestione e, più specificamente, per le fasi di pianificazione, mobilitazione delle risorse (input) e processo, nonché per il monitoraggio delle attività di gestione dell'area protetta",
    ],
    'Objectives4' => [
        'module_info' => " Stabilire e descrivere gli obiettivi o le soglie di performance GL per i fattori chiave: <b> i) specie animali ii) specie vegetali; iii) habitat e iv) land-cover change </b> dell'area protetta<br /> Gli obiettivi inseriti di seguito saranno utilizzati per migliorare la gestione e, più specificamente, per le fasi di pianificazione, mobilitazione delle risorse (input) e processo, nonché per il monitoraggio delle attività di gestione dell'area protetta.<br />Le soglie di performance GL per questi elementi di conservazione corrispondono alla Componente 4 - Criterio 4.1 - Indicatore generico 4.1.1 o 4.1.2",
    ],
    'Objectives5' => [
        'module_info' => "Stabilire e descrivere gli obiettivi per le <b>minacce</b> cui è esposta l'area protetta<br /> Gli obiettivi inseriti di seguito saranno utilizzati per migliorare la gestione e, più specificamente, per le fasi di pianificazione, mobilitazione delle risorse (input) e processo, nonché per il monitoraggio delle attività di gestione dell'area protetta.<br />Le soglie di performance GL per questi elementi di conservazione corrispondono alla Componente 4 - Criterio 4.1 - Indicatore generico 4.1.1 o 4.1.2, considerando le minacce come condizione da migliorare per prevenire la perdita del valore",
    ],
    'Objectives6' => [
        'module_info' => "Stabilire e descrivere gli obiettivi per gli <b>effetti del cambiamento climatico</b> cui è esposta l'area protetta<br /> Gli obiettivi inseriti di seguito saranno utilizzati per migliorare la gestione e, più specificamente, per le fasi di pianificazione, mobilitazione delle risorse (input) e processo, nonché per il monitoraggio delle attività di gestione dell'area protetta.<br />Le soglie di performance GL per questi elementi di conservazione corrispondono alla Componente 4 - Criterio 4.1 - Indicatore generico 4.1.1 o 4.1.2, considerando gli effetti del cambiamento climatico come condizione da migliorare per prevenire la perdita del valore",
    ],
    'Objectives7' => [
        'module_info' => "Stabilire e descrivere gli obiettivi per <b> i servizi ecosistemici e la dipendenza delle comunità/società da tali servizi</b> nell'area protetta<br /> Gli obiettivi inseriti di seguito saranno utilizzati per migliorare la gestione e, più specificamente, per le fasi di pianificazione, mobilitazione delle risorse (input) e processo, nonché per il monitoraggio delle attività di gestione dell'area protetta.<br />Le soglie di performance GL per questi elementi di conservazione corrispondono alla Componente 4 - Criterio 4.2 - Indicatore generico 4.2.1 per i servizi ecosistemici relativi ai valori di approvvigionamento, regolazione e supporto e al Criterio 4.3 - Indicatore generico 4.3.1 per i servizi ecosistemici relativi ai valori culturali",
    ],

    'GeneralInfo' => [
        'title' => 'Dati di base',
        'fields' => [
            'CompleteName' => "Nome completo dell'area protetta",
            'CompleteNameWDPA' => "Nome dell'area protetta nel sito WDPA",
            'WDPA' => 'ID WDPA (www.protectedplanet.net)',
            'UsedName' => "Nome con cui è comunemente indicata l'area protetta",
            'Type' => 'tipologia',
            'NationalCategory' => 'Categoria nazionale',
            'IUCNCategory1' => '1ª categoria IUCN',
            'IUCNCategory2' => '2ª categoria IUCN',
            'IUCNCategory3' => '3ª categoria IUCN',
            'MarineDesignation' => 'Designazione marina',
            'Country' => 'Paese',
            'CreationYear' => 'Anno di creazione',
            'Institution' => 'Istituzione/i di supervisione',
            'Biome' => 'Bioma',
            'Ecoregions' => 'Ecoregione/i di riferimento [Ecoregioni G200, Olson, WWF; Spalding M. e colleghi 2007]',
            'Ecotype' => 'Ecotipi (fino a tre elementi in ordine decrescente di predominanza)',
            'ReferenceText' => "Riferimento alla designazione nell'atto istitutivo",
            'ReferenceTextDocument' => '',
            'ReferenceTextValues' => "Qual è l'importanza dell'area protetta e quali sono i principali valori per i quali è stata designata? (Fornire un elenco e poi una breve descrizione)",
        ],
        'module_info' => "<b>Introduzione alla tipologia</b>: IMET identifica tre categorie di aree protette: (1) Terrestre (2)
            Marina e costiera (3) Area conservata.<br />Nella sezione Governance (CTX 1.2)
            è possibile precisare la tipologia di gestione e di governance di queste tre tipologie di aree protette. Se si sta analizzando un'area
            protetta e conservata (PCA), è possibile specificare il contesto territoriale in CTX 2.4. Area protetta (definizione generale):
            un'area protetta è uno spazio geografico chiaramente definito, riconosciuto, dedicato e gestito, attraverso mezzi legali o altri mezzi efficaci,
            al fine di conseguire la conservazione a lungo termine della natura con i servizi ecosistemici e i valori culturali associati. (Definizione IUCN 2008)",
        'type_info' => [
            'terrestrial' => "Un'area protetta terrestre (TPA) è una porzione di territorio protetta da restrizioni e leggi speciali
            per la conservazione dell'ambiente naturale. Comprende vaste estensioni di territorio
            destinate alla protezione della fauna selvatica e del suo habitat; aree di grande bellezza naturale o di interesse unico;
            aree contenenti forme rare di vita vegetale e animale; aree che rappresentano formazioni geologiche insolite; luoghi
            di interesse storico e preistorico; aree contenenti ecosistemi di particolare importanza per la ricerca
            e lo studio scientifico; e aree che salvaguardano le esigenze della biosfera. (GEMET- DODERO / WPR)
            (verifichiamo la presenza di una descrizione della CBD)",
            'marine_and_coastal' => 'Un\'area protetta marina e costiera (AMP o AMCP) è "un\'area all\'interno o adiacente
            all\'ambiente marino, insieme alle acque sovrastanti e alla flora, alla fauna e agli elementi storici e
            culturali associati, che è stata riservata dalla legislazione o da altri mezzi efficaci, compresa la consuetudine, con
            l\'effetto che la sua biodiversità marina e/o costiera gode di un livello di protezione superiore a quello dell\'area circostante"
            (Convenzione sulla diversità biologica – CBD)',
            'oecm' => "Un'area geograficamente definita, diversa da un'area protetta, governata e gestita in modo
            da conseguire outcome positivi e duraturi a lungo termine per la conservazione in situ della biodiversità, con
            le funzioni e i servizi ecosistemici associati e, ove applicabile, i valori culturali, spirituali, socio-economici e
            altri valori rilevanti a livello locale” (CBD, 2018)",
            'icca' => 'Ecosistemi naturali e/o modificati, contenenti significativi valori di biodiversità, benefici ecologici
            e valori culturali, conservati volontariamente da popoli indigeni e comunità locali attraverso leggi consuetudinarie
            o altri mezzi efficaci (CBD - Recognising and Supporting ICCAs)',
        ],
    ],

    'Governance' => [
        'title' => 'Governance e partenariato',
        'fields' => [
            'Partner' => 'Elencare i partenariati (se presenti)',
            'InstitutionType' => 'Tipo di istituzione',
            'PartnershipsType1' => 'Il partenariato più importante: primo',
            'PartnershipsType2' => 'secondo',
            'PartnershipsType3' => 'terzo',
            'GovernanceModel' => 'Modello di governance',
            'SubGovernanceModel' => 'Sotto-modello di governance',
            'AdditionalInfo' => 'Informazioni aggiuntive sul modello di governance (se necessario)',
        ],
        'governance' => 'Governance',
        'partnership' => 'Partenariati',
        'module_info' => "Questa sezione descrive la struttura di governance esistente e i partenariati con gli stakeholder all'interno dell'area
             protetta. Illustra le principali istituzioni coinvolte, il tipo di processi decisionali, i ruoli degli stakeholder e
             il livello di coordinamento tra gli attori. Evidenzia inoltre gli attuali partenariati a sostegno degli sforzi di
             conservazione e il loro ruolo nell'attuazione della gestione.",
    ],

    'SpecialStatus' => [
        'title' => 'Designazioni speciali (Patrimonio mondiale, MAB, sito Ramsar, IBA, SPAMI, LMMA, ecc.)',
        'fields' => [
            'Designation' => 'Designazione',
            'RegistrationDate' => 'Data di iscrizione',
            'Code' => 'Codice',
            'Area' => 'Superficie (ha)',
            'DesignationCriteria' => 'Criteri per la designazione',
            'upload' => 'carica',
        ],
        'groups' => [
            'conventions' => "Designazioni (inclusioni) nell'elenco delle convenzioni internazionali (Patrimonio mondiale, RAMSAR, ecc.)",
            'networks' => 'Appartenenza a una rete internazionale ufficialmente riconosciuta (MAB, RAPAC ecc.)',
            'conservation' => 'Designazione dello status di importanza per la conservazione da parte di organismi internazionali (IBA, AZE, ecc.)',
            'marine_pa' => 'Designazione delle aree marine protette',
        ],
        'module_info' => "Questa sezione illustra le designazioni ufficiali attribuite all'area protetta, quali siti del Patrimonio mondiale,
            riserve Man and Biosphere (MAB), siti Ramsar, Important Bird Areas (IBA), aree specialmente protette di
            importanza mediterranea (SPAMI) e Locally Managed Marine Areas (LMMA). Queste designazioni riflettono
            l'importanza ecologica dell'area e ne influenzano il quadro di gestione, le priorità di conservazione e
            gli obblighi internazionali.",
    ],

    'Networks' => [
        'title' => 'Appartenenza a una rete di gestione locale',
        'fields' => [
            'NetworkName' => 'Nome',
            'ProtectedAreas' => 'Nomi delle altre aree protette della rete',
        ],
        'groups' => [
            'group0' => 'Rete transfrontaliera',
            'group1' => 'Rete di paesaggio (aree protette terrestri e marine) - Rete (rete marina)',
            'group2' => 'Altre reti',
        ],
        'module_info' => "Questa sezione descrive l'appartenenza dell'area protetta a varie reti di gestione a livello locale, transfrontaliero
            e di paesaggio. Identifica i collegamenti con altre aree protette all'interno di queste reti ed evidenzia
            i quadri di collaborazione per la conservazione e la gestione rilevanti per l'area protetta",
    ],

    'Missions' => [
        'title' => 'Visione - Missione - Obiettivi',
        'fields' => [
            'LocalVision' => 'Visione a livello locale o nazionale',
            'LocalMission' => 'Missione',
            'LocalObjective' => 'Obiettivi',
            'LocalSource' => 'Fonte',
            'LocalManagementPlan' => 'File (Piano di gestione)',
            'InternationalVision' => 'Visione a livello internazionale',
            'InternationalMission' => 'Missione',
            'InternationalObjective' => 'Obiettivi',
            'InternationalSource' => 'Fonte',
            'InternationalManagementPlan' => 'File (Piano di gestione)',
            'Observation' => 'Osservazione',
        ],
        'module_info' => "Questa sezione presenta il quadro strategico dell'area protetta, compresi la visione, la missione e gli
            obiettivi di gestione:
            <ul>
            <li><b>Visione dell'area protetta</b>: la visione descrive essenzialmente come dovrebbe essere l'AP in futuro,
            dal punto di vista ecologico, sociale e della governance. È il grande obiettivo che guida tutto ciò che si fa per conservare e
            gestire l'area.</li>
            <li><b>Missione dell'area protetta</b>: la missione spiega che cosa l'AP intende realizzare e come ciò si inserisce
            nella visione. Indica le responsabilità, le modalità di gestione e le regole per utilizzare
            l'area in modo vantaggioso per l'ambiente e per la popolazione locale.</li>
            <li><b>Obiettivi a lungo termine dell'area protetta</b>: gli obiettivi a lungo termine sono come una road map che trasforma
            la visione e la missione in obiettivi specifici che guidano gli sforzi di gestione nei successivi 10-20 anni. Questi
            obiettivi si basano sugli ambiti chiave della conservazione, della governance e della sostenibilità, assicurando che
            l'AP svolga il proprio ruolo in termini ecologici ed economici.</li>
            </ul>",
    ],

    'Contexts' => [
        'title' => "Riferimenti ai contesti storico, politico, giuridico, istituzionale e socio-economico dell'area protetta ",
        'fields' => [
            'Context' => 'Contesto o elementi specifici',
            'file' => 'File',
            'Summary' => 'Sintesi',
            'Source' => 'Fonte',
            'Observations' => 'Note',
        ],
        'predefined_values' => [
            'Contesto storico',
            'Contesto socio-economico',
            'Contesto politico (paese)',
            'Contesto giuridico',
            'Contesto istituzionale',
        ],
        'module_info' => "Questa sezione fornisce una panoramica dei principali fattori di contesto che influenzano l'area protetta. Comprende
            <ul>
            <li><b>Contesto storico</b>: eventi e tappe fondamentali che hanno plasmato la conservazione e la gestione
            dell'area.</li>
            <li><b>Contesto socio-economico</b>: il ruolo dell'area protetta nei mezzi di sussistenza locali, nelle attività economiche
            e nelle interazioni con le comunità.</li>
            <li><b>Contesto politico (a livello di paese)</b>: strutture di governance, quadri politici e influenze politiche
            che incidono sul processo decisionale.</li>
            <li><b>Contesto giuridico e istituzionale</b>: leggi, regolamenti e istituzioni pertinenti che si applicano
            all'area protetta.</li>
            <li><b>Contesto istituzionale</b>: ruoli e responsabilità delle principali istituzioni coinvolte nella gestione
            e nella governance dell'area.</li>
            </ul>
            Questi elementi definiscono il quadro più ampio in cui opera l'area protetta.",
    ],

    'GeographicalLocation' => [
        'title' => 'Localizzazione',
        'fields' => [
            'LimitsExist' => 'Esistenza di limiti ufficiali georeferenziati (sì / no)',
            'Shapefile' => 'File GIS',
            'SourceSHP' => 'Fonte del file GIS',
            'Coordinates' => 'Coordinate geografiche (baseline o punto chiave del parco)',
            'SourceCoords' => 'Fonte',
            'AdministrativeLocation' => "Posizione amministrativa dell'area protetta (provincia, regione, ecc.)",
        ],
        'module_info' => "Questa sezione fornisce informazioni sulla posizione geografica dell'area protetta. Comprende le
            coordinate e la posizione amministrativa dell'area protetta. La descrizione evidenzia la posizione
            dell'area protetta in un contesto territoriale più ampio.",
    ],

    'Areas' => [
        'title' => "Superficie dell'area protetta e contesto di conservazione",
        'fields' => [
            'BoundaryLength' => 'Lunghezza dei confini',
            'AdministrativeArea' => 'Superficie amministrativa',
            'WDPAArea' => 'Superficie secondo il WDPA',
            'GISArea' => "Superficie effettiva (GIS del parco o dell'autorità responsabile delle aree protette) corrispondente al file caricato",
            'TerrestrialArea' => 'Area protetta terrestre',
            'MarineArea' => 'Area protetta marina e costiera',
            'PercentageNationalNetwork' => 'Superficie in % della rete nazionale di aree protette',
            'PercentageEcoregion' => "Superficie in % dell'ecoregione",
            'PercentageTransnationalNetwork' => 'Superficie in % della rete transfrontaliera',
            'PercentageLandscapeNetwork' => 'Superficie in % del paesaggio/della rete',
            'Index' => 'Indice di configurazione [Indice di forma<br />&radic;(3.14)/(6.28)*perimetro/&radic;(superficie) =<br /> buono 1 - 1.5; medio 1.5 - 2; basso > 2]',
            'Observations' => 'Note',
        ],
        'module_info' => 'Questa sezione fornisce dati chiave su dimensioni, lunghezza dei confini, copertura terrestre e marina e configurazione
            spaziale del sito. Colloca inoltre il sito nelle reti di conservazione nazionali, ecoregionali, transfrontaliere e
            di paesaggio, evidenziandone il ruolo negli sforzi di conservazione più ampi.',
    ],

    'Sectors' => [
        'title' => 'Pattugliamento e applicazione della legge: area o settori terrestri e/o area o settori marini e costieri',
        'fields' => [
            'Name' => 'Settore',
            'TerrestrialOrMarine' => 'Terrestre o marino?',
            'UnderControlArea' => 'Km² di superficie coperta dai pattugliamenti',
            'UnderControlPatrolKm' => 'Km di pattugliamento',
            'UnderControlPatrolManDay' => 'Giorni di pattugliamento',
            'SectorMap' => 'Mappe di zonizzazione',
            'Source' => 'Fonte',
            'Observations' => 'Note',
        ],
        'module_info' => '<div class="font-bold">Media Patrol Day-Km² (caso dei parchi nazionali africani)</div>
            Per una gestione efficace, l\'intensità di pattugliamento è espressa come <b>numero di patrol-day per chilometro quadrato all\'anno</b>,
            calcolato come totale dei patrol-day diviso per la superficie del settore o dell\'area protetta. Un <b>patrol-day</b> corrisponde a una
            squadra di pattuglia operativa per un giorno, indipendentemente dalle dimensioni della squadra.
            Il numero di guardaparco che partecipano al pattugliamento non va moltiplicato per il numero di giorni di pattugliamento: ad esempio, una squadra
            di 8 guardaparco operativa per 5 giorni rappresenta 5 patrol-day, non 40 ranger-day. Se due squadre di pattuglia distinte operano nello
            stesso giorno, rappresentano due patrol-day.
            In pratica, i dati relativi alle aree protette africane indicano che l\'intensità di pattugliamento varia generalmente tra <b>0.1 e 0.6
            patrol-day per km² all\'anno</b>, dove <b>da 0.3 a 0.4</b> rappresenta una copertura moderata e realistica dal punto di vista operativo. Valori
            prossimi o superiori a 0.6 patrol-day/km²/anno sono considerati elevati e spesso difficili da sostenere su aree estese.
            <div class="font-bold">Maggiore intensità in aree piccole o ad alta minaccia</div>
            Nelle aree protette piccole o nei settori con forte pressione di bracconaggio o biodiversità critica, l\'intensità di pattugliamento può
            aumentare a 1–3 patrol-day/km²/anno o più. Questi valori riflettono sforzi localizzati e ad alta priorità, non standard validi
            per l\'intera area.
            <div class="font-bold">Minore intensità in aree a basso rischio</div>
            Le aree a basso rischio o inaccessibili possono avere <0.1 patrol-day/km²/anno, il che indica una presenza limitata di pattuglie e una ridotta capacità di sorveglianza.
            ',
        'area_percentage' => '% della superficie',
        'average_time' => 'Giorni di pattugliamento / km² coperti',
    ],

    'TerritorialReferenceContext' => [
        'title' => "Contesto territoriale di baseline (paesaggio) dell'area protetta",
        'fields' => [
            'FunctionalHasNoTakeArea' => "La zona dell'ecosistema funzionale corrisponde all'area protetta?",
            'FunctionalArea' => "Stimare la superficie dell'ecosistema funzionale importante per il mantenimento della biodiversità dell'area protetta (es. home range delle specie bandiera): a) in Km² e b) in Km come larghezza della fascia esterna",
            'FunctionalPopulation' => "Stimare la dimensione della popolazione locale che vive nell'area dell'ecosistema funzionale",
            'EcologicalAspects' => 'Stimare la presenza dei fattori ambientali, es. home range delle specie bandiera (in km2) (Km2)',
            'BenefitArea' => "Stimare l'area abitata intorno all'area protetta che beneficia dei servizi ecosistemici da essa forniti: a) in km² e b) in Km come larghezza della fascia esterna",
            'BenefitPopulation' => "Stimare la dimensione della popolazione locale che vive nell'area di influenza socio-economica",
            'BenefitSocioEconomicAspects' => "Elencare e descrivere i fattori socio-economici e amministrativi (es. ruoli tradizionali o moderni relativi alle risorse naturali stabiliti dalle autorità tradizionali e moderne) che influenzano la gestione dell'area protetta",
        ],
        'categories' => [
            'FunctionalEcosystemArea' => "Area dell'ecosistema funzionale",
            'BenefitsOfEcosystemServicesArea' => "Area che beneficia dei servizi ecosistemici dell'area protetta",
        ],
        'module_info' => "<b>Paesaggio</b>: una governance e una gestione collegate dell'area protetta e dei territori circostanti
          possono contribuire alla conservazione della biodiversità e alla resilienza climatica, nonché al mantenimento delle risorse naturali e dei servizi
          ecosistemici che garantiscono lo sviluppo sostenibile delle comunità locali. <br />
          <b>Aree protette e conservate (PCA)</b>: sono uno degli strumenti più efficaci per prevenire la perdita di
          ecosistemi naturali e specie e per conseguire uno sviluppo sostenibile a lungo termine, compresi gli Aichi target
          11 e 12 e diversi obiettivi di sviluppo sostenibile (SDG). In alcune regioni le PCA sono al centro dello sviluppo
          economico, attraverso il turismo, l'uso sostenibile delle risorse e come fonti di acqua dolce. Le PCA contribuiscono inoltre
          alla sicurezza alimentare mantenendo i servizi ecosistemici che sostengono l'agricoltura, proteggendo risorse
          essenziali per i programmi di miglioramento genetico delle colture e offrendo spazio a sistemi agricoli e pastorali tradizionali
          rispettosi della biodiversità. Le PCA svolgono inoltre un ruolo importante nella resilienza climatica, sia immagazzinando e sequestrando carbonio,
          sia assicurando che gli ecosistemi continuino a fornire beni e servizi alle società umane (WWF).",
    ],

    'Connectivity' => [
        'title' => 'Connettività',
        'fields' => [
            'DocumentedConnectivity' => 'Q1. Valutazione della connettività strutturale',
            'EvidenceOfConnectivity' => 'Q2. Livello di confidenza nella connettività funzionale',
            'EvidencesListConnectivity' => 'Q3. Evidenze e osservazioni principali',
            'ConnectivityIntegrationInManagementPlan' => 'Q4. Integrazione della connettività nella gestione',
        ],
        'sub_titles' => [
            'DocumentedConnectivity' => "Esiste una connettività strutturale documentata tra l'area protetta e gli habitat circostanti (es. corridoi ecologici, continuità degli habitat, stepping stone, zone cuscinetto, sistemi fluviali o correnti marine)?",
            'EvidenceOfConnectivity' => "Qual è il livello di confidenza che vi sia connettività ecologica tra l'area protetta e gli ecosistemi circostanti (es. spostamento delle specie, migrazione, flusso genico, dispersione larvale o interazioni trofiche)?",
            'EvidencesListConnectivity' => 'Descrivere le principali osservazioni o informazioni a supporto della valutazione in Q2.',
            'ConnectivityIntegrationInManagementPlan' => "In che misura la connettività ecologica è esplicitamente considerata nella gestione dell'area protetta?",
        ],
        'connectivity_title' => 'Valutazione della connettività',
        'module_info' => '<p>La connettività si riferisce ai collegamenti ecologici strutturali e funzionali tra l\'area protetta e
            gli habitat o ecosistemi circostanti che consentono processi ecologici chiave quali lo spostamento delle specie, il flusso genico,
            la migrazione, la dispersione larvale e l\'adattamento climatico.</p>
            <b class="blue">Descrizione</b>
            <p>La connettività sostiene la vitalità a lungo termine dei principali valori naturali del sito ed è alla base di processi quali
            il recupero della biomassa e lo spillover.</p>
            <p>La connettività può essere:</p>
            <ul>
            <li>Strutturale: la continuità fisica di habitat, corridoi, stepping stone e correnti.</li>
            <li>Funzionale (l\'effettivo spostamento delle specie, il flusso genico e i modelli di dispersione);</li>
            <li>Ecologica (mantenimento dei legami trofici e dei processi ecosistemici attraverso i confini).</li>
            </ul>
            <p>Nei sistemi marini, la connettività può comprendere:</p>
            <ul>
            <li>Rotte migratorie degli adulti</li>
            <li>Sistemi di correnti e reti di dispersione larvale</li>
            <li>Continuità degli habitat (barriere coralline, praterie di fanerogame marine e mangrovie).</li>
            </ul>
            <p>Nei sistemi terrestri:</p>
            <ul>
            <li>Corridoi</li>
            <li>Zone cuscinetto</li>
            <li>Reti ecologiche</li>
            <li>Collegamenti transfrontalieri</li>
            </ul>
            <p>La connettività sostiene:</p>
            <ul>
            <li>La resilienza ecologica</li>
            <li>Le dinamiche di spillover</li>
            <li>La vitalità a lungo termine degli elementi chiave di conservazione</li>
            <li>L\'adattamento climatico</li>
            </ul>
            <b class="blue">Come valutare la connettività in IMET</b>
            <ol style="list-style-type:decimal">
            <li>
            <b>Innanzitutto, documentare le evidenze</b>
            <p>Prima di classificare la connettività, valutare sia:</p>
            <ul>
            <li>Connettività strutturale: evidenze di continuità degli habitat (es. corridoi, stepping stone, zone cuscinetto, correnti marine o reti ecologiche transfrontaliere). </li>
            <li>Connettività funzionale: evidenze che i processi ecologici avvengono attraverso il paesaggio terrestre o marino (es. spostamento delle specie, migrazione, flusso genico o dispersione larvale).</li>
            </ul>
            </li>
            <li>
            <b>Basare la classificazione sulle evidenze, non sulle supposizioni</b>
            <p>Dopo aver esaminato le informazioni disponibili, selezionare la classificazione che meglio riflette il livello di connettività documentato:</p>
            <ul>
            <li>Nessuna connettività: l\'area protetta è fortemente isolata. </li>
            <li>Connettività limitata: i collegamenti ecologici sono deboli o frammentati. </li>
            <li>Connettività moderata: esiste una continuità ecologica parziale. </li>
            <li>Connettività forte: l\'area protetta fa parte di una rete ecologica integrata. </li>
            </ul>
            <p>Quando le evidenze sono limitate, indicare il livello di confidenza appropriato anziché presumere una connettività più forte.</p>
            </li>
            <li>
            <b>Collegare la connettività alla pianificazione della gestione</b>
            <p>Valutare se la connettività è esplicitamente considerata nella pianificazione della gestione attraverso misure quali la protezione dei corridoi, la gestione delle zone cuscinetto, azioni di ripristino o il coordinamento con le aree protette vicine.</p>
            </li>
            <li>
            <b>Collegare la connettività all\'efficacia della gestione</b>
            <p>La classificazione selezionata orienta l\'analisi IMET nei seguenti ambiti:<p>
            <ul>
            <li>C1.5 – Servizi ecosistemici (importanza e definizione delle priorità); </li>
            <li>I1 – Informazioni di base; </li>
            <li>PR7 – Gestione dei valori chiave e delle minacce (azioni di gestione); </li>
            <li>O/C2 – Outcome ecologici e/o O/C3 – Effetti sulla qualità della vita locale.</li>
            </ul>
            </li>
            </ol>
            ',
    ],

    'Spillover' => [
        'title' => 'Spillover',
        'fields' => [
            'SupportingEvidence' => 'Q1. Valutazione delle evidenze di spillover ecologico',
            'SupportingKeyObservations' => 'Q2. Evidenze e osservazioni principali',
            'SupportingOtherObservation' => 'Specificare',
            'SupportingPerceivedSpeciesChange' => 'Q3. Cambiamento percepito nelle specie monitorate/catturate',
            'SupportingPerceivedSizeChange' => 'Q4. Cambiamento percepito nella taglia delle principali specie target',
            'SupportingComments' => 'Note',
            'ProvisioningEvidence' => 'Q1. Valutazione delle evidenze di spillover di approvvigionamento',
            'ProvisioningKeyObservations' => 'Q2. Evidenze e osservazioni principali',
            'ProvisioningOtherObservation' => 'Specificare',
            'ProvisioningPerceivedCatchChange' => "Q3. Cambiamento percepito nelle catture in prossimità dell'AMP",
            'ProvisioningPerceivedSpillover' => "Q4. I pescatori percepiscono un effetto di spillover dall'AMP?",
            'ProvisioningComments' => 'Note',

        ],
        'sub_titles' => [
            'SupportingEvidence' => "Esistono evidenze scientifiche o di monitoraggio di spillover ecologico dall'AMP (es. gradienti di biomassa, marcatura, esportazione larvale, miglioramento degli habitat in prossimità dei confini)?",
            'SupportingKeyObservations' => 'Descrivere le principali osservazioni o informazioni a supporto della valutazione in Q1',
            'SupportingPerceivedSpeciesChange' => "In quelle stesse zone di pesca al di fuori dell'AMP, come percepiscono il personale dell'AMP/i pescatori la varietà e la composizione delle specie nel monitoraggio/nelle catture rispetto a prima dell'AMP?",
            'SupportingPerceivedSizeChange' => "Come percepiscono il personale dell'AMP/i pescatori la taglia media delle principali specie target nelle aree esterne ma vicine all'AMP, rispetto a prima dell'AMP?",
            'ProvisioningEvidence' => "Esistono evidenze scientifiche, di monitoraggio o documentate che l'AP generi benefici di spillover di approvvigionamento nelle zone di pesca vicine (es. catture migliori, pesci più grandi, cambiamenti nella composizione in specie, aumento della Catch Per Unit Effort -CPUE)?",
            'ProvisioningKeyObservations' => 'Descrivere brevemente le principali osservazioni a supporto della scelta (es. risultati del monitoraggio, riscontri delle comunità, risultati della ricerca, osservazioni di guardaparco o funzionari della pesca)',
            'ProvisioningPerceivedCatchChange' => "Rispetto al periodo precedente all'istituzione dell'AMP, come percepiscono il personale dell'AMP/i pescatori che operano all'esterno ma in prossimità dell'AMP il cambiamento delle loro catture totali per uscita?",
            'ProvisioningPerceivedSpillover' => "I pescatori ritengono che la presenza dell'AMP abbia contribuito a migliorare le catture nelle aree in cui pescano (ad esempio perché i pesci escono dall'AMP o si aggregano in prossimità del suo confine)?",
        ],
        'other_labels' => [
            'SupportingTitle' => 'Supporto (ES – Supporto)',
            'SupportingSubTitle' => 'Da utilizzare quando i processi ecologici (es. riproduzione, recupero della biomassa, esportazione larvale) sono noti o sospettati, ma gli effetti socio-economici non sono dimostrati. Lo spillover sarà quindi analizzato principalmente nel contesto e negli outcome ecologici',
            'ProvisioningTitle' => 'Servizio ecosistemico di approvvigionamento (ES – Approvvigionamento)',
            'ProvisioningSubTitle' => "Da utilizzare quando pescatori o comunità riferiscono catture migliori, pesci più grandi o cambiamenti nella composizione in specie senza meccanismi ecologici documentati. L'analisi si concentrerà sui mezzi di sussistenza e sugli outcome socio-economici.",
        ],
        'module_info' => '<p>Lo spillover si riferisce ai benefici ecologici e socio-economici generati da un\'area protetta, in particolare
            da un\'area marina protetta (AMP), che si estendono oltre i suoi confini o che provengono da aree protette
            vicine all\'interno di un paesaggio terrestre o marino connesso.</p>
            <b class="blue">Descrizione</b>
            <p>Lo <b>spillover ecologico</b> (vedi ES - Supporto) si verifica quando le specie all\'interno di un\'AMP aumentano in abbondanza, taglia o capacità riproduttiva
            e poi si disperdono al di fuori dell\'AMP attraverso lo spostamento degli adulti, la migrazione dei giovanili o l\'esportazione larvale. Questi processi possono
            operare in due direzioni: un\'AMP può fornire attivamente benefici di spillover alle aree circostanti oppure può ricevere
            apporti ecologici da AMP vicine, in particolare dove esiste connettività ecologica, per generare benefici
            di spillover.</p>
            <p>Lo <b>spillover socio-economico</b> (vedi ES – Approvvigionamento) si manifesta quando questi processi ecologici portano a catture migliori, maggiore diversità
            di specie o pesci più grandi nelle zone di pesca vicine. Ciò sostiene i mezzi di sussistenza locali.</p>
            <p>Nel contesto dell\'analisi IMET, lo spillover può essere inteso come un servizio ecosistemico fornito dall\'area marina
            protetta. Funziona come servizio di supporto perché le misure di protezione all\'interno dell\'AMP rafforzano i principali
            processi ecologici, quali la riproduzione, il recupero della biomassa e la connettività ecologica con le aree circostanti.
            Al tempo stesso, lo spillover costituisce un servizio di approvvigionamento, poiché questi processi ecologici generati localmente o rafforzati
            dall\'esterno producono benefici tangibili per i pescatori e le comunità costiere, quali maggiori catture,
            una migliore composizione in specie e una maggiore taglia media dei pesci</p>
            <b class="blue">Come valutare lo spillover in IMET</b>
            <ol style="list-style-type:decimal">
            <li>
            <b>Innanzitutto, documentare le evidenze</b>
            <p>Prima di classificare lo spillover, gli utenti IMET dovrebbero completare entrambe le sezioni analitiche.</p>
            <ul>
            <li>Servizi ecosistemici di supporto (spillover ecologico): valutare le evidenze relative ai processi ecologici,
            quali riproduzione, recupero della biomassa, spostamento degli adulti, migrazione dei giovanili o esportazione larvale.</li>
            <li>Servizi ecosistemici di approvvigionamento (spillover socio-economico): valutare le evidenze relative ai benefici per
            i pescatori e le comunità, quali cambiamenti nelle catture, nella composizione in specie, nella taglia dei pesci o nella CPUE.</li>
            </ul>
            </li>
            <li>
            <b>Basare la classificazione sulle evidenze, non sulle supposizioni</b>
            <p>Dopo aver completato entrambe le sezioni, selezionare la classificazione più appropriata:</p>
            <ul>
            <li>Solo supporto: i processi ecologici sono evidenti, ma i benefici socio-economici non sono dimostrati.</li>
            <li>Solo approvvigionamento: sono riferiti benefici per i mezzi di sussistenza, ma i meccanismi ecologici non sono documentati.</li>
            <li>Supporto e approvvigionamento: sia i processi ecologici sia i benefici socio-economici sono supportati da evidenze.</li>
            </ul>
            </li>
            <li>
            <b>Collegare lo spillover all\'efficacia della gestione</b>
            <p>La classificazione selezionata orienta l\'analisi IMET nei seguenti ambiti:</p>
            <ul>
            <li>C1.5 – Servizi ecosistemici (importanza e definizione delle priorità);</li>
            <li>I1 - Informazioni di base</li>
            <li>PR7 - Gestione dei valori chiave e delle minacce (azioni di gestione).</li>
            <li>O/C2 - outcome ecologici e/o O/C3: Effetti sulla qualità della vita locale.</li>
            </ul>
            </li>
            </ol>',

    ],

    'ManagementStaff' => [
        'title' => "Dimensione e composizione del personale: personale dell'area protetta",
        'fields' => [
            'Function' => 'Funzioni',
            'ExpectedPermanent' => 'Personale previsto o adeguato *',
            'ActualPermanent' => 'Personale attuale effettivo (autorità nazionale)',
            'ActualPermanentPartnersOrCommunities' => 'Personale attuale effettivo (da partner/comunità)',
            'Observations' => 'Note',
            'difference' => 'Differenza',
            'Source' => 'Fonte',
        ],
        'module_info' => "Il sistema statistico consente solo quattordici righe per identificare le funzioni del personale dell'area protetta",
    ],

    'ManagementStaffPartners' => [
        'title' => 'Dimensione e composizione del personale: personale delle organizzazioni partner',
        'fields' => [
            'Partner' => 'Partner',
            'Coordinators' => 'Coordinatori (numero)',
            'Technicians' => 'Personale tecnico e amministrativo (numero)',
            'Auxiliaries' => 'Personale ausiliario (numero)',
        ],
    ],

    'ManagementStaffCommunities' => [
        'title' => 'Dimensione e composizione del personale: personale delle comunità',
        'fields' => [
            'Community' => 'Comunità',
            'Role1' => 'Ruolo',
            'StaffNUmberRole1' => 'Numero',
            'Role2' => 'Ruolo',
            'StaffNUmberRole2' => 'Numero',
            'Role3' => 'Ruolo',
            'StaffNUmberRole3' => 'Numero',
        ],
    ],

    'FinancialResources' => [
        'title' => 'Risorse finanziarie: budget e costi di gestione',
        'fields' => [
            'Currency' => 'Valuta',
            'ReferenceYear' => 'Anno di baseline',
            'ManagementFinancialPlanCosts' => 'Budget totale stimato nel piano finanziario pluriennale ($ o €/anno)',
            'OperationalWorkPlanCosts' => 'Budget totale stimato nel piano di lavoro (a budget annuale)',
            'TotalBudget' => 'Budget annuale totale effettivamente disponibile',
        ],
        'amount' => 'Totale',
        'functioning_costs' => 'Budget totale ($ o €/km2/anno)',
        'estimation_financial_plan' => '% delle risorse richieste dal piano finanziario (budget annuale)',
        'estimation_operational_plan' => '% delle risorse richieste dal piano di lavoro (budget annuale)',
        'module_info' => 'Costi totali stimati in base al piano finanziario',
    ],

    'FinancialAvailableResources' => [
        'title' => 'Risorse finanziarie: budget disponibile',
        'fields' => [
            'BudgetType' => '',
            'NationalBudget' => 'Budget nazionale',
            'OwnRevenues' => "Entrate dalle attività dell'area protetta",
            'Disputes' => 'Proventi da contenziosi (tesoro nazionale)',
            'Partners' => 'Contributi dei partner',
            'total' => 'totale',
        ],
        'predefined_values' => [
            'Budget annuale totale disponibile',
            'Budget annuale totale disponibile per il funzionamento',
            'Budget annuale totale disponibile per gli investimenti',
        ],
        'module_info' => "Questa tabella serve a riepilogare le risorse finanziarie annuali effettivamente disponibili per la gestione dell'area protetta.
            Dovrebbe riflettere il budget reale mobilitato e accessibile durante l'anno di riferimento, indipendentemente dalla fonte di finanziamento originaria.
            L'obiettivo è:
            <ul>
            <li>identificare l'origine delle risorse finanziarie;</li>
            <li>distinguere tra spese di funzionamento e spese di investimento;</li>
            <li>valutare il livello di sostenibilità finanziaria dell'area protetta;</li>
            <li>confrontare il budget disponibile con le esigenze di gestione previste.</li>
            </ul>
            Importi nella stessa valuta specificata in <b>CTX 3.2.1</b>",
        'sum_error' => 'Il totale dovrebbe corrispondere al budget totale dichiarato nel modulo <b>CTX 3.2.1</b>',
    ],

    'FinancialResourcesBudgetLines' => [
        'title' => 'Risorse finanziarie: voci di budget del piano operativo o di lavoro (a budget annuale)',
        'fields' => [
            'Line' => 'Voci di budget',
            'Amount' => 'Importo ($ o €/anno)',
            'BudgetSource' => 'Fonte di finanziamento',
            'function_costs' => 'Costi di funzionamento ($ o € /Km²/anno)',
            'percentage' => '% del budget disponibile',
        ],
        'module_info' => 'Importi nella stessa valuta specificata in <b>CTX 3.2.1</b>',
        'sum_error' => 'Il totale dovrebbe corrispondere al budget totale dichiarato nel modulo <b>CTX 3.2.1</b>',
    ],

    'FinancialResourcesPartners' => [
        'title' => "Ruolo dei partner nel sostegno all'area protetta",
        'fields' => [
            'Partner' => 'Partner',
            'Funding' => 'Sostegno (finanziamento / progetto / attività)',
            'Contribution' => 'Importo ($ o € / anno)',
            'StartDate' => 'Inizio',
            'EndDate' => 'Fine prevista',
            'Observations' => 'Note',
            'Currency' => 'Valuta',
        ],
        'module_info' => 'Importi nella stessa valuta specificata in <b>CTX 3.2.1</b>',
    ],

    'Equipments' => [
        'title' => 'Disponibilità di infrastrutture, attrezzature e strutture',
        'fields' => [
            'Resource' => 'Categoria',
            'AdequacyLevel' => 'Adeguatezza',
            'Comments' => 'Fonte / Nota',
        ],
        'groups' => [
            'group0' => 'Edifici amministrativi',
            'group1' => 'Alloggi',
            'group2' => 'Strutture turistiche',
            'group3' => 'Mezzi di trasporto',
            'group4' => 'Attrezzature antibracconaggio',
            'group5' => 'Mezzi di comunicazione',
            'group6' => 'Informatica',
            'group7' => 'Attrezzature per la produzione di acqua/energia per i servizi',
            'group8' => 'Attrezzature di manutenzione per (vedi categorie)',
            'group9' => 'Strade e piste',
            'group10' => "Vie d'acqua",
            'group11' => 'Piste di atterraggio',
            'group12' => "Collegamenti dell'area protetta con il mondo esterno",
        ],
        'predefined_values' => [
            'group0' => ['Uffici', 'Posti di pattuglia', 'Punti di sbarramento', 'Edifici scientifici', 'Garage e officina', 'Locale per bombole e altre attrezzature subacquee', 'Rimesse per imbarcazioni', 'Parcheggio auto-imbarcazioni', 'Servizi vari (magazzino, radio, ecc.)', 'Centro sanitario'],
            'group1' => ['Per funzionari e vicefunzionari', 'Per i guardaparco', 'Per il personale di supporto', 'Per il personale scientifico'],
            'group2' => ['Hotel (capacità ricettiva)', 'Eco-lodge (capacità ricettiva)', 'Accampamenti (capacità ricettiva)', 'Strutture di accoglienza per turisti', 'Punti panoramici o di osservazione', 'Percorsi turistici disponibili (km)'],
            'group3' => ['Automobili', 'Moto/Quad', 'Biciclette', 'Imbarcazioni', 'Motori fuoribordo', 'Piroghe', 'Aereo, ultraleggero', 'Mezzi pesanti'],
            'group4' => ['Radar di controllo', 'Armi', 'Cartucce', 'Uniformi', 'Razioni (diaria)', 'GPS, bussole', 'Attrezzature da campeggio e da campo'],
            'group5' => ['Radio VHF/HF', 'V-SAT', 'Telefoni fissi', 'Telefoni GSM', 'Telefoni satellitari', 'Connessione Internet'],
            'group6' => ['Computer desktop', 'Stampanti', 'Fotocopiatrici', 'Computer portatili', 'Inverter'],
            'group7' => ['Generatori elettrici', 'Impianto elettrico solare', 'Impianto idroelettrico', 'Impianto eolico', 'Approvvigionamento idrico'],
            'group8' => ['Veicoli/imbarcazioni', 'Radio', 'Edifici', 'Rete elettrica', 'Rete idraulica', 'Mezzi pesanti'],
            'group9' => ["Strade/piste all'interno dell'area protetta", "Sentieri all'interno dell'area protetta", 'Strada lungo il confine'],
            'group10' => ["Vie d'acqua all'interno dell'area protetta"],
            'group11' => ["Piste di atterraggio all'interno e all'esterno dell'area protetta"],
            'group12' => ['Principali vie di comunicazione terrestri', 'Vie navigabili interne e marittime', 'Collegamenti aerei nazionali e internazionali'],
        ],
        'ratingLegend' => [
            'AdequacyLevel' => [
                '0' => 'Del tutto inadeguato (0-30% del fabbisogno)',
                '1' => 'Piuttosto inadeguato (31-60% del fabbisogno)',
                '2' => 'Adeguato (61-90% del fabbisogno)',
                '3' => 'Pienamente adeguato (91-100% del fabbisogno)',
            ],
        ],
    ],

    'AnimalSpecies' => [
        'title' => "Specie animali (bandiera, minacciate, endemiche, sfruttate, invasive, ecc.) utilizzate come indicatori dello stato dell'area protetta e che richiedono un monitoraggio nel tempo",
        'fields' => [
            'SpeciesID' => 'Specie',
            'CommonName' => 'Nome comune',
            'FlagshipSpecies' => 'Fla',
            'EndangeredSpecies' => 'Edg',
            'EndemicSpecies' => 'Edm',
            'ExploitedSpecies' => 'Exp',
            'InvasiveSpecies' => 'Inv',
            'InsufficientDataSpecies' => 'Llk',
            'PopulationEstimation' => 'Stato attuale stimato',
            'DesiredPopulation' => 'Stato di conservazione favorevole',
            'TrendRating' => 'Tendenza',
            'Reliability' => 'Affidabilità',
            'Comments' => 'Fonte / Nota',
        ],
        'module_info' => "Stato di conservazione favorevole: secondo Natura 2000, lo stato di conservazione di una specie è considerato ‘favorevole’ quando:<ul>i dati relativi all'andamento delle popolazioni della specie in questione indicano che essa continua a essere, a lungo termine, un elemento vitale dei suoi habitat naturali, e</li><li>l'area di ripartizione naturale della specie non è in declino né rischia di declinare in un futuro prevedibile, ed esiste e continuerà probabilmente ad esistere un habitat sufficientemente ampio affinché le sue popolazioni si mantengano a lungo termine</li></ul>Valutazione: valutare, a partire dall'elenco delle specie che si presume esistano (vedi le liste IUCN di A - mammiferi, B - uccelli e C - anfibi), un numero limitato di specie chiave dell'area protetta.<br /> <b>Tipi di specie</b> <ul> <li><b>Fla</b>: Specie bandiera (flagship)</li> <li><b>Edg</b>: Specie in pericolo (minacciata)</li> <li><b>Edm</b>: Specie endemica</li> <li><b>Exp</b>: Specie sfruttata</li> <li><b>Inv</b>: Specie invasiva</li> <li><b>Llk</b>: Specie con basso livello di conoscenza</li> </ul> <b>Popolazione stimata:</b> programma di monitoraggio ecologico e generazione del grafico delle tendenze.",
        'validation_min3' => 'Inserire almeno 3 specie chiave',
        'warning_on_save' => 'ATTENZIONE!! <br /> Qualsiasi modifica potrebbe causare la perdita di dati nei seguenti
            moduli di valutazione (se già compilati): <br /> <i>C1.2</i>, <i>I1</i>, <i>PR7</i> e <i>O/C2</i>',
    ],

    'VegetalSpecies' => [
        'title' => "Specie vegetali (bandiera, minacciate, endemiche, sfruttate, invasive, ecc.) utilizzate come indicatori dello stato dell'area protetta e che richiedono un monitoraggio nel tempo",
        'fields' => [
            'Species' => 'Specie',
            'CommonName' => 'Nome comune',
            'FlagshipSpecies' => 'Pha',
            'EndangeredSpecies' => 'Pha',
            'EndemicSpecies' => 'End',
            'ExploitedSpecies' => 'Exp',
            'InvasiveSpecies' => 'Inv',
            'InsufficientDataSpecies' => 'Ins',
            'PopulationEstimation' => 'Stato attuale stimato',
            'DesiredPopulation' => 'Stato di conservazione favorevole',
            'TrendRating' => 'Tendenza',
            'Reliability' => 'Affidabilità',
            'Comments' => 'Fonte / Nota',
        ],
        'module_info' => "Stato di conservazione favorevole:<br />Secondo Natura 2000, lo stato di conservazione di una specie è considerato ‘favorevole’ quando:<ul><li>i dati relativi all'andamento delle popolazioni della specie in questione indicano che essa continua a essere, a lungo termine, un elemento vitale dei suoi habitat naturali, e</li><li>l'area di ripartizione naturale della specie non è in declino né rischia di declinare in un futuro prevedibile, ed esiste e continuerà probabilmente ad esistere un habitat sufficientemente ampio affinché le sue popolazioni si mantengano a lungo termine</li></ul>Valutazione: valutare, a partire dall'elenco delle piante che si presume esistano (vedi le liste disponibili e le informazioni del parco), un numero limitato di piante chiave dell'area protetta<br /> <b>Tipi di specie</b> <ul> <li><b>Pha</b>: Specie bandiera (flagship)</li> <li><b>Pha</b>: Specie in pericolo (minacciata)</li> <li><b>End</b>: Specie endemica</li> <li><b>Exp</b>: Specie sfruttata</li> <li><b>Inv</b>: Specie invasiva</li> <li><b>Ins</b>: Specie con basso livello di conoscenza</li> </ul> <b>Popolazione stimata:</b> programma di monitoraggio ecologico e generazione del grafico pluriennale delle tendenze.<br />",
        'warning_on_save' => 'ATTENZIONE!! <br /> Qualsiasi modifica potrebbe causare la perdita di dati nei seguenti
            moduli di valutazione (se già compilati): <br /> <i>C1.2</i>, <i>I1</i>, <i>PR7</i> e <i>O/C2</i>',
    ],

    'Habitats' => [
        'title' => "Habitat selezionati come indicatori per l'area protetta e che dovranno essere monitorati nel tempo",
        'fields' => [
            'EcosystemType' => 'Tipo di habitat',
            'EcosystemDescription' => "Descrizione dettagliata dell'habitat",
            'EstimatedStatus' => 'Stato stimato',
            'DescriptionOptimalStatus' => 'Descrizione dello stato ottimale',
            'Trend' => 'Tendenza',
            'Reliability' => 'Affidabilità delle informazioni',
            'Sectors' => 'Settori',
            'Comments' => 'Commenti / Fonte',
        ],
        'module_info' => "Nota: stato di conservazione favorevole:<br />Secondo Natura 2000, lo stato di conservazione di un habitat naturale è considerato ‘favorevole’ quando:<ul><li><li>la sua area di ripartizione naturale e le superfici che comprende sono stabili o in estensione, e</li><li>la struttura e le funzioni specifiche necessarie al suo mantenimento a lungo termine esistono e possono continuare ad esistere in un futuro prevedibile</li></ul>Valutazione: selezionare e valutare i più importanti parametri relativi agli ecosistemi e agli habitat terrestri e marini dell'area protetta.<br /> <b>Nota</b>: la valutazione degli habitat è una disciplina ancora emergente, in quanto altamente complessa. La classificazione prevede la seguente suddivisione del territorio: Bioma, Ecoregione, Ecosistema, Habitat. Le caratteristiche/i valori degli habitat possono essere valutati come: <ul> <li>i) a rischio di scomparsa (nella loro area di ripartizione naturale),</li> <li>ii) aventi un'area di ripartizione naturale ridotta,</li> <li>iii) in declino,</li> <li>iv) esempio eccezionale di caratteristiche specifiche, ecc.</li> </ul> La valutazione degli habitat può essere effettuata anche dal punto di vista di: <ul> <li>i) riproduzione,</li> <li>ii) nutrizione,</li> <li>iii) protezione delle specie, ecc.</li> </ul>",
        'warning_on_save' => 'ATTENZIONE!! <br /> Qualsiasi modifica potrebbe causare la perdita di dati nei seguenti
            moduli di valutazione (se già compilati): <br /> <i>C1.3</i>, <i>I1</i>, <i>PR7</i> e <i>O/C2</i>',
    ],

    'MenacesPressions' => [
        'title' => 'Pressioni e minacce',
        'fields' => [
            'Value' => 'Valori',
            'Impact' => 'Impatto/ Gravità',
            'Extension' => 'Scala/ Estensione',
            'Duration' => 'Durata',
            'Trend' => 'Tendenza',
            'Probability' => 'Probabilità della minaccia in futuro',
            'Comments' => 'Commenti',
        ],
        'groups' => [
            'group0' => 'Commerciale e residenziale',
            'group1' => 'Colture annuali o pluriennali (non legnose)',
            'group2' => 'Piantagioni da legno e cellulosa',
            'group3' => 'Allevamento su piccola e grande scala',
            'group4' => 'Acquacoltura marina e di acqua dolce',
            'group5' => 'Altra tipologia di produzione',
            'group6' => 'Energia ed estrazione mineraria',
            'group7' => 'Trasporti e infrastrutture',
            'group8' => 'Caccia e prelievo di animali terrestri',
            'group9' => 'Raccolta e prelievo di piante terrestri',
            'group10' => 'Silvicoltura e taglio di legname',
            'group11' => 'Pesca e prelievo di risorse acquatiche',
            'group12' => 'Disturbo / intrusione antropica',
            'group13' => 'Incendi boschivi e di savana (fuochi)',
            'group14' => 'Dighe e gestione o uso delle acque',
            'group15' => "Altri cambiamenti nell'ecosistema",
            'group16' => 'Specie invasive / problematiche',
            'group17' => 'Acque reflue domestiche e urbane',
            'group18' => 'Effluenti industriali e militari',
            'group19' => 'Effluenti agricoli e forestali',
            'group20' => 'Immondizia e rifiuti solidi',
            'group21' => 'Inquinamento atmosferico',
            'group22' => 'Uso eccessivo di energia',
            'group23' => 'Fenomeni geologici',
            'group24' => 'Effetti del cambiamento climatico',
            'group25' => 'Altre pressioni e minacce',
        ],
        'predefined_values' => [
            'group0' => [
                'Aree urbane e residenziali',
                'Aree commerciali',
                'Aree turistiche e ricreative',
                'Aree enclave',
                'Rotte di navigazione, porti, costruzioni marine',
                'Attività interne',
            ],
            'group1' => [
                'Agricoltura itinerante',
                'Agricoltura di piccola scala',
                'Grandi imprese agroindustriali',
                'Produzione di frutta/ orticoltura',
                "Estrazione di fertilizzanti per l'agricoltura",
            ],
            'group2' => [
                'Piccole piantagioni',
                'Piantagioni agroindustriali',
            ],
            'group3' => [
                'Pascolo nomade',
                'Allevamento e pascolo in piccole aziende',
                'Allevamento e pascolo agroindustriale',
            ],
            'group4' => [
                'Acquacoltura di sussistenza o artigianale',
                'Eccesso di nutrienti',
                'Acquacoltura industriale',
            ],
            'group6' => [
                'Trivellazione (gas e petrolio)',
                'Attività minerarie o di cava',
                'Uso di energia abiotica rinnovabile',
            ],
            'group7' => [
                'Strade',
                'Reti e linee di servizi e comunicazione (elettricità, telefono, acquedotto, ecc.)',
                'Vie navigabili marittime e rotte di navigazione',
                'Navigazione commerciale',
                'Navigazione privata',
                'Corridoi aerei',
                'Ferrovie',
            ],
            'group8' => [
                'Caccia di animali terrestri',
                'Prelievo di animali vivi',
                'Raccolta di piccoli animali come insetti o dei loro prodotti come il miele',
            ],
            'group9' => [
                'Raccolta di piante',
                'Prelievo di piante',
                'Raccolta di vegetali alimentari come tuberi, frutti, ecc.',
                'Raccolta di piante medicinali',
                'Raccolta di fusti - fibre (palme, kenaf, kapok, cocco, ecc.)',
            ],
            'group10' => [
                'Taglio di legname su piccola scala',
                'Raccolta di legna da ardere su larga scala',
                'Raccolta di legna da ardere su piccola scala',
                'Taglio di legname su larga scala',
                "Listelli/pali per l'edilizia",
            ],
            'group11' => [
                'Pesca di sussistenza o su piccola scala',
                'Pesca su larga scala',
                'Prelievo di risorse acquatiche di sussistenza o su piccola scala',
                'Prelievo di risorse acquatiche su larga scala',
                'Raccolta di molluschi e crostacei',
                'Cattura/prelievo illegale di fauna marina',
                'Overfishing e pesca distruttiva',
                'Sfruttamento di specie minacciate',
                'Pescherecci a strascico/a circuizione',
                'Prelievo di risorse ornamentali e per acquari (raccolta di semi, conchiglie e pesci',
                'Raccolta di alghe',
            ],
            'group12' => [
                'Attività ricreative',
                'Lavori e altre attività',
                'Rumore e altre forme di inquinamento',
                "Sport all'aperto, attività ricreative e del tempo libero",
                'Molteplici intrusioni e disturbi antropici',
                'Pesca ricreativa con amo e lenza',
                'Pesca ricreativa subacquea',
                'Balneazione e calpestio',
                'Immersioni subacquee',
                'Guerre, disordini civili ed esercitazioni militari',
            ],
            'group13' => [
                'Frequenza e intensità degli incendi',
                "Cambiamenti delle condizioni idrauliche indotti dall'uomo",
                'Cambiamenti delle condizioni abiotiche',
                'Cambiamenti delle condizioni biotiche',
            ],
            'group14' => [
                'Prelievo di acque superficiali (uso domestico)',
                'Prelievo di acque superficiali (uso commerciale)',
                'Prelievo di acque superficiali (uso agricolo)',
                'Prelievo di acque superficiali (uso sconosciuto)',
                'Prelievo di acque sotterranee (uso domestico)',
                'Prelievo di acque sotterranee (uso commerciale)',
                'Prelievo di acque sotterranee (uso agricolo)',
                'Prelievo di acque sotterranee (uso sconosciuto)',
                'Piccole dighe',
                'Grandi dighe',
                'Dighe (dimensione sconosciuta)',
                'Dighe per la produzione di energia',
            ],
            'group16' => [
                'Specie introdotte invasive o malattie',
                'Specie autoctone problematiche o malattie',
                'Specie problematiche o malattie di origine sconosciuta',
                'Materiale genetico introdotto',
                'Malattie virali o da prioni',
                'Malattia di causa sconosciuta',
                'Evoluzione biocenotica',
                'Relazioni faunistiche interspecifiche',
                "Molteplici modificazioni dell'ecosistema",
            ],
            'group17' => [
                'Acque reflue e fognature',
                'Perdite',
                'Plastica',
            ],
            'group18' => [
                'Chiazza di petrolio',
                'Scarichi delle navi',
                'Perdite minerarie',
            ],
            'group19' => [
                'Carico di nutrienti',
                'Erosione del suolo e sedimentazione',
                'Erbicidi e pesticidi',
                'Inquinamento proveniente dal bacino idrografico',
            ],
            'group20' => [
                'Rifiuti urbani',
                'Rifiuti dalle auto / Rifiuti galleggianti e gettati da imbarcazioni da diporto',
                'Detriti da costruzione',
                'Rifiuti che intrappolano la fauna selvatica',
            ],
            'group21' => [
                'Piogge acide',
                'Nube inquinante',
                'Ozono',
            ],
            'group22' => [
                'Inquinamento luminoso',
                'Inquinamento termico',
                'Inquinamento acustico',
            ],
            'group23' => [
                'Vulcani',
                'Terremoti e tsunami',
                'Valanghe e frane',
                'Processi naturali abiotici',
            ],
            'group24' => [
                'Danni e cambiamenti agli habitat',
                'Siccità',
                'Temperature estreme',
                'Tempeste e inondazioni',
                'Aumento delle precipitazioni e cambiamenti stagionali',
                'Riscaldamento, acidificazione, sbiancamento, deossigenazione',
            ],
            'group25' => [
                'Conflitto uomo-fauna selvatica',
            ],
        ],
        'categories' => [
            'title1' => 'Commerciale e residenziale',
            'title2' => 'Agricoltura e acquacoltura',
            'title3' => 'Energia ed estrazione mineraria',
            'title4' => 'Trasporti e infrastrutture',
            'title5' => 'Uso di risorse biologiche',
            'title6' => 'Disturbo / intrusione antropica',
            'title7' => 'Cambiamenti nel sistema naturale',
            'title8' => 'Specie invasive / problematiche',
            'title9' => 'Inquinamento',
            'title10' => 'Fenomeni geologici',
            'title11' => 'Cambiamento climatico ed effetti',
            'title12' => 'Altre pressioni e minacce',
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
        'module_info' => "Il calcolatore delle minacce misura l'impatto delle minacce su una specifica area protetta. In base al proprio miglior giudizio professionale, si valuta l'impatto della minaccia utilizzando cinque categorie di punteggio: (1) Impatto/ Gravità; (2) Scala/ Estensione; (3) Durata/ Irreversibilità; (4) Tendenza; (5) Probabilità della minaccia in futuro",
        'warning_on_save' => 'ATTENZIONE!! <br /> Qualsiasi modifica potrebbe causare la perdita di dati nei seguenti
            moduli di valutazione (se già compilati): <br /> <i>C3</i>, <i>I1</i>, <i>PR7</i> e <i>O/C2</i>',
    ],

    'ClimateChange' => [
        'title' => 'Cambiamento climatico e conservazione / Elementi chiave interessati dal cambiamento climatico',
        'fields' => [
            'Value' => 'Elemento chiave',
            'Description' => 'Descrizione degli effetti del cambiamento climatico ',
            'Trend' => 'Effetti del cambiamento climatico',
            'Notes' => 'Note',
        ],
        'groups' => [
            'group0' => 'Specie animali interessate dal cambiamento climatico',
            'group1' => 'Specie vegetali interessate dal cambiamento climatico',
            'group2' => 'Habitat interessati dal cambiamento climatico',
            'group3' => 'Servizi ecosistemici interessati dal cambiamento climatico',
            'group4' => 'Valori e importanza interessati dal cambiamento climatico',
            'group5' => 'Altro',
        ],
        'module_info' => "I risultati della sezione seguente supporteranno le decisioni di gestione per garantire che l'area protetta adotti misure volte a ridurre al minimo gli effetti del cambiamento climatico. L'analisi garantirà l'integrazione dei valori pertinenti nel sistema di gestione dell'area protetta",
        'ratingLegend' => [
            'Trend' => [
                '0' => 'Fortemente interessato dal cambiamento climatico',
                '1' => 'Moderatamente interessato dal cambiamento climatico',
                '2' => 'Poco interessato dal cambiamento climatico',
                '3' => 'Non interessato dal cambiamento climatico',
            ],
        ],
        'warning_on_save' => 'ATTENZIONE!! <br /> Qualsiasi modifica potrebbe causare la perdita di dati nei seguenti
            moduli di valutazione (se già compilati): <br /> <i>C1.4</i>, <i>I1</i>, <i>PR7</i> e <i>O/C2</i>',
    ],

    'EcosystemServices' => [
        'title' => 'Servizi ecosistemici, importanza, dipendenza della comunità/società e tendenza',
        'fields' => [
            'Element' => 'Servizi ecosistemici',
            'Importance' => 'Importanza',
            'ImportanceRegional' => 'Dipendenza della comunità/società',
            'ImportanceGlobal' => 'Tendenza',
            'Observations' => 'Descrizione / Condizione',
        ],
        'groups' => [
            'group0' => 'Nutrizione',
            'group1' => 'Materiali',
            'group2' => 'Energia',
            'group3' => 'Risanamento di materiali di scarto, sostanze tossiche e altri inquinanti',
            'group4' => 'Regolazione dei flussi',
            'group5' => 'Interazioni fisiche ed esperienza',
            'group6' => 'Interazioni intellettuali e rappresentazioni',
            'group7' => 'Spirituale e/o emblematico',
            'group8' => 'Altri servizi ecosistemici culturali',
            'group9' => 'Servizi di supporto',
        ],
        'predefined_values' => [
            'group0' => ['Approvvigionamento idrico', 'Alimentazione umana - vegetale (tuberi, frutti, miele, funghi, alghe marine, ecc.)', 'Alimentazione umana - animale (carne selvatica / di allevamento, insetti)', 'Medicinali e blue biotechnology (olio di pesce)', 'Mangimi per pesci / bestiame (selvatici, di allevamento, esche)', 'Benefici di spillover nelle zone di pesca vicine'],
            'group1' => ['Legname di alto valore', "Legname per l'edilizia locale", 'Fusti - fibre (palme, kenaf, ecc.)', 'Altre fibre (foglie, frutti...) (kapok, cocco, ecc.)', 'Risorse ornamentali e per acquari (raccolta di semi, conchiglie e pesci)', 'Sabbia (edilizia)', 'Alghe/conchiglie', 'Terreni coltivabili (agricoltura, allevamento, foreste)'],
            'group2' => ['Legna da ardere e biocarburanti', 'Acqua per la produzione di energia', 'Fertilizzante'],
            'group3' => ['Regolazione dei gas (sequestro del C)', 'Interramento / rimozione / neutralizzazione dei rifiuti', 'Regolazione dei rifiuti (assorbimento dei nutrienti)', "Prevenzione dell'erosione costiera"],
            'group4' => ['Controllo delle inondazioni', 'Controllo della siccità', 'Protezione dalle tempeste', "Controllo dell'erosione idrica", "Controllo dell'erosione eolica", "Prevenzione dell'erosione costiera"],
            'group5' => ["Benefici estetici (integrità dell'ecosistema)", 'Ecoturismo e osservazione della natura', 'Passeggiate, escursionismo e ricreazione generale', 'Navigazione, nuoto e immersioni', 'Snorkeling, navigazione e immersioni', 'Caccia o pesca, se consentite', 'Pesca tradizionale specificata'],
            'group6' => ['Scienza - Ricerca', 'Educativo', 'Patrimonio culturale'],
            'group7' => ['Simbolico o storico', 'Sacro o religioso'],
            'group8' => ['conservazione ex situ'],
            'group9' => ['Produzione primaria netta (vegetazione)', 'Ciclo dei nutrienti (decomposizione e mineralizzazione della lettiera)', 'Habitat importanti (siti di nidificazione degli uccelli - aree marine di riproduzione - habitat nursery)', 'Formazione del paesaggio marino', 'Specie formatrici di habitat (es. coralli)', 'Impollinazione (piante)', "Ciclo dell'acqua", 'Paesaggio marino: eterogeneità/complessità degli habitat (a sostegno della diversità)', 'Benefici di spillover in termini di recupero della biomassa, riproduzione, connettività', 'Connettività (collegamenti ecologici e continuità funzionale)'],
        ],
        'categories' => [
            'title1' => 'Approvvigionamento',
            'title2' => 'Regolazione',
            'title3' => 'Culturali',
            'title4' => 'Supporto',
        ],
        'module_info' => "<b>Servizi ecosistemici – importanza, dipendenza delle comunità/società e tendenza dei servizi ecosistemici forniti dall'area protetta</b> <ul> <li>I risultati della sezione seguente supporteranno le decisioni di gestione per garantire la conservazione dei servizi ecosistemici forniti dall'area protetta per il benessere umano. L'analisi garantirà l'integrazione dei valori pertinenti nel sistema di gestione dell'area protetta</li> <li>Valutazione: effettuare ciascuna valutazione sulla base di: A) importanza dei singoli servizi ecosistemici, B) dipendenza della popolazione/società locale dal servizio ecosistemico e C) tendenza della quantità o qualità dei servizi ecosistemici forniti dall'area protetta, utilizzando le scale riportate di seguito</li> <li>Non è necessaria una misurazione precisa del valore per assegnare un punteggio</li> <li>La distinzione tra servizi ecosistemici legali e illegali è stata eliminata. Gli usi illegali delle risorse ecosistemiche sono ora registrati sistematicamente nel modulo delle minacce.</li> </ul>",
        'ratingLegend' => [
            'Importance' => [
                'Local' => 'Importanza limitata alle comunità locali o regionali (es. tuberi, frutti, legna da ardere, ecc.)',
                'Larger' => 'Importanza estesa alle società nazionali e globali (bacino idrografico, turismo, ecc.)',
            ],
            'ImportanceRegional' => [
                '0' => 'molto basso',
                '1' => 'basso',
                '2' => 'medio',
                '3' => 'alto',
            ],
            'ImportanceGlobal' => [
                '-2' => 'in diminuzione',
                '-1' => 'in leggera diminuzione',
                '0' => 'nessun cambiamento',
                '1' => 'in leggero aumento',
                '2' => 'in aumento',
            ],
        ],
        'warning_on_save' => 'ATTENZIONE!! <br /> Qualsiasi modifica potrebbe causare la perdita di dati nei seguenti
            moduli di valutazione (se già compilati): <br /> <i>C1.5</i>, <i>I1</i>, <i>PR7</i> e <i>O/C2</i>',
    ],

];
