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
$rol = $_SESSION["rol"];

$oAD = new AccesoDatos();
$comentarios = [];

$busqueda = isset($_GET["buscar"]) ? trim($_GET["buscar"]) : "";
$busqueda = addslashes($busqueda);

if ($oAD->conectar()) {
    $sql = "SELECT c.idComentario, c.tituloComentario, c.descripcionComentario, u.nombreCompleto, u.idUsuario
            FROM comentarios c
            JOIN usuarios u ON c.idUsuario = u.idUsuario";

    if ($busqueda !== "") {
        $sql .= " WHERE u.nombreCompleto LIKE '%$busqueda%'";
    }

    $sql .= " ORDER BY c.idComentario DESC";

    $comentarios = $oAD->ejecutarConsulta($sql);
    $oAD->desconectar();
}
?>

<section class="foro-section">
  <h1>Comentarios del Club</h1>

  <form method="get" class="form-busqueda" style="margin-bottom: 20px;">
    <input type="text" name="buscar" placeholder="Buscar por autor..." 
           value="<?php echo isset($_GET['buscar']) ? htmlspecialchars($_GET['buscar']) : ''; ?>" />
    <button type="submit" class="btn-agregar-libro">Buscar</button>
    <?php if (isset($_GET['buscar'])): ?>
      <a href="comentarios.php" class="btn-agregar-libro" style="background-color:#aaa;">Ver todos</a>
    <?php endif; ?>
  </form>

  <div class="chat-box">
    <?php foreach ($comentarios as $c): ?>
      <div class="mensaje">
        <h3><?php echo htmlspecialchars($c[1]); ?></h3>
        <p><?php echo nl2br(htmlspecialchars($c[2])); ?></p>
        <small>Por <?php echo htmlspecialchars($c[3]); ?></small>
        <?php if ($rol == 1): ?>
          <form method="post" name="formEliminar<?php echo $c[0]; ?>" style="display:inline;">
            <input type="hidden" name="eliminar" value="<?php echo $c[0]; ?>">
            <button type="button" class="elim" onclick="confirmarEliminacionComentario(<?php echo $c[0]; ?>)">🗑️</button>
          </form>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>

  <h2>Escribe un comentario</h2>
  <form method="post" class="form-foro">
    <input type="text" name="titulo" placeholder="Título del comentario" required>
    <textarea name="descripcion" placeholder="Escribe tu comentario..." required></textarea>
    <button type="submit" name="publicar">Publicar</button>
  </form>
</section>

</main>
<?php include_once("aside.php"); ?>
<?php include_once("pie.html"); ?>
<script src="js/script-confirmar.js"></script>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $oAD = new AccesoDatos();
    if ($oAD->conectar()) {
        if (isset($_POST["publicar"])) {
            $titulo = trim($_POST["titulo"]);
            $descripcion = trim($_POST["descripcion"]);
            $sql = "INSERT INTO comentarios (tituloComentario, descripcionComentario, idUsuario)
                    VALUES ('$titulo', '$descripcion', $idUsuario)";
            $oAD->ejecutarComando($sql);
        }

        if (isset($_POST["eliminar"]) && $rol == 1) {
            $idEliminar = intval($_POST["eliminar"]);
            $sql = "DELETE FROM comentarios WHERE idComentario = $idEliminar";
            $oAD->ejecutarComando($sql);
        }

        $oAD->desconectar();
    }

    $accion = "";
    if (isset($_POST["publicar"])) {
        $accion = "publicado";
    } elseif (isset($_POST["eliminar"])) {
        $accion = "eliminado";
    }

    $mensaje = $accion === "publicado"
        ? "Comentario publicado correctamente."
        : "Comentario eliminado correctamente.";

    echo "<script>
        const mensaje = '$mensaje';
        const redireccion = 'comentarios.php';
      </script>
      <script src='js/script-mensaje.js'></script>";
    exit;
}
?>
