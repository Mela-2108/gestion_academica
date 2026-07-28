<?php
require_once "../config/conexion.php";

$ruta = "../";
$buscar = trim($_GET["buscar"] ?? "");

if ($buscar != "") {
    $dato = "%" . $buscar . "%";

    $stmt = $pdo->prepare(
        "SELECT * FROM titulacion
         WHERE nombre LIKE ? OR nivel_academico LIKE ?
         OR modalidad LIKE ? OR estado LIKE ?
         ORDER BY id_titulacion DESC"
    );

    $stmt->execute([$dato, $dato, $dato, $dato]);
} else {
    $stmt = $pdo->query(
        "SELECT * FROM titulacion ORDER BY id_titulacion DESC"
    );
}

$titulaciones = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Titulaciones</title>
    <link rel="stylesheet" href="../frontend/css/estilos.css">
</head>
<body>

<?php include "../includes/menu.php"; ?>

<div class="encabezado-pagina">
    <div>
        <span class="etiqueta">MÓDULO</span>
        <h1>Gestión de Titulaciones</h1>
        <p>Carreras y programas académicos.</p>
    </div>
    <a href="formulario.php">Nueva titulación</a>
</div>

<form method="GET" class="buscador">
    <input type="text" name="buscar"
           placeholder="Nombre, nivel, modalidad o estado"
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
            <th>Nivel académico</th>
            <th>Duración</th>
            <th>Modalidad</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($titulaciones)): ?>
            <tr>
                <td colspan="6" class="sin-datos">
                    <?= $buscar != ""
                        ? "No se encontraron titulaciones con: " . htmlspecialchars($buscar)
                        : "No hay titulaciones registradas." ?>
                </td>
            </tr>
        <?php else: ?>
            <?php foreach ($titulaciones as $titulacion): ?>
                <tr>
                    <td><?= htmlspecialchars($titulacion["nombre"]) ?></td>
                    <td><?= htmlspecialchars($titulacion["nivel_academico"]) ?></td>
                    <td><?= $titulacion["duracion_semestres"] ?> semestres</td>
                    <td><?= htmlspecialchars($titulacion["modalidad"]) ?></td>
                    <td><span class="estado"><?= htmlspecialchars($titulacion["estado"]) ?></span></td>
                    <td class="acciones">
                        <a href="formulario.php?id=<?= $titulacion["id_titulacion"] ?>">Editar</a>
                        <a class="boton-eliminar"
                           href="eliminar.php?id=<?= $titulacion["id_titulacion"] ?>"
                           onclick="return confirm('¿Desea eliminar esta titulación?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
</div>

</body>
</html>
