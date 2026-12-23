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

    'Create' => [
        'title' => 'Crea una nuova area conservata IMET (WDPA)',
        'fields' => [
            'version' => 'Versione IMET',
            'Year' => 'Anno oggetto della valutazione',
            'wdpa_id' => 'area conservata',
            'language' => 'lingua',
            'prefill_prev_year' => "precompila con l'anno precedente",
        ],
    ],

    'CreateNonWdpa' => [
        'title' => 'Crea una nuova area conservata IMET (non WDPA)',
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

    'GeneralInfo' => [
        'title' => 'Dati di base',
        'fields' => [
            'CompleteName' => "Nome completo dell'area conservata",
            'UsedName' => "Nome con cui è comunemente indicata l'area conservata",
            'CompleteNameWDPA' => "Nome dell'area conservata nel sito WDPA",
            'WDPA' => 'WDPA',
            'Type' => 'tipologia',
            'Country' => 'Paese',
            'CreationYear' => 'Anno di creazione',
            'ReferenceText' => "Riferimento alla designazione nell'atto istitutivo",
            'Ownership' => "tipo di proprietà dell'area conservata",
            'Importance' => "Quali sono i principali valori per i quali l'area è stata designata? (Fornire un elenco e poi una breve descrizione)",
        ],
        'module_info' => "<b>Introduzione alla tipologia</b>: IMET identifica tre categorie di aree conservate: (1) Area protetta terrestre (2)
            Area protetta marina e costiera (3) Area conservata.<br />
            Questo IMET analizza la gestione di un'area conservata definita come “un'area geograficamente definita, diversa da un'area protetta,
            governata e gestita in modo da conseguire outcome positivi e duraturi a lungo termine per la conservazione in situ della biodiversità,
            con le funzioni e i servizi ecosistemici associati e, ove applicabile, i valori culturali, spirituali, socio-economici
            e altri valori rilevanti a livello locale” (CBD, 2018). Le aree conservate comprendono foreste comunitarie,
            territori e aree conservati da popoli indigeni e comunità locali (ICCA), locally managed marine areas (LMMA)
            e molti altri tipi di aree conservate.<br/> Qual è la differenza tra un'area protetta e un'area conservata? (Fonte WDPA)
            Le aree protette e le aree conservate presentano molte somiglianze, come il requisito di un confine geograficamente definito e un impegno a lungo termine.
            Tuttavia, mentre le aree protette sono luoghi designati per conseguire outcome positivi per la biodiversità,
            il termine ‘area conservata’ si applica ad aree designate per qualsiasi scopo, in cui si verificano outcome positivi per la biodiversità indipendentemente dagli obiettivi di gestione originari.
            In un'area protetta la conservazione deve essere l'obiettivo primario, o uno degli obiettivi primari.
            In un'area conservata può essere un obiettivo secondario o non essere affatto un obiettivo esplicito.<br/>
            Le aree conservate comprendono anche aree che soddisfano la definizione di area protetta,
            nei casi in cui l'autorità di governance preferisca che l'area sia considerata un'area conservata.<br/>
            <strong>Se il sito è un'area protetta, utilizzare IMET per le aree protette</strong>",
    ],

    'Governance' => [
        'title' => 'Governance ed ente di gestione',
        'fields' => [
            'Stakeholder' => 'Stakeholder',
            'StakeholderType' => 'Tipo di istituzione',
            'GovernanceModel' => 'Modello di governance',
            'SubGovernanceModel' => 'Sotto-modello di governance',
            'AdditionalInfo' => 'Informazioni aggiuntive sul modello di governance (se necessario)',
            'ManagementUnique' => "Determinare l'ente responsabile della gestione e della governance dell'area conservata",
            'ManagementName' => 'Nome',
            'ManagementType' => 'Tipo',
            'DateOfCreation' => 'Data di creazione',
            'OfficialRecognition' => "Riconoscimento ufficiale: l'ente di gestione ha ricevuto un riconoscimento ufficiale dalle autorità nazionali o regionali?",
            'OfficialRecognition.0' => 'No',
            'OfficialRecognition.1' => 'Sì',
            'SupervisoryInstitution' => 'Istituzione di supervisione (se presente)',
            'MemberRepresentativenessLevel' => 'Livello di rappresentatività dei membri',
            'AdditionalInformation' => "Informazioni aggiuntive sull'ente di gestione (se necessario)",
        ],
        'governance' => 'Governance',
        'stakeholders' => 'Stakeholder',
        'management' => 'Ente di gestione',
        'ratingLegend' => [
            'MemberRepresentativenessLevel' => [
                '0' => 'Meno del 30% della popolazione totale delle aree conservate',
                '1' => '30–50% della popolazione totale delle aree conservate',
                '2' => '51–75% della popolazione totale delle aree conservate',
                '3' => 'Più del 75% della popolazione totale delle aree conservate',
            ],
        ],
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
            'marine_pa' => 'Altre designazioni',
        ],
    ],

    'Networks' => [
        'title' => 'Appartenenza a una rete di gestione locale',
        'fields' => [
            'NetworkName' => 'Nome',
            'ProtectedAreas' => 'Nomi delle altre aree conservate o protette della rete',
        ],
        'groups' => [
            'group0' => 'Rete transfrontaliera',
            'group1' => 'Rete di paesaggio (aree conservate terrestri e marine)',
            'group2' => 'Altre reti',
        ],
    ],

    'Missions' => [
        'title' => 'Visione - Missione - Obiettivi',
        'fields' => [
            'LocalVision' => 'Visione a livello locale o nazionale',
            'LocalMission' => 'Missione',
            'LocalObjective' => 'Obiettivi',
            'LocalSource' => 'Fonte',
            'Observation' => 'Osservazione',
        ],
    ],

    'Contexts' => [
        'title' => "Riferimenti ai contesti storico, politico, giuridico, istituzionale e socio-economico dell'area conservata",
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
        'module_info' => 'Dati a livello nazionale con verifica a livello locale',
    ],

    'Objectives' => [
        'title' => 'Definizione degli obiettivi',
        'fields' => [
            'Element' => 'Obiettivo',
            'ShortOrLongTerm' => 'Breve/Lungo termine',
            'Comments' => 'Commenti',
        ],
    ],

    'Objectives1' => [
        'module_info' => "Stabilire e descrivere gli obiettivi di conservazione per la governance, i partenariati e la designazione <b>dell'area conservata</b><br /> Gli obiettivi inseriti di seguito saranno utilizzati per migliorare la gestione e, più specificamente, per le fasi di pianificazione, mobilitazione delle risorse (input) e processo, nonché per il monitoraggio delle attività di gestione dell'area conservata",
    ],

    'Objectives2' => [
        'module_info' => "Stabilire e descrivere gli obiettivi di conservazione per <b>la superficie dell'area conservata</b><br /> Gli obiettivi inseriti di seguito saranno utilizzati per migliorare la gestione e, più specificamente, per le fasi di pianificazione, mobilitazione delle risorse (input) e processo, nonché per il monitoraggio delle attività di gestione dell'area conservata",
    ],

    'Objectives3' => [
        'module_info' => "Stabilire e descrivere gli obiettivi di conservazione per <b>le risorse umane e finanziarie/il sostegno dei partenariati nella gestione </b>dell'area conservata<br/> Gli obiettivi inseriti di seguito saranno utilizzati per migliorare la gestione e, più specificamente, per le fasi di pianificazione, mobilitazione delle risorse (input) e processo, nonché per il monitoraggio delle attività di gestione dell'area conservata",
    ],

    'Objectives4' => [
        'module_info' => "Stabilire e descrivere gli obiettivi di conservazione per <b>le specie animali e vegetali chiave </b>dell'area conservata<br/> Gli obiettivi inseriti di seguito saranno utilizzati per migliorare la gestione e, più specificamente, per le fasi di pianificazione, mobilitazione delle risorse (input) e processo, nonché per il monitoraggio delle attività di gestione dell'area conservata",
    ],

    'GeographicalLocation' => [
        'title' => 'Localizzazione',
        'fields' => [
            'LimitsExist' => 'Esistenza di limiti ufficiali georeferenziati (sì / no)',
            'Shapefile' => 'File GIS',
            'SourceSHP' => 'Fonte del file GIS',
            'Coordinates' => 'Coordinate geografiche (baseline o punto chiave del parco)',
            'SourceCoords' => 'Fonte',
            'AdministrativeLocation' => "Posizione amministrativa dell'area conservata (provincia, regione, ecc.)",
        ],
    ],

    'Areas' => [
        'title' => "Superficie dell'area conservata e contesto di conservazione",
        'fields' => [
            'AdministrativeArea' => 'Superficie amministrativa',
            'WDPAArea' => 'Superficie secondo il WDPA',
            'GISArea' => "Superficie effettiva (GIS del parco o dell'autorità responsabile delle aree conservate) corrispondente al file caricato",
            'StrictConservationArea' => "Superficie dell'area di conservazione integrale (zona no-take, core zone) (se presente) ",
            'TerrestrialArea' => "Superficie dell'area conservata terrestre, foresta comunitaria, ICCA, altro",
            'MarineArea' => "Superficie dell'area conservata marina e costiera, ICCA, LMMA, altro",
        ],
    ],

    'ManagementStaff' => [
        'title' => "Composizione e personale dell'ente di gestione (identificato in CTX 1.2).",
        'fields' => [
            'Function' => 'Funzioni',
            'Number' => 'Numero',
            'Male' => 'Uomini',
            'Female' => 'Donne',
            'Descriptions' => 'Descrizioni',
            'AdequateNumber' => 'Numero adeguato',
            'Difference' => 'Differenza',
        ],
        'module_info' => "Numero e categorie di membri dell'ente di gestione dell'area conservata",
        'warning_on_save' => 'ATTENZIONE!! <br /> Qualsiasi modifica potrebbe causare la perdita di dati nei seguenti moduli (se già compilati): <i>I2, PR1</i>',
    ],

    'ManagementStaffPartners' => [
        'title' => 'Composizione e personale delle organizzazioni partner',
        'fields' => [
            'Partner' => 'Partner',
            'Function' => 'Funzione',
            'Coordinators' => 'Coordinatori (numero)',
            'Technicians' => 'Personale tecnico e amministrativo (numero)',
            'Auxiliaries' => 'Personale ausiliario (numero)',
        ],
    ],

    'ManagementRelativeImportance' => [
        'title' => 'Coinvolgimento relativo di personale e stakeholder nella gestione',
        'fields' => [
            'RelativeImportance' => 'Coinvolgimento relativo di personale e stakeholder',
        ],
        'staff' => 'personale',
        'stakeholders' => 'stakeholder',
        'equal' => 'Pari coinvolgimento tra personale e stakeholder',
        'majority_by' => 'Coinvolgimento prevalente di',
        'all_by' => 'Coinvolgimento totale di',
    ],

    'FinancialResources' => [
        'title' => 'Risorse finanziarie: budget e costi di gestione',
        'fields' => [
            'Currency' => 'Valuta',
            'TotalAnnualBudgetAvailable' => 'Budget annuale totale disponibile',
        ],
        'module_info' => "Costi totali di gestione stimati dell'area conservata ",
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
            'group1' => 'Strutture turistiche',
            'group2' => 'Mezzi di trasporto',
            'group3' => 'Attrezzature da campo',
            'group4' => 'Mezzi di comunicazione',
            'group5' => 'Informatica',
            'group6' => 'Attrezzature per la produzione di energia',
            'group7' => 'Strade e piste',
            'group8' => "Vie d'acqua",
            'group9' => "Collegamenti dell'area conservata con il mondo esterno",
        ],
        'predefined_values' => [
            'group0' => ['Uffici', 'Centro informazioni', 'Edifici di servizio (magazzino, ecc.)', 'Centro sanitario'],
            'group1' => ['Hotel (capacità ricettiva)', 'Eco-lodge (capacità totale - ospiti)', 'Accampamenti (capacità totale - ospiti)', 'Percorsi turistici disponibili (km)', 'Sentieri'],
            'group2' => ['Automobili', 'Moto/Quad', 'Biciclette', 'Imbarcazioni', 'Motori fuoribordo', 'Piroghe'],
            'group3' => ['Attrezzature per il lavoro sul campo della comunità', 'GPS, bussole', 'Attrezzature da campeggio'],
            'group4' => ['Radio VHF/HF', 'V-SAT', 'Telefoni GSM', 'Connessione Internet'],
            'group5' => ['Computer desktop', 'Computer portatili', 'Stampanti', 'Fotocopiatrici'],
            'group6' => ['Generatori elettrici', 'Impianto elettrico solare', 'Impianto idroelettrico', 'Impianto eolico'],
            'group7' => ["Strade/piste all'interno dell'area conservata", "Sentieri all'interno dell'area conservata", 'Strada lungo il confine'],
            'group8' => ["Vie d'acqua all'interno dell'area conservata"],
            'group9' => ['Principali vie di comunicazione terrestri', 'Vie navigabili interne e marittime'],
        ],
        'ratingLegend' => [
            'AdequacyLevel' => [
                '0' => 'Del tutto inadeguato (0-30% del fabbisogno)',
                '1' => 'Piuttosto inadeguato (31-60% del fabbisogno)',
                '2' => 'Adeguato (61-90% del fabbisogno)',
                '3' => 'Pienamente adeguato (91-100% del fabbisogno)',
            ],
        ],
        'warning_on_save' => 'ATTENZIONE!! <br /> Qualsiasi modifica potrebbe causare la perdita di dati nei seguenti moduli (se già compilati): <i>I5, PR5</i>',
    ],

    'AnimalSpecies' => [
        'title' => 'Specie animali (sfruttate, protette, in via di scomparsa, invasive)',
        'fields' => [
            'SpeciesID' => 'Specie',
            'CommonName' => 'Nome comune',
            'ExploitedSpecies' => 'Exp',
            'ProtectedSpecies' => 'Prt',
            'DisappearingSpecies' => 'Dsg',
            'InvasiveSpecies' => 'Inv',
            'PopulationEstimation' => 'Stato stimato',
            'DescribeEstimation' => 'Descrivere lo stato ottimale',
            'Comments' => 'Fonte / Nota',
        ],
        'module_info' => '<b>Tipi di specie</b> <ul>
            <li><b>Exp</b>: Specie sfruttata</li>
            <li><b>Prt</b>: Specie protetta</li>
            <li><b>Dsg</b>: Specie in via di scomparsa</li>
            <li><b>Inv</b>: Specie invasiva</li></ul>',
        'warning_on_save' => 'ATTENZIONE!! <br /> Qualsiasi modifica potrebbe causare la perdita di dati nei seguenti moduli (se già compilati): <i>SA 2</i>',
    ],

    'VegetalSpecies' => [
        'title' => 'Specie vegetali (sfruttate, protette, in via di scomparsa, invasive)',
        'fields' => [
            'SpeciesID' => 'Specie',
            'ExploitedSpecies' => 'Exp',
            'ProtectedSpecies' => 'Prt',
            'DisappearingSpecies' => 'Dsg',
            'InvasiveSpecies' => 'Inv',
            'PopulationEstimation' => 'Stato stimato',
            'DescribeEstimation' => 'Descrivere lo stato ottimale',
            'Comments' => 'Fonte / Nota',
        ],
        'module_info' => '<b>Tipi di specie</b> <ul>
            <li><b>Exp</b>: Specie sfruttata</li>
            <li><b>Prt</b>: Specie protetta</li>
            <li><b>Dsg</b>: Specie in via di scomparsa</li>
            <li><b>Inv</b>: Specie invasiva</li></ul>',
        'warning_on_save' => 'ATTENZIONE!! <br /> Qualsiasi modifica potrebbe causare la perdita di dati nei seguenti moduli (se già compilati): <i>SA 2</i>',
    ],

    'Habitats' => [
        'title' => "Principali categorie di habitat nell'area conservata",
        'fields' => [
            'EcosystemType' => 'Tipi di habitat',
            'EcosystemDescription' => 'Descrizione per la specifica area conservata',
            'ExploitedSpecies' => 'Exp',
            'ProtectedSpecies' => 'Prt',
            'DisappearingSpecies' => 'Dsg',
            'PopulationEstimation' => 'Stato stimato',
            'DescribeEstimation' => 'Descrivere lo stato ottimale',
            'Comments' => 'Fonte / Nota',
        ],
        'module_info' => 'I tipi di habitat elencati di seguito sono termini standard utilizzati per descrivere gli habitat principali
                (<a href="https://www.iucnredlist.org/resources/habitat-classification-scheme">https://www.iucnredlist.org/resources/habitat-classification-scheme</a>).
                Identificare la categoria principale nell\'elenco di habitat suggerito, quindi aggiungere un secondo livello di descrizione che
                tenga conto dell\'area specifica.<br />
                <b>Tipi di specie</b><ul>
                <li><b>Exp</b>: Sfruttata</li>
                <li><b>Prt</b>: Protetta</li>
                <li><b>Dsg</b>: In via di scomparsa</li></ul>',
        'warning_on_save' => 'ATTENZIONE!! <br /> Qualsiasi modifica potrebbe causare la perdita di dati nei seguenti moduli (se già compilati): <i>SA 2</i>',
    ],

    'Stakeholders' => [
        'title' => "Stakeholder coinvolti nella gestione o nell'uso delle risorse naturali",
        'fields' => [
            'Element' => 'Stakeholder',
            'GeographicalProximity' => "Residenza all'interno o in prossimità dell'area conservata (meno di un'ora a piedi)",
            'UsesCategories' => "Categorie di usi o di gestione degli elementi chiave dell'area conservata",
            'DirectUser' => "Utilizzatori diretti degli elementi chiave dell'area conservata",
            'LevelEngagement' => "Livello di coinvolgimento nella gestione degli elementi chiave dell'area conservata",
            'LevelInterest' => "Livello di interesse a preservare gli elementi chiave dell'area conservata",
            'LevelExpertise' => "Livello di competenza nella gestione degli elementi chiave dell'area conservata (comprese le conoscenze tradizionali o indigene)",
            'Comments' => 'Nota',
        ],
        'titles' => [
            'title0' => 'Comunità/gruppo o altro',
            'title1' => 'Operatori economici',
            'title2' => 'Governo',
            'title3' => 'ONG, scienziati e donatori',
        ],
        'groups' => [
            'group0' => 'Autorità tradizionali (identificare le autorità tradizionali)',
            'group1' => 'Popoli indigeni e comunità locali (IPLC*) (identificare la comunità/il gruppo IPLC)',
            'group2' => 'Non appartenenti a popoli indigeni e comunità locali (IPLC) (identificare la comunità/il gruppo non IPLC)',
            'group3' => 'Gruppi svantaggiati, minoranze, …) (identificare i gruppi svantaggiati, come associazioni di donne, gruppi giovanili, ecc.)',
            'group4' => 'Altra comunità/altro gruppo (identificare altre comunità/altri gruppi)',
            'group5' => "IPLC operanti nell'economia di mercato delle risorse naturali (identificare i gruppi di IPLC operanti nell'economia di mercato di legname, prodotti non legnosi, pesca, piante medicinali, turismo, ecc.)",
            'group6' => "Non IPLC operanti nell'economia di mercato delle risorse naturali (identificare i gruppi di non IPLC operanti nell'economia di mercato di foreste, pesca, turismo, agricoltura, estrazione mineraria - carbone, diamanti, acqua, sabbia, ecc.)",
            'group7' => "Autorità locali (identificare funzionari locali eletti e nominati e membri del parlamento, consiglio territoriale / dipartimentale e comunale, servizi territoriali per l'ambiente, ecc.)",
            'group8' => 'Autorità nazionali (identificare il ministero o dipartimento nazionale responsabile della gestione delle risorse naturali, governo centrale, forze armate (forza di polizia paramilitare e marina, ecc.)',
            'group9' => 'ONG (identificare ONG per i diritti sociali, ONG ambientaliste, ONG per lo sviluppo, ecc.)',
            'group10' => 'Scienziati/Ricercatori (identificare scienziati/ricercatori, ecc.)',
            'group11' => 'Donatori (identificare donatori privati e pubblici, ecc.)',

        ],
        'module_info' => "Identificare gli stakeholder coinvolti nella gestione o nell'uso delle risorse naturali dell'area conservata<br />
            <b>Residenza all'interno o in prossimità dell'area conservata</b>: vivere all'interno o vicino a un'area conservata può offrire accesso a importanti
            servizi ecosistemici, ma potrebbe anche comportare restrizioni e regolamenti.<br />
            <b>Categorie di usi o di gestione degli elementi chiave dell'area conservata</b>: vari modi in cui gli stakeholder interagiscono con
            animali, piante o habitat (biodiversità) e beneficiano dei servizi ecosistemici (approvvigionamento, culturali, regolazione,
            supporto) forniti dall'area conservata.<br />
            <b>Utilizzatori diretti degli elementi chiave dell'area conservata</b>: gli utilizzatori diretti sono coloro che beneficiano direttamente dei beni e servizi
            forniti dall'area conservata.<br />
            <b>Livello di interesse a preservare gli elementi chiave dell'area conservata</b>: grado di interesse dello stakeholder per la conservazione e la protezione
            a lungo termine dell'area conservata, ad esempio attraverso la definizione di regole per l'uso e l'accesso, in quanto può influenzarne
            il livello di coinvolgimento e impegno<br />
            <b>Livello di competenza nella gestione degli elementi chiave dell'area conservata (comprese le conoscenze tradizionali o indigene)</b>: grado in
            cui uno stakeholder possiede le conoscenze, le capacità e l'esperienza necessarie per gestire e conservare efficacemente alcuni elementi chiave
            dell'area conservata. Le competenze possono derivare da conoscenze tradizionali e indigene, pratiche storiche, osservazioni a lungo termine,
            formazione formale e professionale. <br />
            ",
        'ratingLegend' => [
            'LevelEngagement' => [
                '0' => 'Nessun coinvolgimento',
                '1' => 'Coinvolgimento basso',
                '2' => 'Coinvolgimento moderato',
                '3' => 'Coinvolgimento elevato',
            ],
            'LevelInterest' => [
                '0' => "Nessun interesse per la conservazione dell'area conservata",
                '1' => "Interesse basso per la conservazione dell'area conservata",
                '2' => "Interesse moderato per la conservazione dell'area conservata",
                '3' => "Interesse elevato per la conservazione dell'area conservata",
            ],
            'LevelExpertise' => [
                '0' => 'Nessuna competenza nella gestione del territorio e delle risorse naturali',
                '1' => 'Competenza bassa nella gestione del territorio e delle risorse naturali',
                '2' => 'Competenza moderata nella gestione del territorio e delle risorse naturali',
                '3' => 'Competenza elevata nella gestione del territorio e delle risorse naturali',
            ],
        ],
        'warning_on_save' => 'ATTENZIONE!! <br /> Qualsiasi modifica potrebbe causare la perdita di dati nei seguenti moduli (se già compilati): <i>SA 2, C1.2, C2.2, I2, PR1, PR8</i>',
    ],

    'StakeholdersObjectives' => [
        'module_info' => "Stabilire e descrivere gli obiettivi di conservazione per gli stakeholder coinvolti nella gestione o nell'uso delle
            risorse naturali dell'area conservata. Gli obiettivi inseriti di seguito saranno utilizzati per migliorare la gestione e, più specificamente,
            per le fasi di pianificazione, mobilitazione delle risorse (input) e processo, nonché per il monitoraggio delle attività di gestione dell'area conservata.",
    ],

    'AnalysisStakeholders' => [
        'analysis' => 'Analisi degli stakeholder sui servizi ecosistemici',
        'titles' => [
            'title0' => 'Servizi chiave di approvvigionamento',
            'title1' => 'Servizi chiave culturali',
            'title2' => 'Servizi chiave di regolazione',
            'title3' => 'Servizi chiave di supporto (servizi che rendono possibili altri servizi)',
            'title4' => 'Elementi chiave della biodiversità',
        ],
        'groups' => [
            'group0' => 'Approvvigionamento-Nutrizione',
            'group1' => 'Approvvigionamento-Acqua',
            'group2' => 'Approvvigionamento-Materiali',
            'group3' => 'Approvvigionamento-Energia',
            'group4' => 'Culturale-Turismo (apprezzamento estetico, attività ricreative, ecc.)',
            'group5' => 'Culturale-Intellettuale (educazione, conoscenze tradizionali, ecc.)',
            'group6' => 'Culturale-Spirituale e/o emblematico',
            'group7' => 'Regolazione-Rimozione degli inquinanti di aria e acqua',
            'group8' => "Regolazione-Prevenzione dell'erosione e mantenimento della fertilità del suolo",
            'group9' => 'Regolazione-Terreni (agricoltura, allevamento, foreste)',
            'group10' => 'Supporto-Habitat per animali e piante',
        ],
        'groups_descriptions' => [
            'group0' => "<p>La fornitura di servizi ecosistemici - nutrizione si riferisce alla fornitura di cibo, essenziale per la salute e il benessere umano.
                    È importante comprendere e gestire la fornitura di cibo mantenendo la salute degli ecosistemi attraverso la conservazione del suolo e dell'acqua,
                    delle foreste, della biodiversità, ecc. Esempi di servizi ecosistemici di approvvigionamento – nutrizione</p>
                    <ul>
                    <li>Alimenti vegetali per l'uomo, come cereali, tuberi, frutti, miele, funghi, alghe marine, ecc.</li>
                    <li>Alimenti animali per l'uomo, come carne selvatica/di allevamento, uova, insetti, mangimi per pesci/bestiame (selvatici, di allevamento, esche), ecc.</li>
                    <li>Medicinali (chinino contro la malaria, integratori a base di erbe, oli aromatici, antiveleni, ecc.) e blue biotechnology (olio di pesce)</li>
                    </ul>",
            'group1' => "<p>La fornitura di servizi ecosistemici - acqua comprende la fornitura di acqua pulita per uso potabile, uso umano e irrigazione. Gestire l'approvvigionamento idrico significa
                    proteggere bacini idrografici, zone umide e altri ecosistemi acquatici, promuovere pratiche sostenibili di uso dell'acqua e ridurre l'inquinamento e il degrado idrico.
                    Esempi di servizi ecosistemici di approvvigionamento - acqua</p>
                    <ul>
                    <li>Disponibilità e qualità dell'acqua per uso umano: consumo, servizi igienico-sanitari e igiene.</li>
                    <li>Acqua per l'irrigazione delle colture o altre attività agricole e per il consumo di pesci/bestiame</li>
                    <li>Riserve d'acqua utilizzabili nei periodi di siccità o di scarsa disponibilità idrica</li>
                    </ul>",
            'group2' => "<p>La fornitura di servizi ecosistemici - materiali comprende la fornitura di legno, fibre e altri materiali
                    utilizzati per l'edilizia e la produzione manifatturiera. Gestire l'ecosistema significa promuovere pratiche di prelievo sostenibili
                    ed esplorare materiali e tecnologie alternativi. Esempi di servizi ecosistemici di approvvigionamento – materiali</p>
                    <ul>
                    <li>Legname, come legname di alto valore; legname per l'edilizia locale, pali, fusti, ecc.</li>
                    <li>Fibre vegetali, come cotone, lino, palme, kenaf, ecc.</li>
                    <li>Risorse ornamentali in genere e per acquari (raccolta di semi, conchiglie e pesci), </li>
                    <li>Minerali come oro, argento, rame, sabbia (edilizia), ecc.</li>
                    </ul>",
            'group3' => "<p>La fornitura di servizi ecosistemici - energia comprende l'uso di biomassa, come legna da ardere o residui colturali, e di energia solare o
                    eolica; altri usi energetici, come i fertilizzanti, contribuiscono a fornire servizi essenziali quali cottura, riscaldamento, illuminazione
                    e produttività agricola nelle comunità rurali che possono non avere accesso a fonti energetiche moderne. La gestione sostenibile
                    dei sistemi naturali, come foreste e terreni agricoli, è fondamentale per garantire la disponibilità di questi servizi.
                    Esempi di servizi ecosistemici</p>
                    <ul>
                    <li>Biomassa da materiali vegetali, come legno, residui colturali ed erbe, che può essere bruciata o convertita in biocarburanti per produrre energia.</li>
                    <li>Biomassa da convertire in fertilizzante</li>
                    <li>Altre fonti di elettricità verde: acqua corrente, vento, energia solare o geotermica che possono essere sfruttate per generare elettricità.</li>
                    </ul>",
            'group4' => "<p>La fornitura di servizi ecosistemici – servizi culturali si riferisce ai benefici che i sistemi naturali offrono per il godimento e il benessere delle persone.
                    Questi benefici possono comprendere opportunità di attività ricreative all'aperto, come escursionismo, campeggio e osservazione della fauna selvatica, nonché la bellezza estetica dei
                    paesaggi naturali, come montagne, foreste e spiagge. I servizi ecosistemici per l'apprezzamento estetico, le attività ricreative e il turismo possono contribuire
                    alle economie locali attraverso lo sviluppo dell'ecoturismo e di altre attività basate sulla natura. È importante garantire la disponibilità di questi
                    servizi ecosistemici per le generazioni future. Esempi di servizi ecosistemici</p>
                    <ul>
                    <li>Ecoturismo e osservazione della natura: splendidi paesaggi terrestri o marini, paesaggi naturali, biodiversità e fauna selvatica di cui si può godere per
                    attività ricreative generali, campeggio, passeggiate, escursionismo, navigazione, nuoto, osservazione della fauna selvatica e altre attività ricreative.</li>
                    <li>Turismo culturale, che comprende la visita di siti storici, luoghi simbolo e attrazioni culturali situati all'interno di aree naturali.</li>
                    <li>Caccia o pesca tradizionale, aree conservate per specifiche pratiche tradizionali di caccia o pesca</li>
                    </ul>",
            'group5' => "<p>La fornitura di servizi ecosistemici – servizi culturali si riferisce ai benefici che i sistemi naturali offrono per l'educazione, la ricerca e
                    l'espressione artistica. Questi benefici possono comprendere opportunità di ricerca scientifica, educazione ambientale e attività culturali
                    ispirate da ambienti naturali o svolte al loro interno. Questi servizi possono contribuire allo sviluppo della conoscenza umana, del patrimonio
                    culturale e dell'espressione creativa, importanti per il benessere personale e sociale. La gestione sostenibile dei sistemi naturali
                    è essenziale per garantire la disponibilità di questi servizi ecosistemici per le generazioni future. Esempi di servizi ecosistemici</p>
                    <ul>
                    <li>Opportunità educative e ricerca scientifica in molte discipline, tra cui ecologia, botanica e zoologia, per comprendere concetti scientifici e processi ecologici.</li>
                    <li>Pratiche tradizionali e conoscenze ecologiche che sono parte importante dell'identità e del patrimonio della comunità legati alla natura e all'ambiente, come la farmacopea e la medicina tradizionale</li>
                    <li>Ispirazione e creatività per artisti, scrittori, fotografi e altri creativi nello sviluppo di nuove idee e opere.</li>
                    </ul>",
            'group6' => "<p>La fornitura di servizi ecosistemici – servizi culturali spirituali ed emblematici sono quelli che offrono un valore culturale e simbolico
                    alle società umane. I servizi ecosistemici spirituali possono comprendere le esperienze estetiche ed emotive che le persone traggono dalla
                    natura. I servizi ecosistemici emblematici sono quelli associati a una particolare identità o icona culturale. Questi servizi
                    sono importanti per il benessere umano e l'identità culturale. Esempi di servizi ecosistemici</p>
                    <ul>
                    <li>Siti sacri, storici o religiosi e mete di pellegrinaggio come montagne, fiumi o foreste, ecc.</li>
                    <li>Icone e simboli culturali, come specie animali o vegetali quali il leone (in Kenya, simbolo di coraggio e forza), gli elefanti, la gru coronata (in Uganda, uccello che rappresenta la bellezza naturale e la grazia del paese) o il baobab, ecc.</li>
                    <li>Paesaggi che hanno un significato spirituale o culturale per l'identità comunitaria.</li>
                    </ul>",
            'group7' => "<p>La fornitura di servizi ecosistemici - rimozione degli inquinanti di aria e acqua comporta la protezione degli ecosistemi per ridurre
                    l'inquinamento e il degrado, e la depurazione di acqua e aria attraverso processi naturali. Esempi di come gli habitat forniscono
                    questi servizi ecosistemici</p>
                    <ul>
                    <li>Le zone umide sono molto efficaci nel rimuovere gli inquinanti dall'acqua, come nutrienti in eccesso, metalli pesanti e composti organici.</li>
                    <li>Le foreste possono contribuire a ridurre l'inquinamento atmosferico assorbendo e filtrando gli inquinanti presenti nell'aria e producendo ossigeno, aiutando a mitigare il cambiamento climatico.</li>
                    <li>Le zone di vegetazione possono contribuire alla filtrazione e depurazione dell'acqua, alla rimozione/neutralizzazione dei rifiuti, alla regolazione dei rifiuti, ecc.</li>
                    </ul>",
            'group8' => "<p>La fornitura di servizi ecosistemici – prevenzione dell'erosione e mantenimento della fertilità del suolo si riferisce alla protezione del suolo da parte
                    della vegetazione contro le forze fisiche del vento e dell'acqua, che possono causare la perdita dello strato superficiale e dei nutrienti. Il mantenimento
                    della fertilità del suolo si riferisce ai processi che ne conservano il contenuto di nutrienti e la struttura. Questi servizi sono importanti
                    per la sostenibilità dell'agricoltura, della silvicoltura e di altre attività legate al territorio, e contribuiscono a mantenere la salute e la produttività
                    degli ecosistemi. Esempi di servizi ecosistemici </p>
                    <ul>
                    <li>Controllo delle inondazioni: le zone umide agiscono come spugne naturali, fiumi e torrenti offrono canali per l'acqua in eccesso, la vegetazione
                    e le foreste contribuiscono ad assorbire le piogge e a rallentare il flusso dell'acqua, le pianure alluvionali assorbono l'acqua in eccesso durante le inondazioni e proteggono dalle tempeste</li>
                    <li>Controllo dell'erosione: la vegetazione contribuisce a trattenere il suolo, le radici lo stabilizzano, la struttura del suolo resiste all'erosione,
                    le zone umide riducono l'erosione controllando il deflusso e le barriere frangivento o di vegetazione lungo torrenti e fiumi prevengono l'erosione (erosione costiera, idrica, eolica)</li>
                    <li>Controllo della siccità: la salute del suolo e la copertura vegetale svolgono un ruolo cruciale nel controllo della siccità, regolando il ciclo dell'acqua, riducendo le perdite idriche e trattenendo l'acqua</li>
                    <li>Controllo delle tempeste: gli alberi contribuiscono a ridurre l'impatto delle tempeste, le barriere naturali come montagne o isole possono ostacolare
                    le tempeste o assorbire parte dell'energia delle onde, i corpi idrici aiutano a moderare le temperature, il che può ridurre la gravità delle tempeste.</li>
                    </ul>",
            'group9' => "<p>I servizi ecosistemici di approvvigionamento e produttività per agricoltura, allevamento e foreste si riferiscono ai benefici che gli ecosistemi naturali
                    offrono a sostegno della produzione e della produttività di questi sistemi. Questi servizi comprendono il mantenimento della fertilità del suolo,
                    il ciclo dei nutrienti, la disponibilità e la regolazione dell'acqua e il controllo di parassiti e malattie. Questi servizi di approvvigionamento sono essenziali
                    per sostenere la produttività dei sistemi agricoli, zootecnici e forestali riducendo al minimo l'uso di input sintetici
                    e preservando le risorse naturali. Esempi di servizi ecosistemici</p>
                    <ul>
                    <li>Formazione, struttura e fertilità del suolo per coltivare, produrre legname, allevare bestiame, ecc.</li>
                    <li>Disponibilità e regolazione dell'acqua</li>
                    <li>Controllo di parassiti e malattie</li>
                    </ul>",
            'group10' => "<p>I servizi ecosistemici degli habitat per animali e piante si riferiscono ai benefici che gli ecosistemi naturali offrono a sostegno della
                    sopravvivenza e della riproduzione delle specie selvatiche e delle comunità vegetali. Questi servizi comprendono la fornitura di habitat idonei
                    per varie specie, come cibo, riparo e siti di riproduzione. Proteggere e conservare gli habitat naturali è quindi essenziale
                    per garantire la vitalità a lungo termine delle specie selvatiche e delle comunità vegetali, nonché per mantenere i molti benefici
                    che gli ecosistemi offrono alle società umane. Esempi di servizi ecosistemici </p>
                    <ul>
                    <li>Habitat nursery e di nidificazione: gli ecosistemi offrono habitat a un'ampia varietà di specie vegetali e animali, comprese
                    aree di foraggiamento e riparo dai predatori, come siti di nidificazione degli uccelli, aree di riproduzione in mare, fiumi e laghi,
                    habitat nursery (es. coralli, api, ecc.), ecc.</li>
                    <li>Habitat per l'impollinazione: i boschi e le aree di vegetazione offrono sostegno a impollinatori come api, farfalle e
                    colibrì, che forniscono un importante servizio ecosistemico per l'agricoltura in quanto aiutano le piante a produrre frutti, semi e
                    altre strutture riproduttive. </li>
                    </ul>",
        ],
        'lists' => [
            'group0' => ['Alimentazione umana vegetale', 'Alimentazione umana animale', 'Medicinali'],
            'group1' => ["Disponibilità e qualità dell'acqua per uso umano", "Acqua per l'irrigazione", "Riserve d'acqua"],
            'group2' => ['Legname', 'Fibre', 'Risorse ornamentali e per acquari', 'Minerali'],
            'group3' => ['Biomassa per energia', 'Biomassa per fertilizzazione', 'Altre fonti di elettricità verde'],
            'group4' => ['Ecoturismo e osservazione della natura', 'Turismo culturale', 'Caccia o pesca tradizionale'],
            'group5' => ['Opportunità educative e ricerca scientifica', 'Pratiche tradizionali e conoscenze ecologiche', 'Ispirazione e creatività'],
            'group6' => ['Siti sacri, storici o religiosi', 'Icone e simboli culturali', 'Paesaggi con valore spirituale'],
            'group7' => ['Depurazione di acqua e aria', 'Regolazione e rimozione dei rifiuti'],
            'group8' => ['Controllo delle inondazioni', "Controllo dell'erosione", 'Controllo della siccità', 'Controllo delle tempeste'],
            'group9' => ['Fornitura di fertilità', "Fornitura d'acqua", 'Controllo delle malattie'],
            'group10' => ['Habitat nursery e di nidificazione', "Habitat per l'impollinazione"],
        ],
        'summary' => 'Importanza degli elementi e coinvolgimento degli stakeholder',
        'element' => 'Criteri',
        'elements_importance' => 'Importanza degli elementi secondo gli stakeholder',
        'involvement_ranking' => 'Coinvolgimento degli stakeholder',
        'importance' => 'Importanza (0-100)',
        'involvement' => 'Coinvolgimento dello stakeholder (0-100)',
    ],

    'AnalysisStakeholderDirectUsers' => [
        'title' => 'Analisi degli stakeholder sui servizi ecosistemici - Utilizzatori diretti',
        'fields' => [
            'Element' => 'Criteri',
            'Description' => 'Elemento specifico valutato',
            'Illegal' => 'Illegale',
            'Dependence' => 'Dipendenza',
            'Access' => 'Accesso',
            'Rivalry' => 'Rivalità',
            'Quality' => 'Qualità',
            'Quantity' => 'Quantità',
            'Threats' => 'Minacce',
            'Comments' => 'Nota',
        ],
        'module_info' => "<p>Identificare gli elementi chiave per il proprio gruppo e valutarne l'importanza e la gestione/governance dal proprio punto di vista</p>".
            "<b>Dipendenza</b>: la dipendenza di uno stakeholder dai servizi ecosistemici indica la misura in cui sussistenza, reddito
                e identità culturale dipendono dalle risorse naturali e dai processi ecologici. Una dipendenza bassa significa che i servizi
                ecosistemici possono essere sostituiti senza difficoltà o costi significativi. Una dipendenza elevata indica un maggiore grado di
                insostituibilità dell'elemento chiave. Comprendere e gestire la dipendenza degli stakeholder dai
                servizi ecosistemici è quindi essenziale per conseguire gli obiettivi di sviluppo sostenibile e di conservazione.</br >".
            "<b>Accesso</b>: l'accesso di uno stakeholder ai servizi ecosistemici indica la sua capacità di beneficiare delle risorse naturali
                e dei servizi forniti dagli ecosistemi. Se uno stakeholder non ha accesso a questi servizi, i suoi mezzi di sussistenza e il suo
                benessere sono a rischio e può trovarsi ad affrontare povertà, insicurezza alimentare e problemi di salute.</br >".
            "<b>Rivalità</b>: la rivalità degli stakeholder nei servizi ecosistemici indica la competizione o il conflitto tra individui
                 o stakeholder per l'accesso a questi servizi e il loro uso. La rivalità può portare all'uso eccessivo o all'esaurimento delle risorse,
                 aggravando il degrado ambientale e compromettendo la disponibilità a lungo termine di questi servizi per la comunità
                 o le comunità.</br >".
            "<b>Qualità dei servizi ecosistemici</b>: fattori fisici, biologici ed ecologici che consentono all'ecosistema di continuare
                 a fornire il servizio desiderato o alla specie di continuare a essere vitale. (Esempio: assenza di inquinamento, presenza di giovanili,
                 biodiversità, ecc.).</br >".
            "<b>Quantità dei servizi ecosistemici</b>: quantità, volume o dimensione dei servizi ecosistemici o delle specie (Esempio:
                 superficie di una foresta, popolazione di una specie, volume di un corso d'acqua, ecc.).</br >".
            "<b>Minacce</b>: attività o processi umani che hanno inciso, incidono o possono incidere sull'elemento chiave dell'area conservata
                 oggetto di valutazione.</br >",
        'ratingLegend' => [
            'Dependence' => [
                '0' => "Nessuna dipendenza o molto bassa: l'assenza di questa biodiversità o di questo servizio ecosistemico non danneggia la sussistenza, il reddito o l'identità culturale dello stakeholder ",
                '1' => "Dipendenza bassa: l'assenza di questa biodiversità o di questo servizio ecosistemico arreca un certo danno alla sussistenza, al reddito o all'identità culturale dello stakeholder ",
                '2' => "Dipendenza moderata: l'assenza di questa biodiversità o di questo servizio ecosistemico arreca un danno significativo alla sussistenza, al reddito o all'identità culturale dello stakeholder ",
                '3' => "Dipendenza elevata: l'assenza di questa biodiversità o di questo servizio ecosistemico mette in pericolo la sussistenza, il reddito o l'identità culturale dello stakeholder ",
            ],
            'Quality' => [
                '-2' => 'Molto scarso',
                '-1' => 'Scarso',
                ' 0' => 'Discreto',
                '+1' => 'Buono',
                '+2' => 'Eccellente',
            ],
            'Quantity' => [
                '-2' => 'Molto scarso',
                '-1' => 'Scarso',
                ' 0' => 'Discreto',
                '+1' => 'Buono',
                '+2' => 'Eccellente',
            ],
        ],
        'warning_on_save' => 'ATTENZIONE!! <br /> Qualsiasi modifica potrebbe causare la perdita di dati nei seguenti moduli (se già compilati): <i>C4</i>',
    ],

    'AnalysisStakeholderIndirectUsers' => [
        'title' => 'Analisi degli stakeholder sui servizi ecosistemici - Utilizzatori indiretti',
        'fields' => [
            'Element' => 'Criteri',
            'Description' => 'Elemento specifico valutato',
            'Illegal' => 'Illegale',
            'Support' => 'Sostegno o contributo',
            'Guidelines' => 'Linee guida e procedure',
            'LackOfCollaboration' => 'Mancanza di collaborazione tra utilizzatori indiretti e diretti',
            'Status' => "Stato degli elementi chiave dell'area conservata",
            'Trend' => "Tendenza degli elementi chiave dell'area conservata",
            'Threats' => 'Minacce',
            'Comments' => 'Nota',
        ],
        'module_info' => '<b>Sostegno o contributo</b>: azioni e sforzi intrapresi dallo stakeholder per gestire in modo sostenibile e proteggere
                ecosistemi o specie. Gli ambiti di sostegno o contributo possono essere: finanziamento, capacity building
                e assistenza tecnica, ricerca e monitoraggio, law enforcement, politiche e advocacy, impegno a lungo termine.</br >'.
            "<b>Linee guida e procedure</b>: esistenza o sviluppo di linee guida e procedure chiare elaborate dallo
                stakeholder per garantire una gestione e una governance sostenibili e a lungo termine dell'elemento chiave </br >".
            '<b>Mancanza di collaborazione tra utilizzatori indiretti e diretti</b>: assenza o insufficienza di coordinamento tra
                i vari stakeholder che utilizzano i servizi ecosistemici e ne beneficiano, che potrebbe portare a conflitti e pratiche
                non sostenibili</br >'.
            "<b>Stato degli elementi chiave dell'area conservata</b>: lo stato degli elementi chiave indica la condizione qualitativa della fornitura di servizi
                ecosistemici o dell'elemento chiave della biodiversità. Uno stato molto scarso indica che il servizio ecosistemico
                fornito è di scarsa qualità o che l'elemento chiave della biodiversità è a serio rischio di scomparsa
                nelle aree conservate. Uno stato molto buono indica che l'elemento chiave è di buona qualità o in espansione. Vari
                fattori ambientali, quali il clima e le condizioni meteorologiche, i cambiamenti d'uso del suolo, l'inquinamento e il sovrasfruttamento
                delle risorse, possono influire sullo stato degli elementi chiave dell'area conservata.</br >".
            "<b>Tendenza degli elementi chiave dell'area conservata</b>: le tendenze attuali degli elementi chiave indicano la variazione della quantità di
                servizi ecosistemici forniti o della dimensione/superficie degli elementi chiave della biodiversità. Per i servizi ecosistemici può
                trattarsi della quantità di servizi forniti; per l'elemento chiave della biodiversità può trattarsi della dimensione della
                popolazione (specie), della superficie (habitat, land cover) o della quantità di produzione ecologica.</br >".
            "<b>Minacce</b>: attività o processi umani che hanno inciso, incidono o possono incidere sull'elemento chiave
                 dell'area conservata oggetto di valutazione. </br >",
        'ratingLegend' => [
            'Support' => [
                '0' => 'Sostegno nullo o molto basso: lo stakeholder fornisce un sostegno nullo o minimo alla gestione e alla governance della specie o del servizio ecosistemico ',
                '1' => 'Sostegno basso: lo stakeholder fornisce poco sostegno alla gestione e alla governance della specie o dei servizi ecosistemici.',
                '2' => 'Sostegno moderato: lo stakeholder fornisce un certo sostegno alla gestione e alla governance della specie o dei servizi ecosistemici ',
                '3' => 'Sostegno elevato: gli stakeholder forniscono un sostegno significativo alla gestione e alla governance della specie o dei servizi ecosistemici.',
            ],
            'Status' => [
                '-2' => 'Pessimo',
                '-1' => 'Cattivo',
                '0' => 'Neutro',
                '1' => 'Buono',
                '2' => 'Molto buono',
            ],
            'Trend' => [
                '-2' => 'In forte diminuzione',
                '-1' => 'In diminuzione',
                '0' => 'Nessun cambiamento',
                '1' => 'In aumento',
                '2' => 'In forte aumento',
            ],
        ],
        'warning_on_save' => 'ATTENZIONE!! <br /> Qualsiasi modifica potrebbe causare la perdita di dati nei seguenti moduli (se già compilati): <i>C4</i>',
    ],

    'AnalysisStakeholdersObjectives' => [
        'module_info' => "Stabilire e descrivere gli obiettivi di conservazione per l'analisi degli stakeholder sugli elementi chiave dell'area conservata.
            Gli obiettivi inseriti di seguito saranno utilizzati per migliorare la gestione e, più specificamente, per le fasi di pianificazione,
            mobilitazione delle risorse (input) e processo, nonché per il monitoraggio delle attività di gestione dell'area conservata.",
    ],

];
