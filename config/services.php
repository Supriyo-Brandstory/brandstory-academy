<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'recaptcha' => [
        'site_key' => env('RECAPTCHA_SITE_KEY'),
        'secret_key' => env('RECAPTCHA_SECRET_KEY'),
    ],

    'monday' => [
        'api_token' => env('MONDAY_API_TOKEN', 'eyJhbGciOiJIUzI1NiJ9.eyJ0aWQiOjczMjczNzIxNCwiYWFpIjoxMSwidWlkIjo3ODE2NDU5OCwiaWFkIjoiMjAyNi0xMi0xNFQwNjoyMjozMS4wMDBaIiwicGVyIjoibWU6d3JpdGUiLCJhY3RpZCI6MzAzMTc0NjksInJnbiI6ImFwc2UyIn0.uUhy7L_4-wfFLChK_1NVbqzCwsEcXqMlYpj0TaMDcCI'),
        'board_id' => env('MONDAY_BOARD_ID', '5026862618'),
        'group_id' => env('MONDAY_GROUP_ID', 'group_mm1474yh'),
    ],

    'monday_career' => [
        'api_token' => env('MONDAY_API_TOKEN', 'eyJhbGciOiJIUzI1NiJ9.eyJ0aWQiOjczMjczNzIxNCwiYWFpIjoxMSwidWlkIjo3ODE2NDU5OCwiaWFkIjoiMjAyNi0xMi0xNFQwNjoyMjozMS4wMDBaIiwicGVyIjoibWU6d3JpdGUiLCJhY3RpZCI6MzAzMTc0NjksInJnbiI6ImFwc2UyIn0.uUhy7L_4-wfFLChK_1NVbqzCwsEcXqMlYpj0TaMDcCI'),
        'board_id' => env('MONDAY_CAREER_BOARD_ID'),
        'group_id' => env('MONDAY_CAREER_GROUP_ID'),
        'notify_email' => env('CAREER_NOTIFY_EMAIL', env('MAIL_TO_ADDRESS', 'info@brandstoryacademy.com')),
        // Column IDs will be populated once the Monday.com Career Board ID is provided
        'columns' => [
            'status' => env('MONDAY_CAREER_COL_STATUS'),
            'email' => env('MONDAY_CAREER_COL_EMAIL'),
            'phone' => env('MONDAY_CAREER_COL_PHONE'),
            'nationality' => env('MONDAY_CAREER_COL_NATIONALITY'),
            'position' => env('MONDAY_CAREER_COL_POSITION'),
            'experience' => env('MONDAY_CAREER_COL_EXPERIENCE'),
            'current_company' => env('MONDAY_CAREER_COL_COMPANY'),
            'notice_period' => env('MONDAY_CAREER_COL_NOTICE'),
            'portfolio_url' => env('MONDAY_CAREER_COL_PORTFOLIO'),
            'cover_letter' => env('MONDAY_CAREER_COL_COVER_LETTER'),
            'resume_file' => env('MONDAY_CAREER_COL_RESUME'),
            'additional_file' => env('MONDAY_CAREER_COL_ADDITIONAL_FILE'),
            'applied_date' => env('MONDAY_CAREER_COL_DATE'),
        ],
    ],

    'lead_notifications' => [
        'to' => env('MAIL_TO_ADDRESS', 'info@brandstoryacademy.com'),
        'cc' => array_filter(array_map('trim', explode(',', env('MAIL_CC_ADDRESSES', 'leads@brandstory.in,bala@brandstory.in,supriyo@brandstory.in')))),
    ],

];
