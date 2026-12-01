<?php
// Update these values if your local MySQL setup uses a different username/password.
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3307');
define('DB_NAME', 'college_bus_tracking');
define('DB_USER', 'root');
define('DB_PASS', '');

define('APP_NAME', 'College Bus Tracking');

$script_name = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$base_path = rtrim(str_replace('\\', '/', dirname($script_name)), '/.');

if (preg_match('#/(admin|student|includes)$#', $base_path)) {
    $base_path = dirname($base_path);
}

if ($base_path === '/' || $base_path === '\\') {
    $base_path = '';
}

define('BASE_URL', $base_path);
?>
