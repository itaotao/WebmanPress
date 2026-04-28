<?php

$basePath = defined('BASE_PATH') ? BASE_PATH : dirname(__DIR__);
$supportBootstrap = $basePath . DIRECTORY_SEPARATOR . 'support' . DIRECTORY_SEPARATOR . 'bootstrap.php';

if (file_exists($supportBootstrap)) {
    require_once $supportBootstrap;
}
