<?php
include('protect.php');
include('conexao.php');
include('fotodeperfil.php');
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="styletwo.css">

    <title>Painel do Usuário - Sua Loja Virtual</title>
   
</head>
<body>
    <!-- Header (Barra de Endereços/Navegação Superior) -->
    <header class="header">
        <div class="header-left">
            <div class="logo"><a href="Inicio.php" title="Pagina Inicial">Loja 3ºC</a></div>
            <nav class="nav-categories">
                <ul>
                    <li><a href="Inicio.php" title="Peças de Computador!">Hardware</a></li>
                    <li><a href="Inicio.php" title="Computadores e Laptops!">PC Gamer</a></li>
                    <li><a href="Inicio.php" title="Preços baixos e imperdíveis!">Promoçoes</a></li>
                    <li><a href="Inicio.php" title="Dinheiro para jogos!">Giftcard</a></li>
                </ul>
            </nav>
        </div>
       <div class="search-bar">
            <input type="text" placeholder="Pesquisar em todos os catálogos...">
            <button type="submit">Buscar</button>
        </div>
        <div class="header-right">
            <a href="painel.php"><div class="user-photo-header">
                <img src="<?php echo $foto_perfil_usuario; ?>" alt="Foto do Usuário" title="Seu Perfil">        
            </div></a>
            
            <a href="carrinho.php"><button class="cart-button" title="Seu Carrinho">🛒 Carrinho</button></a>
            <a href="logout.php" class="cart-button" style="background-color: #dc3545;" title="Deseja sair?">Sair</a>
        </div>
    </header>


<main>
<div class="fundoDosite">
    <div id="modal-container" class="modal-container">
        <div class="modal">
            <button class="fechar" id="fechar">X</button>
            <h1 style="text-shadow: 2px 2px 5px #ffffffff;">Olá, bem vindo ao suporte.</h1>
            <div class="chat-container">
                <div class="chat-header">
                    Suporte
                </div>
                <div class="chat-messages" id="chat-messages">
                    <!-- Mensagens serão inseridas aqui pelo JavaScript -->
                </div>
                <div class="chat-input">
                    <input type="text" id="user-input" placeholder="Digite sua mensagem aqui..." autocomplete="off">
                    <button id="send-button">Enviar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Conteúdo Principal -->
    <div class="main-content">
        <!-- Sidebar (Menu do Usuário) -->
    

        <!-- Informações do Usuário e Conteúdo do Painel -->
        <section class="user-info-card">
            <form id="upload-form" enctype="multipart/form-data" method="POST">
                <div class="profile-section">
                    <div class="user-photo-large">
                        <img src="<?php echo $foto_perfil_usuario; ?>" alt="Foto de Perfil">
                    </div>
                    <div class="upload-container">
                        <label for="file-input" class="upload-btn">
                            Alterar Foto
                            <span class="tooltip">Clique para enviar uma nova foto de perfil (JPEG, PNG até 2MB)</span>
                        </label>
                        <input id="file-input" type="file" name="foto_perfil" accept="image/png, image/jpeg">
                    </div>
                    
                    <?php if(isset($_FILES['foto_perfil'])): ?>
                        <div class="upload-status <?php echo $uploadOk == 1 ? 'success' : 'error'; ?>">
                            <?php 
                            if($uploadOk == 1) {
                                echo "Foto de perfil atualizada com sucesso!";
                            } else {
                                echo "Erro ao atualizar a foto. Certifique-se de que é uma imagem (JPEG/PNG) e tem menos de 2MB.";
                            }
                            ?>
                        </div>
                    <?php endif; ?>
                    <br>
                    <h3>Bem-vindo(a), <?php echo $nome_usuario; ?>!</h3>
                    <p><?php echo $email_usuario; ?></p>
                </div>
            </form>
            <div class="xp-block">
                XP: <span><?php echo $xp_usuario; ?></span>
            </div>
        </section>

<div class="dashboard-content">
        <!-- Área para Conteúdo Dinâmico do Painel (Ex: Últimos Pedidos, Notificações) -->
        <section>
            <h2>Visão Geral do Painel</h2><br>
            <div class="dashboard-carrinho">
             
          </div>
    
        </section>
</div>
</div>
</div>
</main>


    <!-- Footer -->
    <footer class="footer">
        <p>&copy; <?php echo date("Y"); ?> Sua Loja Virtual. Todos os direitos reservados.</p>
    </footer>

    <script>
        // JavaScript para enviar o formulário automaticamente quando um arquivo é selecionado
        document.getElementById('file-input').addEventListener('change', function() {
            document.getElementById('upload-form').submit();
        });
    </script>
</body>
</html>