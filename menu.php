<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>

<nav>
    <ul>
        <?php if (!isset($_SESSION["usuario"])): ?>
            <li><a href="index.php">Inicio</a></li>
        <?php endif; ?>

        <?php if (isset($_SESSION["usuario"])): ?>
            <li><a href="mybooks.php">Mis Libros</a></li>
            <li><a href="eventos.php">Eventos</a></li>
            <li><a href="comentarios.php">Foro</a></li>
            
            <?php if (isset($_SESSION["rol"]) && $_SESSION["rol"] == 1): ?>
                <li><a href="crudU.php">Gestionar Usuarios</a></li>
<?php endif; ?>

        <?php endif; ?>

        <li><a href="contacto.php">Contacto</a></li>
    </ul>
</nav>

<?php if (isset($_SESSION["usuario"])): ?>
    <a href="logout.php" class="btn-green">Cerrar Sesión</a>
<?php else: ?>
    <a href="sesion.php" class="btn-green">Iniciar Sesión</a>
<?php endif; ?>

</header>
<div class="content-wrapper">
<main>
