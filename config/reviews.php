<?php

return [
    'submission_rate_limit' => (int) env('REVIEWS_PER_IP_PER_HOUR', 3),
    'submission_window_minutes' => 60,
    'mobile_cooldown_hours' => 24,
];
