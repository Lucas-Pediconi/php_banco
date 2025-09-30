# Comandos CRUD para o projeto Fly By Night

C -> CREATE -> INSERT (INSERIR/CADASTRAS)
R -> READ -> SELECT (SELECIONAR/CONSULTAR/OBTER)
U -> UPDATE (ATUALIZAR/MODIFICAR)
D -> DELETE (DELETAR/EXCLUIR)


##

```sql
    INSERT INTO fornecedores (nome) VALUES ('Eletrônicos Tabajara');

    INSERT INTO fornecedores (nome) VALUES 
     ('Games ABCD'),
     ('Supermercado Tem de Tudo'),
     ('Livraria Demais da Conta');

```

## Inserindo produtos
```sql

    INSERT INTO produtos (nome, descricao, preco, quantidade, fornecedor_id) 
    VALUES (
        'Smartphone Galaxy S23', 
        'Equipamento com sistema Android e câmera Full HD',
        1599.50,
        20,
        1
    );

```


```sql

    INSERT INTO produtos (nome, descricao, preco, quantidade, fornecedor_id) 
    VALUES (
        'TV Led', 
        'Tela de 50 polegadas, resolução 4K, $ entradas HDMI e etc e tal',
        3420,
        12,
        1
    );

```


```sql

    INSERT INTO produtos (nome, descricao, preco, quantidade, fornecedor_id) 
    VALUES (
        'Senhor dos Anéis: As Duas Torres', 
        'Volume 2 da série de livros criados pelo autor J.R.R Tolkien',
        80.99,
        100,
        4
    );

```

```sql

    INSERT INTO lojas (nome) VALUES 
    ('Casas Bahia'),
    ('Shopping Zona Leste'),
    ('Bazar das Coisas'),
    ('Americanas');

```
## Inserindo estoque para cada Loja

```sql

    INSERT INTO lojas_produtos (loja_id, produto_id, estoque) VALUES
    (4, 2, 100),
    (4, 3, 50),
    (1, 2, 150),
    (4, 1, 200);

```

## Atualizando Registros
```sql

    UPDATE fornecedores SET nome = 'Distribuidora XYZ' 
    WHERE id = 3;


    UPDATE produtos SET preco = 2600.77, quantidade = 15
    WHERE id = 1;

    UPDATE produtos SET preco = 125
    WHERE fornecedor_id = 4;

    UPDATE lojas_produtos SET estoque = 7
    WHERE loja_id = 4 AND produto_id = 1;
```

## Excluindo registros

```sql

    DELETE FROM produtos WHERE id = 4;

```

## Realizando consultas

```sql

-- exibe todos os registros/linhas
  SELECT COUNT(*) FROM produtos;

-- Exibir apenas o nome, preco, quantidade dos produtos
  SELECT nome, preco, quantidade FROM produtos;


-- Exibir apenas o nome, preco, quantidade dos produtos que custem acima de 1000 reais
 SELECT nome, preco, quantidade FROM produtos
 WHERE preco > 1000;

-- Exibir somente o nome e a descricao dos produtos do fornecedor Livraria Demais da conta

-- Versao 1
 SELECT nome, descricao, fornecedor_id FROM produtos 
 WHERE fornecedor_id = 4;
 
-- Versao 2
SELECT 
-- nomes das colunos/campos precedidos do nome das tabelas correspondentes
produtos.nome, 
produtos.descricao, 
fornecedores.nome 
-- indicando as tabelas que serão "juntadas/relacionadas" 
FROM produtos JOIN fornecedores

-- Regra de junção baeadas nas chaves estrangeiras e primaria
ON produtos.fornecedor_id = fornecedores.id
-- condição
WHERE fornecedor_id = 4;


```