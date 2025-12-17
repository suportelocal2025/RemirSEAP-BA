<?php
$routes = [
    'GET' => [
        '/' => ['AuthController', 'loginForm'],
        '/login' => ['AuthController', 'loginForm'],
        '/logout' => ['AuthController', 'logout'],
        '/acesso-negado' => ['AuthController', 'accessDenied'],
        
        '/admin' => ['AdminController', 'index'],
        '/admin/unidades' => ['AdminController', 'unidades'],
        '/admin/unidades/nova' => ['AdminController', 'novaUnidade'],
        '/admin/unidades/editar/{id}' => ['AdminController', 'editarUnidade'],
        '/admin/unidades/excluir/{id}' => ['AdminController', 'excluirUnidade'],
        '/admin/usuarios' => ['AdminController', 'usuarios'],
        '/admin/usuarios/novo' => ['AdminController', 'novoUsuario'],
        '/admin/usuarios/editar/{id}' => ['AdminController', 'editarUsuario'],
        '/admin/usuarios/excluir/{id}' => ['AdminController', 'excluirUsuario'],
        '/admin/formularios' => ['AdminController', 'formularios'],
        '/admin/formularios/campo/excluir/{id}' => ['AdminController', 'excluirCampo'],
        '/admin/tipos-remissao' => ['AdminController', 'tiposRemissao'],
        '/admin/logs' => ['AdminController', 'logs'],
        
        '/gestor' => ['GestorController', 'index'],
        '/gestor/apenados' => ['GestorController', 'apenados'],
        '/gestor/apenados/novo' => ['GestorController', 'novoApenado'],
        '/gestor/apenados/editar/{id}' => ['GestorController', 'editarApenado'],
        '/gestor/apenados/detalhes/{id}' => ['GestorController', 'detalhesApenado'],
        '/gestor/apenados/excluir/{id}' => ['GestorController', 'excluirApenado'],
        '/gestor/remissoes/{id}' => ['GestorController', 'remissoes'],
        '/gestor/formularios' => ['GestorController', 'formularios'],
        '/gestor/formularios/ver/{id}' => ['GestorController', 'verFormulario'],
        
        '/superintendente' => ['SuperintendenteController', 'index'],
        '/superintendente/relatorios' => ['SuperintendenteController', 'relatorios'],
        '/superintendente/pdf/{id}' => ['SuperintendenteController', 'gerarPdf'],
        '/superintendente/pdf-lista' => ['SuperintendenteController', 'gerarPdfLista'],
        
        '/setor/dashboard' => ['SetorController', 'dashboard'],
        '/setor/{token}' => ['SetorController', 'formulario'],
        '/solicitacao/{token}' => ['SetorController', 'solicitacao'],
    ],
    'POST' => [
        '/login' => ['AuthController', 'login'],
        
        '/admin/unidades/salvar' => ['AdminController', 'salvarUnidade'],
        '/admin/unidades/importar' => ['AdminController', 'importarUnidades'],
        '/admin/usuarios/salvar' => ['AdminController', 'salvarUsuario'],
        '/admin/usuarios/importar' => ['AdminController', 'importarUsuarios'],
        '/admin/formularios/campo/salvar' => ['AdminController', 'salvarCampo'],
        '/admin/formularios/credenciais/salvar' => ['AdminController', 'salvarCredenciaisSetor'],
        '/admin/tipos-remissao/salvar' => ['AdminController', 'salvarTipoRemissao'],
        
        '/gestor/apenados/salvar' => ['GestorController', 'salvarApenado'],
        '/gestor/apenados/salvar-rapido' => ['GestorController', 'salvarApenadoRapido'],
        '/gestor/remissoes/salvar' => ['GestorController', 'salvarRemissao'],
        '/gestor/remissoes/atualizar-dias' => ['GestorController', 'atualizarDiasTrabalhados'],
        '/gestor/remissoes/excluir/{id}' => ['GestorController', 'excluirRemissao'],
        '/gestor/formularios/credenciais' => ['GestorController', 'salvarCredenciais'],
        
        '/setor/salvar' => ['SetorController', 'salvarFormulario'],
        '/solicitacao/salvar' => ['SetorController', 'salvarSolicitacao'],
    ]
];

function matchRoute($method, $uri, $routes) {
    $uri = parse_url($uri, PHP_URL_PATH);
    $uri = rtrim($uri, '/') ?: '/';
    
    if (isset($routes[$method][$uri])) {
        return ['handler' => $routes[$method][$uri], 'params' => []];
    }
    
    foreach ($routes[$method] as $route => $handler) {
        $pattern = preg_replace('/\{([^}]+)\}/', '([^/]+)', $route);
        $pattern = '#^' . $pattern . '$#';
        
        if (preg_match($pattern, $uri, $matches)) {
            array_shift($matches);
            return ['handler' => $handler, 'params' => $matches];
        }
    }
    
    return null;
}
