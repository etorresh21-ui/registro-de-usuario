<?php


$servidor = "localhost";
$usuario = "root";
$password = "";
$bd = "sistema_registro1";


$conexion = new mysqli($servidor, $usuario, $password, $bd);


if ($conexion -> connect_error) {
    die(" conexion fallida:" . $conexion -> connect_error);


}


$nombre = $_POST['nombre' ];
$email = $_POST['email' ];


$sql ="INSERT INTO usuarios (nombre, email) VALUES ('$nombre', '$email')";
if ($conexion- query($sql) === TRUE){
echo "registro exitoso";
} else {
    echo "error:" . $sql . "<br>" . $conexion->error;


}


$conexion->close();


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="witdth=device-width,initial-scale=1.0">
    <title>lista de usuarios</title>
    <style>
        table {
            width: 50%;
            border-collapse: collapse;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #add;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h2>lista de usuarios registrados</h2>
    <?php
    if ($resultado -> num_rows > 0) {
        echo"
        <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
        </tr>
        ";
        while($fila = $resultado -> fetch_assoc()) {
            echo"
            <tr>
                <td>" . $fila ["id"] ."</td>
                <td>" . $fila ["nombre"] . "</td>
                <td>" . $fila ["email"] . "</td>
            </tr>";
        }
        echo "<table>";
    } else {
        echo "No hay usuarios registrados.";
    }
    $conexion->close();
    ?>
    <br>
    <a href="registro.php">Registro nuevo usuario</a>
</body>
</html>