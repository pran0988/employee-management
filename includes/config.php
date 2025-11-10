<?php

    define('DB_HOST', '127.0.0.1' );
    define('DB_NAME', 'employee_mgmt');
    define('DB_USER',  'root');
    define('DB_PASS', '');

define('BASE_URL', '/'); // If in subfolder change: '/employee-management/public/'



ini_set('display_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

   