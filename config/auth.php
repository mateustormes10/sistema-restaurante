<?php

return [
    'session_lifetime' => (int) env('SESSION_LIFETIME', 7200),
    'jwt_secret' => env('JWT_SECRET', 'secret'),
    'password_algo' => PASSWORD_BCRYPT,
    'max_login_attempts' => 5,
    'lockout_minutes' => 15,
];
