<?php
// Archivo:  editarUusario.php
// Objetivo: Formulario para editar informacion de un usuario
// Autor: 
?>

<?php
session_start();
if (!isset($_SESSION["usuario"]) || $_SESSION["rol"] != 1) {
    header("Location: sesion.php");
    exit;
}

if (!isset($_GET["id"])) {
    echo "ID de usuario no especificado.";
    exit;
}

$idUsuario = intval($_GET["id"]);

include_once("modelo/AccesoDatos.php");
include_once("cabecera.html");
include_once("menu.php");

$oAD = new AccesoDatos();
$usuario = null;

if ($oAD->conectar()) {
    $sql = "SELECT idUsuario, numeroControl, nombreCompleto, correo, contrasena, rol 
            FROM usuarios WHERE idUsuario = $idUsuario";
    $res = $oAD->ejecutarConsulta($sql);
    $oAD->desconectar();

    if ($res && count($res) > 0) {
        $usuario = $res[0];
    } else {
        echo "<p>Usuario no encontrado.</p>";
        include_once("pie.html");
        exit;
    }
}
?>

<section class="books-section">
  <h1>Editar Usuario</h1>

  <form method="post" action="editarUsuario.php?id=<?php echo $idUsuario; ?>" class="formulario-libro">
    <div class="campo-form">
      <label for="nombre">Nombre completo:</label>
      <input type="text" name="nombre" id="nombre" value="<?php echo htmlspecialchars($usuario[2]); ?>" required>
    </div>

    <div class="campo-form">
      <label for="correo">Correo:</label>
      <input type="email" name="correo" id="correo" value="<?php echo htmlspecialchars($usuario[3]); ?>" required>
    </div>

    <div class="campo-form">
      <label for="contrasena">Contraseña:</label>
      <input type="password" name="contrasena" id="contrasena" placeholder="Solo si deseas cambiarla">
    </div>

    <div class="campo-form">
      <label for="rol">Rol:</label>
      <select name="rol" id="rol" required>
        <option value="2" <?php if ($usuario[5] == 2) echo "selected"; ?>>Lector</option>
        <option value="1" <?php if ($usuario[5] == 1) echo "selected"; ?>>Administrador</option>
      </select>
    </div>

    <div class="boton-formulario">
      <button type="submit" name="actualizar" class="btn-agregar-libro">Actualizar</button>
    </div>
  </form>
</section>

</main>
<?php include_once("aside.php"); ?>
<?php include_once("pie.html"); ?>

<?php
// Proceso de actualización
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["actualizar"])) {
    $nombre = trim($_POST["nombre"]);
    $correo = trim($_POST["correo"]);
    $contrasena = trim($_POST["contrasena"]);
    $rol = intval($_POST["rol"]);

    $sql = "UPDATE usuarios SET 
              nombreCompleto = '$nombre',
              correo = '$correo',
              rol = $rol";

    if ($contrasena !== "") {
        $sql .= ", contrasena = '$contrasena'";
    }

    $sql .= " WHERE idUsuario = $idUsuario";

    if ($oAD->conectar()) {
        $oAD->ejecutarComando($sql);
        $oAD->desconectar();

        echo "<script>
            const mensaje = 'Usuario actualizado correctamente.';
            const redireccion = 'crudU.php';
        </script>
        <script src='js/script-mensaje.js'></script>";
        exit;
    }
}
?>
