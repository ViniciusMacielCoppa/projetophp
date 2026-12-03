<?php 
    session_start();
    
    if(!$_SESSION['usuario']['autenticado']){
        header("location: login.php");
        exit();
    }
    require 'conexao.php';

    $nomeLogado = trim($_SESSION['usuario']['nome']);
    $idLogado = trim($_SESSION['usuario']['id']);

    if(empty($nomeLogado) || empty($idLogado)){
        header("location: login.php");
        exit();
    }

    if(isset($_POST['delete_noticia'])){
        $noticia_id = $_POST['id_noticia'];

        $sql = "DELETE FROM noticias WHERE id = ?";

        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($stmt, "i", $noticia_id);
        mysqli_stmt_execute($stmt);

        header("location: painelNoticias.php");
    }else{
        header("location: painelNoticias.php");
    }
?>