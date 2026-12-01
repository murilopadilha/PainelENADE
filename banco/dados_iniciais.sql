-- Painel ENADE — Grupo 05 — Recorte R14
-- Dados reconciliados literalmente com R14_enade_2015_2025.csv.
-- A participação armazenada preserva o valor do CSV e corresponde ao cálculo
-- participantes / inscritos × 100 arredondado para duas casas.

SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;
USE painel_enade;

INSERT INTO usuarios (id, nome, login, senha) VALUES
    (1, 'Usuário de Demonstração', 'demo', '$2y$10$It74XzZJMzYnNwzEw9wUneSKZp5Ar0/eGfAhFef2dQwFfYGeyT4Gi')
ON DUPLICATE KEY UPDATE nome = VALUES(nome), senha = VALUES(senha);

INSERT INTO ofertas (id, recorte_id, codigo_oferta, curso, grau_academico, modalidade) VALUES
    (1, 'R14', 'O27', 'PSICOLOGIA', 'Bacharelado', 'Educação Presencial'),
    (2, 'R14', 'O29', 'SERVIÇO SOCIAL', 'Bacharelado', 'Educação a Distância')
ON DUPLICATE KEY UPDATE
    recorte_id = VALUES(recorte_id), curso = VALUES(curso),
    grau_academico = VALUES(grau_academico), modalidade = VALUES(modalidade);

INSERT INTO resultados
    (oferta_id, ano, inscritos, participantes, participacao_pct, formacao_geral,
     componente_especifico, conceito_continuo, conceito_faixa, ponto_forte,
     ponto_atencao, origem_dado, metodo_geracao, base_da_simulacao, anos_ancora,
     fonte_oficial, aviso)
