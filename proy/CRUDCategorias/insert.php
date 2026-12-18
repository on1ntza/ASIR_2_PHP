<?php
    //obtener el dato
    if (!isset($_POST["nombreCategoria"])) {
        header("Location: ./index.php");
    }
    $nombre = $_POST['nombreCategoria'];

    //echo $nombre; seguir solo si imprime
    include ("Conexion.php");
    $bd = "ASIR2_OnintzaAracama";
    $tabla = "categorias";
    $datos["CategoryName"] = $nombre;

    $resultado=CrearRegistro($bd, $tabla, $datos);
    if($resultado==true){
        echo "Se ha insertado correctamente";
        header("Location: ./index.php");

    }else{
        echo "No se ha insertado correctamente";
    }