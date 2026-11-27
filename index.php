<?php
include_once("cabecera.html");  // Abre <html>, <head>, <body>, <div class="container">
include_once("menu.php");       // Inserta <header> con menú y botón de contacto
?>

<?php
include_once("modelo/AccesoDatos.php");

$oAD = new AccesoDatos();
$imagenesEventos = [];

if ($oAD->conectar()) {
    $sql = "SELECT idEvento FROM eventos WHERE fechaEvento >= CURDATE() ORDER BY fechaEvento ASC LIMIT 3";
    $resultados = $oAD->ejecutarConsulta($sql);
    $oAD->desconectar();

    foreach ($resultados as $fila) {
        $id = $fila[0];
        $ruta = "img-eventos/$id.jpeg";
        $imagenesEventos[] = file_exists($ruta) ? $ruta : "img-eventos/placeholder.jpeg";
    }
}

// Rellena hasta 3 elementos
while (count($imagenesEventos) < 3) {
    $imagenesEventos[] = "img-eventos/placeholder.jpeg";
}
?>


<section class="hero">
    <div class="hero-text">
        <h1>Descubre nuevas historias <br> & comparte la tuya</h1>
        <p>Únete al club de lectura del IT Orizaba y descubre libros,<br> participa en foros y eventos.</p>
        <div class="hero-buttons">
            <a href="registro.php" class="btn-purple">¡Unirme ya!</a>
            <a href="contacto.php" class="btn-outline">Conocer más</a>
        </div>
        <div class="stats">
            <div><strong>4</strong><br>Reuniones al mes</div>
            <div><strong>+100</strong><br>Libros por descubrir</div>
            <div><strong>+200</strong><br>Miembros</div>
        </div>
    </div>

    <div class="hero-gallery">
    <div class="img-box">
        <img src="<?php echo $imagenesEventos[0]; ?>" alt="Evento 1">
    </div>
    <div class="img-box">
        <img src="<?php echo $imagenesEventos[1]; ?>" alt="Evento 2">
    </div>
    <div class="img-box">
        <img src="<?php echo $imagenesEventos[2]; ?>" alt="Evento 3">
    </div>
</div>

</section>
</main>

<?php
include_once("aside.php");  // Cierra <main> y abre <aside>
include_once("pie.html");    // Incluye el footer y cierra </div>, </body>, </html>
?>