VALUES
    (1, 2015, 63, 61, 96.83, 56.4328, 43.782, 2.5293, '3',
     'Formação Geral com resultado superior ao Componente Específico',
     'Acompanhar o desempenho no Componente Específico',
     'OFICIAL_INEP', 'VALOR_PUBLICADO_PELO_INEP', 'registro oficial', '2015',
     'https://download.inep.gov.br/educacao_superior/indicadores/legislacao/2017/conceito_enade_2015_portal_atualizado_03_10_2017.csv', NULL),
    (1, 2016, 71, 69, 97.18, 54.72, 42.77, 2.3136, '3',
     'Formação Geral com resultado superior ao Componente Específico',
     'Acompanhar o desempenho no Componente Específico',
     'SIMULADO_DIDATICO', 'INTERPOLACAO_LINEAR', 'OFICIAIS_DA_OFERTA', '2015,2018,2022', NULL,
     'NÃO É RESULTADO OFICIAL DO ENADE'),
    (1, 2017, 78, 77, 98.72, 53.08, 42.38, 2.0971, '3',
     'Formação Geral com resultado superior ao Componente Específico',
     'Acompanhar o desempenho no Componente Específico',
     'SIMULADO_DIDATICO', 'INTERPOLACAO_LINEAR', 'OFICIAIS_DA_OFERTA', '2015,2018,2022', NULL,
     'NÃO É RESULTADO OFICIAL DO ENADE'),
    (1, 2018, 87, 86, 98.85, 51.55465, 41.7686, 1.84492, '2',
     'Formação Geral com resultado superior ao Componente Específico',
     'Acompanhar o desempenho no Componente Específico',
     'OFICIAL_INEP', 'VALOR_PUBLICADO_PELO_INEP', 'registro oficial', '2018',
     'https://download.inep.gov.br/educacao_superior/indicadores/legislacao/2019/resultados_conceito_enade_2018.csv', NULL),
    (1, 2019, 87, 83, 95.4, 53.18, 44.85, 1.9571, '3',
     'Formação Geral com resultado superior ao Componente Específico',
     'Acompanhar o desempenho no Componente Específico',
     'SIMULADO_DIDATICO', 'INTERPOLACAO_LINEAR', 'OFICIAIS_DA_OFERTA', '2015,2018,2022', NULL,
     'NÃO É RESULTADO OFICIAL DO ENADE'),
    (1, 2020, 88, 80, 90.91, 55.45, 48.13, 2.0265, '3',
     'Formação Geral com resultado superior ao Componente Específico',
     'Acompanhar o desempenho no Componente Específico',
     'SIMULADO_DIDATICO', 'INTERPOLACAO_LINEAR', 'OFICIAIS_DA_OFERTA', '2015,2018,2022', NULL,
     'NÃO É RESULTADO OFICIAL DO ENADE'),
    (1, 2021, 87, 75, 86.21, 57.42, 51.88, 2.1453, '3',
     'Formação Geral com resultado superior ao Componente Específico',
     'Acompanhar o desempenho no Componente Específico',
     'SIMULADO_DIDATICO', 'INTERPOLACAO_LINEAR', 'OFICIAIS_DA_OFERTA', '2015,2018,2022', NULL,
     'NÃO É RESULTADO OFICIAL DO ENADE'),
    (1, 2022, 88, 72, 81.82, 59.537, 54.959, 2.247, '3',
     'Formação Geral com resultado superior ao Componente Específico',
     'Acompanhar o desempenho no Componente Específico',
     'OFICIAL_INEP', 'VALOR_PUBLICADO_PELO_INEP', 'registro oficial', '2022',
     'https://download.inep.gov.br/educacao_superior/indicadores/resultados/2022/conceito_enade_2022.xlsx', NULL),
    (1, 2023, 87, 71, 81.61, 59.5, 54.44, 2.3954, '3',
     'Formação Geral com resultado superior ao Componente Específico',
     'Acompanhar o desempenho no Componente Específico',
     'SIMULADO_DIDATICO', 'EXTRAPOLACAO_TENDENCIA_LIMITADA', 'OFICIAIS_DA_OFERTA', '2015,2018,2022', NULL,
     'NÃO É RESULTADO OFICIAL DO ENADE'),
    (1, 2024, 79, 64, 81.01, 60.37, 55.92, 2.4374, '3',
     'Formação Geral com resultado superior ao Componente Específico',
     'Acompanhar o desempenho no Componente Específico',
     'SIMULADO_DIDATICO', 'EXTRAPOLACAO_TENDENCIA_LIMITADA', 'OFICIAIS_DA_OFERTA', '2015,2018,2022', NULL,
     'NÃO É RESULTADO OFICIAL DO ENADE'),
    (1, 2025, 74, 59, 79.73, 60.95, 55.81, 2.5828, '3',
     'Formação Geral com resultado superior ao Componente Específico',
     'Acompanhar o desempenho no Componente Específico',
     'SIMULADO_DIDATICO', 'EXTRAPOLACAO_TENDENCIA_LIMITADA', 'OFICIAIS_DA_OFERTA', '2015,2018,2022', NULL,
     'NÃO É RESULTADO OFICIAL DO ENADE'),
    (2, 2015, 64, 60, 93.75, 48.77, 36.49, 1.9991, '3',
     'Formação Geral com resultado superior ao Componente Específico',
     'Acompanhar o desempenho no Componente Específico',
     'SIMULADO_DIDATICO', 'EXTRAPOLACAO_TENDENCIA_LIMITADA', 'OFICIAIS_DA_OFERTA', '2022', NULL,
     'NÃO É RESULTADO OFICIAL DO ENADE'),
    (2, 2016, 68, 64, 94.12, 48.67, 36.75, 2.0027, '3',
     'Formação Geral com resultado superior ao Componente Específico',
     'Acompanhar o desempenho no Componente Específico',
     'SIMULADO_DIDATICO', 'EXTRAPOLACAO_TENDENCIA_LIMITADA', 'OFICIAIS_DA_OFERTA', '2022', NULL,
     'NÃO É RESULTADO OFICIAL DO ENADE'),
    (2, 2017, 62, 59, 95.16, 47.56, 38.22, 1.9717, '3',
     'Formação Geral com resultado superior ao Componente Específico',
     'Acompanhar o desempenho no Componente Específico',
     'SIMULADO_DIDATICO', 'EXTRAPOLACAO_TENDENCIA_LIMITADA', 'OFICIAIS_DA_OFERTA', '2022', NULL,
     'NÃO É RESULTADO OFICIAL DO ENADE'),
    (2, 2018, 63, 59, 93.65, 46.89, 39.26, 2.0549, '3',
     'Formação Geral com resultado superior ao Componente Específico',
     'Acompanhar o desempenho no Componente Específico',
     'SIMULADO_DIDATICO', 'EXTRAPOLACAO_TENDENCIA_LIMITADA', 'OFICIAIS_DA_OFERTA', '2022', NULL,
     'NÃO É RESULTADO OFICIAL DO ENADE'),
    (2, 2019, 67, 62, 92.54, 46.06, 37.78, 1.9163, '2',
     'Formação Geral com resultado superior ao Componente Específico',
     'Acompanhar o desempenho no Componente Específico',
     'SIMULADO_DIDATICO', 'EXTRAPOLACAO_TENDENCIA_LIMITADA', 'OFICIAIS_DA_OFERTA', '2022', NULL,
     'NÃO É RESULTADO OFICIAL DO ENADE'),
    (2, 2020, 69, 64, 92.75, 45.65, 37.96, 1.95, '3',
     'Formação Geral com resultado superior ao Componente Específico',
     'Acompanhar o desempenho no Componente Específico',
     'SIMULADO_DIDATICO', 'EXTRAPOLACAO_TENDENCIA_LIMITADA', 'OFICIAIS_DA_OFERTA', '2022', NULL,
     'NÃO É RESULTADO OFICIAL DO ENADE'),
    (2, 2021, 67, 62, 92.54, 45.71, 39.51, 1.9568, '3',
     'Formação Geral com resultado superior ao Componente Específico',
     'Acompanhar o desempenho no Componente Específico',
     'SIMULADO_DIDATICO', 'EXTRAPOLACAO_TENDENCIA_LIMITADA', 'OFICIAIS_DA_OFERTA', '2022', NULL,
     'NÃO É RESULTADO OFICIAL DO ENADE'),
    (2, 2022, 68, 63, 92.65, 45.201, 39.922, 1.858, '2',
     'Formação Geral com resultado superior ao Componente Específico',
     'Acompanhar o desempenho no Componente Específico',
     'OFICIAL_INEP', 'VALOR_PUBLICADO_PELO_INEP', 'registro oficial', '2022',
     'https://download.inep.gov.br/educacao_superior/indicadores/resultados/2022/conceito_enade_2022.xlsx', NULL),
    (2, 2023, 60, 56, 93.33, 44.48, 40.26, 1.9634, '3',
     'Formação Geral com resultado superior ao Componente Específico',
     'Acompanhar o desempenho no Componente Específico',
     'SIMULADO_DIDATICO', 'EXTRAPOLACAO_TENDENCIA_LIMITADA', 'OFICIAIS_DA_OFERTA', '2022', NULL,
     'NÃO É RESULTADO OFICIAL DO ENADE'),
    (2, 2024, 59, 54, 91.53, 45.82, 41.7, 1.9609, '3',
     'Formação Geral com resultado superior ao Componente Específico',
     'Acompanhar o desempenho no Componente Específico',
     'SIMULADO_DIDATICO', 'EXTRAPOLACAO_TENDENCIA_LIMITADA', 'OFICIAIS_DA_OFERTA', '2022', NULL,
     'NÃO É RESULTADO OFICIAL DO ENADE'),
    (2, 2025, 54, 50, 92.59, 44.76, 41.67, 2.051, '3',
     'Formação Geral com resultado superior ao Componente Específico',
     'Acompanhar o desempenho no Componente Específico',
     'SIMULADO_DIDATICO', 'EXTRAPOLACAO_TENDENCIA_LIMITADA', 'OFICIAIS_DA_OFERTA', '2022', NULL,
     'NÃO É RESULTADO OFICIAL DO ENADE')
