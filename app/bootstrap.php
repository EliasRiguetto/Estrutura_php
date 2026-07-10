<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

define('BASE_URL', '/php/_default/public');
require BASE_PATH . '/vendor/autoload.php';

use App\Database\Database;

$db = Database::getConnection();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('America/Sao_Paulo');