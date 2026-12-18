<?php
//obtener el dato
if (!isset($_POST["nombreCategoria"])|| !isset($_POST["idCategoria"])) {
    header("Location: ./index.php");
}
$nombre = $_POST['nombreCategoria'];
$id = $_POST['idCategoria'];

//echo $nombre; seguir solo si imprime
include ("Conexion.php");
$bd = "ASIR2_OnintzaAracama";
$tabla = "categorias";
$datos["CategoryName"] = $nombre;
$condicion = "CategoryID = $id";


$resultado=ActualizarRegistro($bd, $tabla, $datos, $condicion);
if($resultado==true){
    echo "Se ha actualizado correctamente";
    header("Location: ./index.php");

}else{
    echo "No se ha actualizado correctamente";
}