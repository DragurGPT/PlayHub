<?php
// Basis-Konfiguration für die Admin-Umgebung
return [
    'db' => [
        'dsn' => 'sqlsrv:Server=localhost;Database=PlayHub',
        'user' => 'playhub_admin',
        'password' => 'CHANGE_ME',
    ],
    'security' => [
        'csrf_token' => bin2hex(random_bytes(16)),
    ],
];
