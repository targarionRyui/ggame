<?php
declare(strict_types=1);

const DB_HOST = 'localhost';
const DB_NAME = 'ggame';
const DB_USER = 'root';
const DB_PASS = '';

define('SITE_NAME', 'GGAME');

$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
$baseDir = preg_replace('#/(api|pages|inc|config)$#', '', $scriptDir);
define('BASE_URL', $baseDir === '/' ? '' : rtrim((string) $baseDir, '/'));
