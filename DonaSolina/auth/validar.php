<?php
session_start();
include '../config/conexion.php';

$correo = $_POST['correo'];
$contrasena = $_POST['contrasena'];

$sql = "SELECT * FROM usuario WHERE correo='$correo' AND contrasena='$contrasena'";
$resultado = mysqli_query($conn, $sql);

if(mysqli_num_rows($resultado) > 0){
    $_SESSION['usuario'] = $correo;
    header("Location: ../dashboard.php");
}else{
    echo "Datos incorrectos";
}
?>
