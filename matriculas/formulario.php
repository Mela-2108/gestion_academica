<?php
require_once "../config/conexion.php";

$ruta = "../";
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

$matricula = [
    "id_matricula" => "",
    "id_alumno" => "",
    "id_asignatura" => "",
    "id_convocatoria" => "",
    "fecha_matricula" => date("Y-m-d"),
    "nota_final" => "",
    "estado" => "Matriculado",
    "observacion" => ""
];

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM matricula WHERE id_matricula = ?");
    $stmt->execute([$id]);
    $resultado = $stmt->fetch();

    if (!$resultado) {
        header("Location: index.php?mensaje=" . urlencode("Matrícula no encontrada"));
        exit();
    }

    $matricula = $resultado;
}

$stmt = $pdo->prepare(
    "SELECT * FROM alumno
     WHERE estado = 'Activo' OR id_alumno = ?
     ORDER BY apellidos, nombres"
);
$stmt->execute([$matricula["id_alumno"] ?: 0]);
$alumnos = $stmt->fetchAll();

$stmt = $pdo->prepare(
    "SELECT a.*, t.nombre AS titulacion
     FROM asignatura a
     INNER JOIN titulacion t ON a.id_titulacion = t.id_titulacion
     WHERE a.estado = 'Activa' OR a.id_asignatura = ?
     ORDER BY a.nombre"
);
$stmt->execute([$matricula["id_asignatura"] ?: 0]);
$asignaturas = $stmt->fetchAll();

$stmt = $pdo->prepare(
    "SELECT * FROM convocatoria
     WHERE estado = 'Abierta' OR id_convocatoria = ?
     ORDER BY fecha_inicio DESC"
);
$stmt->execute([$matricula["id_convocatoria"] ?: 0]);
$convocatorias = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $id > 0 ? "Editar matrícula" : "Nueva matrícula" ?></title>
    <link rel="stylesheet" href="../frontend/css/estilos.css">
</head>
<body>

<?php include "../includes/menu.php"; ?>

<h1><?= $id > 0 ? "Editar matrícula" : "Nueva matrícula" ?></h1>

<?php if (isset($_GET["mensaje"])): ?>
    <div class="mensaje error"><?= htmlspecialchars($_GET["mensaje"]) ?></div>
<?php endif; ?>

<form action="guardar.php" method="POST" class="formulario">
    <input type="hidden" name="id_matricula" value="<?= $matricula["id_matricula"] ?>">

    <label>Alumno</label>
    <select name="id_alumno" required>
        <option value="">Seleccione</option>
        <?php foreach ($alumnos as $alumno): ?>
            <option value="<?= $alumno["id_alumno"] ?>"
                <?= $matricula["id_alumno"] == $alumno["id_alumno"] ? "selected" : "" ?>>
                <?= htmlspecialchars($alumno["cedula"] . " - " . $alumno["apellidos"] . " " . $alumno["nombres"]) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Asignatura</label>
    <select name="id_asignatura" required>
        <option value="">Seleccione</option>
        <?php foreach ($asignaturas as $asignatura): ?>
            <option value="<?= $asignatura["id_asignatura"] ?>"
                <?= $matricula["id_asignatura"] == $asignatura["id_asignatura"] ? "selected" : "" ?>>
                <?= htmlspecialchars($asignatura["codigo"] . " - " . $asignatura["nombre"] . " - " . $asignatura["titulacion"]) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Convocatoria</label>
    <select name="id_convocatoria" required>
        <option value="">Seleccione</option>
        <?php foreach ($convocatorias as $convocatoria): ?>
            <option value="<?= $convocatoria["id_convocatoria"] ?>"
                <?= $matricula["id_convocatoria"] == $convocatoria["id_convocatoria"] ? "selected" : "" ?>>
                <?= htmlspecialchars($convocatoria["nombre"] . " - " . $convocatoria["periodo_academico"] . " - " . $convocatoria["estado"]) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Fecha de matrícula</label>
    <input type="date" name="fecha_matricula" max="<?= date("Y-m-d") ?>" value="<?= htmlspecialchars($matricula["fecha_matricula"]) ?>"required>

    <label>Nota final</label>
    <input type="number" name="nota_final" min="0" max="10" step="0.01"
           value="<?= htmlspecialchars($matricula["nota_final"] ?? "") ?>">

    <label>Estado</label>
    <select name="estado" required>
        <option value="Matriculado" <?= $matricula["estado"] == "Matriculado" ? "selected" : "" ?>>Matriculado</option>
        <option value="Aprobado" <?= $matricula["estado"] == "Aprobado" ? "selected" : "" ?>>Aprobado</option>
        <option value="Reprobado" <?= $matricula["estado"] == "Reprobado" ? "selected" : "" ?>>Reprobado</option>
        <option value="Retirado" <?= $matricula["estado"] == "Retirado" ? "selected" : "" ?>>Retirado</option>
    </select>

    <label>Observación</label>
    <textarea name="observacion" rows="3" maxlength="200"><?= htmlspecialchars($matricula["observacion"] ?? "") ?></textarea>

    <div class="botones-formulario">
        <button type="submit">Guardar</button>
        <a href="index.php" class="boton-secundario">Cancelar</a>
    </div>
</form>

</body>
</html>
