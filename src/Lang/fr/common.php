<?php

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
    'name' => 'nom',
    'year' => 'année',
    'country' => 'pays',
    'language' => 'langue',
    'version' => 'version',
    'link' => 'lien|liens',
    'print' => 'imprimer',
    'clear' => 'effacer',

    'staff' => [
        'first_name' => 'prénom',
        'last_name' => 'nom',
        'institution' => 'organisation',
        'function' => 'fonction',
        'confirm_user_info' => 'S\'il vous plaît confirmer vos informations',
    ],

    'protected_area' => [
        'protected_area' => 'aire protégée|aires protégées',
        'wdpa_id' => 'code WDPA|codes WDPA',
        'iucn_category' => 'catégorie UICN',
    ],

    'methodology' => 'Question posée',
    'criteria' => 'Notation',

    'terrestrial' => 'terrestre',
    'marine' => 'maritime et côtier',

    'connection_not_available' => 'Connexion non disponible',
    'no' => 'Non',
    'yes' => 'Oui',

    'languages' => [
        'fr' => 'Français',
        'en' => 'Anglais',
        'sp' => 'Espagnol',
        'pt' => 'Portugais',
        'it' => 'Italien',
    ],
    'switch_language' => 'Changer la langue actuelle en',

    'imet' => 'IMET: Outil intégré sur l’efficacité de gestion',
    'imet_short' => 'IMET',

    'management' => 'gestion des formulaires IMET',

    'encoding_language' => 'Langue d\'encodage',
    'encoders_responsible' => 'Encodeurs and responsables',
    'encoders' => 'Encodeurs',
    'responsible_internal' => 'Responsables (équipe de gestion)',
    'responsible_external' => 'Responsables (support extérieur)',

    'supervisors' => 'Superviseurs',
    'readonly' => 'Read-only',

    'encode' => 'encoder',
    'show' => 'visualiser',

    'context' => 'Contexte',
    'evaluation' => 'Évaluation',
    'cross_analysis' => 'cross analysis',
    'report' => 'rapport d\'analyse',
    'context_long' => 'contexte d\'intervention',
    'evaluation_long' => 'Évaluation de gestion',
    'cross_analysis_long' => 'cross analysis',
    'report_long' => 'rapport d\'analyse',

    'import_imet' => 'Importer un IMET à partir d\'un fichier',
    'merge_tool' => 'Outil de fusion',
    'destination_form' => 'Formulaire de destination',
    'set_as_destination_form' => 'Utiliser comme formulaire de destination',
    'confirm_merge' => 'Confirmer pour copier les données.',
    'upgrade' => 'Convertir en IMET v2',
    'upgrade_confirm' => 'Confirmer to convertir en IMET v2?<ul><li>Une copie du formulaire original sera créée.</li><li>Certaines données ne seront pas converties en v2</li>',
    'upgrade_success' => 'Conversion en IMET v2 terminée avec succès',
    'upgrade_failed' => 'Erreur lors de la conversion en IMET v2',
    'not_authorized_module' => 'Aucune autorisation de visualiser ces informations',
    'double_check_wdpa' => 'Assurez-vous de sélectionner la bonne WDPA',
    'nothing_to_evaluate' => 'Rien à évaluer',

    'synthetic_indicator' => 'indicateur synthese',
    'cross_analysis_info' => 'La fonction d’analyse croisée vise à identifier d’éventuelles incohérences dans les scores de l’analyse IMET. Elle cherche à savoir si les scores d’une paire (ou d’un triplet) de questions IMET sont significativement différents. Le seuil de différence significative est fixé à 20 points de pourcentage pour les questions mesurées sur l’échelle (min: 0 — max: 100). Vous trouverez ci-dessous les indicateurs pour lesquels une différence dépassant le seuil prédéfini a été identifiée dans votre évaluation. L’analyse croisée n’étant que consultative, aucune suggestion n’est fournie quant à la raison de la différence des valeurs ou aux éventuels changements qui pourraient être adoptés dans l’analyse. Les réponses fournies peuvent rester inchangées, mais les valeurs attribuées doivent être vérifiées ensemble à l’équipe de l’aire protégée. Des commentaires supplémentaires doivent aussi être ajoutés dans les indicateurs sélectionnés pour expliquer la différence de score significative ou pour les dispositions de gestion à adopter.',
    'nothing_found' => 'Aucun résultat trouvé',

    'indexes' => [
        'imet' => 'IMET index',
        'context' => 'Contexte index',
        'planning' => 'Planification index',
        'inputs' => 'Intrants index',
        'process' => 'Processus index',
        'outputs' => 'Resultats index',
        'outcomes' => 'Effects et Impacts index',
    ],

    'steps_eval' => [
        'context' => 'Contexte de gestion',
        'planning' => 'Planification',
        'inputs' => 'Intrants',
        'process' => 'Processus',
        'outputs' => 'Resultats',
        'outcomes' => 'Effects et Impacts',
        'objectives' => 'Objectifs',
        'management_effectiveness' => 'Efficacité de gestion',
        'cross_analysis' => 'Analyse croisée',
    ],

    'score_info' => [
        'outcomes' => 'L\'<b>indicateur synthétique</b> n\'est pas calculé comme une simple moyenne des trois composantes (O/C1, O/C2, O/C3).
            Il est <b>dérivé d\'une transformation des scores bruts</b>, conçue pour refléter la contribution relative
            de chaque composante à la performance globale des effets.
            Les indicateurs O/C2 et O/C3 sont exprimés sur une échelle bipolaire allant de -100 à +100, reflétant des tendances
            et des effets négatifs à positifs. En revanche, O/C1 est exprimé sur une échelle unipolaire (0 à 100), représentant
            le niveau d\'atteinte des objectifs de conservation.
            La transformation tient compte de ces différences d\'échelle, ainsi que de la distribution et de l\'équilibre entre
            les composantes. En conséquence, les composantes avec des scores bruts plus faibles mais une importance structurelle
            plus élevée—telles que les éléments clés de conservation ou les bénéfices pour les parties prenantes—peuvent contribuer
            plus significativement à l\'indicateur final que leurs valeurs initiales ne le suggèrent.
            Bien que O/C1 atteigne le score maximal, sa contribution à l\'indicateur synthétique reste limitée, tandis que
            O/C2 et O/C3 ont une influence plus forte, reflétant l\'importance des conditions écologiques et des résultats
            pour les parties prenantes dans l\'efficacité globale de la conservation.',
    ],

    'Create' => [
        'title' => 'Créer un nouveau IMET (WDPA)',
        'fields' => [
            'version' => 'version',
            'Year' => 'Année sujette à évaluation',
            'wdpa_id' => 'aire protégée',
            'language' => 'langue',
            'prefill_prev_year' => 'préremplir avec l\'année précédente',
        ],
    ],

    'CreateNonWdpa' => [
        'title' => 'Créer un nouveau IMET (non-WDPA)',
        'fields' => [
            'version' => 'version IMET',
            'Year' => 'Année sujette à évaluation',
            'wdpa_id' => 'aire protégée',
            'language' => 'langue',
            'prefill_prev_year' => 'préremplir avec l\'année précédente',
            'pa_def' => 'définition',
            'name' => 'nom fourni par l’exploitant',
            'origin_name' => 'nom dans la langue d’origine',
            'designation' => 'nom de la désignation (ex. réserve, sanctuaire, etc.)',
            'designation_eng' => 'désignation obligatoire en Anglais',
            'designation_type' => 'type de désignation',
            'marine' => 'typologie',
            'rep_m_area' => 'surface de l’aire protégée conservée marine [km<sup>2</sup>]',
            'rep_area' => 'surface de l’aire protégée conservée [km<sup>2</sup>]',
            'status' => 'statut',
            'ownership_type' => 'Type de propriété',
            'status_year' => 'année de promulgation du statut',
            'country' => 'pays',
        ],
        'module_info' => 'Tous les champs sont obligatoires, sauf la surface de l\'aire protégée.',
        'allowed_international' => 'Valeurs autorisées pour les désignations de niveau international',
        'allowed_regional' => 'Valeurs autorisées pour les désignations de niveau régional',
        'allowed_national' => 'Pas de valeurs fixes pour les protégées - conservées désignées au niveau national',
    ],

    'ResponsablesInterviewers' => [
        'title' => 'Responsables de la compilation du fichier: Équipe de gestion et partenaires',
        'fields' => [
            'Name' => 'Nom',
            'Institution' => 'Organisation',
            'Function' => 'Fonction',
            'Contacts' => 'Coordonnées de contact',
            'EncodingDate' => 'Date de compilation',
            'EncodingDuration' => 'Durée de l\'évaluation (h)',
        ],
    ],

    'ResponsablesInterviewees' => [
        'title' => 'Responsables de la compilation du formulaire: Support extérieur à l\'analyse et à l\'évaluation',
        'fields' => [
            'Name' => 'Nom',
            'Institution' => 'Organisation',
            'Function' => 'Fonction',
            'Contacts' => 'Coordonnées de contact',
            'EncodingDate' => 'Date de compilation',
            'EncodingDuration' => 'Durée de l\'évaluation (h)',
        ],
    ],

    'dropzone' => [
        'dict_default_message' => 'Glisser-déposer pour télécharger des fichiers json/zip',
        'dict_fallback_message' => 'Votre navigateur ne prend pas en charge le téléchargement de fichiers par l\'opération glisser-déposer.',
        'dict_fallback_text' => 'Veuillez utiliser le formulaire alternatif ci-dessous pour télécharger vos fichiers comme avant',
        'dict_file_too_big' => 'Le fichier est trop volumineux ({{filesize}}MiB). Taille maximale du fichier : {{maxFilesize}}MiB.',
        'dict_invalid_file_type' => 'Vous ne pouvez pas télécharger de fichiers de ce type.',
        'dict_response_error' => 'Le serveur a répondu avec le code {{statusCode}}.',
        'dict_cancel_upload' => 'Annuler le téléchargement',
        'dict_upload_canceled' => 'téléchargement annulé',
        'dict_cancel_upload_confirmation' => 'Êtes-vous sûr de vouloir annuler ce téléchargement ?',
        'dict_remove_file' => 'Supprimer le fichier',
        'dictMaxFilesExceeded' => 'Vous avez dépassé le nombre maximum de fichiers pour le téléchargement. Veuillez supprimer des fichiers afin d\'en télécharger d\'autres',
    ],

    'non_existant_wdpa' => [
        'error_message' => 'Le code du site de cette évaluation n\'existe pas',
        'wdpa_not_exist_anymore' => 'Le code du site (:site_id) attribué lors de l\'évaluation n\'existe plus.',
        'assing_new_id' => 'Attribuer un nouveau code de site',
        'select_new_id' => 'Veuillez sélectionner un nouveau code de site à attribuer à l\'évaluation.',
    ],

    'species' => [
        'species' => 'espèce|espèces',
        'common_names' => 'Noms communs',
        'taxonomy' => [
            'taxonomy' => 'Taxonomie',
            'domain' => 'Domaine',
            'kingdom' => 'Règne',
            'phylum' => 'Division',
            'class' => 'Classe',
            'order' => 'Ordre',
            'family' => 'Famille',
            'genus' => 'Genre',
            'species' => 'Espèce',
            'authority' => 'Autorité',
        ],
        'links' => [
            'iucn_red_list' => 'Liste rouge de l’UICN',
            'col' => 'Catalogue de la vie',
        ],
    ],

];
