<?php

declare(strict_types=1);

final class UploadException extends RuntimeException
{
}

const ACTION_TITLE_MAX = 160;
const ACTION_RESPONSIBLE_MAX = 120;
const ACTION_DESCRIPTION_MAX_BYTES = 65535;

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    return app_config()['base_url'] . '/' . ltrim($path, '/');
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        exit('Sessão expirada ou requisição inválida. Volte à página anterior e tente novamente.');
    }
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function consume_flashes(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

function selected(mixed $value, mixed $expected): string
{
    return (string) $value === (string) $expected ? ' selected' : '';
}

function format_decimal(mixed $value, int $decimals = 2): string
{
    return $value === null || $value === '' ? 'Não informado' : number_format((float) $value, $decimals, ',', '.');
}

function participation(array $result): ?float
{
    if ($result['inscritos'] === null || (int) $result['inscritos'] === 0 || $result['participantes'] === null) {
        return null;
    }
    return ((int) $result['participantes'] / (int) $result['inscritos']) * 100;
}

function origin_label(string $origin): string
{
    return $origin === 'OFICIAL_INEP' ? 'Oficial Inep' : 'Simulado didático';
}

function origin_class(string $origin): string
{
    return $origin === 'OFICIAL_INEP' ? 'text-bg-success' : 'text-bg-warning';
}

function course_label(string $course): string
{
    return match ($course) {
        'PSICOLOGIA' => 'Psicologia',
        'SERVIÇO SOCIAL' => 'Serviço Social',
        default => $course,
    };
}

function acompanhamento(?float $conceito, ?float $participacao): array
{
    if ($conceito === null && $participacao === null) {
        return ['Sem indicadores', 'secondary', 'Não há valores suficientes para classificar o acompanhamento.'];
    }
    if (($conceito !== null && $conceito < 2.0) || ($participacao !== null && $participacao < 80)) {
        return ['Atenção prioritária', 'danger', 'Regra: conceito contínuo abaixo de 2,00 ou participação abaixo de 80%.'];
    }
    if (($conceito !== null && $conceito < 3.0) || ($participacao !== null && $participacao < 90)) {
        return ['Em acompanhamento', 'warning-emphasis', 'Regra: conceito abaixo de 3,00 ou participação abaixo de 90%.'];
    }
    return ['Acompanhamento regular', 'success', 'Regra: conceito igual ou superior a 3,00 e participação igual ou superior a 90%.'];
}

function action_post_too_large(): bool
{
    if ($_POST || $_FILES) {
        return false;
    }

    $limit = trim((string) ini_get('post_max_size'));
    $multiplier = match (strtolower(substr($limit, -1))) {
        'k' => 1024,
        'm' => 1024 ** 2,
        'g' => 1024 ** 3,
        default => 1,
    };
    $maxBytes = (int) $limit * $multiplier;
    return $maxBytes > 0 && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > $maxBytes;
}

function validate_action(array $input): array
{
    $errors = [];
    $title = trim(is_string($input['titulo'] ?? null) ? $input['titulo'] : '');
    $titleLength = preg_match_all('/./us', $title);
    if ($title === '') $errors['titulo'] = 'Informe o título.';
    elseif ($titleLength === false) $errors['titulo'] = 'Informe um título com texto válido.';
    elseif ($titleLength > ACTION_TITLE_MAX) $errors['titulo'] = 'O título deve ter no máximo ' . ACTION_TITLE_MAX . ' caracteres.';

    $description = trim(is_string($input['descricao'] ?? null) ? $input['descricao'] : '');
    if ($description === '') $errors['descricao'] = 'Informe a descrição.';
    elseif (strlen($description) > ACTION_DESCRIPTION_MAX_BYTES) $errors['descricao'] = 'A descrição deve ter no máximo 65.535 bytes.';
    elseif (preg_match('//u', $description) !== 1) $errors['descricao'] = 'Informe uma descrição com texto válido.';

    $responsible = trim(is_string($input['responsavel'] ?? null) ? $input['responsavel'] : '');
    $responsibleLength = preg_match_all('/./us', $responsible);
    if ($responsible === '') $errors['responsavel'] = 'Informe o responsável.';
    elseif ($responsibleLength === false) $errors['responsavel'] = 'Informe um responsável com texto válido.';
    elseif ($responsibleLength > ACTION_RESPONSIBLE_MAX) $errors['responsavel'] = 'O responsável deve ter no máximo ' . ACTION_RESPONSIBLE_MAX . ' caracteres.';

    $date = $input['prazo'] ?? '';
    if (!is_string($date) || !preg_match('/^([1-9][0-9]{3})-([0-9]{2})-([0-9]{2})$/D', $date, $parts)
        || !checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])) {
        $errors['prazo'] = 'Informe um prazo válido.';
    }
    if (!in_array($input['situacao'] ?? '', ['Planejada', 'Em andamento', 'Concluída'], true)) $errors['situacao'] = 'Selecione uma situação válida.';
    $offerId = filter_var($input['oferta_id'] ?? null, FILTER_VALIDATE_INT);
    if (!$offerId) {
        $errors['oferta_id'] = 'Selecione uma oferta.';
    } else {
        $stmt = db()->prepare('SELECT COUNT(*) FROM ofertas WHERE id = ?');
        $stmt->execute([$offerId]);
        if ((int) $stmt->fetchColumn() !== 1) $errors['oferta_id'] = 'A oferta selecionada não existe.';
    }
    return $errors;
}

function action_by_id(int $id): ?array
{
    $stmt = db()->prepare('SELECT a.*, o.curso, o.grau_academico, o.modalidade FROM acoes a JOIN ofertas o ON o.id = a.oferta_id WHERE a.id = ?');
    $stmt->execute([$id]);
    $action = $stmt->fetch();
    return $action ?: null;
}

function all_offers(): array
{
    return db()->query('SELECT * FROM ofertas ORDER BY curso')->fetchAll();
}

function upload_file(array $file): array
{
    $uploadError = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($uploadError === UPLOAD_ERR_NO_FILE) return [null, null];
    if (in_array($uploadError, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) throw new UploadException('O anexo deve ter no máximo 2 MiB.');
    if ($uploadError === UPLOAD_ERR_PARTIAL) throw new UploadException('O envio do anexo foi interrompido. Tente novamente.');
    if ($uploadError !== UPLOAD_ERR_OK) throw new UploadException('Falha no envio do arquivo. Tente novamente.');
    if (($file['size'] ?? 0) > 2 * 1024 * 1024) throw new UploadException('O anexo deve ter no máximo 2 MiB.');

    $original = basename((string) $file['name']);
    $extension = strtolower(pathinfo($original, PATHINFO_EXTENSION));
    $allowed = ['pdf' => 'application/pdf', 'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg'];
    if (!isset($allowed[$extension])) throw new UploadException('Formato inválido. Envie PDF, PNG, JPG ou JPEG.');

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file((string) $file['tmp_name']);
    if ($mime !== $allowed[$extension]) throw new UploadException('O conteúdo do arquivo não corresponde ao formato informado.');

    $stored = bin2hex(random_bytes(20)) . '.' . $extension;
    $destination = dirname(__DIR__) . '/uploads/' . $stored;
    if (!move_uploaded_file((string) $file['tmp_name'], $destination)) throw new UploadException('Não foi possível armazenar o anexo.');
    return [$original, $stored];
}

function remove_stored_file(?string $stored): void
{
    if (!$stored) return;
    $path = dirname(__DIR__) . '/uploads/' . basename($stored);
    if (is_file($path) && !unlink($path)) error_log('Não foi possível remover o anexo: ' . $path);
}

