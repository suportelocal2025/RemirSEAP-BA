<?php
require_once __DIR__ . '/../../config/database.php';

class Formulario {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findByApenadoRemissao($apenadoRemissaoId) {
        $stmt = $this->db->prepare("
            SELECT f.*, s.nome as setor_nome, u.nome as usuario_nome
            FROM formularios f 
            LEFT JOIN setores s ON f.setor_id = s.id 
            LEFT JOIN usuarios u ON f.preenchido_por = u.id
            WHERE f.apenado_remissao_id = ? 
            ORDER BY s.ordem
        ");
        $stmt->execute([$apenadoRemissaoId]);
        return $stmt->fetchAll();
    }

    public function findByToken($token) {
        $stmt = $this->db->prepare("
            SELECT f.*, s.nome as setor_nome, a.nome as apenado_nome, a.matricula,
                   ar.tipo_remissao_id, tr.nome as tipo_remissao_nome
            FROM formularios f 
            LEFT JOIN setores s ON f.setor_id = s.id 
            LEFT JOIN apenado_remissao ar ON f.apenado_remissao_id = ar.id
            LEFT JOIN apenados a ON ar.apenado_id = a.id
            LEFT JOIN tipos_remissao tr ON ar.tipo_remissao_id = tr.id
            WHERE f.token = ?
        ");
        $stmt->execute([$token]);
        return $stmt->fetch();
    }

    public function findBySetor($setorId) {
        $stmt = $this->db->prepare("
            SELECT f.*, s.nome as setor_nome, a.nome as apenado_nome, a.matricula,
                   ar.tipo_remissao_id, tr.nome as tipo_remissao_nome, u.nome as unidade_nome
            FROM formularios f 
            LEFT JOIN setores s ON f.setor_id = s.id 
            LEFT JOIN apenado_remissao ar ON f.apenado_remissao_id = ar.id
            LEFT JOIN apenados a ON ar.apenado_id = a.id
            LEFT JOIN tipos_remissao tr ON ar.tipo_remissao_id = tr.id
            LEFT JOIN unidades u ON a.unidade_id = u.id
            WHERE f.setor_id = ?
            ORDER BY f.status ASC, f.created_at DESC
        ");
        $stmt->execute([$setorId]);
        return $stmt->fetchAll();
    }

    public function findByUnidade($unidadeId, $filtroSetor = null, $filtroStatus = null) {
        $sql = "
            SELECT f.*, s.nome as setor_nome, a.nome as apenado_nome, a.matricula,
                   ar.tipo_remissao_id, tr.nome as tipo_remissao_nome, u.nome as unidade_nome
            FROM formularios f 
            LEFT JOIN setores s ON f.setor_id = s.id 
            LEFT JOIN apenado_remissao ar ON f.apenado_remissao_id = ar.id
            LEFT JOIN apenados a ON ar.apenado_id = a.id
            LEFT JOIN tipos_remissao tr ON ar.tipo_remissao_id = tr.id
            LEFT JOIN unidades u ON a.unidade_id = u.id
            WHERE a.unidade_id = ?
        ";
        $params = [$unidadeId];
        
        if ($filtroSetor) {
            $sql .= " AND f.setor_id = ?";
            $params[] = $filtroSetor;
        }
        if ($filtroStatus) {
            $sql .= " AND f.status = ?";
            $params[] = $filtroStatus;
        }
        
        $sql .= " ORDER BY f.status ASC, a.nome, s.ordem";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findAll($filtroSetor = null, $filtroStatus = null) {
        $sql = "
            SELECT f.*, s.nome as setor_nome, a.nome as apenado_nome, a.matricula,
                   ar.tipo_remissao_id, tr.nome as tipo_remissao_nome, u.nome as unidade_nome
            FROM formularios f 
            LEFT JOIN setores s ON f.setor_id = s.id 
            LEFT JOIN apenado_remissao ar ON f.apenado_remissao_id = ar.id
            LEFT JOIN apenados a ON ar.apenado_id = a.id
            LEFT JOIN tipos_remissao tr ON ar.tipo_remissao_id = tr.id
            LEFT JOIN unidades u ON a.unidade_id = u.id
            WHERE 1=1
        ";
        $params = [];
        
        if ($filtroSetor) {
            $sql .= " AND f.setor_id = ?";
            $params[] = $filtroSetor;
        }
        if ($filtroStatus) {
            $sql .= " AND f.status = ?";
            $params[] = $filtroStatus;
        }
        
        $sql .= " ORDER BY f.status ASC, a.nome, s.ordem";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("
            SELECT f.*, s.nome as setor_nome, a.nome as apenado_nome, a.matricula,
                   ar.tipo_remissao_id, tr.nome as tipo_remissao_nome, u.nome as unidade_nome
            FROM formularios f 
            LEFT JOIN setores s ON f.setor_id = s.id 
            LEFT JOIN apenado_remissao ar ON f.apenado_remissao_id = ar.id
            LEFT JOIN apenados a ON ar.apenado_id = a.id
            LEFT JOIN tipos_remissao tr ON ar.tipo_remissao_id = tr.id
            LEFT JOIN unidades u ON a.unidade_id = u.id
            WHERE f.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function updateCredenciais($id, $usuario, $senha) {
        $stmt = $this->db->prepare("UPDATE formularios SET acesso_usuario = ?, acesso_senha = ? WHERE id = ?");
        return $stmt->execute([$usuario, $senha, $id]);
    }

    public function create($data) {
        $token = bin2hex(random_bytes(32));
        $stmt = $this->db->prepare("INSERT INTO formularios (apenado_remissao_id, setor_id, status, token, created_at) VALUES (?, ?, 'pendente', ?, NOW())");
        $stmt->execute([$data['apenado_remissao_id'], $data['setor_id'], $token]);
        return $this->db->lastInsertId();
    }

    public function createAllForRemissao($apenadoRemissaoId) {
        $setores = Setor::getSetores();
        foreach ($setores as $setorId => $nome) {
            $this->create([
                'apenado_remissao_id' => $apenadoRemissaoId,
                'setor_id' => $setorId
            ]);
        }
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE formularios SET parecer = ?, observacoes = ?, status = 'preenchido', preenchido_em = NOW(), preenchido_por = ? WHERE id = ?");
        return $stmt->execute([$data['parecer'], $data['observacoes'] ?? '', $data['usuario_id'] ?? null, $id]);
    }

    public function getStatusGeral($apenadoRemissaoId) {
        $stmt = $this->db->prepare("
            SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status = 'preenchido' THEN 1 ELSE 0 END) as preenchidos
            FROM formularios 
            WHERE apenado_remissao_id = ?
        ");
        $stmt->execute([$apenadoRemissaoId]);
        return $stmt->fetch();
    }

    public function getLogsPreenchimento() {
        $stmt = $this->db->query("
            SELECT f.*, s.nome as setor_nome, a.nome as apenado_nome, a.matricula,
                   u.nome as usuario_nome, u.email as usuario_email,
                   un.nome as unidade_nome,
                   ar.tipo_remissao_id, tr.nome as tipo_remissao_nome
            FROM formularios f 
            LEFT JOIN setores s ON f.setor_id = s.id 
            LEFT JOIN apenado_remissao ar ON f.apenado_remissao_id = ar.id
            LEFT JOIN apenados a ON ar.apenado_id = a.id
            LEFT JOIN tipos_remissao tr ON ar.tipo_remissao_id = tr.id
            LEFT JOIN unidades un ON a.unidade_id = un.id
            LEFT JOIN usuarios u ON f.preenchido_por = u.id
            WHERE f.status = 'preenchido'
            ORDER BY f.preenchido_em DESC
        ");
        return $stmt->fetchAll();
    }

    public function getTimelineByRemissao($apenadoRemissaoId) {
        $stmt = $this->db->prepare("
            SELECT f.*, s.nome as setor_nome, s.ordem as setor_ordem,
                   u.nome as usuario_nome
            FROM formularios f 
            LEFT JOIN setores s ON f.setor_id = s.id 
            LEFT JOIN usuarios u ON f.preenchido_por = u.id
            WHERE f.apenado_remissao_id = ?
            ORDER BY s.ordem
        ");
        $stmt->execute([$apenadoRemissaoId]);
        return $stmt->fetchAll();
    }
}
