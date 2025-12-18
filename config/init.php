<?php
require_once __DIR__ . '/database.php';

function ensureDatabaseReady() {
    try {
        $db = Database::getInstance()->getConnection();
        
        // Check if usuarios table exists
        $stmt = $db->query("SELECT EXISTS (SELECT FROM information_schema.tables WHERE table_name = 'usuarios')");
        $tableExists = $stmt->fetchColumn();
        
        if (!$tableExists) {
            // Create all tables
            createTables($db);
        }
        
        // Check if admin user exists
        $stmt = $db->prepare("SELECT COUNT(*) FROM usuarios WHERE email = ?");
        $stmt->execute(['admin@sisremir.ba.gov.br']);
        $adminExists = $stmt->fetchColumn() > 0;
        
        if (!$adminExists) {
            // Create admin users
            createAdminUsers($db);
        }
    } catch (Exception $e) {
        error_log("Database init error: " . $e->getMessage());
    }
}

function createTables($db) {
    $sql = "
    CREATE TABLE IF NOT EXISTS unidades (
        id SERIAL PRIMARY KEY,
        nome VARCHAR(255) NOT NULL,
        codigo VARCHAR(50) NOT NULL UNIQUE,
        gestor_id INTEGER,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );

    CREATE TABLE IF NOT EXISTS usuarios (
        id SERIAL PRIMARY KEY,
        nome VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL UNIQUE,
        senha VARCHAR(255) NOT NULL,
        perfil VARCHAR(50) NOT NULL CHECK (perfil IN ('administrativo', 'gestor', 'superintendente', 'setor')),
        unidade_id INTEGER REFERENCES unidades(id) ON DELETE SET NULL,
        setor_id INTEGER,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );

    DO \$\$ BEGIN
        IF NOT EXISTS (SELECT 1 FROM pg_constraint WHERE conname = 'fk_gestor') THEN
            ALTER TABLE unidades ADD CONSTRAINT fk_gestor FOREIGN KEY (gestor_id) REFERENCES usuarios(id) ON DELETE SET NULL;
        END IF;
    END \$\$;

    CREATE TABLE IF NOT EXISTS setores (
        id SERIAL PRIMARY KEY,
        nome VARCHAR(255) NOT NULL,
        ordem INTEGER NOT NULL
    );

    CREATE TABLE IF NOT EXISTS tipos_remissao (
        id SERIAL PRIMARY KEY,
        nome VARCHAR(255) NOT NULL,
        descricao TEXT,
        dias_por_remissao INTEGER DEFAULT 3,
        tipo_calculo VARCHAR(50) DEFAULT 'trabalho'
    );

    CREATE TABLE IF NOT EXISTS apenados (
        id SERIAL PRIMARY KEY,
        nome VARCHAR(255) NOT NULL,
        matricula VARCHAR(100) NOT NULL,
        data_entrada DATE,
        unidade_id INTEGER REFERENCES unidades(id) ON DELETE SET NULL,
        setor_solicitante_id INTEGER,
        status_processo VARCHAR(50) DEFAULT 'aguardando_parecer' CHECK (status_processo IN ('aguardando_parecer', 'em_andamento', 'concluido')),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );

    CREATE TABLE IF NOT EXISTS apenado_remissao (
        id SERIAL PRIMARY KEY,
        apenado_id INTEGER NOT NULL REFERENCES apenados(id) ON DELETE CASCADE,
        tipo_remissao_id INTEGER NOT NULL REFERENCES tipos_remissao(id),
        dias_trabalhados INTEGER DEFAULT 0,
        data_inicio DATE,
        data_fim DATE,
        token VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );

    CREATE TABLE IF NOT EXISTS formularios (
        id SERIAL PRIMARY KEY,
        apenado_remissao_id INTEGER NOT NULL REFERENCES apenado_remissao(id) ON DELETE CASCADE,
        setor_id INTEGER NOT NULL,
        status VARCHAR(50) DEFAULT 'pendente' CHECK (status IN ('pendente', 'preenchido')),
        parecer VARCHAR(100),
        observacoes TEXT,
        token VARCHAR(255) NOT NULL UNIQUE,
        acesso_usuario VARCHAR(100),
        acesso_senha VARCHAR(100),
        preenchido_em TIMESTAMP,
        preenchido_por INTEGER REFERENCES usuarios(id),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );

    CREATE TABLE IF NOT EXISTS setor_campos (
        id SERIAL PRIMARY KEY,
        setor_id INTEGER NOT NULL,
        nome VARCHAR(255) NOT NULL,
        tipo VARCHAR(50) NOT NULL DEFAULT 'text',
        obrigatorio BOOLEAN DEFAULT false,
        ordem INTEGER DEFAULT 0,
        opcoes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );

    CREATE TABLE IF NOT EXISTS formulario_respostas (
        id SERIAL PRIMARY KEY,
        formulario_id INTEGER NOT NULL REFERENCES formularios(id) ON DELETE CASCADE,
        campo_id INTEGER NOT NULL REFERENCES setor_campos(id) ON DELETE CASCADE,
        valor TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE(formulario_id, campo_id)
    );

    CREATE TABLE IF NOT EXISTS solicitacoes (
        id SERIAL PRIMARY KEY,
        apenado_id INTEGER NOT NULL,
        setor_id INTEGER NOT NULL,
        status VARCHAR(50) DEFAULT 'pendente' CHECK (status IN ('pendente', 'favoravel', 'nao_favoravel')),
        parecer TEXT,
        observacoes TEXT,
        token VARCHAR(255) NOT NULL UNIQUE,
        preenchido_em TIMESTAMP,
        preenchido_por_usuario VARCHAR(100),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );
    
    CREATE TABLE IF NOT EXISTS setor_credenciais (
        id SERIAL PRIMARY KEY,
        setor_id INTEGER NOT NULL UNIQUE,
        usuario VARCHAR(100) NOT NULL,
        senha VARCHAR(100) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );
    
    CREATE INDEX IF NOT EXISTS idx_apenados_unidade ON apenados(unidade_id);
    CREATE INDEX IF NOT EXISTS idx_solicitacoes_apenado ON solicitacoes(apenado_id);
    CREATE INDEX IF NOT EXISTS idx_apenado_remissao_apenado ON apenado_remissao(apenado_id);
    CREATE INDEX IF NOT EXISTS idx_formularios_remissao ON formularios(apenado_remissao_id);
    CREATE INDEX IF NOT EXISTS idx_formularios_token ON formularios(token);
    CREATE INDEX IF NOT EXISTS idx_setor_campos_setor ON setor_campos(setor_id);
    CREATE INDEX IF NOT EXISTS idx_formulario_respostas_formulario ON formulario_respostas(formulario_id);
    
    -- Migrations for existing databases
    ALTER TABLE apenados ADD COLUMN IF NOT EXISTS setor_solicitante_id INTEGER;
    ALTER TABLE apenados ADD COLUMN IF NOT EXISTS status_processo VARCHAR(50) DEFAULT 'aguardando_parecer';
    ALTER TABLE tipos_remissao ADD COLUMN IF NOT EXISTS dias_por_remissao INTEGER DEFAULT 3;
    ALTER TABLE tipos_remissao ADD COLUMN IF NOT EXISTS tipo_calculo VARCHAR(50) DEFAULT 'trabalho';
    ALTER TABLE apenado_remissao ALTER COLUMN data_inicio DROP NOT NULL;
    ";
    
    $db->exec($sql);
    
    // Insert setores if empty
    $stmt = $db->query("SELECT COUNT(*) FROM setores");
    if ($stmt->fetchColumn() == 0) {
        $db->exec("
            INSERT INTO setores (id, nome, ordem) VALUES
            (1, 'Coordenação de Segurança', 1),
            (2, 'Coordenação de Cadastro de Visitas', 2),
            (3, 'Coordenação de Registro e Controle', 3),
            (4, 'Comissão Disciplinar', 4),
            (5, 'Coordenação Psicossocial', 5),
            (6, 'Parecer Final da Direção da Unidade Prisional', 6)
        ");
    }
    
    // Insert tipos_remissao if empty
    $stmt = $db->query("SELECT COUNT(*) FROM tipos_remissao");
    if ($stmt->fetchColumn() == 0) {
        $db->exec("
            INSERT INTO tipos_remissao (id, nome, descricao, dias_por_remissao, tipo_calculo) VALUES
            (1, 'Atividade Laborativa Remunerada – Área Livre', 'Trabalho remunerado em área externa', 3, 'trabalho'),
            (2, 'Atividade Laborativa Não Remunerada – Área Livre', 'Trabalho voluntário em área externa', 3, 'trabalho'),
            (3, 'Atividade Laborativa Não Remunerada – Área Interna', 'Trabalho voluntário interno', 3, 'trabalho'),
            (4, 'Remissão por Estudo – Área Interna', 'Atividades educacionais', 12, 'estudo'),
            (5, 'Remissão por Leitura – Área Interna', 'Programa de leitura', 12, 'estudo'),
            (6, 'Remissão por Artesanato – Área Interna', 'Atividades de artesanato', 3, 'trabalho')
        ");
    }
    
    // Insert unidades if empty
    $stmt = $db->query("SELECT COUNT(*) FROM unidades");
    if ($stmt->fetchColumn() == 0) {
        $db->exec("
            INSERT INTO unidades (nome, codigo) VALUES
            ('Conjunto Penal de Feira de Santana', 'CPFS'),
            ('Conjunto Penal de Jequié', 'CPJ'),
            ('Conjunto Penal de Teixeira de Freitas', 'CPTF'),
            ('Penitenciária Lemos Brito', 'PLB'),
            ('Cadeia Pública de Salvador', 'CPS'),
            ('Conjunto Penal de Itabuna', 'CPI'),
            ('Conjunto Penal de Juazeiro', 'CPJU'),
            ('Conjunto Penal de Serrinha', 'CPSE'),
            ('Conjunto Penal de Valença', 'CPV'),
            ('Conjunto Penal Feminino', 'CPF')
        ");
    }
}

function createAdminUsers($db) {
    $adminHash = password_hash('admin123', PASSWORD_DEFAULT);
    $superHash = password_hash('super123', PASSWORD_DEFAULT);
    
    $stmt = $db->prepare("INSERT INTO usuarios (nome, email, senha, perfil) VALUES (?, ?, ?, ?) ON CONFLICT (email) DO NOTHING");
    $stmt->execute(['Administrador', 'admin@sisremir.ba.gov.br', $adminHash, 'administrativo']);
    $stmt->execute(['Superintendente', 'super@sisremir.ba.gov.br', $superHash, 'superintendente']);
}

// Only run database setup when manually triggered via setup_database.php
// Do NOT run on every request to prevent data issues
