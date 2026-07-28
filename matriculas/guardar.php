<?php
require_once "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit();
}

$id = !empty($_POST["id_matricula"])
    ? (int)$_POST["id_matricula"]
    : 0;

$id_alumno = (int)($_POST["id_alumno"] ?? 0);
$id_asignatura = (int)($_POST["id_asignatura"] ?? 0);
$id_convocatoria = (int)($_POST["id_convocatoria"] ?? 0);

$fecha = $_POST["fecha_matricula"] ?? "";
$nota = trim($_POST["nota_final"] ?? "");
$estado = $_POST["estado"] ?? "";
$observacion = trim($_POST["observacion"] ?? "");
$mensaje = "";

/* Comprobar que la fecha tenga formato correcto */
$partes_fecha = explode("-", $fecha);
$fecha_valida =
    count($partes_fecha) == 3 &&
    checkdate(
        (int)($partes_fecha[1] ?? 0),
        (int)($partes_fecha[2] ?? 0),
        (int)($partes_fecha[0] ?? 0)
    );

/* Consultar alumno */
$stmt = $pdo->prepare(
    "SELECT estado
     FROM alumno
     WHERE id_alumno = ?"
);
$stmt->execute([$id_alumno]);
$alumno = $stmt->fetch(PDO::FETCH_ASSOC);
/* Consultar asignatura */
$stmt = $pdo->prepare(
    "SELECT estado
     FROM asignatura
     WHERE id_asignatura = ?"
);
$stmt->execute([$id_asignatura]);
$asignatura = $stmt->fetch(PDO::FETCH_ASSOC);
/* Consultar convocatoria */
$stmt = $pdo->prepare(
    "SELECT estado, fecha_inicio, fecha_fin
     FROM convocatoria
     WHERE id_convocatoria = ?"
);
$stmt->execute([$id_convocatoria]);
$convocatoria = $stmt->fetch(PDO::FETCH_ASSOC);

/* Validaciones */
if (
    $id_alumno == 0 ||
    $id_asignatura == 0 ||
    $id_convocatoria == 0 ||
    $fecha == ""
) {
    $mensaje = "Complete todos los campos obligatorios";
} elseif (!$alumno || !$asignatura || !$convocatoria) {
    $mensaje = "Uno de los registros seleccionados no existe";
} elseif (!$fecha_valida) {
    $mensaje = "La fecha de matrícula no es válida";
} elseif ($fecha > date("Y-m-d")) {
    $mensaje = "La fecha de matrícula no puede ser futura";
} elseif (
    $fecha < $convocatoria["fecha_inicio"] ||
    $fecha > $convocatoria["fecha_fin"]
) {
    $mensaje = "La fecha de matrícula debe estar dentro de las fechas de la convocatoria";
} elseif ($id == 0 && $alumno["estado"] != "Activo") {
    $mensaje = "Solo se pueden matricular alumnos activos";
} elseif ($id == 0 && $asignatura["estado"] != "Activa") {
    $mensaje = "Solo se pueden matricular asignaturas activas";
} elseif ($id == 0 && $convocatoria["estado"] != "Abierta") {
    $mensaje = "Solo se puede matricular en convocatorias abiertas";
} elseif (
    !in_array(
        $estado,
        ["Matriculado", "Aprobado", "Reprobado", "Retirado"]
    )
) {
    $mensaje = "El estado seleccionado no es válido";
} elseif (
    $nota != "" &&
    (!is_numeric($nota) || $nota < 0 || $nota > 10)
) {
    $mensaje = "La nota debe estar entre 0 y 10";
} elseif (
    ($estado == "Aprobado" || $estado == "Reprobado") &&
    $nota == ""
) {
    $mensaje = "Debe ingresar una nota para aprobar o reprobar";

} elseif (
    ($estado == "Matriculado" || $estado == "Retirado") &&
    $nota != ""
) {
    $mensaje = "Una matrícula con este estado no debe tener nota final";
} elseif (strlen($observacion) > 200) {
    $mensaje = "La observación no puede superar los 200 caracteres";
}
/* Regresar al formulario cuando existe un error */
if ($mensaje != "") {

    $regreso = $id > 0
        ? "formulario.php?id=$id"
        : "formulario.php";

    $separador = $id > 0 ? "&" : "?";

    header(
        "Location: $regreso$separador" .
        "mensaje=" . urlencode($mensaje)
    );

    exit();
}

$nota = $nota != ""
    ? (float)$nota
    : null;

$observacion = $observacion != ""
    ? $observacion
    : null;

try {

    if ($id > 0) {

        $stmt = $pdo->prepare(
            "UPDATE matricula
             SET id_alumno = ?,
                 id_asignatura = ?,
                 id_convocatoria = ?,
                 fecha_matricula = ?,
                 nota_final = ?,
                 estado = ?,
                 observacion = ?
             WHERE id_matricula = ?"
        );

        $stmt->execute([
            $id_alumno,
            $id_asignatura,
            $id_convocatoria,
            $fecha,
            $nota,
            $estado,
            $observacion,
            $id
        ]);

        $mensaje = "Matrícula actualizada correctamente";

    } else {

        $stmt = $pdo->prepare(
            "INSERT INTO matricula
             (
                id_alumno,
                id_asignatura,
                id_convocatoria,
                fecha_matricula,
                nota_final,
                estado,
                observacion
             )
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $id_alumno,
            $id_asignatura,
            $id_convocatoria,
            $fecha,
            $nota,
            $estado,
            $observacion
        ]);

        $mensaje = "Matrícula registrada correctamente";
    }

    header(
        "Location: index.php?mensaje=" .
        urlencode($mensaje)
    );

    exit();

} catch (PDOException $e) {

    $mensaje =
        "El alumno ya está matriculado en esa asignatura y convocatoria";

    $regreso = $id > 0
        ? "formulario.php?id=$id"
        : "formulario.php";

    $separador = $id > 0 ? "&" : "?";

    header(
        "Location: $regreso$separador" .
        "mensaje=" . urlencode($mensaje)
    );

    exit();
}
?>