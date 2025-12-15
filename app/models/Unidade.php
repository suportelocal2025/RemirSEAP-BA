<?php
require_once __DIR__ . '/../../config/database.php';

class Unidade {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findAll() {
        $stmt = $this->db->query("SELECT u.*, (SELECT COUNT(*) FROM apenados a WHERE a.unidade_id = u.id) as total_apenados FROM unidades u ORDER BY u.nome");
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM unidades WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function findByGestor($gestorId) {
        $stmt = $this->db->prepare("SELECT * FROM unidades WHERE gestor_id = ?");
        $stmt->execute([$gestorId]);
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO unidades (nome, codigo, gestor_id, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$data['nome'], $data['codigo'], $data['gestor_id'] ?? null]);
        return $this->db->lastInsertId();
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE unidades SET nome = ?, codigo = ?, gestor_id = ? WHERE id = ?");
        return $stmt->execute([$data['nome'], $data['codigo'], $data['gestor_id'] ?? null, $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM unidades WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function count() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM unidades");
        return $stmt->fetch()['total'];
    }
}
