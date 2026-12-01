<?php

declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
require_auth();

$offers = all_offers();
$offerIds = array_map(static fn(array $offer): int => (int) $offer['id'], $offers);
$selectedOfferId = filter_input(INPUT_GET, 'oferta', FILTER_VALIDATE_INT) ?: ($offerIds[0] ?? 0);
if (!in_array($selectedOfferId, $offerIds, true)) $selectedOfferId = $offerIds[0] ?? 0;

$years = db()->query('SELECT DISTINCT ano FROM resultados ORDER BY ano DESC')->fetchAll(PDO::FETCH_COLUMN);
$requestedYear = filter_input(INPUT_GET, 'ano', FILTER_VALIDATE_INT);
if ($requestedYear) {
    $selectedYear = $requestedYear;
} else {
    $latestOfficialStmt = db()->prepare("SELECT MAX(ano) FROM resultados WHERE oferta_id = ? AND origem_dado = 'OFICIAL_INEP'");
    $latestOfficialStmt->execute([$selectedOfferId]);
    $selectedYear = (int) ($latestOfficialStmt->fetchColumn() ?: ($years[0] ?? date('Y')));
}
$officialOnly = ($_GET['somente_oficiais'] ?? '') === '1';

$offerStmt = db()->prepare('SELECT * FROM ofertas WHERE id = ?');
$offerStmt->execute([$selectedOfferId]);
$selectedOffer = $offerStmt->fetch();

$resultStmt = db()->prepare('SELECT * FROM resultados WHERE oferta_id = ? AND ano = ?');
$resultStmt->execute([$selectedOfferId, $selectedYear]);
$result = $resultStmt->fetch() ?: null;

$historySql = 'SELECT * FROM resultados WHERE oferta_id = ?' . ($officialOnly ? " AND origem_dado = 'OFICIAL_INEP'" : '') . ' ORDER BY ano';
$historyStmt = db()->prepare($historySql);
$historyStmt->execute([$selectedOfferId]);
$history = $historyStmt->fetchAll();

$actionsStmt = db()->prepare('SELECT * FROM acoes WHERE oferta_id = ? ORDER BY FIELD(situacao, \'Em andamento\', \'Planejada\', \'Concluída\'), prazo');
$actionsStmt->execute([$selectedOfferId]);
$actions = $actionsStmt->fetchAll();

$coverage = db()->query("SELECT (SELECT COUNT(*) FROM ofertas) AS ofertas, COUNT(*) AS resultados, MIN(ano) AS primeiro_ano, MAX(ano) AS ultimo_ano, SUM(origem_dado = 'OFICIAL_INEP') AS oficiais, SUM(origem_dado = 'SIMULADO_DIDATICO') AS simulados FROM resultados")->fetch();

$participation = $result ? participation($result) : null;
$status = acompanhamento(
    $result && $result['conceito_continuo'] !== null ? (float) $result['conceito_continuo'] : null,
    $participation
);
$chartData = array_map(static fn(array $row): array => [
    'ano' => (int) $row['ano'],
    'valor' => $row['conceito_continuo'] === null ? null : (float) $row['conceito_continuo'],
    'origem' => $row['origem_dado'],
], $history);
$historyCount = count($history);
$historyEmptyMessage = $officialOnly
    ? 'Nenhum resultado oficial disponível para esta oferta.'
    : 'Nenhum resultado disponível para esta oferta.';

$pageTitle = 'Painel ENADE';
$activePage = 'dashboard';
require __DIR__ . '/includes/header.php';
?>
<section class="panel filter-panel" aria-labelledby="filters-title">
    <h2 class="visually-hidden" id="filters-title">Filtros do painel</h2>
    <form class="row g-3 align-items-end" method="get">
        <?php if ($officialOnly): ?><input type="hidden" name="somente_oficiais" value="1"><?php endif; ?>
        <div class="col-lg-5"><label class="form-label" for="oferta">Oferta de curso</label><select class="form-select" id="oferta" name="oferta">
            <?php foreach ($offers as $offer): ?><option value="<?= (int) $offer['id'] ?>"<?= selected($selectedOfferId, $offer['id']) ?>><?= e(course_label($offer['curso']) . ' · ' . $offer['grau_academico'] . ' · ' . $offer['modalidade']) ?></option><?php endforeach; ?>
        </select></div>
        <div class="col-sm-6 col-lg-2"><label class="form-label" for="ano">Edição do ENADE</label><select class="form-select" id="ano" name="ano"><?php foreach ($years as $year): ?><option value="<?= (int) $year ?>"<?= selected($selectedYear, $year) ?>><?= (int) $year ?></option><?php endforeach; ?></select></div>
        <div class="col-sm-6 col-lg-3"><label class="form-label" for="recorte">Recorte do grupo</label><input class="form-control" id="recorte" value="R14 · Psicologia e Serviço Social" readonly></div>
        <div class="col-lg-2"><button class="btn btn-primary w-100" type="submit">Aplicar filtros</button></div>
    </form>
</section>

