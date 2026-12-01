<?php

declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_auth();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$action = $id ? action_by_id($id) : null;
if (!$action) {
    flash('danger', 'A ação solicitada não foi encontrada.');
    redirect('acoes/index.php');
}
$offers = all_offers();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $errors = validate_action($_POST);
    $newUpload = [null, null];
    if (!$errors) {
        try {
            $newUpload = upload_file($_FILES['anexo'] ?? []);
            $removeAttachment = ($_POST['remover_anexo'] ?? '') === '1' || $newUpload[1] !== null;
            $original = $newUpload[0] ?? ($removeAttachment ? null : $action['anexo_original']);
            $stored = $newUpload[1] ?? ($removeAttachment ? null : $action['anexo_armazenado']);
            $stmt = db()->prepare('UPDATE acoes SET oferta_id = ?, titulo = ?, descricao = ?, responsavel = ?, prazo = ?, situacao = ?, anexo_original = ?, anexo_armazenado = ? WHERE id = ?');
            $stmt->execute([(int) $_POST['oferta_id'], trim($_POST['titulo']), trim($_POST['descricao']), trim($_POST['responsavel']), $_POST['prazo'], $_POST['situacao'], $original, $stored, $id]);
            if ($removeAttachment && $action['anexo_armazenado']) remove_stored_file($action['anexo_armazenado']);
            flash('success', 'Ação atualizada com sucesso.');
            redirect('acoes/visualizar.php?id=' . $id);
        } catch (Throwable $exception) {
            if ($newUpload[1]) remove_stored_file($newUpload[1]);
            $errors['anexo'] = $exception instanceof UploadException ? $exception->getMessage() : 'Não foi possível atualizar a ação.';
            if (!$exception instanceof UploadException) error_log($exception->getMessage());
        }
    }
}

$pageTitle = 'Editar ação';
$activePage = 'acoes';
require dirname(__DIR__) . '/includes/header.php';
?>
<section class="page-heading"><div><span class="section-kicker">Ação #<?= (int) $action['id'] ?></span><h2>Editar ação de acompanhamento</h2><p>Atualize os dados, mantenha, substitua ou remova o anexo.</p></div></section>
<section class="panel form-panel"><?php require __DIR__ . '/_form.php'; ?></section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>

