<?php

declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}
verify_csrf();
$_SESSION = [];
if (!session_regenerate_id(true)) {
    session_destroy();
    redirect('login.php');
}
flash('success', 'Sua sessão foi encerrada com segurança.');
redirect('login.php');

