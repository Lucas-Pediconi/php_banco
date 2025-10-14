<?php

require_once "../src/lojas_crud.php";

$fornecedores = buscarLojas($conexao);

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar Lojaa</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <h1>Lojas</h1>
    <a href="inserir.php">+ Nova Loja</a>
    <a href="../index.php">← Voltar</a>

    <!-- Estruturando uma tabela HTML para exibir os dados -->
    <table>
        <caption>Relação de Lojas</caption>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Ações</th>
        </tr>
        
        <!-- As linhas (tr/td) abaixo serão geradas dinamicamente,
         ou seja, usando um loop (foreach) no array ($fornecedores) -->
        <?php foreach($lojas as $loja) { // ou : ?>

            <tr>
                <td> <?=$loja['id']?> </td>
                <td> <?=$loja['nome']?> </td>
                <td>
                    <!-- LINK DINÂMICO, ou seja, a url/endereço
                    utiliza parâmetro(s) e valor(es) dinâmico(s) -->
                    <a href="editar.php?id=<?=$loja['id']?>">Editar</a>
                    <a class="excluir" href="excluir.php?id=<?=$loja['id']?>">Excluir</a>
                </td>
            </tr>

        <?php } // ou endforeach; ?>

    </table>
        
    <script src="../js/confirmar-exclusao.js"></script>
</body>
</html>