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
            SELECT id FROM formularios 
            WHERE setor_id = ? AND acesso_usuario = ? AND acesso_senha = ?
            LIMIT 1
        ");
        $stmt->execute([$setorId, $usuario, $senha]);
        return $stmt->fetch() !== false;
    }
    
    public function getCredenciaisSetor($setorId) {
        $stmt = $this->db->prepare("
            SELECT acesso_usuario, acesso_senha FROM formularios 
            WHERE setor_id = ? AND acesso_usuario IS NOT NULL AND acesso_usuario != ''
            LIMIT 1
        ");
        $stmt->execute([$setorId]);
        return $stmt->fetch();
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
