<?php
include_once("modelo/Usuario.php");
session_start();

$sErr = "";
$oUsu = new Usuario();

if (isset($_POST["txtNumCon"]) && !empty($_POST["txtNumCon"]) &&
    isset($_POST["txtContrasena"]) && !empty($_POST["txtContrasena"])) {

    $numCon = $_POST["txtNumCon"];
    $contrasena = $_POST["txtContrasena"];

    $oUsu->setNumCon($numCon);
    $oUsu->setContrasena($contrasena);

    try {
        if ($oUsu->validarLogin()) {
            $_SESSION["usuario"] = $oUsu->getId();         // idUsuario
            $_SESSION["nombre"] = $oUsu->getNombre();      // nombre
            $_SESSION["rol"] = $oUsu->getRol();            // idRol

            header("Location: mybooks.php");
            exit();
        } else {
            $sErr = "Número de control o contraseña incorrectos";
            $_SESSION["mensaje_error"] = $sErr;
header("Location: sesion.php");
exit();

        }
    } catch (Exception $e) {
        error_log($e->getMessage(), 0);
        $sErr = "Error al acceder a la base de datos";
        $_SESSION["mensaje_error"] = $sErr;
header("Location: sesion.php");
exit();

    }
} else {
    $sErr = "Faltan datos";
    $_SESSION["mensaje_error"] = $sErr;
header("Location: sesion.php");
exit();

}
?>
