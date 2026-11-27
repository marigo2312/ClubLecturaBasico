<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: sesion.php");
    exit;
}

include_once("modelo/AccesoDatos.php");
include_once("cabecera.html");
include_once("menu.php");

$idUsuario = $_SESSION["usuario"];

$oAD = new AccesoDatos();
$eventos = [];
$misEventos = [];

if ($oAD->conectar()) {
    $eventos = $oAD->ejecutarConsulta("SELECT idEvento, nombreEvento, fechaEvento, descripcionEvento, lugarEvento FROM eventos ORDER BY fechaEvento");

    $sqlMisEv = "SELECT e.idEvento, e.nombreEvento, e.fechaEvento, e.descripcionEvento, e.lugarEvento
                 FROM eventos e
                 INNER JOIN eventosusuario eu ON e.idEvento = eu.idEvento
                 WHERE eu.idUsuario = $idUsuario";
    $misEventos = $oAD->ejecutarConsulta($sqlMisEv);
    $oAD->desconectar();
}
?>

<section class="mis-eventos">
<?php if ($_SESSION["rol"] == 1): ?>
    <div class="boton-formulario">
        <a href="formEvento.php" class="btn-agregar-libro">+ Crear nuevo evento</a>
    </div>
<?php endif; ?>

<h1 id="mis-ev">Mis eventos:</h1>
<div class="chat-box">
<?php if ($misEventos): ?>
    <?php foreach ($misEventos as $e): ?>
        <article class="evento-me">
        <div class="img" style="width:120px; height:120px; border-radius:10px; overflow:hidden; margin-right:15px; flex-shrink:0;">
  <?php
  $rutaImg = "img-eventos/" . $e[0] . ".jpeg";
  if (file_exists($rutaImg)) {
      echo "<img src='$rutaImg' alt='Imagen del evento' style='width:100%; height:100%; object-fit:cover; border-radius:10px;'>";
  } else {
      echo "<div style='width:100%; height:100%; background:#ddd; display:flex; align-items:center; justify-content:center; font-size:12px; color:#666;'>Sin imagen</div>";
  }
  ?>
</div>

            <div class="contenido">
                <h2><?php echo htmlspecialchars($e[1]); ?></h2>
                <p>
                    <strong>Fecha:</strong> <?php echo date("d M Y", strtotime($e[2])); ?><br>
                    <strong>Lugar:</strong> <?php echo htmlspecialchars($e[4]); ?><br>
                    <strong>Descripción:</strong> <?php echo nl2br(htmlspecialchars($e[3])); ?>
                </p>
                <div class="botones">
                    <form method="post" name="formEliminarEvento<?php echo $e[0]; ?>" style="display:inline;">
                        <input type="hidden" name="idEventoEliminar" value="<?php echo $e[0]; ?>">
                        <button type="button" class="elim" onclick="confirmarEliminarEvento(<?php echo $e[0]; ?>)">Eliminar de mis eventos</button>
                    </form>
                </div>
            </div>
        </article>
    <?php endforeach; ?>
<?php else: ?>
    <p>No has agregado eventos aún.</p>
<?php endif; ?>
</div>

<h1 id="gen-ev">Todos los eventos:</h1>
<div class="chat-box">
<?php if ($eventos): ?>
    <?php foreach ($eventos as $e): ?>
        <?php
        $yaAgregado = false;
        foreach ($misEventos as $me) {
            if ($me[0] == $e[0]) {
                $yaAgregado = true;
                break;
            }
        }
        ?>
        <article class="evento-gen">
        <div class="img" style="width:120px; height:120px; border-radius:10px; overflow:hidden; margin-right:15px; flex-shrink:0;">
  <?php
  $rutaImg = "img-eventos/" . $e[0] . ".jpeg";
  if (file_exists($rutaImg)) {
      echo "<img src='$rutaImg' alt='Imagen del evento' style='width:100%; height:100%; object-fit:cover; border-radius:10px;'>";
  } else {
      echo "<div style='width:100%; height:100%; background:#ddd; display:flex; align-items:center; justify-content:center; font-size:12px; color:#666;'>Sin imagen</div>";
  }
  ?>
