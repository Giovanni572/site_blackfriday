 
 use dbnoite;
 
 create table Cliente(
 nome varchar (100) Not null,
 cpf varchar (14) unique not null,
 data_nacimento DATE,
 telefone varchar (15),
 endereco varchar (255)); 
 
 
 

 
select * from dbnoite.cliente 