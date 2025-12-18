<?php
require_once __DIR__ . '/../models/Apenado.php';
require_once __DIR__ . '/../models/ApenadoRemissao.php';
require_once __DIR__ . '/../models/TipoRemissao.php';
require_once __DIR__ . '/../models/Formulario.php';
require_once __DIR__ . '/../models/Unidade.php';
require_once __DIR__ . '/../models/Setor.php';
require_once __DIR__ . '/../models/Solicitacao.php';
require_once __DIR__ . '/../../config/session.php';

class GestorController {
    private $unidadeId;

    public function __construct() {
        requireRole(['gestor', 'administrativo']);
        $user = getCurrentUser();
        $this->unidadeId = $user['unidade_id'];
    }

    public function index() {
        header('Location: /gestor/apenados');
        exit;
    }

    public function apenados() {
        $apenadoModel = new Apenado();
        if ($this->unidadeId) {
            $apenados = $apenadoModel->findByUnidade($this->unidadeId);
        } else {
            $apenados = $apenadoModel->findAll();
        }
        $tipos = TipoRemissao::getTipos();
        $unidadeModel = new Unidade();
        $unidade = $this->unidadeId ? $unidadeModel->findById($this->unidadeId) : null;
        require __DIR__ . '/../views/gestor/apenados.php';
    }

    public function formularios() {
        $formularioModel = new Formulario();
        $unidadeModel = new Unidade();
        $unidade = $this->unidadeId ? $unidadeModel->findById($this->unidadeId) : null;
        
        $filtroSetor = $_GET['setor'] ?? null;
        $filtroStatus = $_GET['status'] ?? null;
        
        if ($this->unidadeId) {
            $formularios = $formularioModel->findByUnidade($this->unidadeId, $filtroSetor, $filtroStatus);
        } else {
            $formularios = $formularioModel->findAll($filtroSetor, $filtroStatus);
        }
        
        $setores = Setor::getSetores();
        $baseUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'];
        
        require __DIR__ . '/../views/gestor/formularios.php';
    }

    public function salvarCredenciais() {
        $formularioModel = new Formulario();
        $id = $_POST['formulario_id'] ?? null;
        $usuario = $_POST['acesso_usuario'] ?? '';
        $senha = $_POST['acesso_senha'] ?? '';
        
        if ($id && $usuario && $senha) {
            $formularioModel->updateCredenciais($id, $usuario, $senha);
            flash('success', 'Credenciais atualizadas com sucesso');
        } else {
            flash('error', 'Preencha todos os campos');
        }
        
        header('Location: /gestor/formularios');
        exit;
    }

    public function verFormulario($id) {
        $formularioModel = new Formulario();
        $formulario = $formularioModel->findById($id);
        if (!$formulario) {
            flash('error', 'Formulário não encontrado');
            header('Location: /gestor/formularios');
            exit;
        }
        require __DIR__ . '/../views/gestor/formulario_ver.php';
    }

    public function novoApenado() {
        $apenado = null;
        $tipos = TipoRemissao::getTipos();
        $unidadeModel = new Unidade();
        $unidades = $unidadeModel->findAll();
        require __DIR__ . '/../views/gestor/apenado_form.php';
    }

    public function editarApenado($id) {
        $apenadoModel = new Apenado();
        $apenado = $apenadoModel->findById($id);
        if (!$apenado) {
            flash('error', 'Apenado não encontrado');
            header('Location: /gestor/apenados');
            exit;
        }
        $tipos = TipoRemissao::getTipos();
        $unidadeModel = new Unidade();
        $unidades = $unidadeModel->findAll();
        require __DIR__ . '/../views/gestor/apenado_form.php';
    }

    public function detalhesApenado($id) {
        $apenadoModel = new Apenado();
        $apenado = $apenadoModel->findById($id);
        if (!$apenado) {
            flash('error', 'Apenado não encontrado');
            header('Location: /gestor/apenados');
            exit;
        }
        $remissaoModel = new ApenadoRemissao();
        $remissoes = $remissaoModel->findByApenado($id);
        $totalPorTipo = $remissaoModel->getTotalPorTipo($id);
        $totalRemido = $remissaoModel->calcularDiasRemidos($id);
        $formularioModel = new Formulario();
        $tipos = TipoRemissao::getTipos();
        
        foreach ($remissoes as &$remissao) {
            $remissao['formularios'] = $formularioModel->findByApenadoRemissao($remissao['id']);
            $status = $formularioModel->getStatusGeral($remissao['id']);
            $remissao['status_formularios'] = $status;
        }
        
        require __DIR__ . '/../views/gestor/apenado_detalhes.php';
    }

