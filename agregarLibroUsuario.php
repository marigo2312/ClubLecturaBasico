<?php
// Archivo:  agregarLibroUusario.php
// Objetivo: Funcion para agregar un libro a mis libros
// Autor: 
?>

<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: sesion.php");
    exit;
}

include_once("modelo/AccesoDatos.php");

if (isset($_POST["idLibro"])) {
    $idLibro = intval($_POST["idLibro"]);
    $idUsuario = $_SESSION["usuario"];
    $fecha = date("Y-m-d");

    $oAD = new AccesoDatos();
    if ($oAD->conectar()) {
        $sqlVerificar = "SELECT 1 FROM librousuario WHERE idLibro = $idLibro AND idUsuario = $idUsuario";
        $existe = $oAD->ejecutarConsulta($sqlVerificar);

        if ($existe == null) {
            $sql = "INSERT INTO librousuario (fechainicio, idLibro, idUsuario)
                    VALUES ('$fecha', $idLibro, $idUsuario)";
            $oAD->ejecutarComando($sql);
        }

        $oAD->desconectar();
    }
}

header("Location: mybooks.php");
exit;
?>
