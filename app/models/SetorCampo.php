<?php
require_once __DIR__ . '/../../config/database.php';

class SetorCampo {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findBySetor($setorId) {
        $stmt = $this->db->prepare("SELECT * FROM setor_campos WHERE setor_id = ? ORDER BY ordem");
        $stmt->execute([$setorId]);
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM setor_campos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO setor_campos (setor_id, nome, tipo, obrigatorio, ordem, opcoes, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $stmt->execute([
            $data['setor_id'],
            $data['nome'],
            $data['tipo'] ?? 'text',
            $data['obrigatorio'] ?? false,
            $data['ordem'] ?? 0,
            $data['opcoes'] ?? null
        ]);
        return $this->db->lastInsertId();
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE setor_campos SET nome = ?, tipo = ?, obrigatorio = ?, ordem = ?, opcoes = ? WHERE id = ?");
        return $stmt->execute([
            $data['nome'],
            $data['tipo'] ?? 'text',
            $data['obrigatorio'] ?? false,
            $data['ordem'] ?? 0,
            $data['opcoes'] ?? null,
            $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM setor_campos WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getAllGroupedBySetor() {
        $stmt = $this->db->query("SELECT * FROM setor_campos ORDER BY setor_id, ordem");
        $campos = $stmt->fetchAll();
        
        $grouped = [];
        foreach ($campos as $campo) {
            $grouped[$campo['setor_id']][] = $campo;
        }
        return $grouped;
    }

    public static function getTiposCampo() {
        return [
            'text' => 'Texto curto',
            'textarea' => 'Texto longo',
            'select' => 'Seleção (dropdown)',
            'radio' => 'Escolha única',
            'checkbox' => 'Checkbox (Sim/Não)',
            'date' => 'Data',
            'number' => 'Número'
        ];
    }
}
