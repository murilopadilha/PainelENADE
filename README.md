# Painel ENADE — Grupo 05

Aplicação web acadêmica para gestão e acompanhamento dos indicadores do ENADE da Universidade La Salle. O projeto atende ao recorte **R14 — Psicologia e Serviço Social** e foi construído com uma arquitetura PHP simples, adequada à disciplina de Desenvolvimento para Web.

## Identificação

- Instituição: Universidade La Salle
- Projeto: Painel ENADE — Gestão por Indicadores
- Grupo: 05
- Recorte: R14
- Integrantes: Gustavo Silveira, Victor Deckmann, Murilo Padilha e Gabriel Mello
- Ofertas: O27 — Psicologia — Bacharelado — Educação Presencial; O29 — Serviço Social — Bacharelado — Educação a Distância

## Origem e cobertura dos dados

O enunciado original menciona resultados oficiais de 2014 a 2023. O pacote disponibilizado contém uma base didática híbrida de 2015 a 2025. O projeto usa esse pacote híbrido como interpretação dos materiais fornecidos, sujeita à confirmação do professor.

`banco/dados_iniciais.sql` contém os **22 registros do R14**, com 11 edições por oferta, **4 oficiais** do Inep e **18 simulados** para fins didáticos. A origem está registrada no SQL e identificada na edição selecionada, na síntese, na tabela e no gráfico. Os resultados simulados também recebem um aviso no painel.

## Funcionalidades

- Login no banco com `password_hash`/`password_verify`, sessão nativa, regeneração do identificador, logout e proteção de todas as páginas internas.
- Dashboard responsivo com filtros de oferta e edição, recorte R14, cards, classificação transparente de acompanhamento, desempenho, síntese, histórico obrigatório, gráfico SVG e cobertura calculada no banco.
- Opção “Exibir somente resultados oficiais no histórico”, aplicada à tabela e ao gráfico. Os cards e a síntese mantêm a edição selecionada. O gráfico usa traços interrompidos nos trechos que incluem simulação.
- Estado explícito “Sem dados para esta oferta/edição.” quando não há resultado.
- CRUD completo de ações: cadastro, listagem, detalhe, edição e exclusão confirmada.
- Upload opcional de PDF, PNG, JPG ou JPEG, até 2 MiB, com acesso autenticado e opções de manter, substituir e remover o arquivo.
- Proteção CSRF em operações de escrita, consultas preparadas e escape de saída HTML.
- Bootstrap 5.3.3 armazenado localmente; gráfico sem dependências externas.

## Tecnologias

PHP, PDO, MySQL ou MariaDB, HTML, CSS, Bootstrap 5.3.3 e JavaScript puro.

## Pré-requisitos

- PHP 8.1 ou superior com `PDO`, `pdo_mysql` e `fileinfo`. Confira com `php -v` e `php -m`.
- MySQL 8.0.16 ou superior na série 8, ou MariaDB 10.4 ou superior, com seu cliente SQL no terminal.
- Navegador moderno.

### macOS com Apple Silicon

