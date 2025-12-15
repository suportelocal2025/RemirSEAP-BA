<?php
require_once __DIR__ . '/database.php';

$db = Database::getInstance()->getConnection();

$sql = "
DROP TABLE IF EXISTS formularios CASCADE;
DROP TABLE IF EXISTS apenado_remissao CASCADE;
DROP TABLE IF EXISTS apenados CASCADE;
DROP TABLE IF EXISTS tipos_remissao CASCADE;
DROP TABLE IF EXISTS setores CASCADE;
DROP TABLE IF EXISTS usuarios CASCADE;
DROP TABLE IF EXISTS unidades CASCADE;

CREATE TABLE unidades (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    codigo VARCHAR(50) NOT NULL UNIQUE,
    gestor_id INTEGER,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE usuarios (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    perfil VARCHAR(50) NOT NULL CHECK (perfil IN ('administrativo', 'gestor', 'superintendente', 'setor')),
    unidade_id INTEGER REFERENCES unidades(id) ON DELETE SET NULL,
    setor_id INTEGER,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE unidades ADD CONSTRAINT fk_gestor FOREIGN KEY (gestor_id) REFERENCES usuarios(id) ON DELETE SET NULL;

CREATE TABLE setores (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    ordem INTEGER NOT NULL
);

CREATE TABLE tipos_remissao (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    descricao TEXT
);

CREATE TABLE apenados (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    matricula VARCHAR(100) NOT NULL,
    data_entrada DATE NOT NULL,
    unidade_id INTEGER REFERENCES unidades(id) ON DELETE SET NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE apenado_remissao (
    id SERIAL PRIMARY KEY,
    apenado_id INTEGER NOT NULL REFERENCES apenados(id) ON DELETE CASCADE,
    tipo_remissao_id INTEGER NOT NULL REFERENCES tipos_remissao(id),
    dias_trabalhados INTEGER DEFAULT 0,
    data_inicio DATE NOT NULL,
    data_fim DATE,
    token VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE formularios (
    id SERIAL PRIMARY KEY,
    apenado_remissao_id INTEGER NOT NULL REFERENCES apenado_remissao(id) ON DELETE CASCADE,
    setor_id INTEGER NOT NULL REFERENCES setores(id),
    status VARCHAR(50) DEFAULT 'pendente' CHECK (status IN ('pendente', 'preenchido')),
    parecer VARCHAR(100),
    observacoes TEXT,
    token VARCHAR(255) NOT NULL UNIQUE,
    preenchido_em TIMESTAMP,
    preenchido_por INTEGER REFERENCES usuarios(id),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX idx_apenados_unidade ON apenados(unidade_id);
CREATE INDEX idx_apenado_remissao_apenado ON apenado_remissao(apenado_id);
CREATE INDEX idx_formularios_remissao ON formularios(apenado_remissao_id);
CREATE INDEX idx_formularios_token ON formularios(token);

INSERT INTO setores (id, nome, ordem) VALUES
(1, 'Coordenação de Segurança', 1),
(2, 'Coordenação de Cadastro de Visitas', 2),
(3, 'Coordenação de Registro e Controle', 3),
(4, 'Comissão Disciplinar', 4),
(5, 'Coordenação Psicossocial', 5),
(6, 'Parecer Final da Direção da Unidade Prisional', 6);

INSERT INTO tipos_remissao (id, nome, descricao) VALUES
(1, 'Atividade Laborativa Remunerada – Área Livre', 'Trabalho remunerado em área externa'),
(2, 'Atividade Laborativa Não Remunerada – Área Livre', 'Trabalho voluntário em área externa'),
(3, 'Atividade Laborativa Não Remunerada – Área Interna', 'Trabalho voluntário interno'),
(4, 'Remissão por Estudo – Área Interna', 'Atividades educacionais'),
(5, 'Remissão por Leitura – Área Interna', 'Programa de leitura'),
(6, 'Remissão por Artesanato – Área Interna', 'Atividades de artesanato');

INSERT INTO usuarios (nome, email, senha, perfil) VALUES
('Administrador', 'admin@sisremir.ba.gov.br', '" . password_hash('admin123', PASSWORD_DEFAULT) . "', 'administrativo'),
('Superintendente', 'super@sisremir.ba.gov.br', '" . password_hash('super123', PASSWORD_DEFAULT) . "', 'superintendente');
";

try {
    $db->exec($sql);
    echo "Banco de dados configurado com sucesso!\n";
    echo "Usuários criados:\n";
    echo "- Admin: admin@sisremir.ba.gov.br / admin123\n";
    echo "- Superintendente: super@sisremir.ba.gov.br / super123\n";
} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage() . "\n";
}
