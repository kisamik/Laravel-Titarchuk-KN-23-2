<?php

return [
    // Email-адреси адміністраторів через кому (змінна ADMIN_EMAILS у .env)
    'admins' => array_filter(array_map('trim', explode(',', env('ADMIN_EMAILS', '')))),

    'priorities' => [
        'low' => 'Низький',
        'medium' => 'Середній',
        'high' => 'Високий',
    ],
];
