<?php
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../../config/session.php';

class AuthController {
    public function loginForm() {
        if (isLoggedIn()) {
            $this->redirectByPerfil();
        }
        require __DIR__ . '/../views/auth/login.php';
    }

    public function login() {
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        if (empty($email) || empty($senha)) {
            flash('error', 'Preencha todos os campos');
            header('Location: /login');
            exit;
        }

        try {
            $usuario = new Usuario();
            $user = $usuario->findByEmail($email);

            if (!$user || !$usuario->verifyPassword($senha, $user['senha'])) {
                flash('error', 'Email ou senha incorretos');
                header('Location: /login');
                exit;
            }

            setUserSession($user);
            
            $perfil = $user['perfil'];
            switch ($perfil) {
                case 'administrativo':
                    header('Location: /admin');
                    break;
                case 'gestor':
                    header('Location: /gestor');
                    break;
                case 'superintendente':
                    header('Location: /superintendente');
                    break;
                case 'setor':
                    header('Location: /setor/dashboard');
                    break;
                default:
                    header('Location: /login');
            }
            exit;
        } catch (Exception $e) {
            flash('error', 'Erro no sistema. Tente novamente.');
            header('Location: /login');
            exit;
        }
    }

    public function logout() {
        logout();
    }

    public function accessDenied() {
        require __DIR__ . '/../views/auth/access_denied.php';
    }

    private function redirectByPerfil() {
        $perfil = $_SESSION['user_perfil'] ?? '';
        switch ($perfil) {
            case 'administrativo':
                header('Location: /admin');
                break;
            case 'gestor':
                header('Location: /gestor');
                break;
            case 'superintendente':
                header('Location: /superintendente');
                break;
            case 'setor':
                header('Location: /setor/dashboard');
                break;
            default:
                header('Location: /login');
        }
        exit;
    }
}
