<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/includes/bootstrap.php';

$csvPath = dirname(__DIR__) . '/materiais/datasets_enade_2015_2025/dados_por_recorte/R14_enade_2015_2025.csv';
if (!is_file($csvPath)) {
    fwrite(STDERR, "CSV R14 não encontrado em: {$csvPath}\n");
    exit(1);
}

$handle = fopen($csvPath, 'rb');
if ($handle === false) {
    fwrite(STDERR, "Não foi possível abrir o CSV R14.\n");
    exit(1);
}

$header = fgetcsv($handle, 0, ';');
if ($header === false) {
    fwrite(STDERR, "O CSV R14 não contém cabeçalho.\n");
    exit(1);
}
$header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]) ?? $header[0];

$csvRows = [];
while (($values = fgetcsv($handle, 0, ';')) !== false) {
    if ($values === [null] || $values === []) continue;
    if (count($values) !== count($header)) {
        fwrite(STDERR, 'Linha CSV com quantidade inesperada de colunas: ' . implode(';', $values) . "\n");
        exit(1);
    }
    $row = array_combine($header, $values);
    if ($row === false) exit(1);
    $csvRows[$row['oferta_id'] . '|' . $row['ano']] = $row;
}
fclose($handle);

$sql = <<<'SQL'
SELECT
    o.recorte_id,
    o.codigo_oferta AS oferta_id,
    o.curso,
    o.grau_academico,
    o.modalidade,
    r.ano,
    r.inscritos,
    r.participantes,
    r.participacao_pct,
    r.formacao_geral AS nota_bruta_formacao_geral,
    r.componente_especifico AS nota_bruta_componente_especifico,
    r.conceito_continuo AS conceito_enade_continuo,
    r.conceito_faixa AS conceito_enade_faixa,
    r.ponto_forte AS ponto_forte_sugerido,
    r.ponto_atencao AS ponto_atencao_sugerido,
    r.origem_dado,
    r.metodo_geracao,
    r.base_da_simulacao,
    r.anos_ancora,
    r.fonte_oficial,
    r.aviso
FROM resultados r
JOIN ofertas o ON o.id = r.oferta_id
WHERE o.recorte_id = 'R14'
ORDER BY o.codigo_oferta, r.ano
SQL;

$dbRows = [];
foreach (db()->query($sql)->fetchAll() as $row) {
    $dbRows[$row['oferta_id'] . '|' . $row['ano']] = $row;
}

$decimalFields = [
    'participacao_pct',
    'nota_bruta_formacao_geral',
    'nota_bruta_componente_especifico',
    'conceito_enade_continuo',
];
$integerFields = ['ano', 'inscritos', 'participantes'];
$fields = $header;
$errors = [];
$comparisons = 0;

$normalizeDecimal = static function (mixed $value): string {
    if ($value === null || $value === '') return '';
    $text = (string) $value;
    if (str_contains($text, '.')) $text = rtrim(rtrim($text, '0'), '.');
    return $text === '-0' ? '0' : $text;
};

foreach ($csvRows as $key => $csvRow) {
    if (!isset($dbRows[$key])) {
        $errors[] = "Registro ausente no banco: {$key}";
        continue;
    }
    foreach ($fields as $field) {
        $csvValue = $csvRow[$field] ?? '';
        $dbValue = $dbRows[$key][$field] ?? '';
        if (in_array($field, $decimalFields, true)) {
            $csvValue = $normalizeDecimal($csvValue);
            $dbValue = $normalizeDecimal($dbValue);
        } elseif (in_array($field, $integerFields, true)) {
            $csvValue = (string) (int) $csvValue;
            $dbValue = (string) (int) $dbValue;
        } else {
            $csvValue = (string) ($csvValue ?? '');
            $dbValue = (string) ($dbValue ?? '');
        }
        $comparisons++;
        if ($csvValue !== $dbValue) {
            $errors[] = "{$key} · {$field}: CSV=" . var_export($csvValue, true) . ' banco=' . var_export($dbValue, true);
        }
    }
}

foreach (array_diff_key($dbRows, $csvRows) as $key => $_row) {
    $errors[] = "Registro excedente no banco: {$key}";
}

if (count($csvRows) !== 22) $errors[] = 'O CSV deveria conter 22 registros; encontrados: ' . count($csvRows);
if (count($dbRows) !== 22) $errors[] = 'O banco deveria conter 22 registros R14; encontrados: ' . count($dbRows);

if ($errors !== []) {
    fwrite(STDERR, "RECONCILIAÇÃO FALHOU\n- " . implode("\n- ", $errors) . "\n");
    exit(1);
}

$official = count(array_filter($dbRows, static fn(array $row): bool => $row['origem_dado'] === 'OFICIAL_INEP'));
$simulated = count($dbRows) - $official;
echo "RECONCILIAÇÃO OK\n";
echo 'Registros: ' . count($dbRows) . "\n";
echo "Oficiais: {$official}\n";
echo "Simulados: {$simulated}\n";
echo "Campos comparados: {$comparisons}\n";

