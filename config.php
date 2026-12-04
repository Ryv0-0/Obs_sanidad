<?php
require_once __DIR__ . '/config/config.php';

if (!function_exists('getDBConnection')) {
    function getDBConnection(): PDO
    {
        return db();
    }
}

if (!function_exists('setJSONHeaders')) {
    function setJSONHeaders(): void
    {
        if (!headers_sent()) {
            header('Content-Type: application/json; charset=utf-8');
        }
    }
}
