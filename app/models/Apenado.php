<?php
require_once __DIR__ . '/../../config/database.php';

class Apenado {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findAll() {
        $stmt = $this->db->query("
            SELECT a.*, u.nome as unidade_nome, s.nome as setor_solicitante_nome, sol.token as solicitacao_token, sol.status as solicitacao_status,
            (SELECT COALESCE(SUM(ar.dias_trabalhados), 0) FROM apenado_remissao ar WHERE ar.apenado_id = a.id) as total_dias_trabalhados,
            (SELECT COALESCE(SUM(FLOOR(ar.dias_trabalhados / COALESCE(tr.dias_por_remissao, 3))), 0) 
             FROM apenado_remissao ar 
             LEFT JOIN tipos_remissao tr ON ar.tipo_remissao_id = tr.id
             WHERE ar.apenado_id = a.id) as total_dias_remidos
            FROM apenados a 
            LEFT JOIN unidades u ON a.unidade_id = u.id 
            LEFT JOIN setores s ON a.setor_solicitante_id = s.id
            LEFT JOIN solicitacoes sol ON sol.apenado_id = a.id
            ORDER BY a.nome
        ");
        return $stmt->fetchAll();
    }

    public function findByUnidade($unidadeId) {
        $stmt = $this->db->prepare("
            SELECT a.*, u.nome as unidade_nome, s.nome as setor_solicitante_nome, sol.token as solicitacao_token, sol.status as solicitacao_status,
            (SELECT COALESCE(SUM(ar.dias_trabalhados), 0) FROM apenado_remissao ar WHERE ar.apenado_id = a.id) as total_dias_trabalhados,
            (SELECT COALESCE(SUM(FLOOR(ar.dias_trabalhados / COALESCE(tr.dias_por_remissao, 3))), 0) 
             FROM apenado_remissao ar 
             LEFT JOIN tipos_remissao tr ON ar.tipo_remissao_id = tr.id
             WHERE ar.apenado_id = a.id) as total_dias_remidos
            FROM apenados a 
            LEFT JOIN unidades u ON a.unidade_id = u.id 
            LEFT JOIN setores s ON a.setor_solicitante_id = s.id
            LEFT JOIN solicitacoes sol ON sol.apenado_id = a.id
            WHERE a.unidade_id = ?
            ORDER BY a.nome
        ");
        $stmt->execute([$unidadeId]);
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("
            SELECT a.*, u.nome as unidade_nome 
            FROM apenados a 
            LEFT JOIN unidades u ON a.unidade_id = u.id 
            WHERE a.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function findComRemissaoMaior30() {
        $stmt = $this->db->query("
            SELECT a.*, u.nome as unidade_nome,
            COALESCE(sub.total_dias_trabalhados, 0) as total_dias_trabalhados,
            COALESCE(sub.total_dias_remidos, 0) as total_dias_remidos
            FROM apenados a 
            LEFT JOIN unidades u ON a.unidade_id = u.id 
            LEFT JOIN (
                SELECT ar.apenado_id, 
                       SUM(ar.dias_trabalhados) as total_dias_trabalhados,
                       SUM(FLOOR(ar.dias_trabalhados / COALESCE(tr.dias_por_remissao, 3))) as total_dias_remidos
                FROM apenado_remissao ar
                LEFT JOIN tipos_remissao tr ON ar.tipo_remissao_id = tr.id
                GROUP BY ar.apenado_id
            ) sub ON sub.apenado_id = a.id
            WHERE COALESCE(sub.total_dias_remidos, 0) >= 30
            ORDER BY sub.total_dias_remidos DESC
        ");
        return $stmt->fetchAll();
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO apenados (nome, matricula, data_entrada, unidade_id, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$data['nome'], $data['matricula'], $data['data_entrada'] ?? null, $data['unidade_id']]);
        return $this->db->lastInsertId();
    }

    public function createSimple($data) {
        $stmt = $this->db->prepare("INSERT INTO apenados (nome, matricula, unidade_id, setor_solicitante_id, status_processo, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->execute([
            $data['nome'], 
            $data['matricula'], 
            $data['unidade_id'],
            $data['setor_solicitante_id'] ?? null,
            $data['status_processo'] ?? 'aguardando_parecer'
        ]);
        return $this->db->lastInsertId();
    }
    
    public function updateStatusProcesso($id, $status) {
        $stmt = $this->db->prepare("UPDATE apenados SET status_processo = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE apenados SET nome = ?, matricula = ?, data_entrada = ?, unidade_id = ? WHERE id = ?");
        return $stmt->execute([$data['nome'], $data['matricula'], $data['data_entrada'], $data['unidade_id'], $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM apenados WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function count() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM apenados");
        return $stmt->fetch()['total'];
    }

    public function countByUnidade($unidadeId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM apenados WHERE unidade_id = ?");
        $stmt->execute([$unidadeId]);
        return $stmt->fetch()['total'];
    }

    public function countComRemissaoMaior30() {
        $stmt = $this->db->query("
            SELECT COUNT(*) as total FROM (
                SELECT a.id
                FROM apenados a 
                LEFT JOIN (
                    SELECT apenado_id, SUM(FLOOR(dias_trabalhados / 3)) as total_dias_remidos
                    FROM apenado_remissao 
                    GROUP BY apenado_id
                ) sub ON sub.apenado_id = a.id
                WHERE COALESCE(sub.total_dias_remidos, 0) >= 30
            ) as counted
        ");
        return $stmt->fetch()['total'];
    }
}
