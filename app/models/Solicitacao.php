<?php
require_once __DIR__ . '/../../config/database.php';

class Solicitacao {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function create($apenadoId, $setorId) {
        $token = bin2hex(random_bytes(32));
        $stmt = $this->db->prepare("INSERT INTO solicitacoes (apenado_id, setor_id, status, token, created_at) VALUES (?, ?, 'pendente', ?, NOW())");
        $stmt->execute([$apenadoId, $setorId, $token]);
        return $this->db->lastInsertId();
    }
    
    public function findByToken($token) {
        $stmt = $this->db->prepare("
            SELECT sol.*, s.nome as setor_nome, a.nome as apenado_nome, a.matricula, u.nome as unidade_nome
            FROM solicitacoes sol 
            LEFT JOIN setores s ON sol.setor_id = s.id 
            LEFT JOIN apenados a ON sol.apenado_id = a.id
            LEFT JOIN unidades u ON a.unidade_id = u.id
            WHERE sol.token = ?
        ");
        $stmt->execute([$token]);
        return $stmt->fetch();
    }
    
    public function findByApenado($apenadoId) {
        $stmt = $this->db->prepare("
            SELECT sol.*, s.nome as setor_nome
            FROM solicitacoes sol 
            LEFT JOIN setores s ON sol.setor_id = s.id 
            WHERE sol.apenado_id = ?
            ORDER BY sol.created_at DESC
        ");
        $stmt->execute([$apenadoId]);
        return $stmt->fetch();
    }
    
    public function aprovar($id, $usuario, $observacoes = '') {
        $stmt = $this->db->prepare("
            UPDATE solicitacoes 
            SET status = 'favoravel', 
                parecer = 'Parecer Favorável',
                observacoes = ?,
                preenchido_em = NOW(),
                preenchido_por_usuario = ?
            WHERE id = ?
        ");
        return $stmt->execute([$observacoes, $usuario, $id]);
    }
    
    public function rejeitar($id, $usuario, $observacoes = '') {
        $stmt = $this->db->prepare("
            UPDATE solicitacoes 
            SET status = 'nao_favoravel', 
                parecer = 'Parecer Não Favorável',
                observacoes = ?,
                preenchido_em = NOW(),
                preenchido_por_usuario = ?
            WHERE id = ?
        ");
        return $stmt->execute([$observacoes, $usuario, $id]);
    }
    
    public function verificarCredenciais($setorId, $usuario, $senha) {
        $stmt = $this->db->prepare("
            SELECT id FROM setor_credenciais 
            WHERE setor_id = ? AND usuario = ? AND senha = ?
            LIMIT 1
        ");
        $stmt->execute([$setorId, $usuario, $senha]);
        return $stmt->fetch() !== false;
    }
    
    public function getCredenciaisSetor($setorId) {
        $stmt = $this->db->prepare("
            SELECT usuario, senha FROM setor_credenciais 
            WHERE setor_id = ?
            LIMIT 1
        ");
        $stmt->execute([$setorId]);
        return $stmt->fetch();
    }
    
    public function salvarCredenciaisSetor($setorId, $usuario, $senha) {
        $stmt = $this->db->prepare("
            INSERT INTO setor_credenciais (setor_id, usuario, senha, updated_at) 
            VALUES (?, ?, ?, NOW())
            ON CONFLICT (setor_id) DO UPDATE SET usuario = ?, senha = ?, updated_at = NOW()
        ");
        return $stmt->execute([$setorId, $usuario, $senha, $usuario, $senha]);
    }
    
    public function getTodasCredenciais() {
        $stmt = $this->db->query("
            SELECT sc.*, s.nome as setor_nome 
            FROM setor_credenciais sc 
            LEFT JOIN setores s ON sc.setor_id = s.id
            ORDER BY s.ordem
        ");
        return $stmt->fetchAll();
    }
    
    public function getLogs() {
        $stmt = $this->db->query("
            SELECT sol.*, s.nome as setor_nome, a.nome as apenado_nome, a.matricula, u.nome as unidade_nome
            FROM solicitacoes sol 
            LEFT JOIN setores s ON sol.setor_id = s.id 
            LEFT JOIN apenados a ON sol.apenado_id = a.id
            LEFT JOIN unidades u ON a.unidade_id = u.id
            WHERE sol.status != 'pendente'
            ORDER BY sol.preenchido_em DESC
        ");
        return $stmt->fetchAll();
    }
}
