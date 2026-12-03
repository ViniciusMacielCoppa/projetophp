<?php

$servername = "127.0.0.1";
$database = "teste";
$username = "docker";
$password = "foo";

// Create connection
$conexao = mysqli_connect($servername, $username, $password, $database);

//Check connection
if (!$conexao) {
    die("Falha na conexão:" . mysqli_connect_error());
}
?>