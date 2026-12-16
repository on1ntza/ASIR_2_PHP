<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Title</title>
    <?php
        include("./PruebaConexion.php");
    ?>
</head>
<body>
    <h1>Productos</h1>
    <?php
        $categorias=LeerDatos("ASIR2_OnintzaAracama","select CategoryId, CategoryName from categorias");

        //var_dump($categorias);
    $datos["CategoryName"] = "nuevaaa";
    CrearRegistro("ASIR2_OnintzaAracama","categorias",$datos);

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
            $productos=LeerDatos("ASIR2_OnintzaAracama","select ProductID, ProductName, CategoryId,UnitsInStock from productos where CategoryId='$categoriaSeleccionada'");

            echo "<table>";
            echo    "<thead>";
            echo        "<tr>";
            echo            "<th>Nombre</th>";
            echo            "<th>Unidades</th>";
            echo        "</tr>";
            echo    "</thead>";
            echo    "<tbody>";
            foreach ($productos as $producto) {
                //var_dump($producto);
                echo    "<tr>";
                echo        "<td>".$producto["ProductName"]."</td>";
                echo        "<td>".$producto["UnitsInStock"]."</td>";
                echo    "</tr>";
            }
            echo    "</tbody>";
            echo "</table>";
        }
    ?>
</body>
</html>