# Dicionário de dados — Base didática ENADE 2015–2025

| Campo | Tipo sugerido no SQL | Descrição |
|---|---|---|
| `recorte_id` | VARCHAR(3) | Identificador do recorte, de R01 a R16. |
| `oferta_id` | VARCHAR(3) | Identificador da oferta, de O01 a O39. |
| `curso` | VARCHAR(150) | Nome do curso. |
| `grau_academico` | VARCHAR(30) | Bacharelado, Licenciatura ou Tecnológico. |
| `modalidade` | VARCHAR(30) | Educação Presencial ou Educação a Distância. |
| `ano` | INT | Ano do registro, de 2015 a 2025. |
| `inscritos` | INT | Quantidade de concluintes inscritos. |
| `participantes` | INT | Quantidade de participantes; não supera inscritos. |
| `participacao_pct` | DECIMAL(5,2) | Participantes ÷ inscritos × 100. |
| `nota_bruta_formacao_geral` | DECIMAL(6,2) | Nota bruta de Formação Geral, de 0 a 100. |
| `nota_bruta_componente_especifico` | DECIMAL(6,2) | Nota bruta do Componente Específico, de 0 a 100. |
| `conceito_enade_continuo` | DECIMAL(6,4) | Conceito contínuo, de 0 a 5. |
| `conceito_enade_faixa` | VARCHAR(2) | Faixa de 1 a 5; valores oficiais podem trazer SC. |
| `ponto_forte_sugerido` | VARCHAR(255) | Síntese derivada da comparação entre componentes. |
| `ponto_atencao_sugerido` | VARCHAR(255) | Síntese derivada da comparação entre componentes. |
| `origem_dado` | VARCHAR(20) | `OFICIAL_INEP` ou `SIMULADO_DIDATICO`. |
| `metodo_geracao` | VARCHAR(150) | Método usado; oficial ou técnica de simulação. |
| `base_da_simulacao` | VARCHAR(100) | Tipo de âncora usado na simulação. |
| `anos_ancora` | VARCHAR(100) | Anos oficiais ou doadores usados como referência. |
| `fonte_oficial` | TEXT | Link da fonte quando o registro é oficial. |
| `aviso` | VARCHAR(100) | Alerta explícito nos registros simulados. |

## Campo obrigatório para o painel

A aplicação deve armazenar e apresentar `origem_dado`, permitindo distinguir visualmente valores oficiais e simulados.
