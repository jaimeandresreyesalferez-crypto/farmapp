<?php

$servername = "bl5tmqnckesnzdsrlv01-mysql.services.clever-cloud.com";
$username = "u6apaw4g4nkszhyk";
$password = "eEP4Ya4FU0AtcjkApIGV";
$dbname = "bl5tmqnckesnzdsrlv01";

$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$nombres = $_POST['nombres'];
$apellidos = $_POST['apellidos'];
$email = $_POST['email'];
$contrasena = $_POST['contrasena'];


$sql = "INSERT INTO register (nombres, apellidos, email, contrasena)
VALUES ('$nombres', '$apellidos', '$email', '$contrasena')";

if ($conn->query($sql) === TRUE) {
    echo "Registro exitoso";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>

