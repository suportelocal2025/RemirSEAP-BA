<?php
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Unidade.php';
require_once __DIR__ . '/../models/Setor.php';
require_once __DIR__ . '/../models/SetorCampo.php';
require_once __DIR__ . '/../models/Formulario.php';
require_once __DIR__ . '/../models/Solicitacao.php';
require_once __DIR__ . '/../../config/session.php';

class AdminController {
    public function __construct() {
        requireRole('administrativo');
    }

    public function index() {
        header('Location: /admin/unidades');
        exit;
    }

    public function unidades() {
        $unidadeModel = new Unidade();
        $unidades = $unidadeModel->findAll();
        $usuarioModel = new Usuario();
        $gestores = $usuarioModel->findByPerfil('gestor');
        $activeTab = 'unidades';
        require __DIR__ . '/../views/admin/unidades.php';
    }

    public function novaUnidade() {
        $unidade = null;
        $usuarioModel = new Usuario();
        $gestores = $usuarioModel->findByPerfil('gestor');
        require __DIR__ . '/../views/admin/unidade_form.php';
    }

    public function editarUnidade($id) {
        $unidadeModel = new Unidade();
        $unidade = $unidadeModel->findById($id);
        if (!$unidade) {
            flash('error', 'Unidade não encontrada');
            header('Location: /admin/unidades');
            exit;
        }
        $usuarioModel = new Usuario();
        $gestores = $usuarioModel->findByPerfil('gestor');
        require __DIR__ . '/../views/admin/unidade_form.php';
    }

    public function salvarUnidade() {
        $unidadeModel = new Unidade();
        $data = [
            'nome' => $_POST['nome'] ?? '',
            'codigo' => $_POST['codigo'] ?? '',
            'gestor_id' => $_POST['gestor_id'] ?: null
        ];

        if (empty($data['nome']) || empty($data['codigo'])) {
            flash('error', 'Preencha todos os campos obrigatórios');
            header('Location: /admin/unidades');
            exit;
        }

        $id = $_POST['id'] ?? null;
        if ($id) {
            $unidadeModel->update($id, $data);
            if ($data['gestor_id']) {
                $usuarioModel = new Usuario();
                $usuarioModel->updateUnidadeOnly($data['gestor_id'], $id);
            }
            flash('success', 'Unidade atualizada com sucesso');
        } else {
            $novoId = $unidadeModel->create($data);
            if ($data['gestor_id']) {
                $usuarioModel = new Usuario();
                $usuarioModel->updateUnidadeOnly($data['gestor_id'], $novoId);
            }
            flash('success', 'Unidade criada com sucesso');
        }

        header('Location: /admin/unidades');
        exit;
    }

    public function excluirUnidade($id) {
        $unidadeModel = new Unidade();
        $unidadeModel->delete($id);
        flash('success', 'Unidade excluída com sucesso');
        header('Location: /admin/unidades');
        exit;
    }

    public function importarUnidades() {
        if (!isset($_FILES['csv']) || $_FILES['csv']['error'] !== UPLOAD_ERR_OK) {
            flash('error', 'Erro ao enviar arquivo');
            header('Location: /admin/unidades');
            exit;
        }

        $file = fopen($_FILES['csv']['tmp_name'], 'r');
        $header = fgetcsv($file, 0, ';');
        $unidadeModel = new Unidade();
        $count = 0;

        while (($row = fgetcsv($file, 0, ';')) !== false) {
            if (count($row) >= 2) {
                $unidadeModel->create([
                    'nome' => $row[0],
                    'codigo' => $row[1],
                    'gestor_id' => null
                ]);
                $count++;
            }
        }
        fclose($file);

        flash('success', "$count unidades importadas com sucesso");
        header('Location: /admin/unidades');
        exit;
    }

    public function usuarios() {
        $usuarioModel = new Usuario();
        $usuarios = $usuarioModel->findAll();
        $unidadeModel = new Unidade();
        $unidades = $unidadeModel->findAll();
        $setores = Setor::getSetores();
        $activeTab = 'usuarios';
        require __DIR__ . '/../views/admin/usuarios.php';
    }

    public function novoUsuario() {
        $usuario = null;
        $unidadeModel = new Unidade();
        $unidades = $unidadeModel->findAll();
        $setores = Setor::getSetores();
        require __DIR__ . '/../views/admin/usuario_form.php';
    }

    public function editarUsuario($id) {
        $usuarioModel = new Usuario();
        $usuario = $usuarioModel->findById($id);
        if (!$usuario) {
            flash('error', 'Usuário não encontrado');
            header('Location: /admin/usuarios');
            exit;
        }
        $unidadeModel = new Unidade();
        $unidades = $unidadeModel->findAll();
        $setores = Setor::getSetores();
        require __DIR__ . '/../views/admin/usuario_form.php';
    }

    public function salvarUsuario() {
        $usuarioModel = new Usuario();
        $data = [
            'nome' => $_POST['nome'] ?? '',
            'email' => $_POST['email'] ?? '',
            'senha' => $_POST['senha'] ?? '',
            'perfil' => $_POST['perfil'] ?? '',
            'unidade_id' => $_POST['unidade_id'] ?: null,
            'setor_id' => $_POST['setor_id'] ?: null
        ];

        if (empty($data['nome']) || empty($data['email']) || empty($data['perfil'])) {
            flash('error', 'Preencha todos os campos obrigatórios');
            header('Location: /admin/usuarios');
            exit;
        }

        $id = $_POST['id'] ?? null;
        if ($id) {
            $usuarioModel->update($id, $data);
            flash('success', 'Usuário atualizado com sucesso');
        } else {
            if (empty($data['senha'])) {
                flash('error', 'Senha é obrigatória para novos usuários');
                header('Location: /admin/usuarios');
                exit;
            }
            $usuarioModel->create($data);
            flash('success', 'Usuário criado com sucesso');
        }

        header('Location: /admin/usuarios');
        exit;
    }

