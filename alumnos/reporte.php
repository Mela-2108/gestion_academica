<?php
require_once "../config/conexion.php";

$ruta = "../";
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

$stmt = $pdo->prepare("SELECT * FROM alumno WHERE id_alumno = ?");
$stmt->execute([$id]);
$alumno = $stmt->fetch();

if (!$alumno) {
    header("Location: index.php?mensaje=" . urlencode("Alumno no encontrado"));
    exit();
}

$stmt = $pdo->prepare(
    "SELECT m.*, asi.codigo, asi.nombre AS asignatura,
     t.nombre AS titulacion, c.nombre AS convocatoria, c.periodo_academico
     FROM matricula m
     INNER JOIN asignatura asi ON m.id_asignatura = asi.id_asignatura
     INNER JOIN titulacion t ON asi.id_titulacion = t.id_titulacion
     INNER JOIN convocatoria c ON m.id_convocatoria = c.id_convocatoria
     WHERE m.id_alumno = ?
     ORDER BY m.fecha_matricula DESC"
);
$stmt->execute([$id]);
$matriculas = $stmt->fetchAll();

$stmt = $pdo->prepare(
    "SELECT COUNT(*) AS total,
     SUM(estado = 'Aprobado') AS aprobadas,
     SUM(estado = 'Reprobado') AS reprobadas,
     ROUND(AVG(nota_final), 2) AS promedio
     FROM matricula WHERE id_alumno = ?"
);
$stmt->execute([$id]);
$resumen = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial académico</title>
    <link rel="stylesheet" href="../frontend/css/estilos.css">
</head>
<body>

<?php include "../includes/menu.php"; ?>

<div class="encabezado-pagina acciones-reporte">
    <div>
        <span class="etiqueta">REPORTE</span>
        <h1>Historial Académico</h1>
    </div>
    <div>
        <a href="index.php" class="boton-secundario">Volver</a>
        <button type="button" onclick="window.print()">Imprimir</button>
    </div>
</div>

<div class="datos-alumno">
    <h2><?= htmlspecialchars($alumno["nombres"] . " " . $alumno["apellidos"]) ?></h2>
    <p><strong>Cédula:</strong> <?= htmlspecialchars($alumno["cedula"]) ?></p>
    <p><strong>Correo:</strong> <?= htmlspecialchars($alumno["correo"]) ?></p>
    <p><strong>Teléfono:</strong> <?= htmlspecialchars($alumno["telefono"] ?? "No registrado") ?></p>
    <p><strong>Estado:</strong> <?= htmlspecialchars($alumno["estado"]) ?></p>
</div>

<div class="resumen-academico">
    <div><strong><?= $resumen["total"] ?? 0 ?></strong><span>Matrículas</span></div>
    <div><strong><?= $resumen["aprobadas"] ?? 0 ?></strong><span>Aprobadas</span></div>
    <div><strong><?= $resumen["reprobadas"] ?? 0 ?></strong><span>Reprobadas</span></div>
    <div><strong><?= $resumen["promedio"] ?? 0 ?></strong><span>Promedio</span></div>
</div>

<div class="tabla-contenedor">
<table>
    <thead>
        <tr>
            <th>Código</th>
            <th>Asignatura</th>
            <th>Titulación</th>
            <th>Convocatoria</th>
            <th>Periodo</th>
            <th>Fecha</th>
            <th>Nota</th>
            <th>Estado</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($matriculas)): ?>
            <tr><td colspan="8" class="sin-datos">El alumno no tiene matrículas registradas.</td></tr>
        <?php else: ?>
            <?php foreach ($matriculas as $matricula): ?>
                <tr>
                    <td><?= htmlspecialchars($matricula["codigo"]) ?></td>
                    <td><?= htmlspecialchars($matricula["asignatura"]) ?></td>
                    <td><?= htmlspecialchars($matricula["titulacion"]) ?></td>
                    <td><?= htmlspecialchars($matricula["convocatoria"]) ?></td>
                    <td><?= htmlspecialchars($matricula["periodo_academico"]) ?></td>
                    <td><?= htmlspecialchars($matricula["fecha_matricula"]) ?></td>
                    <td><?= $matricula["nota_final"] !== null ? htmlspecialchars($matricula["nota_final"]) : "-" ?></td>
                    <td><span class="estado"><?= htmlspecialchars($matricula["estado"]) ?></span></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
</div>

</body>
</html>
