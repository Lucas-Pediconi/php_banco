<?php
require_once "../src/fornecedor_crud.php";
require_once "../src/produto_crud.php";

//pegando parametro ID com GET (pega pela URL)
$id = $_GET['id'];

$produto = buscarProdutoPorId($conexao, $id);
$fornecedores = buscarFornecedores($conexao);

if( $_SERVER['REQUEST_METHOD'] === 'POST' ){
   
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $preco = $_POST['preco'];
    $quantidade = $_POST['quantidade'];
    $fornecedor_id = $_POST['fornecedor'];

    atualizarProduto($conexao, $id, $nome, $descricao, $preco, $quantidade, $fornecedor_id);

    header("location:listar.php");

    exit;
};



?>


<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>

<body>
    <h1>Editar Produto</h1>

    <form action="" method="post">
        <input type="hidden" name="id" value="<?= $produto['id'] ?>">


        <div>
            <label for="nome">Nome:</label>
            <!-- atributo required indica um campo obrigatório -->
            <input value="<?= $produto['nome'] ?>" type="text" name="nome" id="nome" required>
        </div>

        <div>
            <label for="descricao">Descrição</label>
            <!-- não de enter ou identação dentro da tag textarea, pois os espaços vão aparecer se fizer isso. Portanto, deixe tudo na mesma linha -->
            <textarea name="descricao" id="descricao" rows="5"><?= $produto['descricao'] ?></textarea>
        </div>

        <div>
            <label for="preco">Preço:</label>
            <!-- atributo required indica um campo obrigatório -->
            <input value="<?= $produto['preco'] ?>" type="number" name="preco" id="preco" required min="0" step="0.01">
        </div>

        <div>
            <label for="quantidade">Quantidade:</label>
            <input value="<?= $produto['quantidade'] ?>" type="number" name="quantidade" id="quantidade" required min="0">
        </div>

        <div>
            <label for="fornecedor">Fornecedor:</label>
            <select name="fornecedor" id="fornecedor">
                <!-- sempre mantenha um option vazio.
                É o usuario que deve vir aqui escolher. -->
                <option value=""></option>

                <?php foreach ($fornecedores as $fornecedor): ?>

                    <!-- Logica da condicional abaixo é: 
                    Se o ID do fornecedor daqui da lista de opções for IGUAL ao fornecedor do produto que escolhemos editar, então faã com que fique selecionado. Caso contrario, nçao faça nada. -->

                    <option value="<?= $fornecedor['id'] ?>"
                    <?=$fornecedor['id'] === $produto['fornecedor_id']? 'selected' : '' ?>>
                        <?= $fornecedor['nome'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>


        <button type="submit">Atualizar</button>

    </form>

    <a href="listar.php"> ← Voltar </a>

</body>

</html>