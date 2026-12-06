<?php 
    $id_noticia = $_GET['id'];

    if($id_noticia == null){
        header("location: index.php");
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/noticia.css">
    <title>Noticia</title>
</head>
<body>
    <header>
        <nav>
            <ul>
                <li>Home</li>
                <li>Notícias</li>
                <li>Equipe</li>
                <li>Sobre</li>
                <li>Hotel Habbo</li>
            </ul>
        </nav>
    </header>

    <section></section>

        <?php 
            require 'conexao.php';
            $id_noticia = $_GET['id'];

            $sql = "SELECT *, DATE_FORMAT(noticias.data, '%d/%m/%y') AS 'data' FROM noticias INNER JOIN usuarios ON usuarios.user_id = noticias.id_user WHERE noticias.id = ?";
            $stmt = mysqli_prepare($conexao, $sql);
            mysqli_stmt_bind_param($stmt, "i", $id_noticia);
            mysqli_stmt_execute($stmt);

            $resultado = mysqli_stmt_get_result($stmt);
            $amz = mysqli_fetch_array($resultado);
        ?>

    <main>
        <div id="containermain">
            <div id="containertitulo">
                <h1><?php echo $amz['titulo'];?></h1>
                <div>
                    <p><?php echo $amz['user_name'];?></p>
                    <p><?php echo $amz['data'];?></p>
                </div>
            </div>
    
            <div id="containercorpo">
                <p><?php echo $amz['corpo'];?></p>
            </div>
        </div>
    </main>

    <footer>
        <p><strong>ViniFS</strong>, 2026. Todos os direitos reservados.</p>
    </footer>
</body>
</html>
