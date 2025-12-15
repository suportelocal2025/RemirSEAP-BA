<?php
require_once __DIR__ . '/../models/Formulario.php';
require_once __DIR__ . '/../models/Setor.php';
require_once __DIR__ . '/../../config/session.php';

class SetorController {
    public function formulario($token) {
        $formularioModel = new Formulario();
        $formulario = $formularioModel->findByToken($token);
        
        if (!$formulario) {
            flash('error', 'Link inválido ou expirado');
            header('Location: /login');
            exit;
        }
        
        require __DIR__ . '/../views/setor/formulario.php';
    }

    public function salvarFormulario() {
        $token = $_POST['token'] ?? '';
        $parecer = $_POST['parecer'] ?? '';
        $observacoes = $_POST['observacoes'] ?? '';
        
        $formularioModel = new Formulario();
        $formulario = $formularioModel->findByToken($token);
        
        if (!$formulario) {
            flash('error', 'Formulário não encontrado');
            header('Location: /login');
            exit;
        }
        
        if (empty($parecer)) {
            flash('error', 'O parecer é obrigatório');
            header('Location: /setor/' . $token);
            exit;
        }
        
        $formularioModel->update($formulario['id'], [
            'parecer' => $parecer,
            'observacoes' => $observacoes,
            'usuario_id' => $_SESSION['user_id'] ?? null
        ]);
        
        flash('success', 'Formulário salvo com sucesso');
        header('Location: /setor/' . $token);
        exit;
    }
}
