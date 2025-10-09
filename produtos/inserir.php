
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





        <button type="submit">Salvar</button>
    </form>

    <a href="listar.php">← Voltar</a>

</body>
</html>