Com [Homebrew](https://brew.sh/) instalado:

```bash
brew install php mysql
brew services start mysql
php -v
mysql --version
```

### Ubuntu/Debian com MariaDB

```bash
sudo apt update
sudo apt install php-cli php-mysql mariadb-server
```

No Windows, uma instalação de PHP e MySQL/MariaDB ou um ambiente local como XAMPP pode fornecer os mesmos pré-requisitos. Os comandos abaixo usam o servidor embutido do PHP. Veja os ambientes validados em **Limitações conhecidas**.

## Instalação

Execute os comandos na pasta que contém este README, tanto no repositório quanto na distribuição. Use um banco local dedicado à demonstração. Com MariaDB, use o cliente `mariadb` no lugar de `mysql`. Se o administrador local do MariaDB for autenticado pelo sistema, use `sudo mariadb` nos passos administrativos.

1. Crie banco e tabelas com um usuário administrativo do MySQL:

   ```bash
   mysql -u root -p < banco/estrutura.sql
   ```

2. Crie um usuário local exclusivo e conceda acesso ao banco:

   ```sql
   CREATE USER 'painel_enade'@'localhost' IDENTIFIED BY 'escolha-uma-senha-local';
   GRANT SELECT, INSERT, UPDATE, DELETE ON painel_enade.* TO 'painel_enade'@'localhost';
   ```

   Para executar o bloco acima: `mysql -u root -p`.

3. Carregue os dados iniciais:

   ```bash
   mysql -u painel_enade -p painel_enade < banco/dados_iniciais.sql
   ```

4. Crie a configuração local (ela é ignorada pelo Git):

   ```bash
   cp app/config/config.example.php app/config/config.php
   ```

   Edite `app/config/config.php`. Na instalação padrão, use host `127.0.0.1`, porta `3306`, banco e usuário `painel_enade` e a senha escolhida no passo 2. Mantenha esse arquivo local.

5. Inicie o servidor embutido do PHP:

   ```bash
   php -d display_errors=0 -d log_errors=1 -d upload_max_filesize=2M -d post_max_size=8M \
     -S 127.0.0.1:8000 -t app app/router.php
   ```

6. Acesse [http://127.0.0.1:8000](http://127.0.0.1:8000).

Também é possível configurar sem criar `config.php`, usando `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD` e `APP_BASE_URL` como variáveis de ambiente.

## Credenciais de demonstração

- Usuário: `demo`
- Senha: `Enade@2026`

A senha é armazenada apenas como hash bcrypt no SQL. Essas são credenciais fictícias locais, não credenciais reais da instituição.

## Banco de dados

- `banco/estrutura.sql`: cria o banco `painel_enade`, tabelas, chaves, índices e restrições.
- `banco/dados_iniciais.sql`: usuário de demonstração, ofertas O27/O29, os 22 resultados reconciliados e duas ações fictícias claramente identificadas.

A interface calcula participação por `participantes / inscritos × 100`, tratando divisão por zero. O valor arredondado de duas casas também é armazenado para preservar literalmente o CSV e é protegido por uma restrição de consistência. `DECIMAL(8,5)` preserva o conceito contínuo e `DECIMAL(10,5)` preserva notas como `51.55465`. A combinação oferta/ano é única.

Consultas úteis de conferência após a carga:

```sql
SELECT COUNT(*) AS ofertas FROM ofertas;                           -- esperado: 2
SELECT COUNT(*) AS resultados FROM resultados;                     -- esperado: 22
SELECT origem_dado, COUNT(*) FROM resultados GROUP BY origem_dado; -- 4 oficiais, 18 simulados
SELECT o.codigo_oferta, r.* FROM resultados r JOIN ofertas o ON o.id = r.oferta_id ORDER BY o.id, r.ano;
```

## Uploads e anexos

- Formatos aceitos: PDF, PNG, JPG e JPEG. O limite é de 2 MiB (2.097.152 bytes). A página 2 do enunciado menciona 5 MB. O projeto segue o limite de 2 MB das seções específicas das páginas 4 e 7.
- Extensão e MIME real são validados no servidor.
- O nome original aparece na interface; o nome armazenado é aleatório para uploads do usuário.
- Arquivos ficam em `app/uploads/`. O roteador aplica o bloqueio de acesso direto no servidor embutido e o projeto inclui uma regra `.htaccess` para instalações Apache que aceitam essa configuração.
- A interface entrega o conteúdo somente pela rota autenticada `acoes/anexo.php`. Em Nginx, configure também a negação direta de `/uploads/`.
- Ao substituir/remover um anexo, o arquivo antigo é excluído somente depois da atualização bem-sucedida no banco.
- Ao excluir uma ação, primeiro o registro é excluído em transação; depois o arquivo associado é removido. Falhas são registradas no log do PHP.
- `exemplo-plano-acompanhamento.pdf` é material fictício de demonstração e está identificado dessa forma no próprio arquivo e no cadastro.

O PHP precisa de permissão de escrita em `app/uploads/`. Para configurar o PHP por `php.ini`, use:

```ini
file_uploads = On
upload_max_filesize = 2M
post_max_size = 8M
```

`upload_max_filesize` limita cada arquivo. `post_max_size` limita a requisição inteira, incluindo os campos e a codificação do formulário, portanto precisa ser maior que o limite individual. O comando de execução aplica esses valores no servidor embutido e envia os erros do PHP ao log para que o aplicativo possa responder com uma mensagem de tamanho quando exceder o limite total. Após ajustes no `php.ini`, reinicie o servidor.

## Estrutura da distribuição

```text
README.md
app/
  index.php, login.php, logout.php, dashboard.php
  config/       configuração e PDO
  includes/     autenticação, funções e layout reutilizável
  acoes/        CRUD e entrega autenticada de anexos
  assets/       CSS, JavaScript e Bootstrap local
  uploads/      anexos protegidos
banco/          estrutura.sql e dados_iniciais.sql
docs/           contribuicoes.pdf
```

## Segurança e validações

- Prepared statements em todas as consultas com entrada do usuário.
- Validação de identificadores, ofertas, campos obrigatórios, datas e situações no servidor.
- Saída escapada com `htmlspecialchars`.
- Token CSRF em login, logout, criação, edição e exclusão.
- Cookie de sessão `HttpOnly`, `SameSite=Lax` e `Secure` quando HTTPS estiver ativo.
- Uploads sem tipos executáveis e com `X-Content-Type-Options: nosniff` na entrega.

## Checklist de testes manuais

1. login correto e incorreto; acesso direto a `dashboard.php`; logout;
2. filtros de ambas as ofertas e todos os anos, inclusive um estado sem dados quando aplicável;
3. alternância entre série completa e somente registros oficiais no histórico, incluindo oferta com apenas uma edição oficial;
4. conferência visual dos cards, histórico, gráfico, desempenho, síntese e cobertura;
5. cadastro, detalhe, edição e exclusão de ação;
6. upload válido, arquivo maior que 2 MiB, extensão inválida, MIME divergente, manutenção, substituição e remoção;
7. tentativa de abrir anexo sem autenticação;
8. recarregamento para confirmar persistência;
9. larguras de desktop e celular; console do navegador sem erros;
10. `find app -name '*.php' -print0 | xargs -0 -n1 php -l`.

## Limitações conhecidas

- A execução foi validada com PHP 8.3 e MySQL 8.4 em contêineres isolados, usando o servidor embutido do PHP e o Chrome. As instruções de instalação nativa, o MariaDB e outras combinações de versões são opções de compatibilidade sem validação prática nesta etapa.
- A demonstração usa a base didática híbrida e uma conta local única.

## Desenvolvimento e empacotamento — somente no repositório

Esta seção usa arquivos de desenvolvimento que ficam fora da distribuição. Com o banco carregado e a conexão configurada, rode `php scripts/comparar_csv_mysql.php`. O resultado esperado é de 462 campos comparados sem divergência em 22 registros, dos quais 4 são oficiais e 18 simulados.

O roteiro de até oito minutos está em `docs/roteiro-demonstracao.md`. Use uma ação temporária para testar exclusão. Se a ação inicial já tiver sido excluída, restaure o arquivo abaixo e faça uma nova carga em um banco descartável. Reaplicar a carga em um banco usado pode sobrescrever as ações iniciais.

```bash
cp materiais/anexos/exemplo-plano-acompanhamento.pdf app/uploads/
```

Preencha `docs/contribuicoes.txt` com as atividades efetivamente realizadas por cada um dos quatro integrantes e revise o texto com a equipe. No macOS, gere o PDF e confira o conteúdo e o limite de duas páginas:

```bash
cupsfilter -m application/pdf docs/contribuicoes.txt > docs/contribuicoes.pdf.tmp &&
  mv docs/contribuicoes.pdf.tmp docs/contribuicoes.pdf
open docs/contribuicoes.pdf
```

Com `zip` e `unzip` disponíveis, gere e valide o pacote. O número 05 é provisório. Se a identificação final for diferente, alinhe as referências do projeto e passe os dois dígitos confirmados ao script.

```bash
./scripts/gerar-zip.sh 05
unzip -t DW_Grupo05_PainelENADE.zip
unzip -l DW_Grupo05_PainelENADE.zip
```

O script exige que a pendência seja removida do texto e que o PDF esteja atualizado. O ZIP contém apenas a árvore da distribuição e copia o PDF de demonstração a partir da referência, mesmo se o arquivo de trabalho em `app/uploads/` tiver sido removido. Antes do envio, extraia o ZIP em outra pasta e confirme o login e a abertura do anexo inicial em um banco limpo.
