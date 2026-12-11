<?php

return [
    'student_activation' => [
        'ttl_minutes' => max(15, (int) env('STUDENT_ACTIVATION_TTL_MINUTES', 1440)),
    ],
    'teacher_activation' => [
        'ttl_minutes' => max(15, (int) env('TEACHER_ACTIVATION_TTL_MINUTES', 1440)),
    ],
    'guardian_activation' => [
        'ttl_minutes' => max(15, (int) env('GUARDIAN_ACTIVATION_TTL_MINUTES', 1440)),
    ],
    'attendance' => [
        'timezone' => 'Africa/Lagos',
        'enforcement_approved' => (bool) env('ATTENDANCE_ENFORCEMENT_APPROVED', false),
        'challenge_ttl_seconds' => max(30, min(300, (int) env('ATTENDANCE_CHALLENGE_TTL_SECONDS', 120))),
        'signed_timestamp_skew_seconds' => max(15, min(120, (int) env('ATTENDANCE_SIGNED_TIMESTAMP_SKEW_SECONDS', 60))),
    ],
    'examinations' => [
        'monitoring_stale_seconds' => max(30, min(600, (int) env('EXAM_MONITORING_STALE_SECONDS', 90))),
    ],
];
