<?php

declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_auth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}
verify_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$action = $id ? action_by_id($id) : null;
if (!$action) {
    flash('danger', 'A ação solicitada não foi encontrada.');
    redirect('acoes/index.php');
}

try {
    db()->beginTransaction();
    $stmt = db()->prepare('DELETE FROM acoes WHERE id = ?');
    $stmt->execute([$id]);
    db()->commit();
    remove_stored_file($action['anexo_armazenado']);
    flash('success', 'Ação e anexo associado excluídos com sucesso.');
} catch (Throwable $exception) {
    if (db()->inTransaction()) db()->rollBack();
    error_log($exception->getMessage());
    flash('danger', 'Não foi possível excluir a ação. Nenhum arquivo foi removido.');
}
redirect('acoes/index.php');