<?php if (!$result): ?>
    <section class="empty-state panel"><div class="empty-icon">∅</div><h3>Sem dados para esta oferta/edição.</h3><p>Escolha outra combinação nos filtros. Nenhum indicador fictício será exibido.</p></section>
<?php else: ?>
    <div class="result-context"><div><strong><?= e(course_label($selectedOffer['curso'])) ?></strong><span><?= e($selectedOffer['grau_academico'] . ' · ' . $selectedOffer['modalidade'] . ' · Edição ' . $selectedYear) ?></span></div><span id="result-origin" class="badge <?= e(origin_class($result['origem_dado'])) ?>" title="<?= e($result['metodo_geracao']) ?>"><?= e(origin_label($result['origem_dado'])) ?></span></div>
    <?php if ($result['origem_dado'] === 'SIMULADO_DIDATICO'): ?><div class="simulation-notice" role="note"><strong>Atenção:</strong> <?= e($result['aviso']) ?>. Método: <?= e(str_replace('_', ' ', $result['metodo_geracao'])) ?>; âncora: <?= e($result['anos_ancora']) ?>.</div><?php endif; ?>

    <section class="indicator-grid" aria-label="Indicadores principais" aria-describedby="result-origin">
        <article class="metric-card accent-blue"><div class="metric-label">Conceito ENADE</div><strong><?= e($result['conceito_faixa'] ?? 'Não informado') ?></strong><span>Faixa de 1 a 5 ou SC</span></article>
        <article class="metric-card accent-yellow"><div class="metric-label">Conceito contínuo</div><strong><?= e(format_decimal($result['conceito_continuo'], 4)) ?></strong><span>Escala de 0 a 5</span></article>
        <article class="metric-card accent-green"><div class="metric-label">Participação</div><strong><?= $participation === null ? 'Não informada' : e(format_decimal($participation, 2)) . '%' ?></strong><span><?= e((string) ($result['participantes'] ?? '—')) ?> participantes de <?= e((string) ($result['inscritos'] ?? '—')) ?> inscritos</span></article>
        <article class="metric-card accent-purple"><div class="metric-label">Situação</div><strong class="status-title text-<?= e($status[1]) ?>"><?= e($status[0]) ?></strong><span title="<?= e($status[2]) ?>"><?= e($status[2]) ?></span></article>
    </section>

<?php endif; ?>

<section class="insight-grid" id="historico">
    <article class="panel history-panel evolution-card">
        <div class="panel-heading history-heading"><div><span class="section-kicker">Série histórica</span><h3>Evolução do conceito contínuo</h3></div></div>
        <form method="get" class="official-filter">
            <input type="hidden" name="oferta" value="<?= (int) $selectedOfferId ?>">
            <input type="hidden" name="ano" value="<?= (int) $selectedYear ?>">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="somente_oficiais" value="1" id="officialOnly" aria-describedby="history-filter-scope"<?= $officialOnly ? ' checked' : '' ?> onchange="this.form.submit()">
                <label class="form-check-label" for="officialOnly">Exibir somente resultados oficiais no histórico</label>
            </div>
            <div id="history-filter-scope" class="form-text">Afeta apenas a tabela e o gráfico. Os indicadores continuam mostrando a edição selecionada.</div>
            <noscript><button type="submit" class="btn btn-sm btn-outline-primary mt-2">Aplicar ao histórico</button></noscript>
        </form>
        <?php if ($historyCount === 1): ?><div class="limited-series-note">Série histórica limitada a uma edição.</div><?php endif; ?>
        <?php if ($historyCount === 0): ?>
            <div class="empty-inline"><?= e($historyEmptyMessage) ?></div>
        <?php else: ?>
            <div id="historyChart" class="history-chart" data-series="<?= e(json_encode($chartData)) ?>"></div>
            <div id="chart-legend" class="chart-legend">
                <span><i class="dot official" aria-hidden="true"></i> Oficial Inep</span>
                <span><i class="dot simulated" aria-hidden="true"></i> Simulado didático</span>
                <span><i class="chart-dashed-key" aria-hidden="true"></i> Trecho com simulação</span>
            </div>
        <?php endif; ?>
    </article>

    <?php if ($result): ?>
        <article class="panel performance-card">
            <div class="panel-heading"><div><span class="section-kicker">Notas brutas</span><h3>Desempenho</h3></div><span class="scale-label">Escala 0–100</span></div>
            <?php $fg = $result['formacao_geral']; $ce = $result['componente_especifico']; ?>
            <div class="performance-item"><div><span id="fg-label">Formação Geral</span><strong><?= e(format_decimal($fg)) ?></strong></div><?php if ($fg !== null): ?><div class="progress" role="progressbar" aria-labelledby="fg-label" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= e($fg) ?>"><div class="progress-bar bg-success" style="width:<?= e($fg) ?>%"></div></div><?php endif; ?></div>
            <div class="performance-item"><div><span id="ce-label">Componente Específico</span><strong><?= e(format_decimal($ce)) ?></strong></div><?php if ($ce !== null): ?><div class="progress" role="progressbar" aria-labelledby="ce-label" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= e($ce) ?>"><div class="progress-bar bg-primary" style="width:<?= e($ce) ?>%"></div></div><?php endif; ?></div>
            <div class="difference-box"><?php if ($fg !== null && $ce !== null): $difference = (float) $fg - (float) $ce; ?><span>Leitura dos componentes</span><strong><?= e(format_decimal(abs($difference))) ?> pontos de diferença</strong><small><?= $difference > 0 ? 'Formação Geral está acima do Componente Específico.' : ($difference < 0 ? 'Componente Específico está acima da Formação Geral.' : 'Os componentes têm o mesmo valor.') ?></small><?php endif; ?></div>
        </article>
        <article class="panel synthesis-card">
            <div class="panel-heading"><div><span class="section-kicker">Observações do dataset</span><h3>Síntese dos indicadores</h3></div><span class="badge <?= e(origin_class($result['origem_dado'])) ?>"><?= e(origin_label($result['origem_dado'])) ?></span></div>
            <div class="insight positive"><span class="insight-icon">✓</span><div><strong>Ponto forte</strong><p><?= e($result['ponto_forte']) ?></p></div></div>
            <div class="insight attention"><span class="insight-icon">!</span><div><strong>Ponto de atenção</strong><p><?= e($result['ponto_atencao']) ?></p></div></div>
        </article>
    <?php endif; ?>
