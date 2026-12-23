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
    'name' => 'nombre',
    'year' => 'año',
    'country' => 'país',
    'language' => 'idioma',
    'version' => 'versión',
    'link' => 'enlace|enlaces',
    'print' => 'imprimir',
    'clear' => 'borrar',

    'staff' => [
        'first_name' => 'nombre',
        'last_name' => 'apellido',
        'institution' => 'institución',
        'function' => 'function',
        'confirm_user_info' => 'Confirma tu información',
    ],

    'protected_area' => [
        'protected_area' => 'área protegida|áreas protegidas',
        'wdpa_id' => 'ID WDPA|IDs WDPA',
        'iucn_category' => 'Categoría UICN',
    ],

    'methodology' => 'Pregunta de evaluación',
    'criteria' => 'Clasificación',

    'terrestrial' => 'terrestre',
    'marine' => 'marítimo y costero',

    'connection_not_available' => 'Conexión no disponible',
    'no' => 'No',
    'yes' => 'Sí',

    'languages' => [
        'fr' => 'Francés',
        'en' => 'Inglés',
        'sp' => 'Español',
        'pt' => 'Portugués',
        'it' => 'Italiano',
    ],
    'switch_language' => 'Cambiar el idioma actual a',

    'imet' => 'IMET: por sus siglas en inglés Herramienta de Efectividad de Manejo Integral',
    'imet_short' => 'IMET',

    'management' => 'Gestión del IMET',

    'encoding_language' => 'Lenguaje de codificación',
    'encoders_responsible' => 'Codificadores y responsables',
    'encoders' => 'Codificadores',
    'responsible_internal' => 'Responsables (equipo directivo)',
    'responsible_external' => 'Responsables (apoyo externo)',

    'supervisors' => 'Supervisores',
    'readonly' => 'Sólo lectura',

    'encode' => 'codificar',
    'show' => 'mostrar',

    'context' => 'contexto',
    'evaluation' => 'evaluación',
    'cross_analysis' => 'cross analysis',
    'report' => 'informe de análisis',
    'context_long' => 'contexto de intervención',
    'evaluation_long' => 'evaluación de la gestión',
    'cross_analysis_long' => 'cross analysis',
    'report_long' => 'informe de análisis',

    'import_imet' => 'Importar IMET desde un archivo',
    'merge_tool' => 'Herramienta de combinación',
    'destination_form' => 'Formulario de destino',
    'set_as_destination_form' => 'Establecer como forma de destino',
    'confirm_merge' => 'Confirmar para copiar de datos',
    'upgrade' => 'Actualización a IMET v2',
    'upgrade_confirm' => 'Confirmar la actualización a IMET v2?<ul><li>Se creará una copia del formulario original.</li><li>Algunos datos no han podido ser convertidos a v2</li>',
    'upgrade_success' => 'Actualización a IMET v2 completada con éxito',
    'upgrade_failed' => 'Error al actualizar a IMET v2',
    'not_authorized_module' => 'Sin autorización para visualizar esta información',
    'double_check_wdpa' => 'Asegúrese de seleccionar la WDPA correcta',
    'nothing_to_evaluate' => 'Nada que evaluar',

    'synthetic_indicator' => 'Indicador sintético',
    'cross_analysis_info' => 'La función de análisis cruzado tiene como objetivo identificar posibles incoherencias en las puntuaciones del análisis IMET. Busca si las puntuaciones de un par (o triplete) de preguntas IMET son significativamente diferentes. El umbral para una diferencia significativa se establece en 20 puntos porcentuales para las preguntas medidas en la escala (mínimo: 0 - máximo: 100). A continuación, encontrará los indicadores para los que se ha identificado una diferencia que supera el umbral predefinido en su evaluación. Como el análisis de tabulación cruzada es sólo consultivo, no se ofrecen sugerencias sobre el motivo de la diferencia de valores ni sobre los posibles cambios que podrían adoptarse en el análisis. Las respuestas proporcionadas pueden permanecer sin cambios, pero los valores asignados deben ser comprobados junto con el equipo del área protegida. También se deben añadir comentarios adicionales en los indicadores seleccionados para explicar la diferencia de puntuación significativa o para las disposiciones de gestión que se adopten',
    'nothing_found' => 'No se han encontrado resultados',

    'indexes' => [
        'imet' => 'IMET index',
        'context' => 'Índice de contexto',
        'planning' => 'Índice de planificación',
        'inputs' => 'Índice de insumos',
        'process' => 'Índice de procesos',
        'outputs' => 'Índice de resultados',
        'outcomes' => 'Índice de Efectos/impactos',
    ],

    'steps_eval' => [
        'context' => 'Contexto de gestión',
        'planning' => 'Planificación',
        'inputs' => 'Insumos',
        'process' => 'Procesos',
        'outputs' => 'Resultados',
        'outcomes' => 'Efectos/impactos',
        'objectives' => 'Objetivos',
        'management_effectiveness' => 'Efectividad de manejo',
        'cross_analysis' => 'Análisis cruzado',
    ],

    'score_info' => [
        'outcomes' => 'El <b>indicador sintético</b> no se calcula como un simple promedio de los tres componentes (O/C1, O/C2, O/C3).
            En cambio, se <b>deriva de una transformación de las puntuaciones brutas</b>, diseñada para reflejar la contribución relativa
            de cada componente al desempeño general de los resultados.
            Los indicadores O/C2 y O/C3 se expresan en una escala bipolar que va de -100 a +100, reflejando tendencias
            y efectos negativos a positivos. En contraste, O/C1 se expresa en una escala unipolar (0 a 100), representando
            el nivel de logro de los objetivos de conservación.
            La transformación tiene en cuenta estas diferencias de escala, así como la distribución y el equilibrio entre
            los componentes. Como resultado, los componentes con puntuaciones brutas más bajas pero con mayor importancia estructural—como
            elementos clave de conservación o beneficios para las partes interesadas—pueden contribuir más significativamente
            al indicador final que lo sugerido por sus valores iniciales.
            Aunque O/C1 alcanza la puntuación máxima, su contribución al indicador sintético sigue siendo limitada, mientras que
            O/C2 y O/C3 tienen una influencia más fuerte, reflejando la importancia de las condiciones ecológicas y los resultados
            para las partes interesadas en la efectividad global de la conservación.',
    ],

    'Create' => [
        'title' => 'Crear un nuevo IMET (WDPA)',
        'fields' => [
            'version' => 'versión',
            'Year' => 'Año sujeto a evaluación',
            'wdpa_id' => 'área protegida',
            'language' => 'idioma',
            'prefill_prev_year' => 'Pre-rellenado con el año anterior',
        ],
    ],

    'CreateNonWdpa' => [
        'title' => 'Crear un nuevo IMET (no WDPA)',
        'fields' => [
            'version' => 'versión',
            'Year' => 'Año sujeto a evaluación',
            'wdpa_id' => 'área protegida',
            'language' => 'idioma',
            'prefill_prev_year' => 'Pre-rellenado con el año anterior',
            'pa_def' => 'definición',
            'name' => 'nombre proporcionado por el operador',
            'origin_name' => 'nombre en idioma original',
            'designation' => 'nombre de la designación (por ejemplo, reserva, santuario, etc.)',
            'designation_eng' => 'designación obligatoria en Inglés',
            'designation_type' => 'Tipo de designación',
            'marine' => 'tipología',
            'rep_m_area' => 'superficie del área protegida marina conservada [km<sup>2</sup>]',
            'rep_area' => 'superficie del área protegida conservada [km<sup>2</sup>]',
            'status' => 'estado',
            'ownership_type' => 'Tipo de propiedad',
            'status_year' => 'año de promulgación del estatuto',
            'country' => 'país',
        ],
        'module_info' => 'Todos los campos son obligatorios excepto la superficie del área protegida.',
        'allowed_international' => 'Valores permitidos para designaciones de nivel internacional',
        'allowed_regional' => 'Valores permitidos para designaciones de nivel regional',
        'allowed_national' => 'No hay valores fijos para las áreas protegidas designadas a nivel nacional',
    ],

    'ResponsablesInterviewers' => [
        'title' => 'Responsabilidad para el llenado del formulario: Personal del área protegida y socios',
        'fields' => [
            'Name' => 'Nombre',
            'Institution' => 'Organización',
            'Function' => 'Rol en el trabajo',
            'Contacts' => 'Datos de contacto',
            'EncodingDate' => 'Fecha de compilación',
            'EncodingDuration' => 'Tiempo necesario para completar la evaluación (horas)',
        ],
    ],

    'ResponsablesInterviewees' => [
        'title' => 'Responsabilidad de llenar el formulario: Apoyo externo para el análisis y la evaluación de la gestión',
        'fields' => [
            'Name' => 'Nombre',
            'Institution' => 'Organización',
            'Function' => 'Rol en el trabajo',
            'Contacts' => 'Datos de contacto',
            'EncodingDate' => 'Fecha de compilación',
            'EncodingDuration' => 'Tiempo de evaluación (horas)',
        ],
    ],

    'dropzone' => [
        'dict_default_message' => 'Arrastrar y soltar para subir archivos json/zip',
        'dict_fallback_message' => 'Su navegador no soporta la carga de archivos mediante arrastrar y soltar',
        'dict_fallback_text' => 'Por favor, utilice el formulario de reserva de abajo para subir sus archivos como en los viejos tiempos',
        'dict_file_too_big' => 'El archivo es demasiado grande ({{filesize}}MiB). Tamaño máximo de archivo: {{maxFilesize}}MiB.',
        'dict_invalid_file_type' => 'No puede subir archivos de este tipo',
        'dict_response_error' => 'El servidor ha respondido con el código {{statusCode}}',
        'dict_cancel_upload' => 'Cancela la subida',
        'dict_upload_canceled' => 'Carga cancelada',
        'dict_cancel_upload_confirmation' => '¿Seguro que quiere cancelar esta subida?',
        'dict_remove_file' => 'Eliminar archivo',
        'dictMaxFilesExceeded' => 'Has superado el máximo de archivos para subir. Por favor, elimine los archivos para poder subir más',
    ],

    'non_existant_wdpa' => [
        'error_message' => 'El ID del sitio de esta evaluación no existe',
        'wdpa_not_exist_anymore' => 'El ID del sitio (:site_id) asignado durante la evaluación ya no existe.',
        'assing_new_id' => 'Asignar un nuevo ID de sitio',
        'select_new_id' => 'Por favor, seleccione un nuevo ID de sitio para asignar a la evaluación.',
    ],

    'species' => [
        'species' => 'especie|especies',
        'common_names' => 'Nombres comunes',
        'taxonomy' => [
            'taxonomy' => 'Taxonomía',
            'domain' => 'Dominio',
            'kingdom' => 'Reino',
            'phylum' => 'Filo',
            'class' => 'Clase',
            'order' => 'Orden',
            'family' => 'Familia',
            'genus' => 'Género',
            'species' => 'Especies',
            'authority' => 'Autoridad',
        ],
        'links' => [
            'iucn_red_list' => 'Lista Roja de la UICN',
            'col' => 'Catálogo de la Vida',
        ],
    ],

];
