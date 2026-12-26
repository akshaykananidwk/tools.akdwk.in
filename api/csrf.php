<?php
/** KRISHNA TOOLS — CSRF token for the tool APIs. Public pages carry no session; app.js asks here on first use. */
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/csrf.php';
$token = csrf_token();
header('Cache-Control: no-store');
json_out(['ok' => true, 'csrf' => $token]);
