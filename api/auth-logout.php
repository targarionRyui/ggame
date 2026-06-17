<?php
declare(strict_types=1);

require_once __DIR__ . '/../inc/bootstrap.php';

require_csrf();
unset($_SESSION['user']);
session_regenerate_id(true);

json_response(['ok' => true]);

