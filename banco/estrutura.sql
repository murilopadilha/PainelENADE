-- Painel ENADE — Grupo 05 — Recorte R14
-- Compatível com MySQL 8+ e MariaDB 10.4+

SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE DATABASE IF NOT EXISTS painel_enade
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE painel_enade;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    login VARCHAR(80) NOT NULL,
    senha VARCHAR(255) NOT NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_usuarios_login UNIQUE (login)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ofertas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    recorte_id VARCHAR(3) NOT NULL,
    codigo_oferta VARCHAR(10) NOT NULL,
    curso VARCHAR(120) NOT NULL,
    grau_academico VARCHAR(80) NOT NULL,
    modalidade VARCHAR(80) NOT NULL,
    CONSTRAINT uq_ofertas_codigo UNIQUE (codigo_oferta)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS resultados (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    oferta_id INT UNSIGNED NOT NULL,
    ano SMALLINT UNSIGNED NOT NULL,
    conceito_continuo DECIMAL(8,5) NULL,
    conceito_faixa VARCHAR(2) NULL,
    participacao_pct DECIMAL(5,2) NULL,
    formacao_geral DECIMAL(10,5) NULL,
    componente_especifico DECIMAL(10,5) NULL,
    inscritos INT UNSIGNED NULL,
    participantes INT UNSIGNED NULL,
    ponto_forte TEXT NULL,
    ponto_atencao TEXT NULL,
    origem_dado ENUM('OFICIAL_INEP', 'SIMULADO_DIDATICO') NOT NULL,
    metodo_geracao VARCHAR(150) NOT NULL,
    base_da_simulacao VARCHAR(100) NOT NULL,
    anos_ancora VARCHAR(100) NOT NULL,
    fonte_oficial TEXT NULL,
    aviso VARCHAR(100) NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_resultados_oferta FOREIGN KEY (oferta_id) REFERENCES ofertas(id),
    CONSTRAINT uq_resultados_oferta_ano UNIQUE (oferta_id, ano),
    CONSTRAINT ck_resultados_ano CHECK (ano BETWEEN 1900 AND 2100),
    CONSTRAINT ck_resultados_conceito CHECK (conceito_continuo IS NULL OR conceito_continuo BETWEEN 0 AND 5),
    CONSTRAINT ck_resultados_faixa CHECK (conceito_faixa IS NULL OR conceito_faixa IN ('1', '2', '3', '4', '5', 'SC')),
    CONSTRAINT ck_resultados_fg CHECK (formacao_geral IS NULL OR formacao_geral BETWEEN 0 AND 100),
    CONSTRAINT ck_resultados_ce CHECK (componente_especifico IS NULL OR componente_especifico BETWEEN 0 AND 100),
    CONSTRAINT ck_resultados_participacao CHECK (participacao_pct IS NULL OR participacao_pct BETWEEN 0 AND 100),
    CONSTRAINT ck_resultados_participantes CHECK (participantes IS NULL OR inscritos IS NULL OR participantes <= inscritos),
    CONSTRAINT ck_resultados_participacao_calculada CHECK (
        participacao_pct IS NULL OR inscritos IS NULL OR participantes IS NULL OR inscritos = 0
        OR participacao_pct = ROUND(participantes / inscritos * 100, 2)
    ),
    INDEX idx_resultados_origem (origem_dado),
    INDEX idx_resultados_ano (ano)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS acoes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    oferta_id INT UNSIGNED NOT NULL,
    titulo VARCHAR(160) NOT NULL,
    descricao TEXT NOT NULL,
    responsavel VARCHAR(120) NOT NULL,
    prazo DATE NOT NULL,
    situacao ENUM('Planejada', 'Em andamento', 'Concluída') NOT NULL DEFAULT 'Planejada',
    anexo_original VARCHAR(255) NULL,
    anexo_armazenado VARCHAR(255) NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_acoes_oferta FOREIGN KEY (oferta_id) REFERENCES ofertas(id),
    CONSTRAINT ck_acoes_anexo_par CHECK (
        (anexo_original IS NULL AND anexo_armazenado IS NULL)
        OR (anexo_original IS NOT NULL AND anexo_armazenado IS NOT NULL)
    ),
    INDEX idx_acoes_oferta (oferta_id),
    INDEX idx_acoes_prazo (prazo),
    INDEX idx_acoes_situacao (situacao)
) ENGINE=InnoDB;

