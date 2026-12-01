# Roteiro de demonstração — até 8 minutos

As falas abaixo dividem o tempo, não atribuem autoria do desenvolvimento. Ajustem os nomes/trechos em conjunto antes da apresentação.

## 1. Gustavo Silveira — contexto e acesso (0:00–1:30)

- Apresentar grupo 05, recorte R14 e as ofertas O27/O29.
- Fazer login com a conta de demonstração e mostrar brevemente a proteção de sessão.
- Explicar a distinção visual entre “Oficial Inep” e “Simulado didático”.

## 2. Victor Deckmann — painel e filtros (1:30–3:30)

- Filtrar Psicologia em 2015, 2018 e 2022 e mostrar cards, desempenho, síntese e histórico.
- Destacar a série oficial conferida no CSV: `2,5293`/faixa 3 em 2015, queda para `1,84492`/faixa 2 em 2018 e recuperação para `2,247`/faixa 3 em 2022.
- Apontar a redução de participação de `98,85%` em 2018 para `81,82%` em 2022: diferença de 17,03 pontos percentuais, sem atribuir causalidade.
- Ativar “Exibir somente resultados oficiais no histórico”. Explicar que a opção afeta a tabela e o gráfico e que os cards mantêm a edição selecionada. Ao mudar para Serviço Social, mostrar o aviso de série limitada a uma edição.

## 3. Murilo Padilha — comparação e cobertura (3:30–5:00)

- Alternar para Serviço Social e apresentar a outra oferta sem concluir causalidade ou superioridade entre modalidades.
- Em 2022, mostrar que Formação Geral supera o Componente Específico nas duas ofertas: Psicologia `59,537` × `54,959`; Serviço Social `45,201` × `39,922`.
- Apresentar cobertura do recorte calculada no banco: ofertas, resultados, período, oficiais e simulados.
- Explicar que o sistema apresenta “Sem dados para esta oferta/edição.” em uma consulta sem registro, sem manter indicadores anteriores.

## 4. Gabriel Mello — CRUD, upload e encerramento (5:00–7:40)

- Cadastrar uma ação temporária com validação de campos e um anexo de até 2 MiB. Preservar a ação inicial e seu PDF.
- Abrir o detalhe e o anexo autenticado; editar situação e substituir/remover o anexo.
- Excluir a ação temporária e mostrar a confirmação.
- Reduzir a janela para demonstrar responsividade e encerrar com logout.

## Reserva (7:40–8:00)

- Retomar a tela inicial e reforçar: dados oficiais e simulações são identificados individualmente; o sistema não infere causalidade.

## Preparação antes da apresentação

- Executar `php scripts/comparar_csv_mysql.php` e confirmar as 462 comparações antes da apresentação.
- Ensaiar em até 8 minutos e decidir quem opera o computador.
- Cadastrar previamente uma ação realista, aprovada pela equipe, e preparar um pequeno PDF/PNG de teste.
- Abrir a aplicação em resolução de desktop, manter PHP/MySQL ativos e ter um plano local de contingência.

