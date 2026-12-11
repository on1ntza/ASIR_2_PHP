<?php

    $marcas = ["Seat","Opel","Citroen","BMW"];


    $modelos = [
        [
        "nombre" => "Ibiza",
        "marcas" => "Seat"
        ],
        [
            "nombre" => "Corsa",
            "marcas" => "Opel"
        ],
        [
            "nombre" => "Berlingo",
            "marcas" => "Citroen"
        ],
        [
            "nombre" => "Leon",
            "marcas" => "Seat"
        ],
        [
            "nombre" => "Astra",
            "marcas" => "Opel"
        ],
        [
            "nombre" => "Altea",
             "marcas" => "Seat"
        ]
    ];

//       echo "<pre>";
//       var_dump($marcas);
//        echo "</pre>";
//
//        echo "<pre>";
//        var_dump($modelos);
//        echo "</pre>";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>coches</title>
</head>
<body>

<form action="" method ="get">


    <select id="" name="marcas">
        <?php
            foreach ($marcas as $marca){
                echo "<option value='$marca'>$marca</option>";
            };
        ?>
    </select>
    <br>
    <input type="submit" value="Guardar">

</form>

<?php
    if(isset($_GET["marcas"])){
        $marca = $_GET["marcas"];
        echo "<ul>";
        foreach ($modelos as $modelo){
            if($marca == $modelo["marcas"]){
                echo "<li>".$modelo["nombre"]."</li>";
            }
        }
        echo "</ul>";
    }

?>
</body>
</html>
