<?php

function AbrirConexion($bd)
{
    $servidor = '192.168.37.150\segundo';
    $usuario = 'onintza';
    $contrasena = 'seim-2026';

    $opciones = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    return new PDO(
        "sqlsrv:Server=$servidor;Database=$bd;TrustServerCertificate=true",
        $usuario,
        $contrasena,
        $opciones
    );
}

function LeerDatos($bd, $consulta)
{
    //header('Content-Type: application/json; charset=utf-8');

    $items = [];

    try {
        $conn = AbrirConexion($bd);
        $stmt = $conn->query($consulta);
        $items = $stmt->fetchAll();

//        echo json_encode(
//            $items,
//            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
//        );

        $stmt = null;
        $conn = null; // Cierra la conexión PDO
    } catch (PDOException $e) {
        http_response_code(500);
        error_log($e->getMessage()); // Guarda el detalle en el log del servidor
        echo json_encode(['error' => 'Error al consultar la base de datos']);
    }
    return $items;
}
<?php

function AbrirConexion($bd)
{
    $servidor = '192.168.37.150\segundo';
    $usuario = 'onintza';
    $contrasena = 'seim-2026';

    $opciones = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    return new PDO(
        "sqlsrv:Server=$servidor;Database=$bd;TrustServerCertificate=true",
        $usuario,
        $contrasena,
        $opciones
    );
}

function LeerDatos($bd, $consulta)
{
    $items = [];

    try {
        $conn = AbrirConexion($bd);
        $stmt = $conn->query($consulta);
        $items = $stmt->fetchAll();

        $stmt = null;
        $conn = null;
    } catch (PDOException $e) {
        http_response_code(500);
        error_log($e->getMessage());
        echo json_encode(['error' => 'Error al consultar la base de datos']);
    }
    return $items;
}

function CrearRegistro($bd, $tabla, $datos)
{
    try {
        $conn = AbrirConexion($bd);
        $columnas = implode(", ", array_keys($datos));
        $parametros = implode(", ", array_fill(0, count($datos), "?"));
        $sql = "INSERT INTO $tabla ($columnas) VALUES ($parametros)";
        
        $stmt = $conn->prepare($sql);
        $resultado = $stmt->execute(array_values($datos));

        $stmt = null;
        $conn = null;
        return $resultado;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        return false;
    }
}

function ActualizarRegistro($bd, $tabla, $datos, $condicion)
{
    try {
        $conn = AbrirConexion($bd);
        $set = implode(", ", array_map(fn($k) => "$k = ?", array_keys($datos)));
        $sql = "UPDATE $tabla SET $set WHERE $condicion";
        
        $stmt = $conn->prepare($sql);
        $resultado = $stmt->execute(array_values($datos));

        $stmt = null;
        $conn = null;
        return $resultado;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        return false;
    }
}

function EliminarRegistro($bd, $tabla, $condicion)
{
    try {
        $conn = AbrirConexion($bd);
        $sql = "DELETE FROM $tabla WHERE $condicion";
        
        $stmt = $conn->prepare($sql);
        $resultado = $stmt->execute();

        $stmt = null;
        $conn = null;
        return $resultado;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        return false;
    }
}



//LeerDatos('ASIR2_OnintzaAracama', 'SELECT * FROM productos');
