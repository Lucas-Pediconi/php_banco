## Projeto: MicroBlog 
## Comandos usados para o projeto MicroBlog

//; ou 
```sql
CREATE DATABASE microblog_lucas CHARACTER SET utf8mb4;
```


```sql
    CREATE TABLE usuario(
        id INT PRIMARY KEY NOT NULL AUTO_INCREMENT,
        nome VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        senha VARCHAR(255) NOT NULL,
        tipo ENUM('admin', 'editor') NOT NULL,
        data_cadastro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    );
```
```sql
    CREATE TABLE noticias(
        id INT PRIMARY KEY NOT NULL AUTO_INCREMENT,
        titulo VARCHAR(100) NOT NULL,
        resumo TEXT NOT NULL,
        texto TEXT NOT NULL,
        imagem VARCHAR(250) NULL,
        data_publicacao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

        usuario_id INT NOT NULL,

        FOREIGN KEY (usuario_id) REFERENCES usuario(id)
    );
```

