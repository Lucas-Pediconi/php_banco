<?php
require_once "../src/fornecedor_crud.php";
$fornecedores = buscarFornecedores($conexao);
require_once "../src/produto_crud.php";



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Então vamos pegar o valor do campo chamado nome (via atributo NAME)
    $nome_produto = $_POST['nome'];
    $desc_produto = $_POST['descricao'];
    $preco = $_POST['preco'];
    $quantidade = $_POST['quantidade'];
    $fornecedor = $_POST['fornecedor'];

    inserirProduto($conexao, $nome_produto, $desc_produto, $preco, $quantidade, $fornecedor);

    // Redirecionamos para a página listar.php
    header("location:listar.php");
    exit;
}
?>


<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inserir Produto</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>

<body>
    <h1>Adicionando um novo Produto</h1>

    <form action="" method="post">
        <div>
            <label for="nome">Nome:</label>
            <!-- atributo required indica um campo obrigatório -->
            <input type="text" name="nome" id="nome" required>
        </div>

        <div>
            <label for="descricao">Descrição</label>
            <textarea name="descricao" id="descricao" rows="5"></textarea>
        </div>

        <div>
            <label for="preco">Preço:</label>
            <!-- atributo required indica um campo obrigatório -->
            <input type="number" name="preco" id="preco" required min="0" step="0.01">
        </div>

        <div>
            <label for="quantidade">Quantidade:</label>
            <input type="number" name="quantidade" id="quantidade" required min="0">
        </div>

        <div>
            <label for="fornecedor">Fornecedor:</label>
            <select name="fornecedor" id="fornecedor">
                <!-- sempre mantenha um option vazio.
                É o usuario que deve vir aqui escolher. -->
                <option value=""></option>

                <?php foreach ($fornecedores as $fornecedor): ?>
                    <option value="<?= $fornecedor['id'] ?>">
                        <?= $fornecedor['nome'] ?>
                    </option>
                <?php endforeach; ?>

            </select>

        </div>

        <button type="submit">Salvar</button>
    </form>

    <a href="listar.php">← Voltar</a>

</body>

</html>