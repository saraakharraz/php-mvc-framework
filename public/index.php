<?php
define('DS', DIRECTORY_SEPARATOR);
define('ROOT', dirname(dirname(__FILE__)));

// Handle static files
if (preg_match('/\.(?:png|jpg|jpeg|gif|css|js)$/', $_SERVER["REQUEST_URI"])) {
    return false;
}

// Extract URL from REQUEST_URI
$url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$url = ltrim($url, '/');

// Default to viewall
$_GET['url'] = $url ?: 'items/viewall';

require_once(ROOT . DS . 'library' . DS . 'bootstrap.php');
?>