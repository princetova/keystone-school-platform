<?php

return [
    'enabled' => env('ADMISSIONS_ENQUIRIES_ENABLED', false),
    'notification_email' => env('ADMISSIONS_NOTIFICATION_EMAIL', 'keystonebritish@gmail.com'),
    'minimum_form_seconds' => 2,
    'form_lifetime_seconds' => 7200,
    'whatsapp_numbers' => ['2348032200728', '2347072055517'],
    'whatsapp' => [
        // Current owner-approved flow; legacy API flags cannot activate it.
        'mode' => 'click_to_chat',
        'enabled' => env('ADMISSIONS_WHATSAPP_ENABLED', false),
        'access_token' => env('WHATSAPP_ACCESS_TOKEN'),
        'phone_number_id' => env('WHATSAPP_PHONE_NUMBER_ID'),
        'graph_version' => env('WHATSAPP_GRAPH_VERSION', 'v27.0'),
        'template' => env('WHATSAPP_ENQUIRY_DETAILS_TEMPLATE'),
        'language' => env('WHATSAPP_TEMPLATE_LANGUAGE', 'en_US'),
    ],
];
