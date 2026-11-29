<?php 

    if(empty($nova_senha1) || empty($nova_senha2)){

        echo "<p class='error'>Um dos campos está vazio!</p>";

    }elseif($nova_senha1 === '123456'){

        echo "<p class='igual'>A senha não pode ser igual à temporária!</p>";

    }elseif($nova_senha1 === $nova_senha2){

        $senha_hash = password_hash($nova_senha1, PASSWORD_DEFAULT);

        $sql = "UPDATE usuarios SET user_senha = ? WHERE user_id = ?";

        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($stmt, "si", $senha_hash, $id);

        if(mysqli_stmt_execute($stmt)){

            echo "<p class='sucesso'>Senha alterada com sucesso!</p>";

        }else{

            echo "<p class='error'>Erro ao alterar a senha!</p>";

        }

    }else{

        echo "<p class='diferente'>Uma das senhas não coincide com a outra!</p>";

    }

?>