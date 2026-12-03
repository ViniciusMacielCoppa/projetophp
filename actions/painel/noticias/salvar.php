<?php

use Yiisoft\Validator\Rule\Integer;

include "../../../vendor/autoload.php";

session_start();

use Yiisoft\Validator\Rule\Length;
use Yiisoft\Validator\Rule\Required;
use Yiisoft\Validator\Rule\StopOnError;
use Yiisoft\Validator\Rule\Type\StringType;
use Yiisoft\Validator\Validator;

const CHAVE_ERROS_FORM = "erros_form_criar_noticia";
const CHAVE_ERRO_INTERNO = "erro_interno_mysql";
const CHAVE_VALORES_FORM = "valores_form_criar_noticia";
const CHAVE_SUCESSO = "sucesso_form_criar_noticia";


// http_referer é um header http enviado pelo formulario contendo o URL em que o formulario estava
// ou seja, é o próprio url do painelCriarNoticia.php
$enderecoDeRetorno = $_SERVER['HTTP_REFERER'] ?? "/painelCriarNoticia.php";

require '../../../conexao.php';

if (isset($_POST['publicar'])) {
    $regras = [
        "titulo" => new StopOnError([
            new Required(message: "O título é obrigatório"),
            new StringType(message: "O título deve ser texto"),
            new Length(
                min: 1,
                max: 500,
                lessThanMinMessage: "O título não deve estar em branco",
                greaterThanMaxMessage: "O título não deve ter mais de 500 caracteres"
            ),
        ]),
        "descricao" => [
            new Required(message: "A descrição é obrigatória"),
            new StringType(message: "A descrição deve ser texto"),
            new Length(
                min: 1,
                max: 2000,
                lessThanMinMessage: "A descrição não deve estar em branco",
                greaterThanMaxMessage: "A descrição não deve ter mais de 2000 caracteres"
            ),
        ],
        "corpo" => [
            new Required(message: "O corpo da notícia é obrigatório"),
            new StringType(message: "O corpo da notícia deve ser texto"),
            new Length(
                max: 65_536,
                greaterThanMaxMessage: "O corpo da notícia não deve ter mais de 65.536 caracteres"
            ),
        ],
        "topstory" => [
            new Required(message: "A topstory é obrigatória"),
            new \Yiisoft\Validator\Rule\Url(message: "O topstory deve ser o URL de uma imagem de capa"),
            new Length(
                max: 2000,
                greaterThanMaxMessage: "O URL do topstory não deve ultrapassar 2000 caracteres"
            ),
        ],
        "id_user" => [
            new Required(message: "O ID do usuário é obrigatório"),
            new Integer(
                min: 1,
                notNumberMessage: "O ID do usuário deve ser um número inteiro",
                lessThanMinMessage: "O ID do usuário deve ser maior que zero"
            ),
        ]
    ];

    $data = [
        "titulo" => trim($_POST['titulo_noticia']),
        "descricao" => trim($_POST['descricao_noticia']),
        "corpo" => trim($_POST['corpo_noticia']),
        "topstory" => trim($_POST['imagem_noticia']),
        "id_user" => $_POST['id_user'],
    ];

    // reseta o conteúdo do formulário se salvou com sucesso pra enviar recriar a mesma notícia
    $_POST = [];

    $result = (new Validator())->validate($data, $regras);

    if (!$result->isValid()) {
        $_SESSION[CHAVE_ERROS_FORM] = $result->getErrorMessagesIndexedByProperty();
        $_SESSION[CHAVE_VALORES_FORM] = $data;
        header("location: $enderecoDeRetorno");
        exit();
    }

    // faz com que o mysqli lance exceções pra permitir tratar os erros com try-catch
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {
        $sql = "INSERT INTO noticias (titulo, descricao, corpo, id_user, topstory, data) VALUES (?, ?, ?, ?, ?, now())";
        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($stmt, "sssis", $titulo, $descricao, $corpo, $id, $imagem);
        mysqli_stmt_execute($stmt);
    } catch (mysqli_sql_exception $e) {
        $_SESSION[CHAVE_ERRO_INTERNO] = "Erro ao salvar a notícia: " . $e->getMessage();
        $_SESSION[CHAVE_VALORES_FORM] = $data;
        header("location: $enderecoDeRetorno");
        exit();
    }

    $_SESSION[CHAVE_SUCESSO] = "Notícia \"{$data['titulo']}\" criada com sucesso!";
    header("location: $enderecoDeRetorno");
}