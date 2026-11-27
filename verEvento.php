<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: sesio.php");
    exit;
}

if (!isset($_GET["idEvento"])) {
    echo "Evento no especificado.";
    exit;
}

$idEvento = intval($_GET["idEvento"]);
$idUsuario = $_SESSION["usuario"];

include_once("modelo/AccesoDatos.php");
include_once("cabecera.html");
include_once("menu.php");

$evento = null;
$oAD = new AccesoDatos();
if ($oAD->conectar()) {
    $sql = "SELECT nombreEvento, fechaEvento, descripcionEvento, lugarEvento 
            FROM eventos 
            WHERE idEvento = $idEvento";

    $res = $oAD->ejecutarConsulta($sql);

    $sqlCheck = "SELECT 1 FROM eventosusuario WHERE idUsuario = $idUsuario AND idEvento = $idEvento";
    $resCheck = $oAD->ejecutarConsulta($sqlCheck);
    $yaAgregado = ($resCheck != null);

    $oAD->desconectar();

    if ($res && count($res) > 0) {
        $evento = $res[0];
    } else {
        echo "<p>Evento no encontrado.</p>";
        include_once("pie.html");
        exit;
    }
}
?>

<section class="books-section">
    <div class="header-libros">
        <h1><?php echo htmlspecialchars($evento[0]); ?></h1>
        <a href="eventos.php" class="btn-agregar-libro">← Volver a eventos</a>
    </div>

    <div class="contenido" style="display: flex; gap: 20px; align-items: flex-start;">
        <div class="img" style="width: 250px; height: 250px; border-radius: 10px; overflow: hidden; box-shadow: 0 0 6px rgba(0,0,0,0.2);">
            <?php
            $rutaImg = "img-eventos/$idEvento.jpeg";
            if (file_exists($rutaImg)) {
                echo "<img src='$rutaImg' alt='Imagen del evento' style='width: 100%; height: 100%; object-fit: cover;'>";
            } else {
                echo "<div style='width: 100%; height: 100%; background: #eee; display: flex; justify-content: center; align-items: center; color: #999;'>Sin imagen</div>";
            }
            ?>
        </div>

        <div class="info" style="flex: 1;">
            <p><strong>Fecha:</strong> <?php echo date("d M Y", strtotime($evento[1])); ?></p>
            <p><strong>Lugar:</strong> <?php echo htmlspecialchars($evento[3]); ?></p>
            <p><strong>Descripción:</strong><br> <?php echo nl2br(htmlspecialchars($evento[2])); ?></p>

            
        </div>
    </div>
</section>

</main>
<?php include_once("aside.php"); ?>
<?php include_once("pie.html"); ?>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["idEventoAgregar"])) {
    $oAD = new AccesoDatos();
    if ($oAD->conectar()) {
        $sqlInsert = "INSERT IGNORE INTO eventosusuario (idUsuario, idEvento) 
                      VALUES ($idUsuario, $idEvento)";
        $oAD->ejecutarComando($sqlInsert);
        $oAD->desconectar();
    }
    header("Location: verEvento.php?idEvento=$idEvento");
    exit;
}
?>
