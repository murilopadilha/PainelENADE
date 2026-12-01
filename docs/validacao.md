# Relatório de validação executada

Data: 1º de dezembro de 2026.

Os materiais do professor foram analisados integralmente: PDF de requisitos (7 páginas), protótipo 1920×1080, imagens de entrega/grupos, `LEIA-ME.md`, metodologia, dicionário e CSV R14. Os testes de runtime utilizaram PHP 8.3 e MySQL 8.4 oficiais em contêineres temporários; a validação visual utilizou o Google Chrome instalado na máquina. Nenhum serviço/banco local foi alterado.

## Reconciliação de dados

O script `scripts/comparar_csv_mysql.php` leu o CSV com BOM e separador `;`, consultou o MySQL por oferta/ano e comparou:

- identificação de recorte e oferta, curso, grau, modalidade e ano;
- inscritos, participantes e percentual;
- Formação Geral, Componente Específico, conceito contínuo e faixa;
- ponto forte e ponto de atenção;
- origem, método, base da simulação, âncoras, fonte oficial e aviso.

Resultado efetivamente obtido:

```text
RECONCILIAÇÃO OK
Registros: 22
Oficiais: 4
Simulados: 18
Campos comparados: 462
```

A nota `51.55465` de Psicologia/2018 foi conferida no banco com todas as cinco casas decimais.

## Testes executados com sucesso

- Sintaxe de todos os arquivos PHP da aplicação e do comparador com `php -l` em PHP 8.3.
- Sintaxe JavaScript com `node --check app/assets/js/app.js`.
- Carga limpa de `estrutura.sql` e `dados_iniciais.sql` no MySQL 8.4.
- Contagens: 1 usuário, 2 ofertas, 22 resultados, 4 oficiais, 18 simulados e 2 ações iniciais.
- Hash bcrypt da senha de demonstração; UTF-8 dos dados e do ENUM acentuado.
- Restrições SQL rejeitando conceito contínuo fora do intervalo, participantes acima dos inscritos e percentual inconsistente com o cálculo.
- Acesso direto sem sessão, login inválido, login válido, sessão, logout e bloqueio posterior.
- Filtros de Psicologia/Serviço Social e edições; cards e histórico coerentes com o banco.
- Psicologia/2018: `1,8449`, `98,85%`, Formação Geral `51,55`, Componente Específico `41,77` e origem oficial.
- Serviço Social/2022 oficial: `1,8580`, `92,65%` e mensagem de série oficial limitada.
- Psicologia/2025 simulada: aviso e método de extrapolação exibidos explicitamente.
- Consulta sem registro: mensagem exata “Sem dados para esta oferta/edição.”.
- Tabela com 11 resultados da oferta e gráfico distinguindo oficiais/simulados.
- CRUD: obrigatoriedade, cadastro, detalhe, edição, troca de oferta/situação, persistência e exclusão.
- Upload PDF, nome aleatório, consulta autenticada, manutenção, substituição, remoção e limpeza física.
- Rejeição de TXT, conteúdo TXT renomeado como PDF e arquivo de 3 MB.
- Rota de anexo sem sessão redirecionando ao login.
- Servidor embutido com `app/router.php`: acesso físico direto a `/uploads/exemplo-plano-acompanhamento.pdf` retornou 404, enquanto CSS e login continuaram em 200.
- Após o teste destrutivo temporário: banco voltou a 2 ações e `app/uploads/` ficou somente com o PDF inicial.
- Logs finais sem `Fatal`, `Warning`, `Notice`, `Deprecated`, `Uncaught` ou respostas 500.
- Empacotamento testado em cópia temporária com contribuições ficticiamente liberadas apenas para o teste: ZIP criado com uma raiz correta e sem `.git`, `materiais/`, configuração local ou scripts de desenvolvimento. No repositório real, a proteção continua bloqueando o ZIP enquanto houver “PENDENTE”.

## Validação visual em navegador real

Google Chrome foi automatizado em modo headless, executando o login real e JavaScript da página.

- Desktop 1920×1080: 4 cards e 11 linhas de histórico; nenhum overflow global.
- Mobile 390×844: 4 cards, sem overflow global; botão de menu visível; sidebar abriu e fechou corretamente.
- Zero erros de console ou de página.
- Capturas foram inspecionadas visualmente contra o protótipo: sidebar, cabeçalho, filtros, cards, gráfico, desempenho, síntese, tabela, ações e cobertura mantêm a hierarquia da referência.

## Decisões confirmadas nos materiais

- Base complementar: 2015–2025, 11 anos por oferta.
- Quatro registros `OFICIAL_INEP` e 18 `SIMULADO_DIDATICO`; simulados nunca são tratados como oficiais.
- Upload limitado a 2 MB, conforme páginas 4 e 7 do PDF; a menção de 5 MB na página 2/protótipo foi substituída pela regra técnica mais restritiva.
- Upload pertence às ações e não importa CSV.
- Ações são vinculadas à oferta, não ao ano.
- Bootstrap/gráfico por CSS ou JavaScript básico; sem exigência de React, API ou framework.

## Pendência restante

- `docs/contribuicoes.pdf` continua com as contribuições dos quatro integrantes marcadas como pendentes. A equipe deve preencher somente as atividades reais e regenerar o PDF antes do ZIP final.

