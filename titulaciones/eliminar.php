<?php
require_once "../config/conexion.php";

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$mensaje = "Titulación no encontrada";

if ($id > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM titulacion WHERE id_titulacion = ?");
        $stmt->execute([$id]);

        if ($stmt->rowCount() > 0) {
            $mensaje = "Titulación eliminada correctamente";
        }
    } catch (PDOException $e) {
        $mensaje = "No se puede eliminar porque tiene asignaturas relacionadas";
    }
}

header("Location: index.php?mensaje=" . urlencode($mensaje));
exit();
