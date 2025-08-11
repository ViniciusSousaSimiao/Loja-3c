<?php
if(!isset($_SESSION)) {
    session_start();
}
if(!isset($_SESSION['id'])) {
    // Mostra a página estilizada para o usuário não logado
    ?>
    <!DOCTYPE html>
    <html lang="pt-BR">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Acesso Restrito</title>
        <style>
            /* Reset básico */
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen,
                    Ubuntu, Cantarell, "Open Sans", "Helvetica Neue", sans-serif;
            }
            body {
                background-color: #8c8c8c; /* cinza */
                height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 20px;
                color: #000;
            }
            .message-box {
                background: #fff;
                padding: 40px 50px;
                border-radius: 20px;
                max-width: 380px;
                width: 100%;
                text-align: center;
                box-shadow: 0 6px 20px rgba(0,0,0,0.2);
            }
            .message-box p {
                font-size: 1.2rem;
                margin-bottom: 30px;
                line-height: 1.4;
            }
            .btn-entrar {
                display: inline-block;
                margin-bottom: 25px;
                padding: 12px 38px;
                font-size: 1.2rem;
                border: 2px solid #000;
                background: transparent;
                cursor: pointer;
                text-decoration: none;
                color: #000;
                border-radius: 9px;
                transition: background-color 0.3s ease, color 0.3s ease;
            }
            .btn-entrar:hover,
            .btn-entrar:focus {
                background-color: #000;
                color: #fff;
                outline: none;
            }
            .register-text {
                font-size: 1rem;
            }
            .register-text a {
                color: #a1039d; /* tom magenta roxo */
                text-decoration: underline;
                transition: color 0.3s ease;
            }
            .register-text a:hover,
            .register-text a:focus {
                color: #7a0270;
                outline: none;
            }
            @media (max-width: 4000px) {
                .message-box {
                    padding: 40px 20px;
                }
                .btn-entrar {
                    padding: 10px 28px;
                    font-size: 1rem;
                }
                .message-box p {
                    font-size: 1.1rem;
                    margin-bottom: 25px;
                }
                .register-text {
                    font-size: 0.9rem;
                }
            }
        </style>
    </head>
    <body>
        <div class="message-box" role="alert" aria-live="assertive" aria-atomic="true">
            <p>Você não pode acessar esta página porque não está logado</p>
            <a href="index.php" class="btn-entrar" role="button">Entrar</a>
            <p class="register-text">Não tem cadastro? <a href="cadastro.php">Faça um agora</a>!</p>
        </div>
    </body>
    </html>
    <?php
    exit;
}
?>

