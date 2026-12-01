<?php

declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_auth();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$action = $id ? action_by_id($id) : null;
if (!$action || !$action['anexo_armazenado']) {
    http_response_code(404);
    exit('Anexo não encontrado.');
}
$path = dirname(__DIR__) . '/uploads/' . basename($action['anexo_armazenado']);
if (!is_file($path)) {
    http_response_code(404);
    exit('O arquivo associado não está disponível.');
}
$mime = (new finfo(FILEINFO_MIME_TYPE))->file($path) ?: 'application/octet-stream';
$safeName = str_replace(["\r", "\n", '"'], '', $action['anexo_original']);
header('X-Content-Type-Options: nosniff');
header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($path));
header('Content-Disposition: inline; filename="' . $safeName . '"; filename*=UTF-8\'\'' . rawurlencode($safeName));
readfile($path);
exit;

