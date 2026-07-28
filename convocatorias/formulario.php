<?php
require_once "../config/conexion.php";

$ruta = "../";
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

$convocatoria = [
    "id_convocatoria" => "",
    "nombre" => "",
    "periodo_academico" => "",
    "fecha_inicio" => "",
    "fecha_fin" => "",
    "tipo" => "Ordinaria",
    "estado" => "Planificada",
    "descripcion" => ""
];

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM convocatoria WHERE id_convocatoria = ?");
    $stmt->execute([$id]);
    $resultado = $stmt->fetch();

    if (!$resultado) {
        header("Location: index.php?mensaje=" . urlencode("Convocatoria no encontrada"));
        exit();
    }

    $convocatoria = $resultado;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $id > 0 ? "Editar convocatoria" : "Nueva convocatoria" ?></title>
    <link rel="stylesheet" href="../frontend/css/estilos.css">
</head>
<body>

<?php include "../includes/menu.php"; ?>

<h1><?= $id > 0 ? "Editar convocatoria" : "Nueva convocatoria" ?></h1>

<?php if (isset($_GET["mensaje"])): ?>
    <div class="mensaje error"><?= htmlspecialchars($_GET["mensaje"]) ?></div>
<?php endif; ?>

<form action="guardar.php" method="POST" class="formulario">
    <input type="hidden" name="id_convocatoria" value="<?= $convocatoria["id_convocatoria"] ?>">

    <label>Nombre</label>
    <input type="text" name="nombre" minlength="3" maxlength="100"
           value="<?= htmlspecialchars($convocatoria["nombre"]) ?>" required>

    <label>Periodo académico</label>
    <input type="text" name="periodo_academico" maxlength="20"
           placeholder="Ejemplo: 2026-1"
           value="<?= htmlspecialchars($convocatoria["periodo_academico"]) ?>" required>

    <label>Fecha de inicio</label>
    <input type="date" name="fecha_inicio" id="fecha_inicio"
           pattern="[0-9]{4}-[0-9]{2}-[0-9]{2}" value="<?= htmlspecialchars($convocatoria["fecha_inicio"]) ?>" required>

    <label>Fecha de fin</label>
    <input type="date" name="fecha_fin" id="fecha_fin"
           value="<?= htmlspecialchars($convocatoria["fecha_fin"]) ?>" required>

    <label>Tipo</label>
    <select name="tipo" required>
        <option value="Ordinaria" <?= $convocatoria["tipo"] == "Ordinaria" ? "selected" : "" ?>>Ordinaria</option>
        <option value="Extraordinaria" <?= $convocatoria["tipo"] == "Extraordinaria" ? "selected" : "" ?>>Extraordinaria</option>
        <option value="Especial" <?= $convocatoria["tipo"] == "Especial" ? "selected" : "" ?>>Especial</option>
    </select>

    <label>Estado</label>
    <select name="estado" required>
        <option value="Planificada" <?= $convocatoria["estado"] == "Planificada" ? "selected" : "" ?>>Planificada</option>
        <option value="Abierta" <?= $convocatoria["estado"] == "Abierta" ? "selected" : "" ?>>Abierta</option>
        <option value="Cerrada" <?= $convocatoria["estado"] == "Cerrada" ? "selected" : "" ?>>Cerrada</option>
    </select>

    <label>Descripción</label>
    <textarea name="descripcion" rows="4" maxlength="500"><?= htmlspecialchars($convocatoria["descripcion"] ?? "") ?></textarea>

    <div class="botones-formulario">
        <button type="submit">Guardar</button>
        <a href="index.php" class="boton-secundario">Cancelar</a>
    </div>
</form>

<script src="../frontend/js/validaciones.js"></script>
</body>
</html>
