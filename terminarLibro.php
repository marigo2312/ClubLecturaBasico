<?php
// Archivo:  terminarLibro.php
// Objetivo: Funcion que permite marcar libro como terminado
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
    $fechaFin = date("Y-m-d");

    $oAD = new AccesoDatos();
    if ($oAD->conectar()) {
        $sql = "UPDATE librousuario 
                SET fechaTermino = '$fechaFin' 
                WHERE idLibro = $idLibro AND idUsuario = $idUsuario";
        $oAD->ejecutarComando($sql);
        $oAD->desconectar();
    }
}

header("Location: mybooks.php");
exit;
?>
