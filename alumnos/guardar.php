<?php
require_once "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit();
}

$id = !empty($_POST["id_alumno"]) ? (int)$_POST["id_alumno"] : 0;
$cedula = trim($_POST["cedula"] ?? "");
$nombres = trim($_POST["nombres"] ?? "");
$apellidos = trim($_POST["apellidos"] ?? "");
$correo = trim($_POST["correo"] ?? "");
$telefono = trim($_POST["telefono"] ?? "");
$fecha_nacimiento = $_POST["fecha_nacimiento"] ?? "";
$direccion = trim($_POST["direccion"] ?? "");
$estado = $_POST["estado"] ?? "";
$mensaje = "";

if ($cedula == "" || $nombres == "" || $apellidos == "" || $correo == "") {
    $mensaje = "Complete todos los campos obligatorios";
} elseif (!preg_match("/^[0-9]{10}$/", $cedula)) {
    $mensaje = "La cédula debe contener exactamente 10 números";
} elseif (!preg_match("/^[A-Za-zÁÉÍÓÚáéíóúÑñÜü ]+$/", $nombres)) {
    $mensaje = "Los nombres solo pueden contener letras y espacios";
} elseif (!preg_match("/^[A-Za-zÁÉÍÓÚáéíóúÑñÜü ]+$/", $apellidos)) {
    $mensaje = "Los apellidos solo pueden contener letras y espacios";
} elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    $mensaje = "El correo electrónico no es válido";
} elseif ($telefono != "" && !preg_match("/^[0-9]{10}$/", $telefono)) {
    $mensaje = "El teléfono debe contener exactamente 10 números";
} elseif ($fecha_nacimiento != "" && $fecha_nacimiento > date("Y-m-d")) {
    $mensaje = "La fecha de nacimiento no puede ser futura";
} elseif ( $fecha_nacimiento != "" && $fecha_nacimiento < "1900-01-01") {
    $mensaje = "La fecha de nacimiento es demasiado antigua";
} elseif (strlen($direccion) > 150) {
    $mensaje = "La dirección no puede superar los 150 caracteres";
} elseif ($estado != "Activo" && $estado != "Inactivo") {
    $mensaje = "El estado seleccionado no es válido";
}

if ($mensaje != "") {
    $regreso = $id > 0 ? "formulario.php?id=$id" : "formulario.php";
    $separador = $id > 0 ? "&" : "?";
    header("Location: $regreso$separador" . "mensaje=" . urlencode($mensaje));
    exit();
}

$telefono = $telefono != "" ? $telefono : null;
$fecha_nacimiento = $fecha_nacimiento != "" ? $fecha_nacimiento : null;
$direccion = $direccion != "" ? $direccion : null;

try {
    if ($id > 0) {
        $stmt = $pdo->prepare(
            "UPDATE alumno SET cedula = ?, nombres = ?, apellidos = ?, correo = ?,
             telefono = ?, fecha_nacimiento = ?, direccion = ?, estado = ?
             WHERE id_alumno = ?"
        );

        $stmt->execute([
            $cedula, $nombres, $apellidos, $correo, $telefono,
            $fecha_nacimiento, $direccion, $estado, $id
        ]);

        $mensaje = "Alumno actualizado correctamente";
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO alumno
             (cedula, nombres, apellidos, correo, telefono, fecha_nacimiento, direccion, estado)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $cedula, $nombres, $apellidos, $correo,
            $telefono, $fecha_nacimiento, $direccion, $estado
        ]);

        $mensaje = "Alumno registrado correctamente";
    }

    header("Location: index.php?mensaje=" . urlencode($mensaje));
    exit();

} catch (PDOException $e) {
    $mensaje = "La cédula o el correo ya están registrados";
    $regreso = $id > 0 ? "formulario.php?id=$id" : "formulario.php";
    $separador = $id > 0 ? "&" : "?";
    header("Location: $regreso$separador" . "mensaje=" . urlencode($mensaje));
    exit();
}
