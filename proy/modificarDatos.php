<?php
include("./PruebaConexion.php");

$bd = "ASIR2_OnintzaAracama";
$tabla = "categorias";
$datos["CategoryName"] = "nuevonombre";
$condicion = "CategoryID = 22";

$resultado=ActualizarRegistro($bd, $tabla, $datos, $condicion);
if ($resultado) {
    echo "Actualizado correctamente";
}else{
    echo "Ocurrio un error";
}
