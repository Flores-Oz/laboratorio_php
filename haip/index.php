<?php
include_once("cliente.php");
include_once("empleado.php");


// Variables de Instancia
$jose = new Cliente();
$jose->nombre = "Jose";
echo $jose->nombre . "<br>";

$juan = new Empleado();
$juan->nombre = "Juan";
echo $juan->nombre;
?>
