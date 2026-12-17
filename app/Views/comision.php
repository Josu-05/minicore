<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cálculo de comisiones</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary mb-4">
    <div class="container"><span class="navbar-brand">Minicore · Comisiones de venta</span></div>
</nav>

<main class="container pb-5">
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-bold">Calcular comisión</div>
        <div class="card-body">
            <form method="get" action="<?= site_url('/') ?>" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label" for="inicio">Fecha inicio</label>
                    <input type="date" class="form-control" id="inicio" name="inicio" value="<?= esc($inicio) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="fin">Fecha fin</label>
                    <input type="date" class="form-control" id="fin" name="fin" value="<?= esc($fin) ?>" required>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Calcular</button>
                </div>
            </form>

            <?php foreach ($errores as $error): ?>
                <div class="alert alert-danger mt-3 mb-0"><?= esc($error) ?></div>
            <?php endforeach ?>

            <?php if ($resultados): ?>
                <table class="table table-hover mt-4 mb-0">
                    <thead class="table-primary">
                        <tr><th>Vendedor</th><th>Total vendido</th><th>%</th><th>Comisión</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($resultados as $fila): ?>
                        <tr class="<?= $fila['comision'] > 0 ? 'table-success' : '' ?>">
                            <td><?= esc($fila['nombre']) ?></td>
                            <td>$<?= number_format($fila['total'], 2) ?></td>
                            <td><?= round($fila['porcentaje'] * 100, 2) ?>%</td>
                            <td class="fw-bold">$<?= number_format($fila['comision'], 2) ?></td>
                        </tr>
                    <?php endforeach ?>
                    </tbody>
                </table>
            <?php endif ?>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-3">
            <div class="card shadow-sm">
                <div class="card-header fw-bold">Vendedores</div>
                <table class="table table-striped mb-0">
                    <thead><tr><th>ID</th><th>Nombre</th></tr></thead>
                    <tbody>
                    <?php foreach ($vendedores as $v): ?>
                        <tr><td><?= esc($v['id']) ?></td><td><?= esc($v['nombre']) ?></td></tr>
                    <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header fw-bold">Ventas</div>
                <table class="table mb-0">
                    <thead><tr><th>Fecha</th><th>Vendedor</th><th>Monto</th></tr></thead>
                    <tbody>
                    <?php foreach ($ventas as $v): ?>
                        <?php $enRango = $resultados && $v['fecha'] >= $inicio && $v['fecha'] <= $fin; ?>
                        <tr class="<?= $enRango ? 'table-warning' : '' ?>">
                            <td><?= date('d/m/Y', strtotime($v['fecha'])) ?></td>
                            <td><?= esc($v['nombre']) ?></td>
                            <td>$<?= number_format($v['monto'], 2) ?></td>
                        </tr>
                    <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header fw-bold">Reglas de comisión</div>
                <table class="table table-striped mb-0">
                    <thead><tr><th>Desde</th><th>Porcentaje</th></tr></thead>
                    <tbody>
                    <?php foreach ($reglas as $r): ?>
                        <tr>
                            <td>$<?= number_format($r['monto_minimo'], 2) ?></td>
                            <td><?= round($r['porcentaje'] * 100, 2) ?>%</td>
                        </tr>
                    <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
</body>
</html>