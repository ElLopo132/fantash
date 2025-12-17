<?php
date_default_timezone_set('America/Hermosillo');
setlocale(LC_TIME, 'es_MX.UTF-8', 'es_MX', 'esp', 'spanish');

define('DB_HOST', 'mysql-fanstash.alwaysdata.net');
define('DB_NAME', 'fanstash_fanstash'); 
define('DB_USER', 'fanstash');     
define('DB_PASS', 'r+P#ewR0b5');    

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec("SET NAMES utf8mb4");

    $now = new DateTime();
    $mins = $now->getOffset() / 60;
    $sgn = ($mins < 0 ? -1 : 1);
    $mins = abs($mins);
    $hrs = floor($mins / 60);
    $mins -= $hrs * 60;
    $offset = sprintf('%+d:%02d', $hrs*$sgn, $mins);
    $pdo->exec("SET time_zone='$offset'");
    
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>