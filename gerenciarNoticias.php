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
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/painel_padrao.css">
    <link rel="stylesheet" href="css/painel_criar_noticia.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css" integrity="sha512-x9WwyMYBnlXMNQ6kQ/Lyzu1NqIhLQKL5Oq6xByfXuRj7s9CskyCbLv/1IjqzJmXwFXWr0ov6jBV7Qbc0hh9nHg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <title>Gerenciar Noticias</title>
</head>
<body>
    <header>
        <h1>Painel HK</h1>
        <div id="divheader">
            <!-- <img src="" alt="foto"> -->
            <p><?php echo $nomeLogado;?></p>
            <a href="deslogar.php">sair</a>
        </div>
    </header>

    <main>
        <nav>
            <ul>
                <li><a href="painelHome.php"><i class="fa-solid fa-house"></i>Home</a></li>
                <li><a href="painelUsuarios.php"><i class="fa-solid fa-users"></i>Usuários</a></li>
                <li><a href="painelNoticias.php"><i class="fa-solid fa-newspaper"></i>Notícias</a></li>
            </ul>
            <p>© Copyright vini259.</p>
        </nav>

        <div id="divmain">
            <h1>Gerenciar notícia</h1>
            <div id="container">

                <?php 
                    $id_noticia = $_POST['noticia_id'];

                    $sql = "SELECT * FROM noticias WHERE id = ?";

                    $stmt = mysqli_prepare($conexao, $sql);
                    mysqli_stmt_bind_param($stmt, "i", $id_noticia);
                    mysqli_stmt_execute($stmt);

                    $resultado = mysqli_stmt_get_result($stmt);
                    $amz = mysqli_fetch_array($resultado);
                    
                ?>

                <form action="noticia_mudancas.php" method="POST">
                    <input type="text" name="change_titulo" class="padraostyle" value="<?= $amz['titulo'] ?>" placeholder="Título: <?= $amz['titulo'] ?>">
                    <input type="text" name="change_descricao" class="padraostyle" value="<?= $amz['descricao'] ?>" placeholder="Descrição: <?= $amz['descricao'] ?>">
                    <textarea name="change_corpo" class="padraostyle" placeholder="Corpo: <?= $amz['corpo'] ?>"><?= $amz['corpo'] ?></textarea>
                    <input type="text" name="change_imagem" class="padraostyle" value="<?= $amz['topstory'] ?>" placeholder="Imagem: <?= $amz['topstory'] ?>">
                    <input readonly type='hidden' name='id_noticia' value="<?= $id_noticia ?>">
                    <button type="submit" name="save" id="savechange">Salvar alterações</button>
                </form>
                <div id="container_buttons">
                    <?php if($_SESSION['usuario']['permissoes']['deletar noticias']): ?>
                        <button type="text" id="btndeletar">Remover</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <div id="delete_div" class="sumir_div">
        <div id="div_all">
            <h3>Deseja deletar esta notícia?</h3>
            <i class="fa-solid fa-xmark" id="fechar2"></i>
            <p>Ao deletar esta notícia, ela será totalmente apagada. Você tem certeza disso?</p>
            <form action="noticia_delete.php" id="form_delete" method="POST">
                <input readonly type='hidden' name='id_noticia' value="<?= $id_noticia ?>">
                <button type="submit" name="delete_noticia" id="btndeletar">Remover</button>
            </form>
        </div>
    </div>

    <script>

        const btn_delete_user = document.getElementById("btndeletar");
        const btn_fechar2 = document.getElementById("fechar2");
        
        btn_delete_user.addEventListener("click", () => {
            document.getElementById("delete_div").classList.remove("sumir_div");   
            document.getElementById("delete_div").classList.add("aparecer_div"); 
        })
        btn_fechar2.addEventListener("click", () => {
            document.getElementById("delete_div").classList.remove("aparecer_div");   
            document.getElementById("delete_div").classList.add("sumir_div");      
        })
    </script>

</body>
</html>