</section>

<section class="panel history-table-panel">
    <div class="panel-heading"><div><span class="section-kicker"><?= $officialOnly ? 'Resultados oficiais' : 'Todos os resultados disponíveis' ?></span><h3>Histórico da oferta</h3></div><span class="badge text-bg-light"><?= $historyCount === 1 ? '1 registro' : $historyCount . ' registros' ?></span></div>
    <div class="table-responsive"><table class="table align-middle history-table"><thead><tr><th>Ano</th><th>Conceito contínuo</th><th>Faixa</th><th>Formação Geral</th><th>Comp. Específico</th><th>Participação</th><th>Origem</th></tr></thead><tbody>
        <?php if (!$history): ?><tr><td colspan="7" class="text-center text-muted py-4"><?= e($historyEmptyMessage) ?></td></tr><?php endif; ?>
        <?php foreach ($history as $row): $rowParticipation = participation($row); ?><tr class="<?= $row['origem_dado'] === 'OFICIAL_INEP' ? 'official-row' : '' ?>"><td><strong><?= (int) $row['ano'] ?></strong></td><td><?= e(format_decimal($row['conceito_continuo'], 4)) ?></td><td><?= e($row['conceito_faixa'] ?? 'Não informado') ?></td><td><?= e(format_decimal($row['formacao_geral'])) ?></td><td><?= e(format_decimal($row['componente_especifico'])) ?></td><td><?= $rowParticipation === null ? 'Não informada' : e(format_decimal($rowParticipation)) . '%' ?></td><td><span class="badge <?= e(origin_class($row['origem_dado'])) ?>"><?= e(origin_label($row['origem_dado'])) ?></span></td></tr><?php endforeach; ?>
    </tbody></table></div>
</section>

<section class="bottom-grid">
    <article class="panel actions-preview" id="acoes">
        <div class="panel-heading"><div><span class="section-kicker">CRUD vinculado à oferta</span><h3>Ações de acompanhamento</h3></div><a class="btn btn-sm btn-primary" href="<?= e(url('acoes/criar.php?oferta=' . $selectedOfferId)) ?>">+ Nova ação</a></div>
        <?php if (!$actions): ?><div class="empty-inline">Nenhuma ação cadastrada para esta oferta.</div><?php else: ?><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Ação</th><th>Responsável</th><th>Prazo</th><th>Situação</th><th>Anexo</th><th></th></tr></thead><tbody><?php foreach ($actions as $action): ?><tr><td><strong><?= e($action['titulo']) ?></strong></td><td><?= e($action['responsavel']) ?></td><td><?= e(date('d/m/Y', strtotime($action['prazo']))) ?></td><td><span class="status-badge"><?= e($action['situacao']) ?></span></td><td><?= e($action['anexo_original'] ?: '—') ?></td><td><a class="btn btn-sm btn-link" href="<?= e(url('acoes/visualizar.php?id=' . $action['id'])) ?>">Ver</a></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
    </article>
    <article class="panel coverage-section"><div class="coverage-title"><span class="section-kicker">Base disponível</span><h3>Cobertura do recorte</h3><p>Ofertas e registros disponíveis no banco.</p></div><div class="coverage-grid"><div><span>Ofertas</span><strong><?= (int) $coverage['ofertas'] ?></strong></div><div><span>Resultados</span><strong><?= (int) $coverage['resultados'] ?></strong></div><div><span>Primeiro ano</span><strong><?= e($coverage['primeiro_ano']) ?></strong></div><div><span>Último ano</span><strong><?= e($coverage['ultimo_ano']) ?></strong></div><div><span>Oficiais</span><strong><?= (int) $coverage['oficiais'] ?></strong></div><div><span>Simulados</span><strong><?= (int) $coverage['simulados'] ?></strong></div></div><div class="coverage-note">Serviço Social possui somente um resultado oficial; a série histórica oficial é limitada.</div></article>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

