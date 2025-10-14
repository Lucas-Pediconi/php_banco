<?php
require_once "../conecta.php";

function buscarLojas($conexao){
    // Montamos o comando SQL para a consulta
    $sql = "SELECT * FROM lojas ORDER BY nome";

    // Executamos o comando e guardamos o resultado da consulta
    $consulta = $conexao->query($sql);

    // Retornamos o resultado em formato de Array Associativo
    return $consulta->fetchAll();
}

function inserirLojas($conexao, $nome){

    $sql = "INSERT INTO lojas (nome) VALUES(:nome)";

    $consulta = $conexao->prepare($sql);

    $consulta->bindValue(":nome", $nome);

    $consulta->execute();
}

function buscarLojasPorId($conexao, $id){
    $sql = "SELECT * FROM lojas WHERE id = :id";

    // prepare: coloca o comando sql em memória
    $consulta = $conexao->prepare($sql); 

    // bindValue: liga o valor ($id) ao parâmetro (:id)
    $consulta->bindValue(':id', $id);

    // execute: roda a query/consulta no banco
    $consulta->execute();

    // retorna o resultado da consulta como um array (vetor)
    return $consulta->fetch();
}

function atualizarLoja($conexao, $nome, $id){
    $sql = "UPDATE lojas SET nome = :nome WHERE id = :id";
    
    $consulta = $conexao->prepare($sql);

    // Vincular os valores aos parâmetros
    $consulta->bindValue(":nome", $nome);
    $consulta->bindValue(":id", $id);

    $consulta->execute();
}

function excluirLoja($conexao, $id){
    $sql = "DELETE FROM lojas WHERE id = :id";
    $consulta = $conexao->prepare($sql);
    $consulta->bindValue(':id', $id);
    $consulta->execute();
}

?>