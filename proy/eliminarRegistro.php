<?php
include("./PruebaConexion.php");

$bd = "ASIR2_OnintzaAracama";
$tabla = "categorias";
$condicion = "CategoryID = 21";


EliminarRegistro($bd, $tabla, $condicion);