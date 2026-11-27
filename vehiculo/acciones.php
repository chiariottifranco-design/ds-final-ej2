<?php
require_once '../modelo/vehiculo.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $Accion = $_POST['accion'] ?? '';
    $Patente = $_POST['patente'] ?? '';
    $Modelo = $_POST['modelo'] ?? '';
    $Anio = $_POST['anio'] ?? '';
    $Id = $_POST['id'] ?? '';

    if ($Accion === 'agregar') {
        Vehiculo::agregar($Patente, $Modelo, $Anio);
        header('Location: vistas/listar.php');
        exit;
    }

    if ($Accion === 'editar') {
        Vehiculo::editar($Id, $Patente, $Modelo, $Anio);
        header('Location: vistas/listar.php');
        exit;
    }

    if ($Accion === 'eliminar') {
        Vehiculo::eliminar($Id);
        header('Location: vistas/listar.php');
        exit;
    }
}
?>
