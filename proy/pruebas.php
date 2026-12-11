<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>pruebas</title>
</head>
<body>
    <a href="?nombre=pepe&edad=45">Click me</a>
    <?php
      if(isset($_GET["nombre"])){
          echo $_GET["nombre"];
      }
    ?>
    <form action="" method ="post">
        <input type="text" name="nombre">
        <input type="submit" value="enviar">
    </form>
    <?php
        if(isset($_POST["nombre"])){
            echo $_POST["nombre"];
    }
    ?>
</body>
</html>