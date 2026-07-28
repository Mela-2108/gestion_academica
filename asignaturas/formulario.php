<?php
require_once "../config/conexion.php";

$ruta = "../";
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

$asignatura = [
    "id_asignatura" => "",
    "id_titulacion" => "",
    "codigo" => "",
    "nombre" => "",
    "creditos" => "",
    "semestre" => "",
    "horas_semanales" => "",
    "descripcion" => "",
    "estado" => "Activa"
];

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM asignatura WHERE id_asignatura = ?");
    $stmt->execute([$id]);
    $resultado = $stmt->fetch();

    if (!$resultado) {
        header("Location: index.php?mensaje=" . urlencode("Asignatura no encontrada"));
        exit();
    }

    $asignatura = $resultado;
}

$stmt = $pdo->prepare(
    "SELECT * FROM titulacion
     WHERE estado = 'Activa' OR id_titulacion = ?
     ORDER BY nombre"
);
$stmt->execute([$asignatura["id_titulacion"] ?: 0]);
$titulaciones = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $id > 0 ? "Editar asignatura" : "Nueva asignatura" ?></title>
    <link rel="stylesheet" href="../frontend/css/estilos.css">
</head>
<body>

<?php include "../includes/menu.php"; ?>

<h1><?= $id > 0 ? "Editar asignatura" : "Nueva asignatura" ?></h1>

<?php if (isset($_GET["mensaje"])): ?>
    <div class="mensaje error"><?= htmlspecialchars($_GET["mensaje"]) ?></div>
<?php endif; ?>

<form action="guardar.php" method="POST" class="formulario">
    <input type="hidden" name="id_asignatura" value="<?= $asignatura["id_asignatura"] ?>">

    <label>Titulación</label>
    <select name="id_titulacion" required>
        <option value="">Seleccione</option>
        <?php foreach ($titulaciones as $titulacion): ?>
            <option value="<?= $titulacion["id_titulacion"] ?>"
                <?= $asignatura["id_titulacion"] == $titulacion["id_titulacion"] ? "selected" : "" ?>>
                <?= htmlspecialchars($titulacion["nombre"] . " - " . $titulacion["estado"]) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Código</label>
    <input type="text" name="codigo" maxlength="20"
           pattern="[A-Za-z0-9._-]+"
           data-mensaje="El código solo puede contener letras, números, punto, guion o guion bajo"
           value="<?= htmlspecialchars($asignatura["codigo"]) ?>" required>

    <label>Nombre</label>
    <input type="text" name="nombre" minlength="2" maxlength="100"
           value="<?= htmlspecialchars($asignatura["nombre"]) ?>" required>

    <label>Créditos</label>
    <input type="number" name="creditos" min="1" max="20"
           value="<?= htmlspecialchars($asignatura["creditos"]) ?>" required>

    <label>Semestre</label>
    <input type="number" name="semestre" min="1" max="20"
           value="<?= htmlspecialchars($asignatura["semestre"]) ?>" required>

    <label>Horas semanales</label>
    <input type="number" name="horas_semanales" min="1" max="40"
           value="<?= htmlspecialchars($asignatura["horas_semanales"]) ?>" required>

    <label>Descripción</label>
    <textarea name="descripcion" rows="4" maxlength="500"><?= htmlspecialchars($asignatura["descripcion"] ?? "") ?></textarea>

    <label>Estado</label>
    <select name="estado" required>
        <option value="Activa" <?= $asignatura["estado"] == "Activa" ? "selected" : "" ?>>Activa</option>
        <option value="Inactiva" <?= $asignatura["estado"] == "Inactiva" ? "selected" : "" ?>>Inactiva</option>
    </select>

    <div class="botones-formulario">
        <button type="submit">Guardar</button>
        <a href="index.php" class="boton-secundario">Cancelar</a>
    </div>
</form>

<script src="../frontend/js/validaciones.js"></script>
</body>
</html>
