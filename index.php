<?php
include('conexao.php');

// Inicializa a variável de mensagem de erro
$mensagem_erro = "";

if(isset($_POST['email']) || isset($_POST['senha'])) {

    if(strlen($_POST['email']) == 0) {
        $mensagem_erro = "Preencha seu e-mail";
    } else if(strlen($_POST['senha']) == 0) {
        $mensagem_erro = "Preencha sua senha";
    } else {

        $email = $mysqli->real_escape_string($_POST['email']);
        $senha = $mysqli->real_escape_string($_POST['senha']);

        $sql_code = "SELECT * FROM usuarios WHERE email = '$email' AND senha = '$senha'";
        $sql_query = $mysqli->query($sql_code) or die("Falha na execução do código SQL: " . $mysqli->error);

        $quantidade = $sql_query->num_rows;

        if($quantidade == 1) {
            $usuario = $sql_query->fetch_assoc();

            if(!isset($_SESSION)) {
                session_start();
            }

            $_SESSION['id'] = $usuario['id'];
            $_SESSION['nome'] = $usuario['nome'];

            header("Location: painel.php");
        } else {
            $mensagem_erro = "Falha ao logar! E-mail ou senha incorretos";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Gmail</title>
  <style>
        /* Reset some default styles */
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #643b70ff; /* light turquoise */
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 40px;
            padding: 20px;
        }

        /* Container for form and image */
        .container {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 60px;
    max-width: 900px;
    width: 100%;
}

        /* Form card style */
        .login-card {
    background: #fff;
    border-radius: 15px;
    box-shadow: -12px 9px 20px 9px rgba(0, 0, 0, 0.15);
    padding: 30px 30px 40px 30px;
    min-width: 280px;
    max-width: 350px;
    font-size: 14px;
    color: #333;
    line-height: 1.4;
}

        .login-card p.welcome {
            margin: 0 0 18px 0;
            font-size: 28px;
            color: #222;
        }

        .login-card label {
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
            font-size: 13px;
            color: #111;
        }

        .login-card input[type="text"],
        .login-card input[type="password"] {
            width: 100%;
            padding: 7px 10px;
            margin-bottom: 15px;
            border: 1px solid #444;
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
        }

        .login-card input[type="text"]:focus,
        .login-card input[type="password"]:focus {
            border-color: #64d9d9;
            outline: none;
            box-shadow: 0 0 5px #64d9d9;
        }

        .login-card button {
            padding: 8px 22px;
            background: none;
            border: 1px solid #444;
            cursor: pointer;
            font-family: inherit;
            font-size: 14px;
            border-radius: 10px;
            transition: background-color 0.3s, color 0.3s;
        }

        .login-card button:hover,
        .login-card button:focus {
            background-color: #64d9d9;
            border-color: #64d9d9;
            color: white;
        }

        .login-card p.register-msg {
            margin: 18px 0 0 0;
            font-size: 12px;
            color: #444;
            user-select: none;
        }

        /* The image card */
        .image-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            width: 140px;
            height: 140px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 700;
            color: #333;
            font-size: 18px;
            transform: rotate(15deg);
            user-select: none;
            text-align: center;
        }

        /* Responsive adjustments */
        @media (max-width: 480px) {
            .container {
                flex-direction: column;
                gap: 40px;
            }

            .image-card {
                transform: rotate(0deg);
            }
        }
    </style>
</head>
<body>
    <div class="container" role="main">
        <form action="" method="POST" class="login-card">
            <p class="welcome"><b>Olá, seja bem-vindo!</b></p>

            <label for="gmail">E-mail</label>
            <input type="text" id="gmail" name="email" autocomplete="username" aria-required="true" required placeholder="Digite seu Gmail" />

            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" autocomplete="current-password" aria-required="true" required placeholder="Digite sua senha" />

            <button type="submit" aria-label="Entrar no sistema">Entrar</button>

            <!-- Exibe a mensagem de erro se existir -->
            <?php if(!empty($mensagem_erro)): ?>
                <p style="color: red;"><?php echo $mensagem_erro; ?></p>
            <?php endif; ?>

            <p>Não tem cadastro? <a href="cadastro.php" target="_blank" title="Visite o Example">Faça um agora!</a></p>
        </form>

        <div class="image-card" aria-hidden="true" role="presentation" title="Imagem decorativa com texto rotacionado">
            FOTO.PNG
        </div>
    </div>
</body>
</html>
