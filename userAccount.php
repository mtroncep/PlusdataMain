<?php
session_start();
require_once ("conexion.php");
require_once("cargarDatosFormulario.php");

error_log(print_r($_POST, true), 0);

$_SESSION['mailOlvidoClave'] = $_POST['email'];
$_SESSION['tipoCambioClave'] = "olvido";

$email=$_POST['email'];
$mailRegistrado=Funciones::controlarEmailLaboral($email,$con);
if ($mailRegistrado){
    $estadoEnvio=Funciones::ejecutar2FA($email,"CP",$con);
    echo "<script>window.location.href='confirm2FA.php?email=$email&vuelta=CP'</script>";
} else {
    echo '<script type="text/javascript">alert("Hemos recibido tu solicitud de recuperación de contraseña. Comprueba tu correo electrónico y tu carpeta de spam")</script>';
    echo "<script>window.location.href='indexNew.php?'</script>";
}
