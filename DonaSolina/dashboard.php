<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: auth/login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="css/estilos.css">
</head>
<body style="padding:40px;">

<h1>Sistema Doña Solina</h1>

<div class="menu">
    <a href="#">Clientes</a>
    <a href="#">Productos</a>
    <a href="#">Pedidos</a>
</div>

</body>
</html>
