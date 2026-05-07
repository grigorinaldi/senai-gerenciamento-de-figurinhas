<?php
require_once 'crud.php';

$novoJogador = [
    'nome'    => $_POST['nome'],
    'selecao' => $_POST['selecao'],
    'time'    => $_POST['time'],
    'idade'   => $_POST['idade'],
    'posicao' => $_POST['posicao'],
    'foto'    => '',
];

$idJogadorNovo = create($pdo, 'figurinhas', $novoJogador);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Figurinha</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>

<div class="mensagem-container">
    <div class="mensagem-card">

<?php
if (isset($_FILES['arquivo']) && $_FILES['arquivo']['error'] === UPLOAD_ERR_OK) {

    $tipos_permitidos = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];

    if (!in_array($_FILES['arquivo']['type'], $tipos_permitidos)) {
        echo "<h2 class='erro'>Erro</h2>";
        echo "<p>Tipo de arquivo não permitido.</p>";
        echo "<a href='form.php' class='btn-album'>Voltar</a>";
        echo "</div></div></body></html>";
        exit;
    }

    $tamanho_maximo = 1 * 1024 * 1024;

    if ($_FILES['arquivo']['size'] > $tamanho_maximo) {
        echo "<h2 class='erro'>Erro</h2>";
        echo "<p>O arquivo é muito grande. Máximo permitido: 1MB.</p>";
        echo "<a href='form.php' class='btn-album'>Voltar</a>";
        echo "</div></div></body></html>";
        exit;
    }

    $extensao = pathinfo($_FILES['arquivo']['name'], PATHINFO_EXTENSION);
    $novo_nome = 'foto_' . uniqid() . '.' . $extensao;
    $caminho_base = 'uploads/' . $idJogadorNovo . '/';

    if (!is_dir($caminho_base)) {
        mkdir($caminho_base, 0755, true);
    }

    $file_dest = $caminho_base . $novo_nome;

    if (move_uploaded_file($_FILES['arquivo']['tmp_name'], $file_dest)) {
        update($pdo, 'figurinhas', ['foto' => $file_dest], "id = $idJogadorNovo");

        echo "<h2 class='sucesso'>Figurinha Colada!</h2>";
        echo "<p>O jogador <strong>" . $_POST['nome'] . "</strong> foi adicionado ao álbum.</p>";
        echo "<a href='select.php' class='btn-album'>Ver Meu Álbum</a>";
        echo "<br><a href='form.php' class='link-voltar'>Colar outra figurinha</a>";
    } else {
        echo "<h2 class='erro'>Erro</h2>";
        echo "<p>Erro ao mover o arquivo.</p>";
        echo "<a href='form.php' class='btn-album'>Voltar</a>";
    }

} else {
    echo "<h2 class='erro'>Atenção</h2>";
    echo "<p>Jogador cadastrado, mas sem foto.</p>";
    echo "<a href='select.php' class='btn-album'>Ir para o Álbum</a>";
}
?>

    </div>
</div>

</body>
</html>