    public function salvarApenadoRapido() {
        $apenadoModel = new Apenado();
        $unidadeId = !empty($_POST['unidade_id']) ? $_POST['unidade_id'] : $this->unidadeId;
        $setorSolicitanteId = !empty($_POST['setor_solicitante_id']) ? $_POST['setor_solicitante_id'] : null;
        
        $data = [
            'nome' => $_POST['nome'] ?? '',
            'matricula' => $_POST['matricula'] ?? '',
            'unidade_id' => $unidadeId ?: null,
            'setor_solicitante_id' => $setorSolicitanteId,
            'status_processo' => 'aguardando_parecer'
        ];

        if (empty($data['nome']) || empty($data['matricula'])) {
            flash('error', 'Preencha nome e matrícula');
            header('Location: /gestor/apenados');
            exit;
        }
        
        if (empty($data['setor_solicitante_id'])) {
            flash('error', 'Selecione o setor solicitante');
            header('Location: /gestor/apenados');
            exit;
        }

        try {
            $apenadoId = $apenadoModel->createSimple($data);
            
            $solicitacaoModel = new Solicitacao();
            $solicitacaoModel->create($apenadoId, $setorSolicitanteId);
            
            flash('success', 'Apenado cadastrado. Aguardando parecer do setor solicitante.');
        } catch (Exception $e) {
            flash('error', 'Erro ao cadastrar apenado: ' . $e->getMessage());
        }
        header('Location: /gestor/apenados');
        exit;
    }

    public function salvarApenado() {
        $apenadoModel = new Apenado();
        $data = [
            'nome' => $_POST['nome'] ?? '',
            'matricula' => $_POST['matricula'] ?? '',
            'data_entrada' => $_POST['data_entrada'] ?: null,
            'unidade_id' => $_POST['unidade_id'] ?: $this->unidadeId
        ];

        if (empty($data['nome']) || empty($data['matricula'])) {
            flash('error', 'Preencha nome e matrícula');
            header('Location: /gestor/apenados');
            exit;
        }

        $id = $_POST['id'] ?? null;
        if ($id) {
            $apenadoModel->update($id, $data);
            flash('success', 'Apenado atualizado com sucesso');
        } else {
            $apenadoModel->create($data);
            flash('success', 'Apenado cadastrado com sucesso');
        }

        header('Location: /gestor/apenados');
        exit;
    }

    public function excluirApenado($id) {
        $apenadoModel = new Apenado();
        $apenadoModel->delete($id);
        flash('success', 'Apenado excluído com sucesso');
        header('Location: /gestor/apenados');
        exit;
    }

    public function remissoes($apenadoId) {
        $apenadoModel = new Apenado();
        $apenado = $apenadoModel->findById($apenadoId);
        if (!$apenado) {
            flash('error', 'Apenado não encontrado');
            header('Location: /gestor/apenados');
            exit;
        }
        $remissaoModel = new ApenadoRemissao();
        $remissoes = $remissaoModel->findByApenado($apenadoId);
        $tipos = TipoRemissao::getTipos();
        require __DIR__ . '/../views/gestor/remissoes.php';
    }

    public function salvarRemissao() {
        $apenadoId = $_POST['apenado_id'] ?? '';
        $tipoRemissaoId = $_POST['tipo_remissao_id'] ?? '';

        if (empty($apenadoId) || empty($tipoRemissaoId)) {
            flash('error', 'Selecione o tipo de remissão');
            header('Location: /gestor/apenados/detalhes/' . $apenadoId);
            exit;
        }

        try {
            $remissaoModel = new ApenadoRemissao();
            $formularioModel = new Formulario();

            $data = [
                'apenado_id' => $apenadoId,
                'tipo_remissao_id' => $tipoRemissaoId,
                'dias_trabalhados' => 0,
                'data_inicio' => null,
                'data_fim' => null
            ];

            $id = $_POST['id'] ?? null;
            if ($id) {
                $remissaoModel->update($id, $data);
                flash('success', 'Remissão atualizada com sucesso');
            } else {
                $novoId = $remissaoModel->create($data);
                $formularioModel->createAllForRemissao($novoId);
                flash('success', 'Processo de remissão iniciado. Aguardando parecer favorável do Diretor para iniciar contagem.');
            }
        } catch (Exception $e) {
            flash('error', 'Erro ao salvar remissão: ' . $e->getMessage());
        }

        header('Location: /gestor/apenados/detalhes/' . $apenadoId);
        exit;
    }

    public function atualizarDiasTrabalhados() {
        $remissaoId = $_POST['remissao_id'] ?? null;
        $apenadoId = $_POST['apenado_id'] ?? null;
        $diasTrabalhados = (int)($_POST['dias_trabalhados'] ?? 0);
        
        if (!$remissaoId || !$apenadoId) {
            flash('error', 'Dados inválidos');
            header('Location: /gestor/apenados');
            exit;
        }
        
        $remissaoModel = new ApenadoRemissao();
        $remissaoModel->atualizarDiasTrabalhados($remissaoId, $diasTrabalhados);
        flash('success', 'Dias atualizados com sucesso');
        
        header('Location: /gestor/apenados/detalhes/' . $apenadoId);
        exit;
    }

    public function excluirRemissao($id) {
        $remissaoModel = new ApenadoRemissao();
        $remissao = $remissaoModel->findById($id);
        $apenadoId = $remissao['apenado_id'];
        $remissaoModel->delete($id);
        flash('success', 'Remissão excluída com sucesso');
        header('Location: /gestor/apenados/detalhes/' . $apenadoId);
        exit;
    }
}
