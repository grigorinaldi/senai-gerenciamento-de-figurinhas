CREATE DATABASE IF NOT EXISTS album;
USE album;

DROP TABLE IF EXISTS figurinhas;

CREATE TABLE figurinhas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    selecao VARCHAR(255),
    time VARCHAR(255),
    idade INT,
    posicao VARCHAR(100),
    foto VARCHAR(200)
);

INSERT INTO figurinhas (id, nome, selecao, time, idade, posicao, foto) VALUES
(1, 'Vinícius Júnior', 'Brasil', 'Real Madrid', 25, 'Atacante', 'uploads/1/foto_69fbd19f25f6c.jpg'),
(2, 'Kylian Mbappé', 'França', 'Real Madrid', 27, 'Atacante', 'uploads/2/foto_69fbd2c396203.jpg'),
(3, 'Erling Haaland', 'Noruega', 'Manchester City', 25, 'Atacante', 'uploads/3/foto_69fbd2cd0f41d.jpg'),
(4, 'Jude Bellingham', 'Inglaterra', 'Real Madrid', 22, 'Atacante', 'uploads/4/foto_69fbd2d491221.jpg'),
(5, 'Lionel Messi', 'Argentina', 'Inter Miami', 38, 'Atacante', 'uploads/5/foto_69fbd456653b2.jpg'),
(6, 'Rodrygo', 'Brasil', 'Real Madrid', 25, 'Atacante', 'uploads/6/foto_69fbd3ebae8bd.jpg'),
(7, 'Jamal Musiala', 'Alemanha', 'Bayern de Munique', 23, 'Atacante', 'uploads/7/foto_69fbd3f69bc01.jpg'),
(8, 'Lamine Yamal', 'Espanha', 'FC Barcelona', 18, 'Atacante', 'uploads/8/foto_69fbd3fe17470.jpg'),
(9, 'Kevin De Bruyne', 'Bélgica', 'Manchester City', 34, 'Atacante', 'uploads/9/foto_69fbbab0e985b.jpg'),
(10, 'Federico Valverde', 'Uruguai', 'Real Madrid', 27, 'Atacante', 'uploads/10/foto_69fbd40825426.jpg'),
(17, 'Cristiano Ronaldo', 'Portugal', 'Al-Nassr', 41, 'Atacante', 'uploads/17/foto_69fbd4c003296.jpg');