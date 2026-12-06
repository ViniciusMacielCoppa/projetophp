<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/index.css">
    <title>Site</title>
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

    <main>
        <div class="container1">
            <h1>Últimas Notícias</h1>
        </div>

        <div id="containerNoticias">

        <?php 
            require 'conexao.php';

            $sql = "SELECT *, DATE_FORMAT(noticias.data, '%d/%m/%y') AS 'data' FROM noticias INNER JOIN usuarios ON usuarios.user_id = noticias.id_user ORDER BY noticias.id DESC";
            $resultado = mysqli_query($conexao, $sql);
            $linhas = mysqli_num_rows($resultado);

                for($i=0; $i<$linhas; $i++){
                    $amz = mysqli_fetch_array($resultado);
                    echo "<a href='noticias.php?id=".$amz['id']."'>";
                    echo    "<div class=cardnoticia>";
                    echo        "<img src='".$amz['topstory']."'>";
                    echo        "<h3>".$amz['titulo']."</h3>";
                    echo        "<div>";
                    echo            "<p>".$amz['user_name']."</p>";
                    echo            "<p>".$amz['data']."</p>";
                    echo        "</div>";
                    echo    "</div>";
                    echo "</a>";
                }
        ?>
        </div>

    </main>
    <?php 
        if($linhas > 2){
            echo "<footer class='footerclass6'>";
            echo    "<p><strong>ViniFS</strong>, 2026. Todos os direitos reservados.</p>";
            echo"</footer>";
        }else{
            echo "<footer class='footerclass'>";
            echo    "<p><strong>ViniFS</strong>, 2026. Todos os direitos reservados.</p>";
            echo"</footer>";  
        }
    ?>
</body>
</html>
