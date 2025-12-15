<?php
require_once __DIR__ . '/../../config/database.php';

class Apenado {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findAll() {
        $stmt = $this->db->query("
            SELECT a.*, u.nome as unidade_nome,
            (SELECT COALESCE(SUM(ar.dias_trabalhados), 0) FROM apenado_remissao ar WHERE ar.apenado_id = a.id) as total_dias_trabalhados,
            (SELECT COALESCE(SUM(FLOOR(ar.dias_trabalhados / 3)), 0) FROM apenado_remissao ar WHERE ar.apenado_id = a.id) as total_dias_remidos
            FROM apenados a 
            LEFT JOIN unidades u ON a.unidade_id = u.id 
            ORDER BY a.nome
        ");
        return $stmt->fetchAll();
    }

    public function findByUnidade($unidadeId) {
        $stmt = $this->db->prepare("
            SELECT a.*, u.nome as unidade_nome,
            (SELECT COALESCE(SUM(ar.dias_trabalhados), 0) FROM apenado_remissao ar WHERE ar.apenado_id = a.id) as total_dias_trabalhados,
            (SELECT COALESCE(SUM(FLOOR(ar.dias_trabalhados / 3)), 0) FROM apenado_remissao ar WHERE ar.apenado_id = a.id) as total_dias_remidos
            FROM apenados a 
            LEFT JOIN unidades u ON a.unidade_id = u.id 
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
            (SELECT COALESCE(SUM(ar.dias_trabalhados), 0) FROM apenado_remissao ar WHERE ar.apenado_id = a.id) as total_dias_trabalhados,
            (SELECT COALESCE(SUM(FLOOR(ar.dias_trabalhados / 3)), 0) FROM apenado_remissao ar WHERE ar.apenado_id = a.id) as total_dias_remidos
            FROM apenados a 
            LEFT JOIN unidades u ON a.unidade_id = u.id 
            HAVING (SELECT COALESCE(SUM(FLOOR(ar.dias_trabalhados / 3)), 0) FROM apenado_remissao ar WHERE ar.apenado_id = a.id) >= 30
            ORDER BY total_dias_remidos DESC
        ");
        return $stmt->fetchAll();
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO apenados (nome, matricula, data_entrada, unidade_id, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$data['nome'], $data['matricula'], $data['data_entrada'], $data['unidade_id']]);
        return $this->db->lastInsertId();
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
                SELECT a.id,
                (SELECT COALESCE(SUM(FLOOR(ar.dias_trabalhados / 3)), 0) FROM apenado_remissao ar WHERE ar.apenado_id = a.id) as total_dias_remidos
                FROM apenados a 
                HAVING (SELECT COALESCE(SUM(FLOOR(ar.dias_trabalhados / 3)), 0) FROM apenado_remissao ar WHERE ar.apenado_id = a.id) >= 30
            ) as sub
        ");
        return $stmt->fetch()['total'];
    }
}
