<?php
//obtener el dato
if (!isset($_POST["idCategoria"])) {
    header("Location: ./index.php");
}
$id = $_POST['idCategoria'];

//echo $nombre; seguir solo si imprime
include ("Conexion.php");
$bd = "ASIR2_OnintzaAracama";
$tabla = "categorias";
$condicion = "CategoryID = $id";

$resultado=EliminarRegistro($bd, $tabla, $condicion);
if($resultado==true){
    echo "Se ha eliminado correctamente";
    header("Location: ./index.php");

}else{
    echo "No se ha eliminado correctamente";
}