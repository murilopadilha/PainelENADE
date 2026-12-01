<?php

declare(strict_types=1);

// Roteador para o servidor embutido do PHP. Impede acesso público direto aos
// uploads; os anexos devem ser entregues por acoes/anexo.php após autenticação.
$requestPath = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));

if ($requestPath === '/uploads' || str_starts_with($requestPath, '/uploads/')) {
    http_response_code(404);
    exit('Recurso não encontrado.');
}

$publicRoot = realpath(__DIR__);
$requestedFile = realpath(__DIR__ . $requestPath);
if ($publicRoot !== false && $requestedFile !== false && str_starts_with($requestedFile, $publicRoot . DIRECTORY_SEPARATOR) && is_file($requestedFile)) {
    return false;
}

require __DIR__ . '/index.php';