ON DUPLICATE KEY UPDATE
    inscritos = VALUES(inscritos), participantes = VALUES(participantes),
    participacao_pct = VALUES(participacao_pct), formacao_geral = VALUES(formacao_geral),
    componente_especifico = VALUES(componente_especifico), conceito_continuo = VALUES(conceito_continuo),
    conceito_faixa = VALUES(conceito_faixa), ponto_forte = VALUES(ponto_forte),
    ponto_atencao = VALUES(ponto_atencao), origem_dado = VALUES(origem_dado),
    metodo_geracao = VALUES(metodo_geracao), base_da_simulacao = VALUES(base_da_simulacao),
    anos_ancora = VALUES(anos_ancora), fonte_oficial = VALUES(fonte_oficial), aviso = VALUES(aviso);

INSERT INTO acoes
    (id, oferta_id, titulo, descricao, responsavel, prazo, situacao, anexo_original, anexo_armazenado)
VALUES
    (1, 1, '[EXEMPLO FICTÍCIO] Plano de acompanhamento dos componentes',
     'Material exclusivamente demonstrativo para apresentar o CRUD e o fluxo seguro de anexos. Deve ser substituído por uma ação real da equipe quando houver definição.',
     'Coordenação do curso (exemplo)', '2027-06-30', 'Planejada',
     'exemplo-plano-acompanhamento.pdf', 'exemplo-plano-acompanhamento.pdf'),
    (2, 2, '[EXEMPLO FICTÍCIO] Análise pedagógica dos indicadores',
     'Ação demonstrativa sem atribuição a integrante do grupo. O conteúdo definitivo deve ser validado pela equipe antes da apresentação.',
     'Núcleo docente estruturante (exemplo)', '2027-08-15', 'Em andamento', NULL, NULL)
ON DUPLICATE KEY UPDATE
    oferta_id = VALUES(oferta_id), titulo = VALUES(titulo), descricao = VALUES(descricao),
    responsavel = VALUES(responsavel), prazo = VALUES(prazo), situacao = VALUES(situacao),
    anexo_original = VALUES(anexo_original), anexo_armazenado = VALUES(anexo_armazenado);

