<?php
require_once __DIR__ . '/../../config/database.php';

class TipoRemissao {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findAll() {
        $stmt = $this->db->query("SELECT * FROM tipos_remissao ORDER BY id");
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM tipos_remissao WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function getTipos() {
        return [
            1 => 'Atividade Laborativa Remunerada – Área Livre',
            2 => 'Atividade Laborativa Não Remunerada – Área Livre',
            3 => 'Atividade Laborativa Não Remunerada – Área Interna',
            4 => 'Remissão por Estudo – Área Interna',
            5 => 'Remissão por Leitura – Área Interna',
            6 => 'Remissão por Artesanato – Área Interna'
        ];
    }
}

class TipoRemissaoModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findAll() {
        $stmt = $this->db->query("SELECT * FROM tipos_remissao ORDER BY id");
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM tipos_remissao WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function updateCalculo($id, $diasPorRemissao, $tipoCalculo) {
        $stmt = $this->db->prepare("UPDATE tipos_remissao SET dias_por_remissao = ?, tipo_calculo = ? WHERE id = ?");
        return $stmt->execute([$diasPorRemissao, $tipoCalculo, $id]);
    }

    public function calcularDiasRemidos($diasTrabalhados, $tipoRemissaoId) {
        $tipo = $this->findById($tipoRemissaoId);
        $divisor = $tipo['dias_por_remissao'] ?? 3;
        return floor($diasTrabalhados / $divisor);
    }
}
