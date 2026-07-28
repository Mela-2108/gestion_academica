<?php
require_once "../config/conexion.php";

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$mensaje = "Matrícula no encontrada";

if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM matricula WHERE id_matricula = ?");
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        $mensaje = "Matrícula eliminada correctamente";
    }
}

header("Location: index.php?mensaje=" . urlencode($mensaje));
exit();
