#!/bin/sh
set -eu

GROUP_NUMBER=${1-05}
case "$GROUP_NUMBER" in
    [0-9][0-9]) ;;
    *) echo "Uso: $0 [número do grupo com dois dígitos]" >&2; exit 1 ;;
esac
if [ "$#" -gt 1 ]; then
    echo "Uso: $0 [número do grupo com dois dígitos]" >&2
    exit 1
fi

PROJECT_NAME="DW_Grupo${GROUP_NUMBER}_PainelENADE"
SCRIPT_DIR=$(CDPATH= cd -- "$(dirname -- "$0")" && pwd)
PROJECT_DIR=$(dirname "$SCRIPT_DIR")
OUTPUT="$PROJECT_DIR/${PROJECT_NAME}.zip"

if grep -Eiq 'pendente de disponibilização|valores pendentes' "$PROJECT_DIR/banco/dados_iniciais.sql"; then
    echo "Empacotamento interrompido: reconcilie dados_iniciais.sql com o CSV R14 original." >&2
    exit 1
fi
CONTRIBUTIONS_TEXT="$PROJECT_DIR/docs/contribuicoes.txt"
CONTRIBUTIONS_PDF="$PROJECT_DIR/docs/contribuicoes.pdf"
if [ ! -s "$CONTRIBUTIONS_TEXT" ] || grep -qi 'PENDENTE' "$CONTRIBUTIONS_TEXT"; then
    echo "Empacotamento interrompido: preencha as contribuições reais e gere o PDF novamente." >&2
    exit 1
fi
if [ ! -s "$CONTRIBUTIONS_PDF" ] ||
    [ "$(head -c 5 "$CONTRIBUTIONS_PDF")" != '%PDF-' ] ||
    [ "$CONTRIBUTIONS_TEXT" -nt "$CONTRIBUTIONS_PDF" ]; then
    echo "Empacotamento interrompido: gere o PDF de contribuições a partir do texto atualizado." >&2
    exit 1
fi

TEMP_DIR=$(mktemp -d)
trap 'rm -rf "$TEMP_DIR"' EXIT
trap 'exit 1' HUP INT TERM
STAGING="$TEMP_DIR/$PROJECT_NAME"

# Inclua apenas o código, os assets e os documentos necessários à entrega.
while IFS= read -r item; do
    mkdir -p "$STAGING/$(dirname "$item")"
    cp "$PROJECT_DIR/$item" "$STAGING/$item"
done <<'FILES'
README.md
app/index.php
app/login.php
app/logout.php
app/dashboard.php
app/router.php
app/config/config.example.php
app/config/database.php
app/includes/auth.php
app/includes/bootstrap.php
app/includes/functions.php
app/includes/header.php
app/includes/footer.php
app/acoes/_form.php
app/acoes/anexo.php
app/acoes/criar.php
app/acoes/editar.php
app/acoes/excluir.php
app/acoes/index.php
app/acoes/visualizar.php
app/assets/css/app.css
app/assets/js/app.js
app/assets/vendor/bootstrap.min.css
app/assets/vendor/bootstrap.bundle.min.js
app/assets/favicon.svg
app/uploads/.htaccess
app/uploads/index.php
banco/estrutura.sql
banco/dados_iniciais.sql
docs/contribuicoes.pdf
FILES

DEMO_ATTACHMENT="exemplo-plano-acompanhamento.pdf"
cp "$PROJECT_DIR/materiais/anexos/$DEMO_ATTACHMENT" "$STAGING/app/uploads/$DEMO_ATTACHMENT"

(cd "$TEMP_DIR" && zip -X -q -r "${PROJECT_NAME}.zip" "$PROJECT_NAME")
mv -f "$TEMP_DIR/${PROJECT_NAME}.zip" "$OUTPUT"
echo "Pacote criado em: $OUTPUT"

