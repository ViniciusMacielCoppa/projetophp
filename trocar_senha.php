<?php

    session_start();

    if(!isset($_SESSION['fantasma']['trocar_senha']) || $_SESSION['fantasma']['trocar_senha'] !== true){
        unset($_SESSION['fantasma']);
        header("location: painelHome.php");
        exit();
    }

    require 'conexao.php';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/trocar_senha.css">
    <title>Document</title>
</head>
<body>
    <main>
        <h1>Cadastro de senha</h1>
        <form action="trocar_senha.php" method="POST">
            <p>Crie sua nova senha para acessar o sistema. Evite usar uma senha curta e igual da atual.</p>
            <input type="password" name="newpassword1" placeholder="Senha">
            <input type="password" name="newpassword2" placeholder="Senha">
            <button type="submit" name="changepassword">Salvar Mudança</button>
        </form>
    </main>

<?php 

    if(isset($_POST['changepassword'])){
        $nova_senha1 = trim($_POST['newpassword1']);
        $nova_senha2 = trim($_POST['newpassword2']);
        $id = $_SESSION['fantasma']['id'];
            
        if(empty($nova_senha1) || empty($nova_senha2)){
            echo "<p class='error'>Um dos campos está vazio!</p>";

        }elseif($nova_senha1 == '123456'){
        echo "<p class='igual'>A senha digitada não pode ser igual a atual!</p>";

        }elseif($nova_senha1 === $nova_senha2){
            $senha_hash = password_hash($nova_senha1, PASSWORD_DEFAULT);
    
            $sql = "UPDATE usuarios SET user_senha = ?  WHERE user_id = ?";
    
            $stmt = mysqli_prepare($conexao, $sql);
            mysqli_stmt_bind_param($stmt, "si", $senha_hash, $id);

            // ESSE IF EXECUTA O CODIGO SQL E COMPARA AO MESMO TEMPO SE FOI EXECUTADO OU NÃO
            if(mysqli_stmt_execute($stmt)){
                unset($_SESSION['fantasma']);
                echo "<div class='sucesso'>
                        <p>Senha alterada com sucesso! Volte a página de login e faça login com a senha nova.</p>
                        <a href='login.php'>Fazer login</a>
                    </div>";

            }else{
                echo "<p class='error'>Erro ao alterar a senha!</p>";

            }
        }else{
            echo "<p class='diferente'>Uma das senhas não coincide com a outra!</p>";

        }
    }



    

?>

</body>
</html>