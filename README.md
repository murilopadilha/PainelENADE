# Painel ENADE (Grupo 05)

Projeto da disciplina de Desenvolvimento para Web da Universidade La Salle. O painel permite consultar indicadores do ENADE por curso e edição e acompanhar ações de melhoria de cada oferta.

O grupo é formado por Gustavo Silveira, Victor Deckmann, Murilo Padilha e Gabriel Mello.

## Recorte e dados

O recorte R14 reúne duas ofertas.

- Psicologia (O27), bacharelado presencial.
- Serviço Social (O29), bacharelado a distância.

O enunciado menciona a base oficial de 2014 a 2023. Para o R14, usamos a base didática de 2015 a 2025 que o professor disponibilizou. São 22 registros, 11 por oferta, com 4 resultados oficiais do Inep e 18 simulados.

O painel identifica a origem de cada resultado. A opção de exibir apenas resultados oficiais filtra a tabela e o gráfico do histórico. Os indicadores e a síntese continuam mostrando a edição selecionada. A participação é calculada por `participantes / inscritos × 100` e fica indisponível quando não há inscritos.

Depois de entrar, é possível cadastrar, consultar, editar e excluir ações de acompanhamento. Cada ação está ligada à oferta e pode ter um anexo.

## Tecnologias e pré-requisitos

O projeto usa HTML, CSS, Bootstrap 5.3.3, JavaScript e PHP com PDO. O Bootstrap já está incluído em `app/assets/`.

- PHP 8.1 ou superior com `PDO`, `pdo_mysql` e `fileinfo`. Confira com `php -v` e `php -m`.
- MySQL 8.0.16 ou superior na série 8, ou MariaDB 10.4 ou superior, com o cliente de linha de comando.
- Navegador moderno.

### macOS com Apple Silicon

