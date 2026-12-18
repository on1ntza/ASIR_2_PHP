<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Categorías</title>
</head>
<body>
<?php
    include("./Conexion.php");

    $bd = "ASIR2_OnintzaAracama";
    $consulta = "select CategoryID, CategoryName from categorias";

    $categorias = LeerDatos($bd, $consulta);
?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
            </tr>
        </thead>
        <tbody>
            <?php
                foreach ($categorias as $categoria) {
                    echo "<tr>";
                    echo "<td>".$categoria['CategoryID']."</td>";
                    echo "<td>".$categoria['CategoryName']."</td>";
                    echo "</tr>";
                }
            ?>
        </tbody>
    </table>
    <hr><br>
    <form action="insert.php" method ="post">
        <label>Categoría: <input type="text" name="nombreCategoria"></label>
        <br>
        <br>
        <input type="submit" value="Insertar">
    </form>
    <br>
    <hr>
    <br>
    <form action="delete.php" method ="post">
        <label>ID: <input type="text" name="idCategoria"></label>
        <br>
        <br>
        <input type="submit" value="Eliminar">
    </form>
    <br>
    <hr>
    <br>
    <form action="update.php" method ="post">
        <label>ID: <input type="text" name="idCategoria"></label>
        <br>
        <br>
        <label>Categoría: <input type="text" name="nombreCategoria"></label>
        <br>
        <br>
        <input type="submit" value="Actualizar">
    </form>
</body>
</html>


