<?php
require_once "../config/conexion.php";

$ruta = "../";
$buscar = trim($_GET["buscar"] ?? "");

$sql = "SELECT a.*, t.nombre AS titulacion
        FROM asignatura a
        INNER JOIN titulacion t ON a.id_titulacion = t.id_titulacion";

if ($buscar != "") {
    $dato = "%" . $buscar . "%";
    $sql .= " WHERE a.codigo LIKE ? OR a.nombre LIKE ?
              OR t.nombre LIKE ? OR a.estado LIKE ?
              ORDER BY a.id_asignatura DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$dato, $dato, $dato, $dato]);
} else {
    $stmt = $pdo->query($sql . " ORDER BY a.id_asignatura DESC");
}

$asignaturas = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asignaturas</title>
    <link rel="stylesheet" href="../frontend/css/estilos.css">
</head>
<body>

<?php include "../includes/menu.php"; ?>

<div class="encabezado-pagina">
    <div>
        <span class="etiqueta">MÓDULO</span>
        <h1>Gestión de Asignaturas</h1>
        <p>Materias asociadas a cada titulación.</p>
    </div>
    <a href="formulario.php">Nueva asignatura</a>
</div>

<form method="GET" class="buscador">
    <input type="text" name="buscar"
           placeholder="Código, asignatura, titulación o estado"
           value="<?= htmlspecialchars($buscar) ?>">
    <button type="submit">Buscar</button>
    <a href="index.php" class="boton-secundario">Limpiar</a>
</form>

<?php if (isset($_GET["mensaje"])): ?>
    <div class="mensaje"><?= htmlspecialchars($_GET["mensaje"]) ?></div>
<?php endif; ?>

<div class="tabla-contenedor">
<table>
    <thead>
        <tr>
            <th>Código</th>
            <th>Asignatura</th>
            <th>Titulación</th>
            <th>Créditos</th>
            <th>Semestre</th>
            <th>Horas</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($asignaturas)): ?>
            <tr>
                <td colspan="8" class="sin-datos">
                    <?= $buscar != ""
                        ? "No se encontraron asignaturas con: " . htmlspecialchars($buscar)
                        : "No hay asignaturas registradas." ?>
                </td>
            </tr>
        <?php else: ?>
            <?php foreach ($asignaturas as $asignatura): ?>
                <tr>
                    <td><?= htmlspecialchars($asignatura["codigo"]) ?></td>
                    <td><?= htmlspecialchars($asignatura["nombre"]) ?></td>
                    <td><?= htmlspecialchars($asignatura["titulacion"]) ?></td>
                    <td><?= $asignatura["creditos"] ?></td>
                    <td><?= $asignatura["semestre"] ?></td>
                    <td><?= $asignatura["horas_semanales"] ?></td>
                    <td><span class="estado"><?= htmlspecialchars($asignatura["estado"]) ?></span></td>
                    <td class="acciones">
                        <a href="formulario.php?id=<?= $asignatura["id_asignatura"] ?>">Editar</a>
                        <a class="boton-eliminar"
                           href="eliminar.php?id=<?= $asignatura["id_asignatura"] ?>"
                           onclick="return confirm('¿Desea eliminar esta asignatura?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
</div>

</body>
</html>
