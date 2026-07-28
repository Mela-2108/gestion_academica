<?php
require_once "../config/conexion.php";

$ruta = "../";
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

$alumno = [
    "id_alumno" => "",
    "cedula" => "",
    "nombres" => "",
    "apellidos" => "",
    "correo" => "",
    "telefono" => "",
    "fecha_nacimiento" => "",
    "direccion" => "",
    "estado" => "Activo"
];

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM alumno WHERE id_alumno = ?");
    $stmt->execute([$id]);
    $resultado = $stmt->fetch();

    if (!$resultado) {
        header("Location: index.php?mensaje=" . urlencode("Alumno no encontrado"));
        exit();
    }

    $alumno = $resultado;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $id > 0 ? "Editar alumno" : "Nuevo alumno" ?></title>
    <link rel="stylesheet" href="../frontend/css/estilos.css">
</head>
<body>

<?php include "../includes/menu.php"; ?>

<h1><?= $id > 0 ? "Editar alumno" : "Nuevo alumno" ?></h1>

<?php if (isset($_GET["mensaje"])): ?>
    <div class="mensaje error"><?= htmlspecialchars($_GET["mensaje"]) ?></div>
<?php endif; ?>

<form action="guardar.php" method="POST" class="formulario">
    <input type="hidden" name="id_alumno" value="<?= $alumno["id_alumno"] ?>">

    <label>Cédula</label>
    <input type="text" name="cedula" maxlength="10" minlength="10"
           pattern="[0-9]{10}" inputmode="numeric" data-solo-numeros
           data-mensaje="La cédula debe contener exactamente 10 números"
           value="<?= htmlspecialchars($alumno["cedula"]) ?>" required>

    <label>Nombres</label>
    <input type="text" name="nombres" minlength="2" maxlength="60"
           pattern="[A-Za-zÁÉÍÓÚáéíóúÑñÜü ]+"
           data-mensaje="Los nombres solo pueden contener letras y espacios"
           value="<?= htmlspecialchars($alumno["nombres"]) ?>" required>

    <label>Apellidos</label>
    <input type="text" name="apellidos" minlength="2" maxlength="60"
           pattern="[A-Za-zÁÉÍÓÚáéíóúÑñÜü ]+"
           data-mensaje="Los apellidos solo pueden contener letras y espacios"
           value="<?= htmlspecialchars($alumno["apellidos"]) ?>" required>

    <label>Correo</label>
    <input type="email" name="correo" maxlength="100"
           data-mensaje="Ingrese un correo electrónico válido" 
            value="<?= htmlspecialchars($alumno["correo"]) ?>" required> 

    <label>Teléfono</label>
    <input type="text" name="telefono" maxlength="10" minlength="10"
           pattern="[0-9]{10}" inputmode="numeric" data-solo-numeros
           data-mensaje="El teléfono debe contener exactamente 10 números"
           value="<?= htmlspecialchars($alumno["telefono"] ?? "") ?>">
           

    <label>Fecha de nacimiento</label>
    <input type="date" name="fecha_nacimiento" min="1900-01-01" max="<?= date("Y-m-d") ?>"
         data-mensaje="La fecha de nacimiento no puede ser futura"
           value="<?= htmlspecialchars($alumno["fecha_nacimiento"] ?? "") ?>">

    <label>Dirección</label>
    <textarea name="direccion" rows="3" maxlength="150"><?= htmlspecialchars($alumno["direccion"] ?? "") ?></textarea>

    <label>Estado</label>
    <select name="estado" required>
        <option value="Activo" <?= $alumno["estado"] == "Activo" ? "selected" : "" ?>>Activo</option>
        <option value="Inactivo" <?= $alumno["estado"] == "Inactivo" ? "selected" : "" ?>>Inactivo</option>
    </select>

    <div class="botones-formulario">
        <button type="submit">Guardar</button>
        <a href="index.php" class="boton-secundario">Cancelar</a>
    </div>
</form>

<script src="../frontend/js/validaciones.js"></script>
</body>
</html>
