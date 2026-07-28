<?php
require_once "../config/conexion.php";

$ruta = "../";
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

$datos = [
    "id_titulacion" => "",
    "nombre" => "",
    "nivel_academico" => "",
    "duracion_semestres" => "",
    "modalidad" => "",
    "descripcion" => "",
    "estado" => "Activa"
];

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM titulacion WHERE id_titulacion = ?");
    $stmt->execute([$id]);
    $resultado = $stmt->fetch();

    if (!$resultado) {
        header("Location: index.php?mensaje=" . urlencode("Titulación no encontrada"));
        exit();
    }

    $datos = $resultado;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $id > 0 ? "Editar titulación" : "Nueva titulación" ?></title>
    <link rel="stylesheet" href="../frontend/css/estilos.css">
</head>
<body>

<?php include "../includes/menu.php"; ?>

<h1><?= $id > 0 ? "Editar titulación" : "Nueva titulación" ?></h1>

<?php if (isset($_GET["mensaje"])): ?>
    <div class="mensaje error"><?= htmlspecialchars($_GET["mensaje"]) ?></div>
<?php endif; ?>

<form action="guardar.php" method="POST" class="formulario">
    <input type="hidden" name="id_titulacion" value="<?= $datos["id_titulacion"] ?>">

    <label>Nombre</label>
    <input type="text" name="nombre" minlength="3" maxlength="120"
           value="<?= htmlspecialchars($datos["nombre"]) ?>" required>

    <label>Nivel académico</label>
    <select name="nivel_academico" required>
        <option value="">Seleccione</option>
        <option value="Tecnología" <?= $datos["nivel_academico"] == "Tecnología" ? "selected" : "" ?>>Tecnología</option>
        <option value="Ingeniería" <?= $datos["nivel_academico"] == "Ingeniería" ? "selected" : "" ?>>Ingeniería</option>
        <option value="Licenciatura" <?= $datos["nivel_academico"] == "Licenciatura" ? "selected" : "" ?>>Licenciatura</option>
        <option value="Maestría" <?= $datos["nivel_academico"] == "Maestría" ? "selected" : "" ?>>Maestría</option>
    </select>

    <label>Duración en semestres</label>
    <input type="number" name="duracion_semestres" min="1" max="20"
           value="<?= htmlspecialchars($datos["duracion_semestres"]) ?>" required>

    <label>Modalidad</label>
    <select name="modalidad" required>
        <option value="">Seleccione</option>
        <option value="Presencial" <?= $datos["modalidad"] == "Presencial" ? "selected" : "" ?>>Presencial</option>
        <option value="Virtual" <?= $datos["modalidad"] == "Virtual" ? "selected" : "" ?>>Virtual</option>
        <option value="Híbrida" <?= $datos["modalidad"] == "Híbrida" ? "selected" : "" ?>>Híbrida</option>
    </select>

    <label>Descripción</label>
    <textarea name="descripcion" rows="4" maxlength="500"><?= htmlspecialchars($datos["descripcion"] ?? "") ?></textarea>

    <label>Estado</label>
    <select name="estado" required>
        <option value="Activa" <?= $datos["estado"] == "Activa" ? "selected" : "" ?>>Activa</option>
        <option value="Inactiva" <?= $datos["estado"] == "Inactiva" ? "selected" : "" ?>>Inactiva</option>
    </select>

    <div class="botones-formulario">
        <button type="submit">Guardar</button>
        <a href="index.php" class="boton-secundario">Cancelar</a>
    </div>
</form>

</body>
</html>
