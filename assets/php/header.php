<!DOCTYPE html>
<html lang="es">
<head>
    <?php include "assets/php/metadatos.php"; ?>
</head>
<body>

    <header>
        <h1>Tierra y Calma</h1>

        <nav>
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="nosotros.php">Nosotros</a></li>
                <li><a href="servicios.php">Servicios</a></li>
                <li><a href="galeria.php">Galería</a></li>
                <li><a href="contacto.php">Contacto</a></li>
            </ul>
        </nav>
    </header>

    <?php 
    $page_title = basename($_SERVER['PHP_SELF'], '.php');
    $class = "aside";

    switch ($page_title) {
        case 'galeria':
        case 'nosotros':
            $class = "no-aside";
            break;
    }
    
    ?>

    <div class="<?php echo $class; ?> container">

    