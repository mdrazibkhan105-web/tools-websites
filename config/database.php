<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'tools_website');
define('SITE_URL', 'http://localhost/tools-website.test');
define('SITE_NAME', 'Tools');

function getDB() {
    static $conn = null;
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            error_log("DB Error: " . $conn->connect_error);
            die('Database connection failed. Please contact administrator.');
        }
        $conn->set_charset('utf8mb4');
    }
    return $conn;
}