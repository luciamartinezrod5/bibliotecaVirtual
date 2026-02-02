<?php

//Condición para no poder abrir desde la url
if (!defined('ACCESO_PERMITIDO')) {
    header("Location: home.php");
}
else {
    $host = "localhost";
$user = "root";
$password = "";
$database = "biblioteca_virtual";

$conn = new mysqli($host, $user, $password, $database);

// Verificar la conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$ocultar="ocultar";
    // Preparar la consulta con un marcador de posición (?)
$sql = "SELECT * FROM habilitar_registro WHERE Estado = ? and id=1";
$stmt = $conn->prepare($sql);

// Vincular el valor de $ocultar al marcador de posición (?)
$stmt->bind_param("s", $ocultar);

// Ejecutar la consulta
$stmt->execute();

// Obtener el resultado
$result = $stmt->get_result();
    //Verificar que no se repita el nombre de usuario
    if ($result && $result->num_rows > 0) {
        header("Location: home.php");
    }
}
?>