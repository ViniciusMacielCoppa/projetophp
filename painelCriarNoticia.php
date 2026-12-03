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
    <title>Criar Noticias</title>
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
            <h1>Notícias / Criar</h1>
            <div id="container">
                <form action="painelCriarNoticia.php" method="POST">
                    <input type="text" name="titulo_noticia" class="padraostyle" placeholder="Título">
                    <input type="text" name="descricao_noticia" class="padraostyle" placeholder="Descrição">
                    <textarea name="corpo_noticia" class="padraostyle" placeholder="Corpo da notícia"></textarea>
                    <input type="text" name="imagem_noticia" class="padraostyle" placeholder="Link imagem">
                    <input readonly type='hidden' name='id_user' value="<?= $idLogado ?>">
                    <button type="submit" name="publicar" id="btnpublicar">Publicar</button>
                </form>
            </div>
        </div>
    </main>

    <?php 
        if(isset($_POST['publicar'])){
            $titulo = trim($_POST['titulo_noticia']);
            $descricao = trim($_POST['descricao_noticia']);
            $corpo = trim($_POST['corpo_noticia']);
            $imagem = trim($_POST['imagem_noticia']);
            $id = $_POST['id_user'];

            if(!(empty($titulo) || empty($descricao) || empty($corpo) || empty($imagem))){
                $sql = "INSERT INTO noticias (titulo, descricao, corpo, id_user, topstory, data) VALUES (?, ?, ?, ?, ?, now())";

                $stmt = mysqli_prepare($conexao, $sql);
                mysqli_stmt_bind_param($stmt, "sssis", $titulo, $descricao, $corpo, $id, $imagem);

                if(mysqli_stmt_execute($stmt)){
                    echo "<script>
                        alert('Noticia Criada');
                    </script>";
                }
            }else{
                    echo "<script>
                        alert('Preencha todos os campos para criar uma notícia!');
                    </script>";
            }
        }
    ?>

</body>
</html>