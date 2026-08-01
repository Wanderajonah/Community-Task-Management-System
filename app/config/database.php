<?php
return [
    'host' => getenv('DB_HOST') ?: '127.0.0.1',
    'port' => getenv('DB_PORT') ?: '3307',
    'database' => getenv('DB_DATABASE') ?: 'ctms_banda',
    'username' => getenv('DB_USERNAME') ?: 'shell',
    'password' => getenv('DB_PASSWORD') ?: '',
    'charset' => 'utf8mb4',
    'unix_socket' => getenv('DB_SOCKET') ?: '/home/shell/Desktop/groupc/mysql_data/mysql.sock',
];
