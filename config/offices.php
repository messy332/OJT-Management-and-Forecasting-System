<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Available OJT Offices
    |--------------------------------------------------------------------------
    |
    | This configuration defines all available offices where students can
    | be assigned for their OJT. Add new offices here when they become
    | available for OJT assignments.
    |
    */

    'available_offices' => [
        'MIS Office',
        'HR Office', 
        'Finance Office',
        'Academic Office',
        'Registrar Office',
        'Library',
        'IT Department',
        
        // Add new offices below this line:
        // 'Marketing Office',
        // 'Research Office',
        // 'Student Affairs',
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Office
    |--------------------------------------------------------------------------
    |
    | The default office to assign if no specific office is provided.
    |
    */

    'default_office' => 'MIS Office',
];