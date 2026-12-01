# Painel ENADE — Grupo 05

Aplicação web acadêmica para gestão e acompanhamento dos indicadores do ENADE da Universidade La Salle. O projeto atende ao recorte **R14 — Psicologia e Serviço Social** e foi construído com uma arquitetura PHP simples, adequada à disciplina de Desenvolvimento para Web.

## Identificação

- Instituição: Universidade La Salle
- Projeto: Painel ENADE — Gestão por Indicadores
- Grupo: 05
- Recorte: R14
- Integrantes: Gustavo Silveira, Victor Deckmann, Murilo Padilha e Gabriel Mello
- Ofertas: O27 — Psicologia — Bacharelado — Educação Presencial; O29 — Serviço Social — Bacharelado — Educação a Distância

## Estado dos dados e decisões adotadas

Os materiais originais estão preservados em `materiais/`. Foram lidos integralmente o PDF de sete páginas, as instruções, a metodologia, o dicionário, o CSV R14 e o protótipo visual. `banco/dados_iniciais.sql` contém os **22 registros literais** de `R14_enade_2015_2025.csv`: 11 por oferta, quatro oficiais e 18 simulados. Inscritos, participantes, percentuais, notas, conceitos, sínteses e todos os metadados de geração/fonte foram reconciliados automaticamente, sem divergências.

Foram adotadas as seguintes decisões para divergências já documentadas:

- período: 2015 a 2025, conforme a base didática mais recente;
- upload: limite de 2 MB, por ser a regra técnica mais restritiva;
- dados simulados: sempre identificados como “Simulado didático”, acompanhados de alerta; nunca são descritos como resultados oficiais;
- ações: relacionadas à oferta, independentemente do ano selecionado.

## Funcionalidades

- Login no banco com `password_hash`/`password_verify`, sessão nativa, regeneração do identificador, logout e proteção de todas as páginas internas.
- Dashboard responsivo com filtros de oferta e edição, recorte R14, cards, classificação transparente de acompanhamento, desempenho, síntese, histórico obrigatório, gráfico SVG e cobertura calculada no banco.
- Identificação visual de registros oficiais e simulados e opção “Somente oficiais”.
- Estado explícito “Sem dados para esta oferta/edição.” quando não há resultado.
- CRUD completo de ações: cadastro, listagem, detalhe, edição e exclusão confirmada.
- Upload opcional de PDF/PNG/JPG/JPEG, até 2 MB, com validação de extensão, MIME e tamanho; nomes aleatórios; acesso autenticado; manutenção, substituição e remoção.
- Proteção CSRF em operações de escrita, consultas preparadas e escape de saída HTML.
- Bootstrap 5.3.3 armazenado localmente; gráfico sem dependências externas.

## Tecnologias

PHP 8+, MySQL 8+ ou MariaDB 10.4+, PDO, HTML5, CSS3, Bootstrap 5.3.3 e JavaScript puro.

## Pré-requisitos

- PHP 8.0 ou superior com extensões `pdo_mysql` e `fileinfo`.
- MySQL 8+ ou MariaDB 10.4+.
- Navegador moderno.
- `zip` para gerar o pacote final.

### macOS com Apple Silicon

