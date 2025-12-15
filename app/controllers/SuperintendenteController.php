<?php
require_once __DIR__ . '/../models/Apenado.php';
require_once __DIR__ . '/../models/ApenadoRemissao.php';
require_once __DIR__ . '/../models/Unidade.php';
require_once __DIR__ . '/../../config/session.php';

class SuperintendenteController {
    public function __construct() {
        requireRole(['superintendente', 'administrativo']);
    }

    public function index() {
        $unidadeModel = new Unidade();
        $apenadoModel = new Apenado();
        
        $totalUnidades = $unidadeModel->count();
        $totalApenados = $apenadoModel->count();
        $apenadosMaior30 = $apenadoModel->countComRemissaoMaior30();
        $unidades = $unidadeModel->findAll();
        
        $estatisticasPorUnidade = [];
        foreach ($unidades as $unidade) {
            $estatisticasPorUnidade[$unidade['id']] = [
                'nome' => $unidade['nome'],
                'total' => $apenadoModel->countByUnidade($unidade['id'])
            ];
        }
        
        require __DIR__ . '/../views/superintendente/dashboard.php';
    }

    public function relatorios() {
        $apenadoModel = new Apenado();
        $apenados = $apenadoModel->findComRemissaoMaior30();
        require __DIR__ . '/../views/superintendente/relatorios.php';
    }

    public function gerarPdf($apenadoId) {
        $apenadoModel = new Apenado();
        $remissaoModel = new ApenadoRemissao();
        
        $apenado = $apenadoModel->findById($apenadoId);
        if (!$apenado) {
            flash('error', 'Apenado não encontrado');
            header('Location: /superintendente/relatorios');
            exit;
        }
        
        $remissoes = $remissaoModel->findByApenado($apenadoId);
        $totalPorTipo = $remissaoModel->getTotalPorTipo($apenadoId);
        $totalRemido = $remissaoModel->calcularDiasRemidos($apenadoId);
        
        $this->outputPdf($apenado, $remissoes, $totalPorTipo, $totalRemido);
    }

    public function gerarPdfLista() {
        $apenadoModel = new Apenado();
        $remissaoModel = new ApenadoRemissao();
        $apenados = $apenadoModel->findComRemissaoMaior30();
        
        $html = $this->getPdfListaHtml($apenados);
        
        header('Content-Type: text/html; charset=UTF-8');
        echo $html;
        exit;
    }

    private function outputPdf($apenado, $remissoes, $totalPorTipo, $totalRemido) {
        $html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Relatório de Remissão - ' . htmlspecialchars($apenado['nome']) . '</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 20px; }
        .header h1 { margin: 0; color: #1a365d; }
        .header h2 { margin: 5px 0; color: #2d3748; font-size: 16px; }
        .section { margin: 20px 0; }
        .section h3 { background: #e2e8f0; padding: 10px; margin: 0; }
        .data-row { padding: 8px 10px; border-bottom: 1px solid #eee; }
        .data-row strong { display: inline-block; width: 200px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #4a5568; color: white; }
        .total { background: #48bb78; color: white; font-size: 18px; padding: 15px; margin-top: 20px; text-align: center; }
        .footer { margin-top: 50px; text-align: center; font-size: 12px; color: #666; }
        @media print { body { margin: 20px; } }
    </style>
</head>
<body>
    <div class="header">
        <h1>SiSRemir-BA</h1>
        <h2>Sistema de Remissão de Penas - SEAP Bahia</h2>
        <h3>Relatório Individual de Remissão de Pena</h3>
    </div>
    
    <div class="section">
        <h3>Dados do Apenado</h3>
        <div class="data-row"><strong>Nome:</strong> ' . htmlspecialchars($apenado['nome']) . '</div>
        <div class="data-row"><strong>Matrícula/Prontuário:</strong> ' . htmlspecialchars($apenado['matricula']) . '</div>
        <div class="data-row"><strong>Unidade Prisional:</strong> ' . htmlspecialchars($apenado['unidade_nome'] ?? 'N/A') . '</div>
        <div class="data-row"><strong>Data de Entrada:</strong> ' . date('d/m/Y', strtotime($apenado['data_entrada'])) . '</div>
    </div>
    
    <div class="section">
        <h3>Resumo por Tipo de Remissão</h3>
        <table>
            <tr><th>Tipo</th><th>Dias Trabalhados</th><th>Dias Remidos</th></tr>';
        
        foreach ($totalPorTipo as $tipo) {
            $html .= '<tr>
                <td>' . htmlspecialchars($tipo['nome']) . '</td>
                <td>' . $tipo['dias_trabalhados'] . '</td>
                <td>' . $tipo['dias_remidos'] . '</td>
            </tr>';
        }
        
        $html .= '</table>
    </div>
    
    <div class="total">
        <strong>TOTAL DE DIAS REMIDOS: ' . $totalRemido . ' dias</strong>
    </div>
    
    <div class="footer">
        <p>Documento gerado em ' . date('d/m/Y H:i:s') . '</p>
        <p>Este documento deve ser encaminhado ao Juiz da Vara de Execuções Penais</p>
    </div>
    
    <script>window.print();</script>
</body>
</html>';
        
        header('Content-Type: text/html; charset=UTF-8');
        echo $html;
        exit;
    }

    private function getPdfListaHtml($apenados) {
        $html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Relatório de Apenados com Remissão >= 30 dias</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 20px; }
        .header h1 { margin: 0; color: #1a365d; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #4a5568; color: white; }
        tr:nth-child(even) { background: #f7fafc; }
        .footer { margin-top: 30px; text-align: center; font-size: 12px; color: #666; }
        @media print { body { margin: 20px; } }
    </style>
</head>
<body>
    <div class="header">
        <h1>SiSRemir-BA</h1>
        <h2>Lista de Apenados com 30+ Dias Remidos</h2>
    </div>
    
    <table>
        <tr>
            <th>Nome</th>
            <th>Matrícula</th>
            <th>Unidade</th>
            <th>Dias Trabalhados</th>
            <th>Dias Remidos</th>
        </tr>';
        
        foreach ($apenados as $apenado) {
            $html .= '<tr>
                <td>' . htmlspecialchars($apenado['nome']) . '</td>
                <td>' . htmlspecialchars($apenado['matricula']) . '</td>
                <td>' . htmlspecialchars($apenado['unidade_nome'] ?? 'N/A') . '</td>
                <td>' . ($apenado['total_dias_trabalhados'] ?? 0) . '</td>
                <td>' . ($apenado['total_dias_remidos'] ?? 0) . '</td>
            </tr>';
        }
        
        $html .= '</table>
    
    <div class="footer">
        <p>Documento gerado em ' . date('d/m/Y H:i:s') . '</p>
        <p>Total de apenados: ' . count($apenados) . '</p>
    </div>
    
    <script>window.print();</script>
</body>
</html>';
        
        return $html;
    }
}
