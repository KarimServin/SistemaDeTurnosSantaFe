<?php
// Simple boostrap para tests
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Autoloader.php';

$autoloader = new Autoloader();
$autoloader->registrar();
