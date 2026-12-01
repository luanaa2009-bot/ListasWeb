<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de usuários</title>
</head>
<body>

    <h1>Cadastro de usuários</h1>

    <form method="POST">
        <label for="nome">Nome</label>
        <input type="text" name="nome" required>
        <br><br>

        <label for="email">E-mail</label>
        <input type="email" name="email" required>
        <br><br>

        <label for="telefone">Telefone</label>
        <input type="text" name="telefone" required>
        <br><br>

        <button type="submit">Cadastrar</button>
    </form>

    <?php
        // só executa se o formulário foi enviado
        if(!isset($_POST['nome'])){
            exit();
        }

        $nome     = $_POST['nome'];
        $email    = $_POST['email'];
        $telefone = $_POST['telefone'];

        // conexao: servidor, usuário, senha, banco
        $conn = new mysqli("localhost", "root", "", "meusql");

        if($conn->connect_error){
            echo "<p>Erro na conexao: " . $conn->connect_error . "</p>";
            exit();
        }

        // ? = valores separados para evitar SQL Injection
        $stmt = $conn->prepare("INSERT INTO usuarios (nome, email, telefone) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nome, $email, $telefone);

        if($stmt->execute()){
            echo "<p>Usuário cadastrado com sucesso!</p>";
        } else {
            echo "<p>Falha ao cadastrar: " . $stmt->error . "</p>";
        }

        $stmt->close();
        $conn->close();
    ?>

</body>
</html>