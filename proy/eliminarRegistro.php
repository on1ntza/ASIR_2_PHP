<?php
include("./PruebaConexion.php");

$bd = "ASIR2_OnintzaAracama";
$tabla = "categorias";
$condicion = "CategoryID = 21";


$resultado=EliminarRegistro($bd, $tabla, $condicion);
if ($resultado) {
    echo "Eliminada correctamente";
}else{
    echo "Ocurrio un error";
}