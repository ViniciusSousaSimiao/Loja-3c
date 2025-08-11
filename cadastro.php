<?php
include('conexao.php');

if(isset($_POST['nome']) && isset($_POST['sobrenome']) && isset($_POST['email']) && isset($_POST['senha'])) {

    // Validação simples
    if(empty($_POST['nome']) || empty($_POST['sobrenome']) || empty($_POST['email']) || empty($_POST['senha'])) {
        echo "Preencha todos os campos.";
    } else {
        $nome = $mysqli->real_escape_string($_POST['nome']);
        $sobrenome = $mysqli->real_escape_string($_POST['sobrenome']);
        $email = $mysqli->real_escape_string($_POST['email']);
        $senha = $mysqli->real_escape_string($_POST['senha']);

        // Verifica se email já está cadastrado
        $verifica = $mysqli->query("SELECT * FROM usuarios WHERE email = '$email'");

        if($verifica->num_rows > 0) {
            echo "E-mail já cadastrado.";
        } else {
            $sql = "INSERT INTO usuarios (nome, sobrenome, email, senha) VALUES ('$nome', '$sobrenome', '$email', '$senha')";

            if($mysqli->query($sql)) {
                echo "Usuário cadastrado com sucesso. <a href='index.php'>Clique aqui para logar</a>";
            } else {
                echo "Erro ao cadastrar: " . $mysqli->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuário</title>
    <link rel="stylesheet" href="styles.css">
    <style>
body {
    background-color: #4f335cff; /* Cor de fundo azul claro */
    font-family: Arial, sans-serif; /* Fonte padrão */
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh; /* Altura total da tela */
    margin: 0; /* Remover margens padrão */
}

.container {
    background-color: white; /* Cor de fundo do formulário */
    padding: 40px; /* Espaçamento interno */
    border-radius: 10px; /* Bordas arredondadas */
    box-shadow: 0 0px 10px rgba(0, 0, 0, 0.1); /* Sombra */
    width: 400px; /* Largura do formulário */
}

h1 {
    text-align: center; /* Centraliza o título */
    margin-bottom: 20px; /* Espaço abaixo do título */
}

.form-group {
    margin-bottom: 18px; /* Espaçamento entre os inputs */
}

label {
    display: block; /* Label em bloco, vai empurrar o input para baixo */
    margin-bottom: 6px; /* Espaçamento abaixo do label */
}

input {
    width: 94%; /* Largura total */
    padding: 10px; /* Preenchimento interno do input */
    border: 1px solid #ccc; /* Borda do input */
    border-radius: 5px; /* Bordas arredondadas para o input */
}

button {
    width: 100%; /* Largura total do botão */
    padding: 10px; /* Preenchimento interno do botão */
    border: none; /* Remove borda padrão do botão */
    border-radius: 5px; /* Bordas arredondadas para o botão */
    background-color: #4CAF50; /* Cor de fundo verde */
    color: white; /* Cor do texto do botão */
    font-size: 16px; /* Tamanho da fonte */
    cursor: pointer; /* Cursor que indica clickable */
}

button:hover {
    background-color: #45a049; /* Cor quando passa o mouse */
}

p {
    text-align: center; /* Centraliza o texto do parágrafo */
}

a {
    color: #00bcd4; /* Cor do link */
    text-decoration: none; /* Remove sublinhado do link */
}

a:hover {
    text-decoration: underline; /* Sublinhado quando passa o mouse */
}
    </style>
</head>
<body>
    <div class="container">
        <h1>Olá, seja bem-vindo!</h1>
        <form action="" method="POST">
            <div class="form-group">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" required>
            </div>
            <div class="form-group">
                <label for="sobrenome">Sobrenome</label>
                <input type="text" id="sobrenome" name="sobrenome" required>
            </div>
            <div class="form-group">
                <label for="email">Gmail</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" required>
            </div>
            <button type="submit">Cadastrar</button>
        </form>
        <p><a href="index.php">Voltar ao Login</a></p>
    </div>
</body>
</html>
