<?php
$pageTitle = $pageTitle ?? 'Painel ENADE';
$activePage = $activePage ?? '';
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Painel ENADE — Universidade La Salle, recorte R14">
    <title><?= e($pageTitle) ?> — Painel ENADE</title>
    <link rel="icon" href="<?= e(url('assets/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= e(url('assets/vendor/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/app.css')) ?>">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand"><span class="brand-mark small">UL</span><div><strong>UNILASALLE</strong><small>Painel institucional</small></div></div>
        <nav class="sidebar-nav" aria-label="Navegação principal">
            <a class="<?= $activePage === 'dashboard' ? 'active' : '' ?>" href="<?= e(url('dashboard.php')) ?>"><span aria-hidden="true">▦</span> Painel ENADE</a>
            <a href="<?= e(url('dashboard.php#historico')) ?>"><span aria-hidden="true">▤</span> Resultados</a>
            <a class="<?= $activePage === 'acoes' ? 'active' : '' ?>" href="<?= e(url('acoes/index.php')) ?>"><span aria-hidden="true">✓</span> Ações de acompanhamento</a>
            <a href="<?= e(url('acoes/index.php')) ?>"><span aria-hidden="true">⌁</span> Anexos</a>
        </nav>
        <div class="sidebar-meta"><span>Grupo 05 · Recorte R14</span><strong>Psicologia e Serviço Social</strong><small>Base didática ENADE · 2015–2025</small></div>
    </aside>
    <div class="app-main">
        <header class="topbar">
            <button class="menu-button" type="button" data-sidebar-toggle aria-label="Abrir menu">☰</button>
            <div><p class="eyebrow">Gestão por indicadores</p><h1><?= e($pageTitle) ?></h1><small class="topbar-subtitle">Acompanhamento do desempenho por oferta de curso e edição</small></div>
            <div class="user-menu"><div class="user-avatar"><?= e(strtoupper(substr(current_user_name(), 0, 1))) ?></div><div><strong><?= e(current_user_name()) ?></strong><small>Usuário autenticado</small></div><form method="post" action="<?= e(url('logout.php')) ?>"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><button class="btn btn-sm btn-outline-secondary" type="submit">Sair</button></form></div>
        </header>
        <main class="content">
            <?php foreach (consume_flashes() as $flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert"><?= e($flash['message']) ?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button></div>
            <?php endforeach; ?>

