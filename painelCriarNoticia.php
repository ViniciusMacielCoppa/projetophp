<?php

include("vendor/autoload.php");

session_start();

const CHAVE_ERROS_FORM = "erros_form_criar_noticia";
const CHAVE_ERRO_INTERNO = "erro_interno_mysql";
const CHAVE_VALORES_FORM = "valores_form_criar_noticia";
const CHAVE_SUCESSO = "sucesso_form_criar_noticia";

if (!$_SESSION['usuario']['autenticado']) {
    header("location: login.php");
    exit();
}

$nomeLogado = trim($_SESSION['usuario']['nome']);
$idLogado = trim($_SESSION['usuario']['id']);

if (empty($nomeLogado) || empty($idLogado)) {
    header("location: login.php");
    exit();
}

$erros = $_SESSION[CHAVE_ERROS_FORM] ?? [];
unset($_SESSION[CHAVE_ERROS_FORM]);

$errosInterno = $_SESSION[CHAVE_ERRO_INTERNO] ?? null;
unset($_SESSION[CHAVE_ERRO_INTERNO]);

$valoresForm = $_SESSION[CHAVE_VALORES_FORM] ?? [];
unset($_SESSION[CHAVE_VALORES_FORM]);

$sucesso = $_SESSION[CHAVE_SUCESSO] ?? null;
unset($_SESSION[CHAVE_SUCESSO]);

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
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css"
        integrity="sha512-x9WwyMYBnlXMNQ6kQ/Lyzu1NqIhLQKL5Oq6xByfXuRj7s9CskyCbLv/1IjqzJmXwFXWr0ov6jBV7Qbc0hh9nHg=="
        crossorigin="anonymous" referrerpolicy="no-referrer">
    <title>USUARIOS</title>
</head>

<body>
    <header>
        <h1>Painel HK</h1>
        <div id="divheader">
            <!-- <img src="" alt="foto"> -->
            <p><?php echo $nomeLogado; ?></p>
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
                <?php if (isset($errosInterno)): ?>
                    <span class="error-span"><?= htmlspecialchars($errosInterno) ?></span>
                <?php endif; ?>
                <?php if (isset($sucesso)): ?>
                    <span class="success-span"><?= htmlspecialchars($sucesso) ?></span>
                <?php endif; ?>

                <form action="/actions/painel/noticias/salvar.php" method="POST">
                    <?php if (!empty($erros["titulo"])): ?>
                        <div class="erros">
                            <div style="display: flex; flex-direction: column; gap: 4px;">
                                <?php foreach ($erros["titulo"] as $mensagem): ?>
                                    <span class="error-span">
                                        <?= htmlspecialchars($mensagem) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    <input type="text" name="titulo_noticia" class="padraostyle" placeholder="Título"
                        value="<?= htmlspecialchars($valoresForm["titulo"] ?? "") ?>">

                    <?php if (!empty($erros["descricao"])): ?>
                        <div class="erros">
                            <div style="display: flex; flex-direction: column; gap: 4px;">
                                <?php foreach ($erros["descricao"] as $mensagem): ?>
                                    <span class="error-span">
                                        <?= htmlspecialchars($mensagem) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    <input type="text" name="descricao_noticia" class="padraostyle" placeholder="Descrição"
                        value="<?= htmlspecialchars($valoresForm["descricao"] ?? "") ?>">

                    <?php if (!empty($erros["corpo"])): ?>
                        <div class="erros">
                            <div style="display: flex; flex-direction: column; gap: 4px;">
                                <?php foreach ($erros["corpo"] as $mensagem): ?>
                                    <span class="error-span">
                                        <?= htmlspecialchars($mensagem) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    <textarea name="corpo_noticia" class="padraostyle"
                        placeholder="Corpo da notícia"><?= htmlspecialchars($valoresForm["corpo"] ?? "") ?></textarea>

                    <?php if (!empty($erros["topstory"])): ?>
                        <div class="erros">
                            <div style="display: flex; flex-direction: column; gap: 4px;">
                                <?php foreach ($erros["topstory"] as $mensagem): ?>
                                    <span class="error-span">
                                        <?= htmlspecialchars($mensagem) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    <input type="text" name="imagem_noticia" class="padraostyle" placeholder="Link imagem"
                        value="<?= htmlspecialchars($valoresForm["topstory"] ?? "") ?>">

                    <input readonly type='hidden' name='id_user' value="<?= $idLogado ?>">
                    <button type="submit" name="publicar" id="btnpublicar">Publicar</button>
                </form>
            </div>
        </div>
    </main>

    <?php

    if (!(empty($titulo) || empty($descricao) || empty($corpo) || empty($imagem))) {

    } else {
        echo "<script>
                        // alert('Preencha todos os campos para criar uma notícia!');
                    </script>";
    }
    ?>

</body>

</html>