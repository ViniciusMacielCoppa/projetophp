<?php 
    require_once __DIR__ . '/vendor/autoload.php';

    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
    $dotenv->safeLoad();

    $conexao = mysqli_connect(
    $_ENV["DATABASE_URL"],
    $_ENV["DATABASE_USER"],
    $_ENV["DATABASE_PASSWORD"],
    $_ENV["DATABASE_NAME"]
    );

    //Check connection
    if(!$conexao){
        die("Falha na conexão:" . mysqli_connect_error());
}
    
?>