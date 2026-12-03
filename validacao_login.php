<?php 
    session_start();
    
    if(isset($_POST['enviar'])){
        $nome = trim($_POST['nome']);
        $senha = trim($_POST['senha']);
        
        if(!(empty($nome) || empty($senha))){
            require "conexao.php";
            
            $sql = "SELECT * FROM usuarios WHERE user_name = ?";

            $stmt = mysqli_prepare($conexao, $sql);
            mysqli_stmt_bind_param($stmt, "s", $nome);
            mysqli_stmt_execute($stmt);

            $resultado = mysqli_stmt_get_result($stmt);
            $row = mysqli_num_rows($resultado);
            $amz = mysqli_fetch_assoc($resultado);

            if(!$row > 0){
                echo "n deu";
                $_SESSION['usuario']['autenticado'] = false;
                header("location: login.php");
                exit();
            }

            if($amz && password_verify($senha, $amz['user_senha'])){

                // SE A SENHA FOR IGUAL A 123456 ELE MANDA PRA TELA PRA TROCAR A SENHA E POR UMA NOVA
                // A VALIDAÇÃO LA É SE EXISTE A SESSION FANTASMA E TEM TRUE NA TROCA DE SENHA
                // PEGA O ID DO USUARIO TBM PRA PODER ALTERAR NO BANCO DE DADOS
                if($senha === '123456' AND $amz['user_ativo'] == 1){
                    $_SESSION['fantasma'] = [
                        'trocar_senha' => true,
                        'id' => $amz['user_id']
                    ];
                    header("location: trocar_senha.php");
                    exit();
                }
                // O UNSET É PRA DESTRUIR A SESSION DA TROCA DE SENHA, DEPOIS QUE O USUARIO TROCAR A SENHA, ELA NÃO PODER VOLTAR PRA PAGINA
                unset($_SESSION['trocar_senha']);

                if($amz['user_ativo'] == 1){

                    $_SESSION['usuario'] = [
                        'nome' => $amz['user_name'],
                        'status' => $amz['user_status'],
                        'id' => $amz['user_id'],
                        'autenticado' => true
                    ];

                    if($amz['user_status'] == 'Ceo'){
                        $_SESSION['usuario']['permissoes'] = [
                            //por as permições de CEO
                            'criar usuario' => true,
                            'gerenciar noticias' => true,
                            'deletar noticias' => true,
                            'gerenciar usuarios' => true,
                            'deletar user' => true
                        ];
                    }
                    elseif($amz['user_status'] == 'Jornalista'){
                        $_SESSION['usuario']['permissoes'] = [
                            //por as permições de JORNALISTA
                            'criar usuario' => false,
                            'gerenciar noticias' => true,
                            'deletar noticias' => false,
                            'gerenciar usuarios' => false,
                            'deletar user' => false
                        ];
                    }
                    elseif($amz['user_status'] == 'Staff'){
                        $_SESSION['usuario']['permissoes'] = [
                            //por as permições de STAFF
                            'criar usuario' => false,
                            'gerenciar noticias' => true,
                            'deletar noticias' => true,
                            'gerenciar usuarios' => true,
                            'deletar user' => false
                        ];
                    }
                    else{
                        $_SESSION['usuario']['permissoes'] = [
                        'criar usuario' => false,
                        'gerenciar noticias' => false,
                        'deletar noticias' => false,
                        'criar noticias' => false,
                        'gerenciar usuarios' => false,
                        'deletar user' => false
                        ];
                    }

                    header("location: painelHome.php");
                    exit(); 

                }else{
                    header("location: login.php");
                    $_SESSION['usuario']['autenticado'] = false;
                    exit();
                }

            }else{
                header("location: login.php");
                $_SESSION['usuario']['autenticado'] = false;
                exit();
            }
        }else{
            echo "precisa digitar um usuario";
            $_SESSION['usuario']['autenticado'] = false;
            header("location: login.php");
        }
    }else{
        header("location: login.php");
    }
?>