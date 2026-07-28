<?php
require_once "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit();
}

$id = !empty($_POST["id_titulacion"]) ? (int)$_POST["id_titulacion"] : 0;
$nombre = trim($_POST["nombre"] ?? "");
$nivel = $_POST["nivel_academico"] ?? "";
$duracion = (int)($_POST["duracion_semestres"] ?? 0);
$modalidad = $_POST["modalidad"] ?? "";
$descripcion = trim($_POST["descripcion"] ?? "");
$estado = $_POST["estado"] ?? "";
$mensaje = "";

if ($nombre == "" || $nivel == "" || $duracion == 0 || $modalidad == "") {
    $mensaje = "Complete todos los campos obligatorios";
} elseif (strlen($nombre) > 120) {
    $mensaje = "El nombre no puede superar los 120 caracteres";
} elseif ($duracion < 1 || $duracion > 20) {
    $mensaje = "La duración debe estar entre 1 y 20 semestres";
} elseif (!in_array($nivel, ["Tecnología", "Ingeniería", "Licenciatura", "Maestría"])) {
    $mensaje = "El nivel académico no es válido";
} elseif (!in_array($modalidad, ["Presencial", "Virtual", "Híbrida"])) {
    $mensaje = "La modalidad no es válida";
} elseif (!in_array($estado, ["Activa", "Inactiva"])) {
    $mensaje = "El estado no es válido";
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
            "UPDATE titulacion SET nombre = ?, nivel_academico = ?,
             duracion_semestres = ?, modalidad = ?, descripcion = ?, estado = ?
             WHERE id_titulacion = ?"
        );
        $stmt->execute([$nombre, $nivel, $duracion, $modalidad, $descripcion, $estado, $id]);
        $mensaje = "Titulación actualizada correctamente";
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO titulacion
             (nombre, nivel_academico, duracion_semestres, modalidad, descripcion, estado)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([$nombre, $nivel, $duracion, $modalidad, $descripcion, $estado]);
        $mensaje = "Titulación registrada correctamente";
    }

    header("Location: index.php?mensaje=" . urlencode($mensaje));
    exit();

} catch (PDOException $e) {
    $mensaje = "El nombre de la titulación ya está registrado";
    $regreso = $id > 0 ? "formulario.php?id=$id" : "formulario.php";
    $separador = $id > 0 ? "&" : "?";
    header("Location: $regreso$separador" . "mensaje=" . urlencode($mensaje));
    exit();
}
