<?php require_once '../../modelo/vehiculo.php'; 
$Id = $_GET['id'] ?? null;
$vehiculo = $Id ? Vehiculo::obtenerPorId($Id) : null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Vehiculo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6">
                <h1>Detalle de Vehiculo</h1>

                <?php if ($vehiculo): ?>
                <div class="card">
                    <div class="card-body">
                        <p><strong>ID:</strong> <?php echo $vehiculo->Id; ?></p>
                        <p><strong>Patente:</strong> <?php echo $vehiculo->Patente; ?></p>
                        <p><strong>Modelo:</strong> <?php echo $vehiculo->Modelo; ?></p>
                        <p><strong>Anio:</strong> <?php echo $vehiculo->Anio; ?></p>
                    </div>
                </div>

                <div class="mt-3">
                    <a href="listar.php" class="btn btn-secondary">Volver</a>
                    <a href="editar.php?id=<?php echo $vehiculo->Id; ?>" class="btn btn-warning">Editar</a>
                </div>
                <?php else: ?>
                <div class="alert alert-danger">Vehiculo no encontrado</div>
                <a href="listar.php" class="btn btn-secondary">Volver</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
