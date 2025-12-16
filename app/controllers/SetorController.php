<?php
require_once __DIR__ . '/../models/Formulario.php';
require_once __DIR__ . '/../models/Setor.php';
require_once __DIR__ . '/../models/SetorCampo.php';
require_once __DIR__ . '/../models/FormularioResposta.php';
require_once __DIR__ . '/../../config/session.php';

class SetorController {
    public function dashboard() {
        requireRole('setor');
        $user = getCurrentUser();
        $setorId = $user['setor_id'];
        
        if (!$setorId) {
            flash('error', 'Usuário não vinculado a um setor');
            header('Location: /login');
            exit;
        }
        
        $formularioModel = new Formulario();
        $formularios = $formularioModel->findBySetor($setorId);
        $setorNome = Setor::getSetores()[$setorId] ?? 'Setor';
        
        require __DIR__ . '/../views/setor/dashboard.php';
    }

    public function formulario($token) {
        $formularioModel = new Formulario();
        $formulario = $formularioModel->findByToken($token);
        
        if (!$formulario) {
            flash('error', 'Link inválido ou expirado');
            header('Location: /login');
            exit;
        }
        
        $setorCampoModel = new SetorCampo();
        $camposConfigurados = $setorCampoModel->findBySetor($formulario['setor_id']);
        
        $respostaModel = new FormularioResposta();
        $respostas = $respostaModel->findByFormulario($formulario['id']);
        $respostasMap = [];
        foreach ($respostas as $r) {
            $respostasMap[$r['campo_id']] = $r['valor'];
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
        
        $setorCampoModel = new SetorCampo();
        $camposConfigurados = $setorCampoModel->findBySetor($formulario['setor_id']);
        $camposData = $_POST['campos'] ?? [];
        
        foreach ($camposConfigurados as $campo) {
            if ($campo['obrigatorio']) {
                $valor = $camposData[$campo['id']] ?? '';
                if (empty(trim($valor))) {
                    flash('error', 'O campo "' . $campo['nome'] . '" é obrigatório');
                    header('Location: /setor/' . $token);
                    exit;
                }
            }
        }
        
        $respostaModel = new FormularioResposta();
        foreach ($camposData as $campoId => $valor) {
            $respostaModel->save($formulario['id'], $campoId, $valor);
        }
        
        $usuarioId = null;
        if (isLoggedIn()) {
            $usuarioId = $_SESSION['user_id'] ?? null;
        }
        
        $formularioModel->update($formulario['id'], [
            'parecer' => $parecer,
            'observacoes' => $observacoes,
            'usuario_id' => $usuarioId
        ]);
        
        flash('success', 'Formulário salvo com sucesso');
        
        if (isLoggedIn() && getCurrentUser()['perfil'] === 'setor') {
            header('Location: /setor/dashboard');
        } else {
            header('Location: /setor/' . $token);
        }
        exit;
    }
}
