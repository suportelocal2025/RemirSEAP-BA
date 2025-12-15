<?php $pageTitle = 'Dashboard'; require __DIR__ . '/../layouts/header.php'; ?>

<h2 class="mb-4"><i class="bi bi-graph-up"></i> Dashboard</h2>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50">Unidades Ativas</h6>
                        <h2 class="mb-0"><?= $totalUnidades ?></h2>
                    </div>
                    <i class="bi bi-building" style="font-size: 48px; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50">Apenados em Remissão</h6>
                        <h2 class="mb-0"><?= $totalApenados ?></h2>
                    </div>
                    <i class="bi bi-people" style="font-size: 48px; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50">Com 30+ Dias Remidos</h6>
                        <h2 class="mb-0"><?= $apenadosMaior30 ?></h2>
                    </div>
                    <i class="bi bi-check-circle" style="font-size: 48px; opacity: 0.5;"></i>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="/superintendente/relatorios" class="text-white">
                    <small>Ver relatório <i class="bi bi-arrow-right"></i></small>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Apenados por Unidade</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Unidade</th>
                        <th>Total de Apenados</th>
                        <th>Proporção</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($estatisticasPorUnidade as $est): ?>
                    <tr>
                        <td><?= htmlspecialchars($est['nome']) ?></td>
                        <td><span class="badge bg-info"><?= $est['total'] ?></span></td>
                        <td>
                            <div class="progress" style="height: 20px;">
                                <?php $pct = $totalApenados > 0 ? ($est['total'] / $totalApenados) * 100 : 0; ?>
                                <div class="progress-bar" style="width: <?= $pct ?>%">
                                    <?= number_format($pct, 1) ?>%
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
