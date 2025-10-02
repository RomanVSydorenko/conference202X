<?php
define('BASE_URL', 'http://localhost:8001/');
define('SITE_NAME', 'Conference Management System');
define('DB_HOST', 'localhost');
define('DB_NAME', 'conference202x');
define('DB_USER', 'dbuser');
define('DB_PASS', 'LhfrjybX_1234');

// Security
define('HASH_ALGORITHM', PASSWORD_DEFAULT);
define('HASH_COST', 12);

// Session settings
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 for HTTPS

session_start();

// Autoloader
spl_autoload_register(function ($class_name) {
    $directories = [
        __DIR__ . '/../app/Controllers/',
        __DIR__ . '/../app/Models/',
        __DIR__ . '/../includes/'
    ];
    
    foreach ($directories as $directory) {
        $file = $directory . $class_name . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});
?>