<?php

declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
redirect(is_authenticated() ? 'dashboard.php' : 'login.php');

