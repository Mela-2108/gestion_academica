<?php
require_once "../config/conexion.php";

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$mensaje = "Convocatoria no encontrada";

if ($id > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM convocatoria WHERE id_convocatoria = ?");
        $stmt->execute([$id]);

        if ($stmt->rowCount() > 0) {
            $mensaje = "Convocatoria eliminada correctamente";
        }
    } catch (PDOException $e) {
        $mensaje = "No se puede eliminar porque tiene matrículas relacionadas";
    }
}

header("Location: index.php?mensaje=" . urlencode($mensaje));
exit();
