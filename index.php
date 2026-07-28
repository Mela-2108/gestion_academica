<?php
require_once "config/conexion.php";

$ruta = "";

$total_alumnos = $pdo->query("SELECT COUNT(*) FROM alumno")->fetchColumn();
$total_titulaciones = $pdo->query("SELECT COUNT(*) FROM titulacion")->fetchColumn();
$total_asignaturas = $pdo->query("SELECT COUNT(*) FROM asignatura")->fetchColumn();
$total_convocatorias = $pdo->query("SELECT COUNT(*) FROM convocatoria")->fetchColumn();
$total_matriculas = $pdo->query("SELECT COUNT(*) FROM matricula")->fetchColumn();
$total_aprobados = $pdo->query(
    "SELECT COUNT(*) FROM matricula WHERE estado = 'Aprobado'"
)->fetchColumn();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión Académica</title>
    <link rel="stylesheet" href="frontend/css/estilos.css">
</head>
<body>

<?php include "includes/menu.php"; ?>

<div class="encabezado-pagina">
    <div>
        <span class="etiqueta">PANEL PRINCIPAL</span>
        <h1>Gestión Académica</h1>
        <p>Administre la información académica desde un solo lugar.</p>
    </div>
</div>

<div class="tarjetas">
    <div class="tarjeta">
        <div class="icono">A</div>
        <h2>Alumnos</h2>
        <div class="cantidad"><?= $total_alumnos ?></div>
        <p>Alumnos registrados</p>
        <a href="alumnos/index.php">Administrar</a>
    </div>

    <div class="tarjeta">
        <div class="icono">T</div>
        <h2>Titulaciones</h2>
        <div class="cantidad"><?= $total_titulaciones ?></div>
        <p>Programas académicos</p>
        <a href="titulaciones/index.php">Administrar</a>
    </div>

    <div class="tarjeta">
        <div class="icono">AS</div>
        <h2>Asignaturas</h2>
        <div class="cantidad"><?= $total_asignaturas ?></div>
        <p>Asignaturas registradas</p>
        <a href="asignaturas/index.php">Administrar</a>
    </div>

    <div class="tarjeta">
        <div class="icono">C</div>
        <h2>Convocatorias</h2>
        <div class="cantidad"><?= $total_convocatorias ?></div>
        <p>Periodos académicos</p>
        <a href="convocatorias/index.php">Administrar</a>
    </div>

    <div class="tarjeta">
        <div class="icono">M</div>
        <h2>Matrículas</h2>
        <div class="cantidad"><?= $total_matriculas ?></div>
        <p>Matrículas registradas</p>
        <a href="matriculas/index.php">Administrar</a>
    </div>

    <div class="tarjeta">
        <div class="icono">OK</div>
        <h2>Aprobados</h2>
        <div class="cantidad"><?= $total_aprobados ?></div>
        <p>Resultados aprobados</p>
        <a href="matriculas/index.php?estado=Aprobado">Consultar</a>
    </div>
</div>

</body>
</html>
