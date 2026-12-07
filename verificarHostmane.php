<?php
session_start();

require_once ("conexion.php");
require_once("cargarDatosFormulario.php");

$ip = $_SERVER['REMOTE_ADDR'] ?? '';

$raiz = Funciones::raizSitioWeb();
echo "<br>Raiz       : ".$raiz;
echo "<br>IP remota: ".$ip;

if (isset($_SERVER['HTTP_HOST'])) 
{ $host = $_SERVER['HTTP_HOST'];
  echo "<br>Host: " . $host;
}
$ipCliente = $_SERVER['REMOTE_ADDR'] ?? '';
echo "<br>IP Cliente: " . $ipCliente;

echo "<pre>";
echo "DOCUMENT_ROOT: " . $_SERVER['DOCUMENT_ROOT'] . "\n";
echo "HTTP_HOST: " . $_SERVER['HTTP_HOST'] . "\n";
echo "</pre>";