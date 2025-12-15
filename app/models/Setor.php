<?php
require_once __DIR__ . '/../../config/database.php';

class Setor {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findAll() {
        $stmt = $this->db->query("SELECT * FROM setores ORDER BY ordem");
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM setores WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function getSetores() {
        return [
            1 => 'Coordenação de Segurança',
            2 => 'Coordenação de Cadastro de Visitas',
            3 => 'Coordenação de Registro e Controle',
            4 => 'Comissão Disciplinar',
            5 => 'Coordenação Psicossocial',
            6 => 'Parecer Final da Direção da Unidade Prisional'
        ];
    }
}
