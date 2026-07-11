<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Google Drive Inventory Root Folder
    |--------------------------------------------------------------------------
    |
    | The Drive folder ID that is the root of all course inventory spreadsheets.
    | Vendor subfolders live directly under this folder. Loose config
    | spreadsheets at this level are ignored by discovery.
    |
    */
    'root_folder_id' => env('GOOGLE_DRIVE_INVENTORY_ROOT_FOLDER_ID', '1WQRM9WKN-xIZhI-VHECN4yeb6t7pwcRE'),

    /*
    |--------------------------------------------------------------------------
    | Worksheet Column Map
    |--------------------------------------------------------------------------
    |
    | The header column names used when scanning question worksheets.
    | These are the canonical keys read by WorksheetStatisticsService.
    |
    */
    'columns' => [
        'production_ready' => 'production_ready',
        'topic_concept_name' => 'topic_concept_name',
    ],

    /*
    |--------------------------------------------------------------------------
    | Production Ready Value
    |--------------------------------------------------------------------------
    |
    | When production_ready equals this string (exact match), the row is
    | considered "Ready" (and therefore importable if also mapped).
    |
    */
    'ready_value' => 'Yes',

    /*
    |--------------------------------------------------------------------------
    | Regeneration Prefix
    |--------------------------------------------------------------------------
    |
    | When production_ready starts with this string (case-sensitive), the
    | row is considered "Needs Regeneration" (validation ran and failed).
    |
    */
    'regenerate_prefix' => 'No',

    /*
    |--------------------------------------------------------------------------
    | Ontology Sheet Names
    |--------------------------------------------------------------------------
    |
    | Case-insensitive sheet titles that are classified as ontology worksheets.
    | Anything else with the question-header columns is a question worksheet;
    | everything else is ignored.
    |
    */
    'ontology_names' => [
        'exam_blueprint',
        'domains',
        'objectives',
        'topics',
        'concepts',
        'supporting_tasks',
    ],

    /*
    |--------------------------------------------------------------------------
    | Question Worksheet Markers
    |--------------------------------------------------------------------------
    |
    | A worksheet is classified as "question" if its header row contains
    | ALL of these column keys.
    |
    */
    'question_markers' => [
        'production_ready',
        'topic_concept_name',
    ],

    /*
    |--------------------------------------------------------------------------
    | Archived Title Patterns
    |--------------------------------------------------------------------------
    |
    | Titles matching these patterns default to is_active = false on
    | discovery so the dashboard shows current courses by default.
    |
    */
    'archived_patterns' => [
        '_OLD',
    ],

    /*
    |--------------------------------------------------------------------------
    | Year Suffix Pattern
    |--------------------------------------------------------------------------
    |
    | Titles ending with (YYYY) where YYYY is a 4-digit year are treated
    | as archived variants.
    |
    */
    'year_suffix_pattern' => '/\(\d{4}\)$/',

];