Use estes comandos se você já tem o [Homebrew](https://brew.sh/).

```bash
brew install php mysql
brew services start mysql
php -v
mysql --version
```

### Ubuntu ou Debian com MariaDB

```bash
sudo apt update
sudo apt install php-cli php-mysql mariadb-server
```

No Windows, você pode usar o XAMPP ou instalar o PHP e o banco separadamente.

## Instalação e execução

Rode os comandos a partir da pasta que contém este README e use um banco dedicado ao projeto. Com MariaDB, troque `mysql` por `mariadb`. Se a conta administrativa do MariaDB usar a autenticação do sistema, use `sudo mariadb` nos passos administrativos.

1. Crie o banco `painel_enade` e suas tabelas.

   ```bash
   mysql -u root -p < banco/estrutura.sql
   ```

2. Abra o cliente como administrador com `mysql -u root -p`. Troque a senha de exemplo pela que você vai usar e execute o SQL.

   ```sql
   CREATE USER 'painel_enade'@'localhost' IDENTIFIED BY 'escolha-uma-senha-local';
   GRANT SELECT, INSERT, UPDATE, DELETE ON painel_enade.* TO 'painel_enade'@'localhost';
   ```

3. Carregue as ofertas, os resultados, a conta de demonstração e as ações de exemplo.

   ```bash
   mysql -u painel_enade -p painel_enade < banco/dados_iniciais.sql
   ```

4. Copie a configuração de exemplo.

   ```bash
   cp app/config/config.example.php app/config/config.php
   ```

   Edite `app/config/config.php` e informe a senha escolhida no passo 2. A configuração padrão usa host `127.0.0.1`, porta `3306` e `painel_enade` como nome do banco e do usuário. Esse arquivo fica apenas na sua máquina.

   Para configurar o projeto sem criar esse arquivo, use as variáveis `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD` e `APP_BASE_URL`.

5. Inicie o servidor embutido do PHP.

   ```bash
   php -d display_errors=0 -d log_errors=1 -d upload_max_filesize=2M -d post_max_size=8M \
     -S 127.0.0.1:8000 -t app app/router.php
   ```

6. Acesse [http://127.0.0.1:8000](http://127.0.0.1:8000).

### Conta de demonstração

- Usuário `demo`
- Senha `Enade@2026`

### Conferir a carga do banco

```sql
SELECT COUNT(*) AS ofertas FROM ofertas;                           -- esperado: 2
SELECT COUNT(*) AS resultados FROM resultados;                     -- esperado: 22
SELECT origem_dado, COUNT(*) FROM resultados GROUP BY origem_dado; -- 4 oficiais, 18 simulados
SELECT o.codigo_oferta, r.* FROM resultados r JOIN ofertas o ON o.id = r.oferta_id ORDER BY o.id, r.ano;
```

## Anexos

O sistema aceita PDF, PNG, JPG e JPEG de até 2 MiB (2.097.152 bytes) e confere a extensão e o tipo do arquivo no servidor. Esse limite segue as páginas 4 e 7 do enunciado. A página 2 menciona 5 MB.

O PHP precisa de permissão de escrita em `app/uploads/`. Os anexos são abertos pelo detalhe da ação após o login, pela rota `acoes/anexo.php`. O servidor embutido bloqueia o acesso direto. Em Apache, use a regra `.htaccess` incluída na pasta. Em Nginx, bloqueie o acesso direto a `/uploads/` na configuração do servidor.

Quando uma ação é excluída ou seu anexo é removido ou substituído, o arquivo antigo é apagado após a alteração no banco. Se o PHP não conseguir apagar o arquivo, registra a falha no log. O arquivo `exemplo-plano-acompanhamento.pdf` faz parte de uma ação fictícia de demonstração.

Se preferir configurar os limites no `php.ini`, use os valores abaixo.

```ini
file_uploads = On
upload_max_filesize = 2M
post_max_size = 8M
```

`post_max_size` inclui o arquivo e os demais campos do formulário, por isso precisa ser maior que `upload_max_filesize`. Reinicie o servidor se alterar o `php.ini`.

## Estrutura da entrega

```text
README.md
app/                         aplicação, assets e anexo de exemplo
banco/estrutura.sql          criação do banco e das tabelas
banco/dados_iniciais.sql      dados de demonstração
docs/contribuicoes.pdf        contribuições da equipe
```

## Limitações

O painel cobre apenas o recorte R14 e usa uma única conta local de demonstração. O ambiente testado usa PHP 8.3 e MySQL 8.4.

## Preparar a entrega (somente no repositório)

O roteiro da apresentação está em `docs/roteiro-demonstracao.md`. Para conferir a carga com o CSV do recorte, use `php scripts/comparar_csv_mysql.php` com o banco configurado. Para conferir a sintaxe do PHP, use `find app -name '*.php' -print0 | xargs -0 -n1 php -l`.

Para demonstrar a exclusão, use uma ação temporária. Se apagar a ação inicial, recupere o PDF com o comando abaixo e carregue os dados em um banco novo. Reaplicar a carga em um banco em uso pode sobrescrever as ações iniciais.

```bash
cp materiais/anexos/exemplo-plano-acompanhamento.pdf app/uploads/
```

Registre as contribuições de cada integrante em `docs/contribuicoes.txt`. No macOS, gere o PDF e confira se ele tem até duas páginas.

```bash
cupsfilter -m application/pdf docs/contribuicoes.txt > docs/contribuicoes.pdf.tmp &&
  mv docs/contribuicoes.pdf.tmp docs/contribuicoes.pdf
open docs/contribuicoes.pdf
```

Com `zip` e `unzip` instalados, gere o pacote do Grupo 05 e confira seu conteúdo.

```bash
./scripts/gerar-zip.sh 05
unzip -t DW_Grupo05_PainelENADE.zip
unzip -l DW_Grupo05_PainelENADE.zip
```

O script exige o texto de contribuições preenchido e o PDF atualizado. Ele inclui a cópia de referência do anexo inicial. Antes de enviar, extraia o ZIP em outra pasta e confira se o login e o anexo de exemplo funcionam com um banco limpo.
