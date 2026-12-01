<?php

declare(strict_types=1);

function is_authenticated(): bool
{
    return isset($_SESSION['user_id']) && is_int($_SESSION['user_id']);
}

function require_auth(): void
{
    if (!is_authenticated()) {
        flash('warning', 'Faça login para acessar o Painel ENADE.');
        redirect('login.php');
    }
}

function current_user_name(): string
{
    return (string) ($_SESSION['user_name'] ?? 'Usuário');
}

