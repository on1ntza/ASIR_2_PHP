<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Title</title>
    <?php
        include("./PruebaConexion.php");

//        $datos["ProductName"]= "Nuevo";
//        CrearRegistro("Asir2_OnintzaAracama", "productos", $datos);
    ?>
</head>
<body>
    <h1>Productos</h1>
    <?php
        $productos=LeerDatos("ASIR2_OnintzaAracama","select ProductID, ProductName, CategoryId,UnitsInStock from productos");
        $categorias=LeerDatos("ASIR2_OnintzaAracama","select CategoryId, CategoryName from categorias");

        //var_dump($categorias);
    ?>
    <form action="" method="post">
        <select name="categoria" id="">
            <?php
                foreach ($categorias as $categoria) {
                    echo "<option value='".$categoria['CategoryId']."'>".$categoria['CategoryName']."</option>";
                }
            ?>
        </select>
        <br>
        <br>
        <input type="submit" value="Buscar">
    </form>
    <?php
        if(isset($_POST["categoria"])){//se ha pulsado el botón submit para buscar
            $categoriaSeleccionada = $_POST["categoria"];
            //var_dump($categoriaSeleccionada);
            //recorrer todos los productos y mostrar

            foreach ($productos as $producto) {
                //var_dump($producto);
                if($producto["CategoryId"]==$categoriaSeleccionada){//si coincide, mostrar
                    echo "<h2>".$producto["ProductName"]."</h2>";
                    echo "<h3>".$producto["UnitsInStock"]."</h3>";
                    echo "<hr/>";
                }
            }
        }
    ?>

</body>
</html>