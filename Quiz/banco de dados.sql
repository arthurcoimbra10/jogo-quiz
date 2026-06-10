create database quiz;
use quiz;

create table resultados (
id INT AUTO_INCREMENT PRIMARY KEY,
nome VARCHAR(100) NOT NULL,
pontuacao INT NOT NULL,
resultado VARCHAR(20) NOT NULL
);


select * from resultados