Com [Homebrew](https://brew.sh/) instalado:

```bash
brew install php mysql
brew services start mysql
php -v
mysql --version
```

### Ubuntu/Debian

```bash
sudo apt update
sudo apt install php php-mysql php-fileinfo mysql-server zip
```

No Windows, pode-se usar uma instalação tradicional de PHP e MySQL/MariaDB ou um pacote local como XAMPP. Docker não é necessário.

## Instalação

Execute os comandos a partir da raiz deste repositório.

1. Crie banco e tabelas com um usuário administrativo do MySQL:

   ```bash
   mysql -u root -p < banco/estrutura.sql
   ```

2. Crie um usuário local exclusivo e conceda acesso ao banco:

   ```sql
   CREATE USER 'painel_enade'@'localhost' IDENTIFIED BY 'escolha-uma-senha-local';
   GRANT ALL PRIVILEGES ON painel_enade.* TO 'painel_enade'@'localhost';
   FLUSH PRIVILEGES;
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

   Edite `app/config/config.php` e informe host, porta, banco, usuário e senha locais. Não versione esse arquivo.

5. Inicie o servidor embutido do PHP:

   ```bash
   php -S 127.0.0.1:8000 -t app app/router.php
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

Comparação automatizada de todos os campos após instalar e configurar o banco:

```bash
php scripts/comparar_csv_mysql.php
```

Resultado esperado: 22 registros, 4 oficiais, 18 simulados e 462 campos comparados sem divergência.

Consultas úteis de conferência após a carga:

```sql
SELECT COUNT(*) AS ofertas FROM ofertas;                           -- esperado: 2
SELECT COUNT(*) AS resultados FROM resultados;                     -- esperado: 22
SELECT origem_dado, COUNT(*) FROM resultados GROUP BY origem_dado; -- 4 oficiais, 18 simulados
SELECT o.codigo_oferta, r.* FROM resultados r JOIN ofertas o ON o.id = r.oferta_id ORDER BY o.id, r.ano;
```

## Uploads e anexos

- Formatos: PDF, PNG, JPG e JPEG; tamanho máximo de 2 MB.
- Extensão e MIME real são validados no servidor.
- O nome original aparece na interface; o nome armazenado é aleatório para uploads do usuário.
- Arquivos ficam em `app/uploads/`; `.htaccess` nega acesso direto no Apache e `app/router.php` aplica o mesmo bloqueio no servidor embutido do PHP.
- A interface entrega o conteúdo somente pela rota autenticada `acoes/anexo.php`. Em Nginx, configure também a negação direta de `/uploads/`.
- Ao substituir/remover um anexo, o arquivo antigo é excluído somente depois da atualização bem-sucedida no banco.
- Ao excluir uma ação, primeiro o registro é excluído em transação; depois o arquivo associado é removido. Falhas são registradas no log do PHP.
- `exemplo-plano-acompanhamento.pdf` é material fictício de demonstração e está identificado dessa forma no próprio arquivo e no cadastro.

O PHP precisa de permissão de escrita em `app/uploads/`.

## Estrutura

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
docs/           contribuicoes.pdf, roteiro e validação
scripts/        gerar-zip.sh
```

## Segurança e validações

- Prepared statements em todas as consultas com entrada do usuário.
- Validação de identificadores, ofertas, campos obrigatórios, datas e situações no servidor.
- Saída escapada com `htmlspecialchars`.
- Token CSRF em login, logout, criação, edição e exclusão.
- Cookie de sessão `HttpOnly`, `SameSite=Lax` e `Secure` quando HTTPS estiver ativo.
- Uploads sem tipos executáveis e com `X-Content-Type-Options: nosniff` na entrega.

## Demonstração

O roteiro de até 8 minutos está em `docs/roteiro-demonstracao.md`. As contribuições individuais estão deliberadamente marcadas como pendentes em `docs/contribuicoes.pdf`: devem ser preenchidas pela equipe com as atividades reais, sem atribuições inventadas.

## Gerar o ZIP final

Antes de empacotar:

1. execute a instalação, o comparador CSV↔MySQL e os testes descritos abaixo;
2. preencha as contribuições reais em `docs/contribuicoes.txt` e gere novamente o PDF;
3. confira se `app/config/config.php` e credenciais locais não serão incluídos.

Regerar o PDF de contribuições no macOS:

```bash
cupsfilter docs/contribuicoes.txt > docs/contribuicoes.pdf
```

Gerar o pacote:

```bash
chmod +x scripts/gerar-zip.sh
./scripts/gerar-zip.sh
```

O script interrompe o processo enquanto houver “PENDENTE” no arquivo de contribuições. O resultado será `DW_Grupo05_PainelENADE.zip`, contendo uma única pasta raiz com esse mesmo nome, sem `.git`, configuração local, a pasta `materiais/`, scripts de desenvolvimento, caches ou arquivos temporários.

## Checklist de testes manuais

1. login correto e incorreto; acesso direto a `dashboard.php`; logout;
2. filtros de ambas as ofertas e todos os anos, inclusive um estado sem dados quando aplicável;
3. alternância entre série completa e somente registros oficiais;
4. conferência visual dos cards, histórico, gráfico, desempenho, síntese e cobertura;
5. cadastro, detalhe, edição e exclusão de ação;
6. upload válido, arquivo maior que 2 MB, extensão inválida, MIME divergente, manutenção, substituição e remoção;
7. tentativa de abrir anexo sem autenticação;
8. recarregamento para confirmar persistência;
9. larguras de desktop e celular; console do navegador sem erros;
10. `find app -name '*.php' -print0 | xargs -0 -n1 php -l`.

## Limitações conhecidas

- O ambiente usado para a validação não possuía PHP nem MySQL instalados nativamente; os testes foram executados em PHP 8.3 e MySQL 8.4 oficiais, isolados em contêineres temporários.
- O pacote `materiais/` é mantido no repositório para auditoria, mas não é incluído pelo script no ZIP final, conforme a estrutura de entrega do professor.
- O protótipo é uma referência visual, não uma especificação pixel a pixel; o painel preserva seus blocos, identidade e hierarquia em uma implementação responsiva.
- Não há cadastro, recuperação de senha ou perfis, pois não fazem parte do escopo.
