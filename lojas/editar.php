<?php
require_once "../src/lojas_crud.php";

// Pegando pela URL o valor do parâmetro chamado id
$id = $_GET['id'];

// Chamamos a função, passando dados de conexão e o id do fornecedor a ser buscado
$loja = buscarLojasPorId($conexao, $id);


if( $_SERVER['REQUEST_METHOD'] === 'POST' ){
    $nome = $_POST['nome'];

    atualizarLoja($conexao, $nome, $id);
    
    header("location:listar.php");
    
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Loja</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <h1>Editar Loja</h1>

    <form action="" method="post">
        <!-- Sempre coloque o código/id do registro de forma oculta
        no formulário. -->
        <input type="hidden" name="id" value="<?=$loja['id']?>">

        <div>
            <label for="nome">Nome:</label>
            <input value="<?=$loja['nome']?>" type="text" name="nome" id="nome" required>
        </div>
        <button type="submit">Atualizar</button>
    </form>

    <a href="listar.php">← Voltar</a>

</body>
</html>