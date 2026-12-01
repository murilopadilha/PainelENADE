#!/bin/sh
set -eu

PROJECT_NAME="DW_Grupo05_PainelENADE"
SCRIPT_DIR=$(CDPATH= cd -- "$(dirname -- "$0")" && pwd)
PROJECT_DIR=$(dirname "$SCRIPT_DIR")
OUTPUT="$PROJECT_DIR/${PROJECT_NAME}.zip"

BLOCKED=0
if grep -qi "pendente de disponibilização\|valores pendentes" "$PROJECT_DIR/banco/dados_iniciais.sql"; then
    echo "Empacotamento interrompido: reconcilie dados_iniciais.sql com o CSV R14 original."
    BLOCKED=1
fi
if grep -q "PENDENTE" "$PROJECT_DIR/docs/contribuicoes.txt"; then
    echo "Empacotamento interrompido: preencha as contribuicoes reais e gere o PDF novamente."
    BLOCKED=1
fi
if [ "$BLOCKED" -ne 0 ]; then
    exit 1
fi

TEMP_DIR=$(mktemp -d)
trap 'rm -rf "$TEMP_DIR"' EXIT INT TERM
mkdir "$TEMP_DIR/$PROJECT_NAME"

for item in README.md app banco docs; do
    cp -R "$PROJECT_DIR/$item" "$TEMP_DIR/$PROJECT_NAME/"
done

rm -f "$TEMP_DIR/$PROJECT_NAME/app/config/config.php"
find "$TEMP_DIR/$PROJECT_NAME" \( -name '.DS_Store' -o -name '*.log' -o -name '*.tmp' \) -type f -delete

rm -f "$OUTPUT"
(cd "$TEMP_DIR" && zip -q -r "$OUTPUT" "$PROJECT_NAME")
echo "Pacote criado em: $OUTPUT"

