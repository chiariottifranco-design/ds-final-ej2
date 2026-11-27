<?php
require_once '../../modelo/vehiculo.php'; 
$Id = $_GET['id'] ?? null;
$Vehiculo = $Id ? Vehiculo::obtenerPorId($Id) : null;
$Titulo = $Vehiculo ? 'Editar Vehiculo' : 'Agregar Vehiculo';
$Accion = $Vehiculo ? 'editar' : 'agregar';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $Titulo; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6">
                <h1><?php echo $Titulo; ?></h1>

                <form method="POST" action="../acciones.php">
                    <input type="hidden" name="accion" value="<?php echo $Accion; ?>">
                    <?php if ($Vehiculo): ?>
                    <input type="hidden" name="id" value="<?php echo $Vehiculo->Id; ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Patente</label>
                        <input type="text" class="form-control" name="patente" value="<?php echo $Vehiculo ? $Vehiculo->Patente : ''; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Modelo</label>
                        <input type="text" class="form-control" name="modelo" value="<?php echo $Vehiculo ? $Vehiculo->Modelo : ''; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Anio</label>
                        <input type="text" class="form-control" name="anio" value="<?php echo $Vehiculo ? $Vehiculo->Anio : ''; ?>" required>
                    </div>

                    <div class="d-grid gap-2 d-sm-flex">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="listar.php" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
