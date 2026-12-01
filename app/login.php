<?php

declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

if (is_authenticated()) redirect('dashboard.php');

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $login = trim((string) ($_POST['login'] ?? ''));
    $password = (string) ($_POST['senha'] ?? '');
    if ($login === '' || $password === '') {
        $error = 'Informe usuário e senha.';
    } else {
        $stmt = db()->prepare('SELECT id, nome, login, senha FROM usuarios WHERE login = ? LIMIT 1');
        $stmt->execute([$login]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['senha'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['user_name'] = $user['nome'];
            $_SESSION['user_login'] = $user['login'];
            flash('success', 'Bem-vindo ao Painel ENADE.');
            redirect('dashboard.php');
        }
        $error = 'Usuário ou senha inválidos.';
    }
}
$flashes = consume_flashes();
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Entrar — Painel ENADE</title>
    <link rel="icon" href="<?= e(url('assets/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= e(url('assets/vendor/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/app.css')) ?>">
</head>
<body class="login-body">
<main class="login-shell">
    <section class="login-brand">
        <div class="brand-mark" aria-hidden="true">UL</div>
        <p class="eyebrow">Universidade La Salle</p>
        <h1>Gestão por indicadores que orientam decisões.</h1>
        <p>Acompanhe os resultados do ENADE de Psicologia e Serviço Social no recorte R14.</p>
        <span class="recorte-pill">Grupo 05 · Recorte R14</span>
    </section>
    <section class="login-card">
        <div class="mobile-brand"><span class="brand-mark small">UL</span> Universidade La Salle</div>
        <p class="eyebrow text-primary">Painel ENADE</p>
        <h2>Acesse sua conta</h2>
        <p class="text-muted mb-4">Use as credenciais institucionais de demonstração.</p>
        <?php foreach ($flashes as $flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endforeach; ?>
        <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
        <form method="post" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <div class="mb-3"><label class="form-label" for="login">Usuário</label><input class="form-control form-control-lg" id="login" name="login" autocomplete="username" required autofocus value="<?= e($_POST['login'] ?? '') ?>"></div>
            <div class="mb-4"><label class="form-label" for="senha">Senha</label><input class="form-control form-control-lg" type="password" id="senha" name="senha" autocomplete="current-password" required></div>
            <button class="btn btn-primary btn-lg w-100" type="submit">Entrar no painel</button>
        </form>
        <p class="login-help">Ambiente acadêmico · Desenvolvimento para Web</p>
    </section>
</main>
</body>
</html>

