

-- TELA DE PRODUTO
use dsnoite ;

CREATE TABLE tb_produto (
    codigo INT AUTO_INCREMENT PRIMARY KEY,
    descricao VARCHAR(255) NOT NULL,
    codbarras VARCHAR(50),
    preco DECIMAL(10, 2) NOT NULL,
    img_local VARCHAR(500)
);


INSERT INTO dsnoite.tb_produto (codigo, descricao, preco, codbarras, img_local) VALUES ('44', 'legaL', '99', '909050','tennis');
select * from tb_produto;

select * from dsnoite.tb_produto where codigo = '44'