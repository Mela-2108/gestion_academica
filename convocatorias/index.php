<?php
require_once "../config/conexion.php";

$ruta = "../";
$buscar = trim($_GET["buscar"] ?? "");

if ($buscar != "") {
    $dato = "%" . $buscar . "%";

    $stmt = $pdo->prepare(
        "SELECT * FROM convocatoria
         WHERE nombre LIKE ? OR periodo_academico LIKE ?
         OR tipo LIKE ? OR estado LIKE ?
         ORDER BY id_convocatoria DESC"
    );

    $stmt->execute([$dato, $dato, $dato, $dato]);
} else {
    $stmt = $pdo->query(
        "SELECT * FROM convocatoria ORDER BY id_convocatoria DESC"
    );
}

$convocatorias = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Convocatorias</title>
    <link rel="stylesheet" href="../frontend/css/estilos.css">
</head>
<body>

<?php include "../includes/menu.php"; ?>

<div class="encabezado-pagina">
    <div>
        <span class="etiqueta">MÓDULO</span>
        <h1>Gestión de Convocatorias</h1>
        <p>Periodos y convocatorias académicas.</p>
    </div>
    <a href="formulario.php">Nueva convocatoria</a>
</div>

<form method="GET" class="buscador">
    <input type="text" name="buscar"
           placeholder="Nombre, periodo, tipo o estado"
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
            <th>Nombre</th>
            <th>Periodo</th>
            <th>Fecha de inicio</th>
            <th>Fecha de fin</th>
            <th>Tipo</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($convocatorias)): ?>
            <tr>
                <td colspan="7" class="sin-datos">
                    <?= $buscar != ""
                        ? "No se encontraron convocatorias con: " . htmlspecialchars($buscar)
                        : "No hay convocatorias registradas." ?>
                </td>
            </tr>
        <?php else: ?>
            <?php foreach ($convocatorias as $convocatoria): ?>
                <tr>
                    <td><?= htmlspecialchars($convocatoria["nombre"]) ?></td>
                    <td><?= htmlspecialchars($convocatoria["periodo_academico"]) ?></td>
                    <td><?= htmlspecialchars($convocatoria["fecha_inicio"]) ?></td>
                    <td><?= htmlspecialchars($convocatoria["fecha_fin"]) ?></td>
                    <td><?= htmlspecialchars($convocatoria["tipo"]) ?></td>
                    <td><span class="estado"><?= htmlspecialchars($convocatoria["estado"]) ?></span></td>
                    <td class="acciones">
                        <a href="formulario.php?id=<?= $convocatoria["id_convocatoria"] ?>">Editar</a>
                        <a class="boton-eliminar"
                           href="eliminar.php?id=<?= $convocatoria["id_convocatoria"] ?>"
                           onclick="return confirm('¿Desea eliminar esta convocatoria?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
</div>

</body>
</html>
