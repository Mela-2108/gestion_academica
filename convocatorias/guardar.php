<?php
require_once "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit();
}

$id = !empty($_POST["id_convocatoria"]) ? (int)$_POST["id_convocatoria"] : 0;
$nombre = trim($_POST["nombre"] ?? "");
$periodo = trim($_POST["periodo_academico"] ?? "");
$fecha_inicio = $_POST["fecha_inicio"] ?? "";
$fecha_fin = $_POST["fecha_fin"] ?? "";
$tipo = $_POST["tipo"] ?? "";
$estado = $_POST["estado"] ?? "";
$descripcion = trim($_POST["descripcion"] ?? "");
$mensaje = "";

if ($nombre == "" || $periodo == "" || $fecha_inicio == "" || $fecha_fin == "") {
    $mensaje = "Complete todos los campos obligatorios";
} elseif (strlen($nombre) > 100) {
    $mensaje = "El nombre no puede superar los 100 caracteres";
} elseif (strlen($periodo) > 20) {
    $mensaje = "El periodo académico no puede superar los 20 caracteres";
} elseif ($fecha_fin < $fecha_inicio) {
    $mensaje = "La fecha final no puede ser menor que la fecha inicial";
} elseif (!in_array($tipo, ["Ordinaria", "Extraordinaria", "Especial"])) {
    $mensaje = "El tipo seleccionado no es válido";
} elseif (!in_array($estado, ["Planificada", "Abierta", "Cerrada"])) {
    $mensaje = "El estado seleccionado no es válido";
} elseif (strlen($descripcion) > 500) {
    $mensaje = "La descripción no puede superar los 500 caracteres";
}

if ($mensaje != "") {
    $regreso = $id > 0 ? "formulario.php?id=$id" : "formulario.php";
    $separador = $id > 0 ? "&" : "?";
    header("Location: $regreso$separador" . "mensaje=" . urlencode($mensaje));
    exit();
}

$descripcion = $descripcion != "" ? $descripcion : null;

try {
    if ($id > 0) {
        $stmt = $pdo->prepare(
            "UPDATE convocatoria SET nombre = ?, periodo_academico = ?,
             fecha_inicio = ?, fecha_fin = ?, tipo = ?, estado = ?, descripcion = ?
             WHERE id_convocatoria = ?"
        );
        $stmt->execute([
            $nombre, $periodo, $fecha_inicio, $fecha_fin,
            $tipo, $estado, $descripcion, $id
        ]);
        $mensaje = "Convocatoria actualizada correctamente";
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO convocatoria
             (nombre, periodo_academico, fecha_inicio, fecha_fin, tipo, estado, descripcion)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $nombre, $periodo, $fecha_inicio, $fecha_fin,
            $tipo, $estado, $descripcion
        ]);
        $mensaje = "Convocatoria registrada correctamente";
    }

    header("Location: index.php?mensaje=" . urlencode($mensaje));
    exit();

} catch (PDOException $e) {
    $mensaje = "Ya existe una convocatoria con ese periodo y tipo";
    $regreso = $id > 0 ? "formulario.php?id=$id" : "formulario.php";
    $separador = $id > 0 ? "&" : "?";
    header("Location: $regreso$separador" . "mensaje=" . urlencode($mensaje));
    exit();
}
