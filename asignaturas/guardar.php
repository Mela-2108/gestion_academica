<?php
require_once "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit();
}

$id = !empty($_POST["id_asignatura"]) ? (int)$_POST["id_asignatura"] : 0;
$id_titulacion = (int)($_POST["id_titulacion"] ?? 0);
$codigo = strtoupper(trim($_POST["codigo"] ?? ""));
$nombre = trim($_POST["nombre"] ?? "");
$creditos = (int)($_POST["creditos"] ?? 0);
$semestre = (int)($_POST["semestre"] ?? 0);
$horas = (int)($_POST["horas_semanales"] ?? 0);
$descripcion = trim($_POST["descripcion"] ?? "");
$estado = $_POST["estado"] ?? "";
$mensaje = "";

$stmt = $pdo->prepare(
    "SELECT duracion_semestres, estado FROM titulacion WHERE id_titulacion = ?"
);
$stmt->execute([$id_titulacion]);
$titulacion = $stmt->fetch();

if ($id_titulacion == 0 || $codigo == "" || $nombre == "" ||
    $creditos == 0 || $semestre == 0 || $horas == 0) {
    $mensaje = "Complete todos los campos obligatorios";
} elseif (!$titulacion) {
    $mensaje = "La titulación seleccionada no existe";
} elseif ($id == 0 && $titulacion["estado"] != "Activa") {
    $mensaje = "Solo se pueden agregar asignaturas a titulaciones activas";
} elseif (!preg_match("/^[A-Z0-9._-]+$/", $codigo)) {
    $mensaje = "El código contiene caracteres no permitidos";
} elseif (strlen($codigo) > 20) {
    $mensaje = "El código no puede superar los 20 caracteres";
} elseif (strlen($nombre) > 100) {
    $mensaje = "El nombre no puede superar los 100 caracteres";
} elseif ($creditos < 1 || $creditos > 20) {
    $mensaje = "Los créditos deben estar entre 1 y 20";
} elseif ($semestre < 1 || $semestre > $titulacion["duracion_semestres"]) {
    $mensaje = "El semestre no puede superar la duración de la titulación";
} elseif ($horas < 1 || $horas > 40) {
    $mensaje = "Las horas semanales deben estar entre 1 y 40";
} elseif (!in_array($estado, ["Activa", "Inactiva"])) {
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
            "UPDATE asignatura SET id_titulacion = ?, codigo = ?, nombre = ?,
             creditos = ?, semestre = ?, horas_semanales = ?, descripcion = ?, estado = ?
             WHERE id_asignatura = ?"
        );
        $stmt->execute([
            $id_titulacion, $codigo, $nombre, $creditos, $semestre,
            $horas, $descripcion, $estado, $id
        ]);
        $mensaje = "Asignatura actualizada correctamente";
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO asignatura
             (id_titulacion, codigo, nombre, creditos, semestre, horas_semanales, descripcion, estado)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $id_titulacion, $codigo, $nombre, $creditos,
            $semestre, $horas, $descripcion, $estado
        ]);
        $mensaje = "Asignatura registrada correctamente";
    }

    header("Location: index.php?mensaje=" . urlencode($mensaje));
    exit();

} catch (PDOException $e) {
    $mensaje = "El código de la asignatura ya está registrado";
    $regreso = $id > 0 ? "formulario.php?id=$id" : "formulario.php";
    $separador = $id > 0 ? "&" : "?";
    header("Location: $regreso$separador" . "mensaje=" . urlencode($mensaje));
    exit();
}
