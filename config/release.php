<?php

return [
    'public_only' => env('RELEASE_PUBLIC_ONLY', in_array(env('APP_ENV', 'production'), ['production', 'staging'], true)),
    'noindex' => env('RELEASE_NOINDEX', env('APP_ENV') === 'staging'),
];
