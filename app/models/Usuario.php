<?php
require_once __DIR__ . '/../../config/database.php';

class Usuario {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT u.*, up.nome as unidade_nome FROM usuarios u LEFT JOIN unidades up ON u.unidade_id = up.id WHERE u.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function findAll() {
        $stmt = $this->db->query("SELECT u.*, up.nome as unidade_nome FROM usuarios u LEFT JOIN unidades up ON u.unidade_id = up.id ORDER BY u.nome");
        return $stmt->fetchAll();
    }

    public function findByPerfil($perfil) {
        $stmt = $this->db->prepare("SELECT u.*, up.nome as unidade_nome FROM usuarios u LEFT JOIN unidades up ON u.unidade_id = up.id WHERE u.perfil = ? ORDER BY u.nome");
        $stmt->execute([$perfil]);
        return $stmt->fetchAll();
    }

    public function findByUnidade($unidadeId) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE unidade_id = ? ORDER BY nome");
        $stmt->execute([$unidadeId]);
        return $stmt->fetchAll();
    }

    public function findBySetor($setorId) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE setor_id = ? AND perfil = 'setor' ORDER BY nome");
        $stmt->execute([$setorId]);
        return $stmt->fetchAll();
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO usuarios (nome, email, senha, perfil, unidade_id, setor_id, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $stmt->execute([
            $data['nome'],
            $data['email'],
            password_hash($data['senha'], PASSWORD_DEFAULT),
            $data['perfil'],
            $data['unidade_id'] ?? null,
            $data['setor_id'] ?? null
        ]);
        return $this->db->lastInsertId();
    }

    public function update($id, $data) {
        $fields = ['nome = ?', 'email = ?', 'perfil = ?', 'unidade_id = ?', 'setor_id = ?'];
        $values = [$data['nome'], $data['email'], $data['perfil'], $data['unidade_id'] ?? null, $data['setor_id'] ?? null];
        
        if (!empty($data['senha'])) {
            $fields[] = 'senha = ?';
            $values[] = password_hash($data['senha'], PASSWORD_DEFAULT);
        }
        
        $values[] = $id;
        $sql = "UPDATE usuarios SET " . implode(', ', $fields) . " WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($values);
    }

    public function updateUnidadeOnly($id, $unidadeId) {
        $stmt = $this->db->prepare("UPDATE usuarios SET unidade_id = ? WHERE id = ?");
        return $stmt->execute([$unidadeId, $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM usuarios WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
}
