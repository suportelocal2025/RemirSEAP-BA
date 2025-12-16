<?php
require_once __DIR__ . '/../../config/database.php';

class FormularioResposta {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findByFormulario($formularioId) {
        $stmt = $this->db->prepare("
            SELECT fr.*, sc.nome as campo_nome, sc.tipo as campo_tipo
            FROM formulario_respostas fr
            LEFT JOIN setor_campos sc ON fr.campo_id = sc.id
            WHERE fr.formulario_id = ?
            ORDER BY sc.ordem
        ");
        $stmt->execute([$formularioId]);
        return $stmt->fetchAll();
    }

    public function save($formularioId, $campoId, $valor) {
        $stmt = $this->db->prepare("
            INSERT INTO formulario_respostas (formulario_id, campo_id, valor, created_at)
            VALUES (?, ?, ?, NOW())
            ON CONFLICT (formulario_id, campo_id) DO UPDATE SET valor = EXCLUDED.valor
        ");
        return $stmt->execute([$formularioId, $campoId, $valor]);
    }

    public function saveMultiple($formularioId, $respostas) {
        foreach ($respostas as $campoId => $valor) {
            $this->save($formularioId, $campoId, $valor);
        }
    }
}
