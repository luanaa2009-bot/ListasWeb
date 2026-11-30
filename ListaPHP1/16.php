<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de usuários</title>
</head>
<body>
    <h1>Usuários cadastrados</h1>

    <?php
    $conexao = new mysqli('127.0.0.1', 'root', '', 'meu_banco', 3306);

    if ($conexao->connect_error) {
        echo '<p>Erro ao conectar ao banco de dados.</p>';
    } else {
        $resultado = $conexao->query('SELECT * FROM usuarios');

        if (!$resultado) {
            echo '<p>Erro ao buscar os dados.</p>';
        } elseif ($resultado->num_rows === 0) {
            echo '<p>A tabela está vazia.</p>';
        } else {
            echo '<table border="1">';
            echo '<tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Telefone</th></tr>';

            while ($usuario = $resultado->fetch_assoc()) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars($usuario['id']) . '</td>';
                echo '<td>' . htmlspecialchars($usuario['nome']) . '</td>';
                echo '<td>' . htmlspecialchars($usuario['email']) . '</td>';
                echo '<td>' . htmlspecialchars($usuario['telefone']) . '</td>';
                echo '</tr>';
            }

            echo '</table>';
            $resultado->free();
        }

        $conexao->close();
    }
    ?>
</body>
</html>