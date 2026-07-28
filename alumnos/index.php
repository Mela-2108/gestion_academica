<?php
require_once "../config/conexion.php";

$ruta = "../";
$buscar = trim($_GET["buscar"] ?? "");

if ($buscar != "") {
    $dato = "%" . $buscar . "%";

    $stmt = $pdo->prepare(
        "SELECT * FROM alumno
         WHERE cedula LIKE ? OR nombres LIKE ? OR apellidos LIKE ?
         OR correo LIKE ? OR telefono LIKE ?
         ORDER BY id_alumno DESC"
    );

    $stmt->execute([$dato, $dato, $dato, $dato, $dato]);
} else {
    $stmt = $pdo->query(
        "SELECT * FROM alumno ORDER BY id_alumno DESC"
    );
}

$alumnos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumnos</title>
    <link rel="stylesheet" href="../frontend/css/estilos.css">
</head>
<body>

<?php include "../includes/menu.php"; ?>

<div class="encabezado-pagina">
    <div>
        <span class="etiqueta">MÓDULO</span>
        <h1>Gestión de Alumnos</h1>
        <p>Registro y consulta de estudiantes.</p>
    </div>
    <a href="formulario.php">Nuevo alumno</a>
</div>

<form method="GET" class="buscador">
    <input type="text" name="buscar"
           placeholder="Cédula, nombre, apellido, correo o teléfono"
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
            <th>Cédula</th>
            <th>Nombres</th>
            <th>Apellidos</th>
           <th>Correo</th> 
            <th>Teléfono</th>
            <th>Estado</th>
            <th>Registro</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($alumnos)): ?>
            <tr>
                <td colspan="8" class="sin-datos">
                    <?= $buscar != ""
                        ? "No se encontraron alumnos con: " . htmlspecialchars($buscar)
                        : "No hay alumnos registrados." ?>
                </td>
            </tr>
        <?php else: ?>
            <?php foreach ($alumnos as $alumno): ?>
                <tr>
                    <td><?= htmlspecialchars($alumno["cedula"]) ?></td>
                    <td><?= htmlspecialchars($alumno["nombres"]) ?></td>
                    <td><?= htmlspecialchars($alumno["apellidos"]) ?></td>
                   <td><?= htmlspecialchars($alumno["correo"]) ?></td>!
                    <td><?= htmlspecialchars($alumno["telefono"] ?? "-") ?></td>
                    <td><span class="estado"><?= htmlspecialchars($alumno["estado"]) ?></span></td>
                    <td><?= htmlspecialchars($alumno["fecha_registro"]) ?></td>
                    <td class="acciones">
                        <a href="reporte.php?id=<?= $alumno["id_alumno"] ?>">Historial</a>
                        <a href="formulario.php?id=<?= $alumno["id_alumno"] ?>">Editar</a>
                        <a class="boton-eliminar"
                           href="eliminar.php?id=<?= $alumno["id_alumno"] ?>"
                           onclick="return confirm('¿Desea eliminar este alumno?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
</div>

</body>
</html>
