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
        'api_token' => env('MONDAY_API_TOKEN', 'eyJhbGciOiJIUzI1NiJ9.eyJ0aWQiOjczNTYxODA4MSwiYWFpIjoxMSwidWlkIjo3ODE2NDU5OCwiaWFkIjoiMjAyNi0xMi0yM1QwNDo0NzoyNy40MzJaIiwicGVyIjoibWU6d3JpdGUiLCJhY3RpZCI6MzAzMTc0NjksInJnbiI6ImFwc2UyIn0.aJqfDwQJG82XO9gAqkcdjZvtPF2mcOKpjznV1RzXH88'),
        'board_id' => env('MONDAY_BOARD_ID', '5026862618'),
        'group_id' => env('MONDAY_GROUP_ID', 'group_mm1474yh'),
    ],

    'monday_career' => [
        'api_token' => env('MONDAY_API_TOKEN', 'eyJhbGciOiJIUzI1NiJ9.eyJ0aWQiOjczNTYxODA4MSwiYWFpIjoxMSwidWlkIjo3ODE2NDU5OCwiaWFkIjoiMjAyNi0xMi0yM1QwNDo0NzoyNy40MzJaIiwicGVyIjoibWU6d3JpdGUiLCJhY3RpZCI6MzAzMTc0NjksInJnbiI6ImFwc2UyIn0.aJqfDwQJG82XO9gAqkcdjZvtPF2mcOKpjznV1RzXH88'),
        'board_id' => env('MONDAY_CAREER_BOARD_ID', '5033026510'),
        'group_id' => env('MONDAY_CAREER_GROUP_ID', 'topics'),
        'notify_email' => env('CAREER_NOTIFY_EMAIL', env('MAIL_TO_ADDRESS', 'info@brandstoryacademy.com')),
        'columns' => [
            'phone' => 'phone_mm9xppjj',
            'email' => 'email_mm9x1ww7',
            'gender' => 'dropdown_mm9x48sr',
            'nationality' => 'country_mm9xyw0g',
            'resume_file' => 'file_mm9xm9bt',
            'additional_file' => 'file_mm9xpfbr',
            'date_of_birth' => 'date_mm9xxqht',
            'experience_years' => 'numeric_mm9xm3tg',
            'experience_months' => 'numeric_mm9xhxr9',
            'current_salary' => 'numeric_mm9x1xqh',
            'expected_salary' => 'numeric_mm9x7ntz',
            'available_to_join_days' => 'numeric_mm9xt2hn',
            'current_location' => 'text_mm9x8b5b',
            'experience_details' => 'long_text_mm9x2bmr',
            'education_details' => 'long_text_mm9x6nfq',
            'skills' => 'long_text_mm9x3nyx',
            'status' => 'color_mm9x62a3',
        ],
    ],

    'lead_notifications' => [
        'to' => env('MAIL_TO_ADDRESS', 'info@brandstoryacademy.com'),
        'cc' => array_filter(array_map('trim', explode(',', env('MAIL_CC_ADDRESSES', 'leads@brandstory.in,bala@brandstory.in,supriyo@brandstory.in')))),
    ],

];
