<?php

declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_auth();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$action = $id ? action_by_id($id) : null;
if (!$action) {
    http_response_code(404);
    flash('danger', 'A ação solicitada não foi encontrada.');
    redirect('acoes/index.php');
}

$pageTitle = 'Detalhes da ação';
$activePage = 'acoes';
require dirname(__DIR__) . '/includes/header.php';
?>
<section class="page-heading"><div><span class="section-kicker">Ação #<?= (int) $action['id'] ?></span><h2><?= e($action['titulo']) ?></h2><p><?= e(course_label($action['curso']) . ' · ' . $action['modalidade']) ?></p></div><div class="d-flex gap-2"><a class="btn btn-outline-secondary" href="<?= e(url('acoes/index.php')) ?>">Voltar</a><a class="btn btn-primary" href="<?= e(url('acoes/editar.php?id=' . $action['id'])) ?>">Editar</a></div></section>
<section class="detail-grid">
    <article class="panel action-detail"><div class="detail-description"><span class="section-kicker">Descrição</span><p><?= nl2br(e($action['descricao'])) ?></p></div><dl><div><dt>Responsável</dt><dd><?= e($action['responsavel']) ?></dd></div><div><dt>Prazo</dt><dd><?= e(date('d/m/Y', strtotime($action['prazo']))) ?></dd></div><div><dt>Situação</dt><dd><span class="status-badge"><?= e($action['situacao']) ?></span></dd></div><div><dt>Oferta</dt><dd><?= e(course_label($action['curso']) . ' — ' . $action['grau_academico'] . ' — ' . $action['modalidade']) ?></dd></div></dl></article>
    <aside class="panel attachment-card"><span class="section-kicker">Anexo</span><?php if ($action['anexo_original']): ?><div class="file-icon">PDF/IMG</div><strong><?= e($action['anexo_original']) ?></strong><p>O arquivo é entregue por uma rota autenticada.</p><a class="btn btn-outline-primary w-100" href="<?= e(url('acoes/anexo.php?id=' . $action['id'])) ?>" target="_blank">Abrir ou baixar</a><?php else: ?><div class="empty-inline">Esta ação não possui anexo.</div><?php endif; ?></aside>
</section>
<section class="danger-zone panel"><div><strong>Excluir ação</strong><p>A exclusão também removerá o anexo físico associado, quando existir.</p></div><form method="post" action="<?= e(url('acoes/excluir.php')) ?>" data-confirm-delete><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int) $action['id'] ?>"><button class="btn btn-outline-danger" type="submit">Excluir ação</button></form></section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>

