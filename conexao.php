<?php
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "AulaSW"; // mesmo nome usado no instalar.php

$con = new mysqli($servidor, $usuario, $senha, $banco);

if ($con->connect_error) {
    die("Erro na conexão: " . $con->connect_error);
}
?>
