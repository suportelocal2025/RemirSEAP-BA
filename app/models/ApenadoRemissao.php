<?php
require_once __DIR__ . '/../../config/database.php';

class ApenadoRemissao {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findByApenado($apenadoId) {
        $stmt = $this->db->prepare("
            SELECT ar.*, tr.nome as tipo_nome, tr.tipo_calculo, tr.dias_por_remissao
            FROM apenado_remissao ar 
            LEFT JOIN tipos_remissao tr ON ar.tipo_remissao_id = tr.id 
            WHERE ar.apenado_id = ? 
            ORDER BY ar.created_at DESC
        ");
        $stmt->execute([$apenadoId]);
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM apenado_remissao WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $token = bin2hex(random_bytes(32));
        $stmt = $this->db->prepare("INSERT INTO apenado_remissao (apenado_id, tipo_remissao_id, dias_trabalhados, data_inicio, data_fim, token, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $stmt->execute([
            $data['apenado_id'],
            $data['tipo_remissao_id'],
            $data['dias_trabalhados'] ?? 0,
            $data['data_inicio'],
            $data['data_fim'] ?? null,
            $token
        ]);
        return $this->db->lastInsertId();
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE apenado_remissao SET dias_trabalhados = ?, data_inicio = ?, data_fim = ? WHERE id = ?");
        return $stmt->execute([$data['dias_trabalhados'], $data['data_inicio'], $data['data_fim'] ?? null, $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM apenado_remissao WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function calcularDiasRemidos($apenadoId) {
        $stmt = $this->db->prepare("
            SELECT SUM(FLOOR(ar.dias_trabalhados / COALESCE(tr.dias_por_remissao, 3))) as total 
            FROM apenado_remissao ar
            LEFT JOIN tipos_remissao tr ON ar.tipo_remissao_id = tr.id
            WHERE ar.apenado_id = ?
        ");
        $stmt->execute([$apenadoId]);
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }

    public function getTotalPorTipo($apenadoId) {
        $stmt = $this->db->prepare("
            SELECT tr.nome, tr.tipo_calculo, tr.dias_por_remissao,
                   SUM(ar.dias_trabalhados) as dias_trabalhados, 
                   SUM(FLOOR(ar.dias_trabalhados / COALESCE(tr.dias_por_remissao, 3))) as dias_remidos
            FROM apenado_remissao ar
            LEFT JOIN tipos_remissao tr ON ar.tipo_remissao_id = tr.id
            WHERE ar.apenado_id = ?
            GROUP BY ar.tipo_remissao_id, tr.nome, tr.tipo_calculo, tr.dias_por_remissao
        ");
        $stmt->execute([$apenadoId]);
        return $stmt->fetchAll();
    }

    public function iniciarContagem($id) {
        $stmt = $this->db->prepare("UPDATE apenado_remissao SET data_inicio = CURRENT_DATE WHERE id = ? AND data_inicio IS NULL");
        return $stmt->execute([$id]);
    }

    public function atualizarDiasTrabalhados($id, $diasTrabalhados) {
        $stmt = $this->db->prepare("UPDATE apenado_remissao SET dias_trabalhados = ? WHERE id = ?");
        return $stmt->execute([$diasTrabalhados, $id]);
    }
}
