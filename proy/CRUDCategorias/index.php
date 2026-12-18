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

<form action="" method ="post">



</form>
</body>
</html>


