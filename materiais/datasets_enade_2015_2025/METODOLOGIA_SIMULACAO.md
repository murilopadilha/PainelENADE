# Metodologia da base didática ENADE 2015–2025

## Aviso essencial
Esta é uma **base didática híbrida**. Registros com `origem_dado = OFICIAL_INEP` reproduzem valores publicados pelo Inep. Registros com `origem_dado = SIMULADO_DIDATICO` são artificiais e **não podem ser apresentados como resultados reais da instituição ou do ENADE**.

## Cobertura
- 39 ofertas × 11 anos (2015 a 2025) = 429 registros.
- 67 combinações oferta/ano preservadas de arquivos oficiais após resolver uma duplicidade de código de curso em 2017.
- 362 registros simulados para preencher anos sem publicação anual por oferta.
- Cada recorte possui 11 anos para cada oferta atribuída.

## Técnica de simulação
1. Valores oficiais da própria oferta são usados como âncoras e nunca são alterados.
2. Lacunas entre duas âncoras usam interpolação linear, com pequena perturbação determinística para evitar séries perfeitamente retas.
3. Anos anteriores ou posteriores às âncoras usam extrapolação com tendência limitada e reversão parcial à mediana institucional.
4. Ofertas sem resultado oficial exato usam, quando disponível, o mesmo curso e grau em outra modalidade como série doadora. Caso contrário, usam a mediana institucional com variação determinística por oferta.
5. A mesma versão do algoritmo e a mesma chave produzem sempre os mesmos valores (`ENADE-DIDATICO-v1-2026-10-21`).
6. Limites aplicados aos dados simulados: participação de 55% a 100%; notas brutas de 20 a 85; conceito contínuo de 0,65 a 4,8; inscritos de 8 a 220.
7. Participantes são calculados a partir de inscritos e participação, sem ultrapassar o número de inscritos.
8. A faixa simulada é derivada didaticamente do conceito contínuo; faixas oficiais são preservadas como publicadas.

## Uso pelos estudantes
Os estudantes devem inserir no SQL os 11 registros de cada oferta de seu recorte. A coluna `origem_dado` deve permanecer no banco ou ser exibida no painel por badge/legenda, para distinguir claramente **Oficial** de **Simulado**.