    public function excluirUsuario($id) {
        $usuarioModel = new Usuario();
        $usuarioModel->delete($id);
        flash('success', 'Usuário excluído com sucesso');
        header('Location: /admin/usuarios');
        exit;
    }

    public function importarUsuarios() {
        if (!isset($_FILES['csv']) || $_FILES['csv']['error'] !== UPLOAD_ERR_OK) {
            flash('error', 'Erro ao enviar arquivo');
            header('Location: /admin/usuarios');
            exit;
        }

        $file = fopen($_FILES['csv']['tmp_name'], 'r');
        $header = fgetcsv($file, 0, ';');
        $usuarioModel = new Usuario();
        $count = 0;

        while (($row = fgetcsv($file, 0, ';')) !== false) {
            if (count($row) >= 4) {
                $usuarioModel->create([
                    'nome' => $row[0],
                    'email' => $row[1],
                    'senha' => $row[2],
                    'perfil' => $row[3],
                    'unidade_id' => $row[4] ?? null,
                    'setor_id' => $row[5] ?? null
                ]);
                $count++;
            }
        }
        fclose($file);

        flash('success', "$count usuários importados com sucesso");
        header('Location: /admin/usuarios');
        exit;
    }

    public function formularios() {
        $setorCampoModel = new SetorCampo();
        $solicitacaoModel = new Solicitacao();
        $setores = Setor::getSetores();
        $camposPorSetor = $setorCampoModel->getAllGroupedBySetor();
        $tiposCampo = SetorCampo::getTiposCampo();
        
        $credenciaisPorSetor = [];
        foreach ($setores as $setorId => $setorNome) {
            $cred = $solicitacaoModel->getCredenciaisSetor($setorId);
            if ($cred) {
                $credenciaisPorSetor[$setorId] = $cred;
            }
        }
        
        $activeTab = 'formularios';
        require __DIR__ . '/../views/admin/formularios.php';
    }
    
    public function salvarCredenciaisSetor() {
        $solicitacaoModel = new Solicitacao();
        $setorId = $_POST['setor_id'] ?? null;
        $usuario = $_POST['usuario'] ?? '';
        $senha = $_POST['senha'] ?? '';
        
        if (empty($setorId) || empty($usuario) || empty($senha)) {
            flash('error', 'Preencha todos os campos');
            header('Location: /admin/formularios');
            exit;
        }
        
        $solicitacaoModel->salvarCredenciaisSetor($setorId, $usuario, $senha);
        flash('success', 'Credenciais do setor salvas com sucesso');
        header('Location: /admin/formularios');
        exit;
    }

    public function salvarCampo() {
        $setorCampoModel = new SetorCampo();
        $data = [
            'setor_id' => $_POST['setor_id'] ?? '',
            'nome' => $_POST['nome'] ?? '',
            'tipo' => $_POST['tipo'] ?? 'text',
            'obrigatorio' => isset($_POST['obrigatorio']),
            'ordem' => $_POST['ordem'] ?? 0,
            'opcoes' => $_POST['opcoes'] ?? null
        ];

        if (empty($data['setor_id']) || empty($data['nome'])) {
            flash('error', 'Preencha todos os campos obrigatórios');
            header('Location: /admin/formularios');
            exit;
        }

        $id = $_POST['id'] ?? null;
        if ($id) {
            $setorCampoModel->update($id, $data);
            flash('success', 'Campo atualizado com sucesso');
        } else {
            $setorCampoModel->create($data);
            flash('success', 'Campo criado com sucesso');
        }

        header('Location: /admin/formularios');
        exit;
    }

    public function excluirCampo($id) {
        $setorCampoModel = new SetorCampo();
        $setorCampoModel->delete($id);
        flash('success', 'Campo excluído com sucesso');
        header('Location: /admin/formularios');
        exit;
    }

    public function logs() {
        $formularioModel = new Formulario();
        $logs = $formularioModel->getLogsPreenchimento();
        $activeTab = 'logs';
        require __DIR__ . '/../views/admin/logs.php';
    }

    public function tiposRemissao() {
        require_once __DIR__ . '/../models/TipoRemissao.php';
        $tipoModel = new TipoRemissaoModel();
        $tipos = $tipoModel->findAll();
        $activeTab = 'tipos';
        require __DIR__ . '/../views/admin/tipos_remissao.php';
    }

    public function salvarTipoRemissao() {
        require_once __DIR__ . '/../models/TipoRemissao.php';
        $tipoModel = new TipoRemissaoModel();
        
        $id = $_POST['id'] ?? null;
        $diasPorRemissao = (int)($_POST['dias_por_remissao'] ?? 3);
        $tipoCalculo = $_POST['tipo_calculo'] ?? 'trabalho';
        
        if ($id) {
            $tipoModel->updateCalculo($id, $diasPorRemissao, $tipoCalculo);
            flash('success', 'Regra de cálculo atualizada com sucesso');
        }
        
        header('Location: /admin/tipos-remissao');
        exit;
    }
}
