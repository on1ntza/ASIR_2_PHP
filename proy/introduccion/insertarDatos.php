<?php
    include("./PruebaConexion.php");

    $bd = "ASIR2_OnintzaAracama";
    $tabla = "categorias";
    $datos["CategoryName"] = "nuevo";

    $resultado=CrearRegistro($bd, $tabla, $datos);
    if ($resultado) {
        echo "Insertado correctamente";
    }else{
        echo "Ocurrio un error";
    }

