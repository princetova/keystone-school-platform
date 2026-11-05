<?php

return [
    'student_activation' => [
        'ttl_minutes' => max(15, (int) env('STUDENT_ACTIVATION_TTL_MINUTES', 1440)),
    ],
    'teacher_activation' => [
        'ttl_minutes' => max(15, (int) env('TEACHER_ACTIVATION_TTL_MINUTES', 1440)),
    ],
];
