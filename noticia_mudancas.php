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

    if(isset($_POST['save'])){
        $titulo = trim($_POST['change_titulo']);
        $descricao = trim($_POST['change_descricao']);
        $corpo = trim($_POST['change_corpo']);
        $imagem = trim($_POST['change_imagem']);
        $id = trim($_POST['id_noticia']);


        if(!(empty($titulo) || empty($descricao) || empty($corpo) || empty($imagem))){
            $sql = "UPDATE noticias SET titulo = ?, descricao = ?, corpo = ?, topstory = ? WHERE id = ?";

            $stmt = mysqli_prepare($conexao, $sql);
            mysqli_stmt_bind_param($stmt, "ssssi", $titulo, $descricao, $corpo, $imagem, $id);
            mysqli_stmt_execute($stmt);

            header("location: painelNoticias.php");
        }else{
            header("location: painelNoticias.php");
        }
    }else{
        header("location: painelNoticias.php");
    }
?>