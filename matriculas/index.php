<?php
require_once "../config/conexion.php";

$ruta = "../";
$estado = trim($_GET["estado"] ?? "");
$estados_validos = ["Matriculado", "Aprobado", "Reprobado", "Retirado"];

$sql = "SELECT m.*, CONCAT(a.apellidos, ' ', a.nombres) AS alumno,
        asi.codigo, asi.nombre AS asignatura,
        c.nombre AS convocatoria, c.periodo_academico
        FROM matricula m
        INNER JOIN alumno a ON m.id_alumno = a.id_alumno
        INNER JOIN asignatura asi ON m.id_asignatura = asi.id_asignatura
        INNER JOIN convocatoria c ON m.id_convocatoria = c.id_convocatoria";

if (in_array($estado, $estados_validos)) {
    $stmt = $pdo->prepare(
        $sql . " WHERE m.estado = ? ORDER BY m.id_matricula DESC"
    );
    $stmt->execute([$estado]);
} else {
    $estado = "";
    $stmt = $pdo->query($sql . " ORDER BY m.id_matricula DESC");
}

$matriculas = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matrículas</title>
    <link rel="stylesheet" href="../frontend/css/estilos.css">
</head>
<body>

<?php include "../includes/menu.php"; ?>

<div class="encabezado-pagina">
    <div>
        <span class="etiqueta">MÓDULO PRINCIPAL</span>
        <h1>Gestión de Matrículas</h1>
        <p>Relación entre alumnos, asignaturas y convocatorias.</p>
    </div>
    <a href="formulario.php">Nueva matrícula</a>
</div>

<form method="GET" class="filtro">
    <label>Estado</label>
    <select name="estado">
        <option value="">Todos</option>
        <option value="Matriculado" <?= $estado == "Matriculado" ? "selected" : "" ?>>Matriculado</option>
        <option value="Aprobado" <?= $estado == "Aprobado" ? "selected" : "" ?>>Aprobado</option>
        <option value="Reprobado" <?= $estado == "Reprobado" ? "selected" : "" ?>>Reprobado</option>
        <option value="Retirado" <?= $estado == "Retirado" ? "selected" : "" ?>>Retirado</option>
    </select>
    <button type="submit">Filtrar</button>
    <a href="index.php" class="boton-secundario">Limpiar</a>
</form>

<?php if (isset($_GET["mensaje"])): ?>
    <div class="mensaje"><?= htmlspecialchars($_GET["mensaje"]) ?></div>
<?php endif; ?>

<div class="tabla-contenedor">
<table>
    <thead>
        <tr>
            <th>Alumno</th>
            <th>Asignatura</th>
            <th>Convocatoria</th>
            <th>Periodo</th>
            <th>Fecha</th>
            <th>Nota</th>
            <th>Estado</th>
            <th>Observación</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($matriculas)): ?>
            <tr>
                <td colspan="9" class="sin-datos">
                    <?= $estado != ""
                        ? "No hay matrículas con estado " . htmlspecialchars($estado) . "."
                        : "No hay matrículas registradas." ?>
                </td>
            </tr>
        <?php else: ?>
            <?php foreach ($matriculas as $matricula): ?>
                <tr>
                    <td><?= htmlspecialchars($matricula["alumno"]) ?></td>
                    <td><?= htmlspecialchars($matricula["codigo"] . " - " . $matricula["asignatura"]) ?></td>
                    <td><?= htmlspecialchars($matricula["convocatoria"]) ?></td>
                    <td><?= htmlspecialchars($matricula["periodo_academico"]) ?></td>
                    <td><?= htmlspecialchars($matricula["fecha_matricula"]) ?></td>
                    <td><?= $matricula["nota_final"] !== null ? htmlspecialchars($matricula["nota_final"]) : "-" ?></td>
                    <td><span class="estado"><?= htmlspecialchars($matricula["estado"]) ?></span></td>
                    <td><?= htmlspecialchars($matricula["observacion"] ?? "-") ?></td>
                    <td class="acciones">
                        <a href="formulario.php?id=<?= $matricula["id_matricula"] ?>">Editar</a>
                        <a class="boton-eliminar"
                           href="eliminar.php?id=<?= $matricula["id_matricula"] ?>"
                           onclick="return confirm('¿Desea eliminar esta matrícula?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
</div>

</body>
</html>
