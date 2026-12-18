<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Title</title>
</head>
<body>

    <form>

    <h1>holaaa (👉ﾟヮﾟ)👉 </h1>
    <script>
        //alert("hola")
    </script>
    <?php

        $numero1 = 4;
        $numero2 = 3;

        $texto = "hey";

        $lista = ["chocolate", 5, TRUE, FALSE];

        $persona = [

            "nombre" => "Juan",
            "edad" => 20,
            "sexo" => "Masculino",
            "ciudad" => "Mendoza"

        ];

        $personas = [
            [
                "nombre" => "Juan",
                "edad" => 20,
                "sexo" => "Masculino",
                "ciudad" => "Mendoza"
            ],
            [
                "nombre" => "Maria",
                "edad" => 20,
                "sexo" => "Femenino",
                "ciudad" => "Madrid"
            ],
            [
                "nombre" => "Framco",
                "edad" => 29,
                "sexo" => "Masculino",
                "ciudad" => "Mendoza"
            ],
            [
                "nombre" => "bob",
                "edad" => 50,
                "sexo" => "Masculino",
                "ciudad" => "barcelona"
            ]
        ];
//        echo $personas[1]["ciudad"];
//        echo count($personas);
        //array_push($personas, $persona);


        $suma = $numero1 + $numero2;
//
//        echo $suma; // imprimir valor de suma

//        echo "<script>alert($suma)</script>"; // imprimir <script></script>

//        var_dump($suma);
//        var_dump($texto);
//        var_dump($lista);

        //ECHO $lista[2];
//        echo "<pre>";
//        var_dump($_SERVER);
//        echo "<\pre>";

//        foreach ($lista as $i => $valor) {
//            //echo $i;
//            if($valor == false){
//                echo $i.": 0";
//            }else{
//                echo $i.": ".$valor;
//            }
//
//            echo "<br>";
//        }
//
//        foreach ($persona as $clave => $dato) {
//            echo $clave.": ".$dato;
//            echo "<br>";
//        }


            foreach ($personas as $persona) {
//                //imprimir persona
                echo "Nombre: ".$persona["nombre"];
                echo "<br>";
                echo "Edad: ".$persona["edad"];
                echo "<br>";
                echo "Sexo: ".$persona["sexo"];
                echo "<br>";
                echo "Ciudad: ".$persona["ciudad"];
                echo "<br>";
                echo "<hr>";
//                foreach ($persona as $clave => $dat){
//                    //imprimir persona
//                    echo $clave.": ".$dat;
//                    echo "<br>";
//                }
            }



    ?>
</body>
</html>