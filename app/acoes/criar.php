<?php

declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_auth();

$offers = all_offers();
$defaultOffer = filter_input(INPUT_GET, 'oferta', FILTER_VALIDATE_INT) ?: '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $errors = validate_action($_POST);
    $uploaded = [null, null];
    if (!$errors) {
        try {
            $uploaded = upload_file($_FILES['anexo'] ?? []);
            $stmt = db()->prepare('INSERT INTO acoes (oferta_id, titulo, descricao, responsavel, prazo, situacao, anexo_original, anexo_armazenado) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([(int) $_POST['oferta_id'], trim($_POST['titulo']), trim($_POST['descricao']), trim($_POST['responsavel']), $_POST['prazo'], $_POST['situacao'], $uploaded[0], $uploaded[1]]);
            $id = (int) db()->lastInsertId();
            flash('success', 'Ação cadastrada com sucesso.');
            redirect('acoes/visualizar.php?id=' . $id);
        } catch (Throwable $exception) {
            if ($uploaded[1]) remove_stored_file($uploaded[1]);
            $errors['anexo'] = $exception instanceof UploadException ? $exception->getMessage() : 'Não foi possível cadastrar a ação.';
            if (!$exception instanceof UploadException) error_log($exception->getMessage());
        }
    }
}

$pageTitle = 'Cadastrar ação';
$activePage = 'acoes';
require dirname(__DIR__) . '/includes/header.php';
?>
<section class="page-heading"><div><span class="section-kicker">Nova ação</span><h2>Cadastrar ação de acompanhamento</h2><p>Registre uma atividade vinculada a uma das ofertas do recorte R14.</p></div></section>
<section class="panel form-panel"><?php require __DIR__ . '/_form.php'; ?></section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>

