<?php
require_once "../config/conexion.php";

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$mensaje = "Alumno no encontrado";

if ($id > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM alumno WHERE id_alumno = ?");
        $stmt->execute([$id]);

        if ($stmt->rowCount() > 0) {
            $mensaje = "Alumno eliminado correctamente";
        }
    } catch (PDOException $e) {
        $mensaje = "No se puede eliminar porque tiene matrículas relacionadas";
    }
}

header("Location: index.php?mensaje=" . urlencode($mensaje));
exit();
