<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>formulario</title>
</head>
<body>

<form action="" method ="post">

    <label for="email">Email <input type="email" id="email" name="email"/></label><br><br>

    <label for="asignaturas">Asignatura:</label>

    <select id="asignaturas" name="asignaturas">
        <option value="Marcas">Marcas</option>
        <option value="BD">BD</option>
        <option value="English">English</option>
    </select><br><br>

    <input type="radio" id="ASIR" name="asig" value="ASIR">
    <label for="ASIR">ASIR</label><br>
    <input type="radio" id="DAM" name="asig" value="DAM">
    <label for="DAM">DAM</label><br><br>

    <input type="submit" value="Guardar">

</form>

    <?php
        if(isset($_POST["email"])&&
            isset($_POST["asignaturas"])&&
            isset($_POST["asig"])
        ){
            $email = $_POST["email"];
            $asignaturas = $_POST["asignaturas"];
            $asig = $_POST["asig"];

            echo $email . " " . $asignaturas . " " . $asig;
        }
        ?>
</body>
</html>