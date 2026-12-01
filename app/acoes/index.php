<?php

declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_auth();

$filterOffer = filter_input(INPUT_GET, 'oferta', FILTER_VALIDATE_INT);
$sql = 'SELECT a.*, o.curso, o.modalidade FROM acoes a JOIN ofertas o ON o.id = a.oferta_id';
$params = [];
if ($filterOffer) {
    $sql .= ' WHERE a.oferta_id = ?';
    $params[] = $filterOffer;
}
$sql .= ' ORDER BY a.prazo, a.id DESC';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$actions = $stmt->fetchAll();
$offers = all_offers();

$pageTitle = 'Ações de acompanhamento';
$activePage = 'acoes';
require dirname(__DIR__) . '/includes/header.php';
?>
<section class="page-heading"><div><span class="section-kicker">Gestão de ações</span><h2>Plano de acompanhamento</h2><p>As ações são vinculadas à oferta e permanecem disponíveis em todas as edições.</p></div><a class="btn btn-primary" href="<?= e(url('acoes/criar.php' . ($filterOffer ? '?oferta=' . $filterOffer : ''))) ?>">+ Cadastrar ação</a></section>
<section class="panel">
    <form method="get" class="row g-3 align-items-end mb-4"><div class="col-md-8"><label class="form-label" for="oferta">Filtrar por oferta</label><select class="form-select" id="oferta" name="oferta"><option value="">Todas as ofertas</option><?php foreach ($offers as $offer): ?><option value="<?= (int) $offer['id'] ?>"<?= selected($filterOffer, $offer['id']) ?>><?= e(course_label($offer['curso']) . ' — ' . $offer['modalidade']) ?></option><?php endforeach; ?></select></div><div class="col-md-4"><button class="btn btn-outline-primary w-100">Aplicar filtro</button></div></form>
    <div class="table-responsive"><table class="table align-middle action-table"><thead><tr><th>Título</th><th>Oferta</th><th>Responsável</th><th>Prazo</th><th>Situação</th><th>Anexo</th><th class="text-end">Ações</th></tr></thead><tbody>
    <?php if (!$actions): ?><tr><td colspan="7" class="text-center text-muted py-5">Nenhuma ação cadastrada.</td></tr><?php endif; ?>
    <?php foreach ($actions as $action): ?><tr><td><strong><?= e($action['titulo']) ?></strong></td><td><?= e(course_label($action['curso'])) ?><small><?= e($action['modalidade']) ?></small></td><td><?= e($action['responsavel']) ?></td><td><?= e(date('d/m/Y', strtotime($action['prazo']))) ?></td><td><span class="status-badge"><?= e($action['situacao']) ?></span></td><td><?= $action['anexo_original'] ? 'Sim' : 'Não' ?></td><td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="<?= e(url('acoes/visualizar.php?id=' . $action['id'])) ?>">Ver</a> <a class="btn btn-sm btn-outline-secondary" href="<?= e(url('acoes/editar.php?id=' . $action['id'])) ?>">Editar</a></td></tr><?php endforeach; ?>
    </tbody></table></div>
</section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>

