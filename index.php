<?php
include_once 'crud.php';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciamento de Figurinhas</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <header>
        <a href="index.php"><img src="./imagens/fifa 2026.png" alt="Gerenciamento de figurinhas" style="width: 250px; height: 120px;"></a>

        <div class="menu-direita">
            <nav>
                <ul class="menu-principal">
                    <li>
                        <a href="select.php">Ver Meu Álbum</a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <form action="insert.php" method="post" enctype="multipart/form-data">
        <h2 style="text-align: center; color: #fff;">Cadastrar Figurinha</h2>

        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required><br><br>

        <label for="selecao">Seleção:</label>
        <input type="text" id="selecao" name="selecao"><br><br>

        <label for="time">Time:</label>
        <input type="text" id="time" name="time"><br><br>

        <label for="idade">Idade:</label>
        <input type="number" id="idade" name="idade"><br><br>

        <label for="posicao">Posição:</label>
        <select id="posicao" name="posicao">
            <option selected disabled>Selecione</option>
            <option>Atacante</option>
            <option>Meio-campo</option>
            <option>Zagueiro</option>
            <option>Goleiro</option>
        </select><br><br>

        <label for="arquivo">Foto do jogador:</label>
        <input type="file" name="arquivo" id="arquivo" required><br><br>

        <button type="submit">Inserir Jogador</button>
    </form>
</body>
</html>