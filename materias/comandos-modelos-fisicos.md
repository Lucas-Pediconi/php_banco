# Referênci de comandos SQL para Modelagem Física

## Projeto: Fly By Night - Gerenciamento de Estoque

```sql
-- Criação do bando de dados usando UTF8
CREATE DATABASE flybynight_lucas CHARACTER SET utf8mb4;
```

```sql
-- Criação da tabela Fornecedores
create table fornecedores(  
  id INT PRIMARY KEY NOT NULL AUTO_INCREMENT,
  nome VARCHAR(100) NOT NULL  
);
```

```sql
-- Criação de tabela de Produtos
create table produtos(
    id INT PRIMARY KEY NOT NULL AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10,2) NOT NULL,
    quantidade INT NOT NULL,

    -- Aqui, criamos fornecedor_id como uma coluna/campo comum
    fornecedor_id INT NOT NULL,

    -- E aqui, transformamos fornecedor_id em uma CHAVE ESTRANGEIRA
    -- que faz REFERENCIA à CHAVE PRIMARIA (id) de outra -- tabela (fornecedores)
    FOREIGN KEY(fornecedor_id) REFERENCES fornecedores(id)
);
```

```sql
-- Criação da tabela Lojas
create table lojas(  
  id INT PRIMARY KEY NOT NULL AUTO_INCREMENT,
  nome VARCHAR(100) NOT NULL  
);
```

```sql
create table lojas_produtos(
    loja_id INT NOT NULL,
    produto_id INT NOT NULL,
    estoque INT NOT NULL,

-- Criando uma chave primaria composta, ou seja, 
-- baseada em mais de uma coluna/campo
    PRIMARY KEY (loja_id, produto_id),

    -- se a tabela de lojas uma loja for excluida,
    -- aqui na tabela lojas_produtos TODOS OS REGISTROS de estoque
    -- desta loja excluida TAMBEM SERAO EXCLUIDOS
    FOREIGN KEY(loja_id) REFERENCES lojas(id) ON DELETE CASCADE,

-- Ao tentar excluir um produto, se este produto esta sendo 
-- usado em algum registro de estoque, NAO PODEMOS PERMITIR a 
-- exclusao
    FOREIGN KEY(produto_id) REFERENCES produtos(id) ON DELETE RESTRICT
);
```



