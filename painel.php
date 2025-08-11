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
    <link rel="stylesheet" href="Janelasuporte.css">
    <title>Painel do Usuário</title>
    <style>
        /* Estilos do chatbot */
        .chat-container {
            width: 100%;
            height: 70vh;
            background-color: #dad8dbff;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .chat-header {
            background-color: #ffffffff;
            color: #000000ff;
            font-size: large;
            font-style: oblique;
            padding: 15px;
            text-align: center;
            font-weight: bold;
        }

        .chat-messages {
            flex: 1;
            padding: 8px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .message {
            max-width: 80%;
            padding: 15px 15px;
            border-radius: 33px;
            line-height: 1.4;
            word-wrap: break-word;
        }

        .bot-message {
            background-color: #7288a2;
            align-self: flex-start;
            border-bottom-left-radius: 5px;
            color: #ffffff;
        }

        .user-message {
            background-color: #b585d7;
            align-self: flex-end;
            border-bottom-right-radius: 5px;
            color: #ffffff;
        }

        .chat-input {
            display: flex;
            padding: 15px;
            background-color: #ffffff;
        }
.dashboard-carrinho {
    background-color: #ffffff;
    width: auto;
    margin: auto;
    border-radius: 11px;
    overflow: auto;
    padding: 3px 4px 255px;
}
        #user-input {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 25px;
            background-color: #b2ccff;
            color: #ffffff;
            font-size: 16px;
            outline: none;
        }

        #send-button {
            background-color: #0086be;
            color: white;
            border: none;
            border-radius: 25px;
            padding: 0 20px;
            margin-left: 10px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        #send-button:hover {
            background-color: #400099ff;
        }
    </style>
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
        <aside class="sidebar">
            <h2>Minha Conta</h2>
            <ul>
                <li><a href="#meus-pedidos">Meus Pedidos</a></li>
                <li><a href="#meus-dados">Meus Dados</a></li>
                <li><a href="#carteira">Carteira</a></li>
                <li><a href="#avaliacoes">Avaliações</a></li>
                <li><a href="#salvos">Salvos</a></li>
                <li><a onclick="openModal()">Suporte</a></li>
            </ul>
        </aside>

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

    function openModal(){
    const modal = document.getElementById('modal-container')
    modal.classList.add('mostrar')

    modal.addEventListener('click', (e) =>{
        if (e.target.id == 'modal-container' || e.target.id == "fechar"){
            modal.classList.remove('mostrar')
            localStorage.fechaModal = 'modal-container'
        }
    })
}
        // JavaScript para enviar o formulário automaticamente quando um arquivo é selecionado
        document.getElementById('file-input').addEventListener('change', function() {
            document.getElementById('upload-form').submit();
        });

        // Chatbot JavaScript
 document.addEventListener('DOMContentLoaded', function() {
            const chatMessages = document.getElementById('chat-messages');
            const userInput = document.getElementById('user-input');
            const sendButton = document.getElementById('send-button');

            let userName = '';
            let waitingForName = true;
            let inMainMenu = false;

            // Função para adicionar mensagem ao chat
            function addMessage(text, isBot = true) {
                const messageDiv = document.createElement('div');
                messageDiv.className = `message ${isBot ? 'bot-message' : 'user-message'}`;
                messageDiv.innerHTML = text;
                chatMessages.appendChild(messageDiv);
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }

            // Função para simular digitação
            async function typeMessage(text, delay = 50) {
                const typingDiv = document.createElement('div');
                typingDiv.className = 'message bot-message';
                typingDiv.innerHTML = '<span class="typing-indicator"><span></span><span></span><span></span></span>';
                chatMessages.appendChild(typingDiv);
                chatMessages.scrollTop = chatMessages.scrollHeight;
                
                await new Promise(resolve => setTimeout(resolve, 500));
                
                chatMessages.removeChild(typingDiv);
                
                addMessage(text, true);
            }

            // Inicia a conversa
            async function startChat() {
                await typeMessage('Olá, tudo bem?');
                await new Promise(resolve => setTimeout(resolve, 500));
                await typeMessage('Seja bem vindo ao Suporte');
                await new Promise(resolve => setTimeout(resolve, 1000));
                await typeMessage('Para te dar uma melhor atenção, poderia me dizer qual o seu nome?');
            }

            // Mostra o menu principal
            async function showMainMenu() {
                await typeMessage(`Olá ${userName}, tudo bem?\nMe chamo Isis, fico feliz em te atender!`);
                await typeMessage(
                    '\nComo posso te ajudar?\n' +
                    '[1] - Ver Jogos Disponíveis\n' +
                    '[2] - Acessórios Gamer\n\n' +
                    '[3] - Compras de Cartão Presente\n' +
                    '[4] - Ver Carrinho\n' +
                    '[5] - Meus Pedidos\n' +
                    '[6] - Meus Dados\n' +
                    '[7] - Avaliações\n' +
                    '[8] - Suporte\n' +
                    '[9] - Sair\n'
                );
                await typeMessage('Selecione o número da opção desejada:');
                inMainMenu = true;
            }

            // Processa as opções selecionadas
            async function processOption(option) {
                inMainMenu = false;
                addMessage(option, false);
                
                switch (option) {
                    case '1':
                        await typeMessage('1 - Ver Jogos Disponíveis');
                        await typeMessage('Jogos disponíveis:');
                        break;
                    case '2':
                        await typeMessage('2 - Acessórios Gamer');
                        await typeMessage('(Leva a tela de acessórios)');
                        break;
                    case '3':
                        await typeMessage('3 - Compras de Cartão Presente');
                        await typeMessage('(Leva a tela de cartões presentes)');
                        break;
                    case '4':
                        await typeMessage('4 - Ver Carrinho');
                        await typeMessage('(Leva a tela de compras)');
                        break;
                    case '5':
                        await typeMessage('5 - Meus Pedidos');
                        await typeMessage('(Leva a tela de pedidos)');
                        break;
                    case '6':
                        await typeMessage('6 - Meus Dados');
                        await typeMessage('(Exibe seus dados pessoais)');
                        break;
                    case '7':
                        await typeMessage('7 - Avaliações');
                        await typeMessage('(Mostra avaliações de produtos)');
                        break;
                    case '8':
                        await typeMessage('8 - Suporte');
                        await typeMessage('(Encaminha para suporte)');
                        break;
                    case '9':
                        await typeMessage('Tudo bem, posso te ajudar com algo mais?');
                        break;
                    default:
                        await typeMessage('Opção inválida, por favor tente novamente.');
                        break;
                }
                
                if (option >= '1' && option <= '9') {
                    await typeMessage(
                        '\nPosso te ajudar em mais alguma coisa?\n' +
                        '[1] Sim, por favor\n' +
                        '[2] Não, obrigado'
                    );
                }
            }

            // Inicia o chatbot
            startChat();

            // Função para enviar mensagem
            function sendMessage() {
                const message = userInput.value.trim();
                if (message === '') return;
                
                userInput.value = '';
                
                if (waitingForName) {
                    // Verifica se o nome contém espaços ou caracteres não alfabéticos
                    if (/[^a-zA-Z]/.test(message)) {
                        addMessage('Desculpa, não entendi seu nome. Poderia digitar novamente?', true);
                        return; // Retorna para esperar um novo nome
                    }
                    userName = message;
                    waitingForName = false;
                    addMessage(message, false);
                    showMainMenu();
                } else if (inMainMenu) {
                    processOption(message);
                } else {
                    // Processa resposta adicional (1 ou 2)
                    if (message === '1') {
                        addMessage(message, false);
                        showMainMenu();
                    } else if (message === '2') {
                        addMessage(message, false);
                        typeMessage('\nTudo bem, volte sempre!\n');
                        // Aqui você poderia adicionar um redirecionamento ou fechar o chat
                    } else {
                        addMessage(message, false);
                        typeMessage('Por favor, escolha uma das opções: 1 ou 2');
                    }
                }
            }

            // Event listeners
            sendButton.addEventListener('click', sendMessage);
            userInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    sendMessage();
                }
            });
        });
    </script>
</body>
</html>