</div>

            <div class="contenido">
                <h2>
                    <a href="verEvento.php?idEvento=<?php echo $e[0]; ?>">
                        <?php echo htmlspecialchars($e[1]); ?>
                    </a>
                </h2>
                <p>
                    <strong>Fecha:</strong> <?php echo date("d M Y", strtotime($e[2])); ?><br>
                    <strong>Lugar:</strong> <?php echo htmlspecialchars($e[4]); ?><br>
                    <strong>Descripción:</strong> <?php echo nl2br(htmlspecialchars($e[3])); ?>
                </p>
                <div class="botones">
                    <?php if (!$yaAgregado): ?>
                        <form method="post">
                            <input type="hidden" name="idEventoAgregar" value="<?php echo $e[0]; ?>">
                            <button class="add" type="submit">Agregar</button>
                        </form>
                    <?php else: ?>
                        <button class="add" disabled style="opacity: 0.5;">Ya agregado</button>
                    <?php endif; ?>
                    <?php if ($_SESSION["rol"] == 1): ?>
<form method="post" name="formEliminarTotal<?php echo $e[0]; ?>" style="display:inline;">
  <input type="hidden" name="idEventoTotalEliminar" value="<?php echo $e[0]; ?>">
  <button type="button" class="elim" onclick="confirmarEliminarEventoTotal(<?php echo $e[0]; ?>)">Eliminar evento</button>
</form>
<?php endif; ?>

                </div>
            </div>
        </article>
    <?php endforeach; ?>
<?php endif; ?>
</div>
</section>

</main>
<script src="js/script-mensaje.js"></script>
<script src="js/script-confirmar.js"></script>
<?php include_once("aside.php"); ?>
<?php include_once("pie.html"); ?>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $oAD = new AccesoDatos();
    $accion = "";

    if ($oAD->conectar()) {
        if (isset($_POST["idEventoAgregar"])) {
            $idEvento = intval($_POST["idEventoAgregar"]);
            $sql = "INSERT IGNORE INTO eventosusuario (idUsuario, idEvento)
                    VALUES ($idUsuario, $idEvento)";
            $oAD->ejecutarComando($sql);
            $accion = "agregado";
        }

        if (isset($_POST["idEventoEliminar"])) {
            $idEvento = intval($_POST["idEventoEliminar"]);
            $sql = "DELETE FROM eventosusuario 
                    WHERE idUsuario = $idUsuario AND idEvento = $idEvento";
            $oAD->ejecutarComando($sql);
            $accion = "eliminado";
        }

        if (isset($_POST["idEventoTotalEliminar"]) && $_SESSION["rol"] == 1) {
            $idEvento = intval($_POST["idEventoTotalEliminar"]);
        
            // Eliminar imagen si existe
            $imgRuta = "img-eventos/$idEvento.jpeg";
            if (file_exists($imgRuta)) {
                unlink($imgRuta);
            }
        
            // Eliminar relaciones primero
            $oAD->ejecutarComando("DELETE FROM eventosusuario WHERE idEvento = $idEvento");
            $oAD->ejecutarComando("DELETE FROM eventos WHERE idEvento = $idEvento");
        
            $accion = "totalEliminado";
        }
        

        $oAD->desconectar();
    }

    if ($accion !== "") {
        $mensaje = match($accion) {
            "agregado" => "Evento añadido a tu lista.",
            "eliminado" => "Evento eliminado de tu lista.",
            "totalEliminado" => "Evento eliminado definitivamente.",
            default => "Acción completada."
        };
    
        echo "<script>
                const mensaje = '$mensaje';
                const redireccion = 'eventos.php';
              </script>";
        echo "<script src='js/script-mensaje.js'></script>";
        exit;
    }
    
}
?>
