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

    <title>Painel do Usuário - Sua Loja Virtual</title> 
    <style>/* CSS Geral */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}
html {
    scroll-behavior: smooth;
}
.top-navigation-bar {
    position: fixed;
    width: 100%;
    background-color: #111;
    padding: 15px;
    text-align: center;
}
.main-nav-bar .nav-link-item {
    margin: 0 15px;
    text-decoration: none;
    color: white;
    font-size: 18px;
}
.hero-section {
    background-image: url(Imagens/612888-gamer-wallpaper-top-free-gamer-background.jpg);
    background-size: cover;
    height: 600px;
    display: flex;
    justify-content: flex-start;
    align-items: center;
    padding: 90px 90px;
}
.hero-content-text h1 {
    color: #ffffffff;
    font-size: 60px;
    text-shadow: 2px 2px 5px #000;
}
.precosgift{
color: #ffffffff;
    font-size: 60px;

}
.maquette-explanation-section {
    background-color: #333;
    padding: 60px 20px;
    background-size: cover;
}
.maquette-explanation-section .about-main-appearance { /* This class name seems inconsistent with maquette-explanation-section */
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    text-align: left;
    margin: auto;
}

.maquette-description {
    text-align: center;
    font-size: 30px;
    height: 100px;

}
.appearance-section {
    background-color: #333;
    padding: 60px 20px;

    background-size: cover;
    background-image: url('download.png');
}
.appearance-section .about-main-appearance {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    text-align: left;
    margin: auto;
}
.explanation-section-five { /* This class was not found in HTML, but kept for consistency if it exists elsewhere */
    background-color: #333;
    padding: 60px 20px;
    background-size: cover;
}
.explanation-section-five { /* This class was not found in HTML, but kept for consistency if it exists elsewhere */
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    text-align: left;
    margin: auto;
}
.maquette-explanation-section { /* Duplicated, but kept for clarity as it has different properties */
    background-color: #222;
    padding: 60px 20px;
    background-size: cover;

}
.maquette-explanation-section .about-main-maquette {
    display: flex;
    align-items: center;
    flex-direction: row-reverse; 
    justify-content: space-between;
    gap: 20px;
    text-align: left;
    margin: auto;   
}

.info-giftcard-list {
    box-shadow: -16px 12px 0px -2px rgb(0 0 0 / 10%);
    background-color: #5D5D5C;
    width: 671px;
    margin: 7px;
    border-radius: 12px;
    overflow: auto;
}

.explanation-section {
    background-color: #bcbbbb;
    padding: 35px 20px;
    text-align: center;
}
.section-title {
    color: #ffffffff;
    font-size: 36px;
        text-shadow: 2px 2px 5px #000000;

    text-align: center;
}
.about-content-main .about-description-text {
    color: #ddd;
    max-width: 600px;
    margin: auto;
        text-shadow: 2px 2px 5px #000000;

}
.tables-section {
    background-color: #8d8d9a;
    padding: 50px 20px;
   
}
.info-card-container {
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
        justify-content: center;

}
.info-card-list {
    box-shadow: -16px 10px 5px 7px rgb(0 0 0 / 10%);
    background-color: #444;
    width: 280px;
    margin: 15px;
    border-radius: 8px;
    overflow: hidden;
}
.info-card-promo img {
    width: 100%;
    height: 180px;
    object-fit: cover;

}
.info-card-image img {
    width: 100%;
    height: 180px;
    object-fit: cover;
}
.card-image-maquette img {
    width: 100%;
    height: 500px;
    object-fit: cover;
    object-position: center;
    border-radius: 25px;

}
.card-image-maquette video {
    border-radius: 25px;

}
.card-image-appearance img {
    width: 100%;
    height: 180px;
    object-fit: cover;

}
.buttonInicial{
  background-color: #6c757d;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s;

}
.info-card-text {
    padding: 15px;
    color: white;
}
.appearance-section-general { /* This class was not found in HTML, but kept for consistency if it exists elsewhere */
    background-color: #333;
    padding: 60px 20px;
    text-align: center;
}

.testimony-main .testimony-text { /* This class was not found in HTML, but kept for consistency if it exists elsewhere */
    color: #ddd;
    max-width: 700px;
    margin: auto;
    font-style: italic;
}
.about-text-appearance {
    padding: 20px;
    border: 2px;
    border-radius: 8px;
    color: #ddd;
    font-size: 18px;
    line-height: 1.6;
    max-width: 50%;
}
.appearance-description-text{
    text-shadow: 1px 1px 9px #000;

}
.card-list-appearance {
    flex: 1;
    max-width: 50%;
    display: flex;
    justify-content: center;
}
.initial-appearance-section { /* This class was not found in HTML, but kept for consistency if it exists elsewhere */
    background-image: url('https://imagens.ne10.uol.com.br/img/imagens/2018/07/23/c337e4b862_eclipse-lunar.jpg');
    background-size: cover;
    height: 600px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.card-image-appearance img {
    width: 100%;
    height: auto;
    border-radius: 25px;
    object-fit: cover;
}
.info-section-container {
    display: flex;
    gap: 20px;
    padding: 40px 20px;
         background-image: url('Imagens/Captura de tela 2025-08-10 190140.png');

}
.cycles-explanation-section {
    flex: 1;
    background-color: #615183;
    padding: 20px;
    border-radius: 8px;
    font-size: 35px;
}
.section-title-small {
    text-shadow: 2px 2px 5px #000000;

    font-size: 24px;
    color: #ffffffff;
    margin-bottom: 10px;
    text-align: center;
}
.about-text-cycles {
    color: #ddd;
    font-size: 16px;
    line-height: 1.6;
}
.h2 {     
    text-shadow: 2px 2px 5px #000000;
}
.about-text-maquette {
    padding: 20px;
    border: 2px;
    border-radius: 8px;
   
    font-size: 18px;
    line-height: 1.6;
    max-width: 50%;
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
                    <li><a href="#hardware" title="Peças de Computador!">Hardware</a></li>
                    <li><a href="#pc-gamer" title="Computadores e Laptops!">PC Gamer</a></li>
                    <li><a href="#novidades" title="Preços baixos e imperdíveis!">Promoçoes</a></li>
                    <li><a href="#giftcard" title="Dinheiro para jogos!">Giftcard</a></li>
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


<div class="fundoDosite">
    <main>  <!-- Cara do site em si -->
    <div id="inicial" class="hero-section">
        <div class="hero-content-text">
            <h1>Loja 3ºC</h1><br>
            <a href="#novidades" class="buttonInicial" style="background-color: #cc60e7ff;">Promoção dias das crianças</a>
        </div>
</div>

    <!-- O que é? -->
   
        <div id="hardware" class="explanation-section">
            <h2 class="section-title">Hardware</h2>
            <div class="about-content-main">    
            </div>
        </div>

        <!-- classificaçao -->
        <div class="tables-section">
            <div class="info-card-container">
              <div class="info-card-list">
               <div class="info-card-image">
                    <img src="Imagens/placa-de-video-rtx-5070-windforce-oc-sff-12g-gigabyte-nvidia-geforce-12gb-gddr7-192bits-dlss-ray-tracing-9vn5070wo-00-g10_1740569969_gg.webp" alt="Eclipse Anular">
                    </div>
                    <div class="info-card-text">
                        <h4>R$  111,11</h4><br><p>Placa de video Nvidia 2060 TI</p>
                    </div> 
            </div>
                <div class="info-card-list">
                   <div class="info-card-image">
                    <img src="Imagens/placa-de-video-rtx-5070-windforce-oc-sff-12g-gigabyte-nvidia-geforce-12gb-gddr7-192bits-dlss-ray-tracing-9vn5070wo-00-g10_1740569969_gg.webp" alt="Eclipse Anular">
                    </div>
                    <div class="info-card-text">
                        <h4>R$  111,11</h4><br><p>Placa de video Nvidia 2060 TI</p>
                    </div> 
                </div>
                <div class="info-card-list">
                    <div class="info-card-image">
                    <img src="Imagens/placa-de-video-rtx-5070-windforce-oc-sff-12g-gigabyte-nvidia-geforce-12gb-gddr7-192bits-dlss-ray-tracing-9vn5070wo-00-g10_1740569969_gg.webp" alt="Eclipse Anular">
                    </div>
                    <div class="info-card-text">
                        <h4>R$  111,11</h4><br><p>Placa de video Nvidia 2060 TI</p>
                    </div> 
              </div>
            
                <div class="info-card-list">
                    <div class="info-card-image">
                    <img src="Imagens/placa-de-video-rtx-5070-windforce-oc-sff-12g-gigabyte-nvidia-geforce-12gb-gddr7-192bits-dlss-ray-tracing-9vn5070wo-00-g10_1740569969_gg.webp" alt="Eclipse Anular">
                    </div>
                    <div class="info-card-text">
                        <h4>R$  111,11</h4><br><p>Placa de video Nvidia 2060 TI</p>
                    </div>      
                </div>  
                <div class="info-card-list">
                    <div class="info-card-image">
                    <img src="Imagens/placa-de-video-rtx-5070-windforce-oc-sff-12g-gigabyte-nvidia-geforce-12gb-gddr7-192bits-dlss-ray-tracing-9vn5070wo-00-g10_1740569969_gg.webp" alt="Eclipse Anular">
                    </div>
                    <div class="info-card-text">
                        <h4>R$  111,11</h4><br><p>Placa de video Nvidia 2060 TI</p>
                    </div>      
                </div>  
            </div>
        </div>

        <div class="tables-section">
            <div class="info-card-container">
              <div class="info-card-list">
               <div class="info-card-image">
                    <img src="Imagens/placa-de-video-rtx-5070-windforce-oc-sff-12g-gigabyte-nvidia-geforce-12gb-gddr7-192bits-dlss-ray-tracing-9vn5070wo-00-g10_1740569969_gg.webp" alt="Eclipse Anular">
                    </div>
                    <div class="info-card-text">
                        <h4>R$  111,11</h4><br><p>Placa de video Nvidia 2060 TI</p>
                    </div> 
            </div>
                <div class="info-card-list">
                   <div class="info-card-image">
                    <img src="Imagens/placa-de-video-rtx-5070-windforce-oc-sff-12g-gigabyte-nvidia-geforce-12gb-gddr7-192bits-dlss-ray-tracing-9vn5070wo-00-g10_1740569969_gg.webp" alt="Eclipse Anular">
                    </div>
                    <div class="info-card-text">
                        <h4>R$  111,11</h4><br><p>Placa de video Nvidia 2060 TI</p>
                    </div> 
                </div>
                <div class="info-card-list">
                    <div class="info-card-image">
                    <img src="Imagens/placa-de-video-rtx-5070-windforce-oc-sff-12g-gigabyte-nvidia-geforce-12gb-gddr7-192bits-dlss-ray-tracing-9vn5070wo-00-g10_1740569969_gg.webp" alt="Eclipse Anular">
                    </div>
                    <div class="info-card-text">
                        <h4>R$  111,11</h4><br><p>Placa de video Nvidia 2060 TI</p>
                    </div> 
              </div>
            
                <div class="info-card-list">
                    <div class="info-card-image">
                    <img src="Imagens/placa-de-video-rtx-5070-windforce-oc-sff-12g-gigabyte-nvidia-geforce-12gb-gddr7-192bits-dlss-ray-tracing-9vn5070wo-00-g10_1740569969_gg.webp" alt="Eclipse Anular">
                    </div>
                    <div class="info-card-text">
                        <h4>R$  111,11</h4><br><p>Placa de video Nvidia 2060 TI</p>
                    </div>      
                </div>  
                <div class="info-card-list">
                    <div class="info-card-image">
                    <img src="Imagens/placa-de-video-rtx-5070-windforce-oc-sff-12g-gigabyte-nvidia-geforce-12gb-gddr7-192bits-dlss-ray-tracing-9vn5070wo-00-g10_1740569969_gg.webp" alt="Eclipse Anular">
                    </div>
                    <div class="info-card-text">
                        <h4>R$  111,11</h4><br><p>Placa de video Nvidia 2060 TI</p>
                    </div>      
                </div>  
            </div>
        </div>

        <!-- quando ocorre? -->
        <div id="pc-gamer" class="explanation-section">
          <h2 class="section-title">Computadores Para Jogos</h2>
          <div class="about-content-main">
            <div class="about-description-text">
                    <p>Confira já</p>
                </div>
            </div>
        </div>

      <!--Escala de Danjon-->
<div class="tables-section">
          <div class="info-card-container">
        <div class="info-card-list">
          <div class="info-card-image">
              <img src="Imagens/pc-voyager-one-branco-pichau-01_1_7_1.jpg" alt="Eclipse Anular">
          </div>
          <div class="info-card-text">
              <h4>R$ 40.145,37</h4><br>
              <p>PC Gamer Pichau Highflyer Tyrfatz<br>AMD Ryzen 9 7900X, GeForce RTX 5090 32GB, 32GB DDR5, SSD M.2 2TB</p>
          </div>
      </div>
    <!--L=1-->
          <div class="info-card-list">
          <div class="info-card-image">
              <img src="Imagens/pc-voyager-one-branco-pichau-01_1_7_1.jpg" alt="Eclipse Anular">
          </div>
          <div class="info-card-text">
              <h4>R$ 40.145,37</h4><br>
              <p>PC Gamer Pichau Highflyer Tyrfatz<br>AMD Ryzen 9 7900X, GeForce RTX 5090 32GB, 32GB DDR5, SSD M.2 2TB</p>
          </div>
      </div>
    <!--L=2-->
        <div class="info-card-list">
          <div class="info-card-image">
              <img src="Imagens/pc-voyager-one-branco-pichau-01_1_7_1.jpg" alt="Eclipse Anular">
          </div>
          <div class="info-card-text">
              <h4>R$ 40.145,37</h4><br>
              <p>PC Gamer Pichau Highflyer Tyrfatz<br>AMD Ryzen 9 7900X, GeForce RTX 5090 32GB, 32GB DDR5, SSD M.2 2TB</p>
          </div>
      </div>
    <!--L=3-->
        <div class="info-card-list">
          <div class="info-card-image">
              <img src="Imagens/pc-voyager-one-branco-pichau-01_1_7_1.jpg" alt="Eclipse Anular">
          </div>
          <div class="info-card-text">
              <h4>R$ 40.145,37</h4><br>
              <p>PC Gamer Pichau Highflyer Tyrfatz<br>AMD Ryzen 9 7900X, GeForce RTX 5090 32GB, 32GB DDR5, SSD M.2 2TB</p>
          </div>
      </div>
    <!--L=4-->
      <div class="info-card-list">
          <div class="info-card-image">
              <img src="Imagens/pc-voyager-one-branco-pichau-01_1_7_1.jpg" alt="Eclipse Anular">
          </div>
          <div class="info-card-text">
              <h4>R$ 40.145,37</h4><br>
              <p>PC Gamer Pichau Highflyer Tyrfatz<br>AMD Ryzen 9 7900X, GeForce RTX 5090 32GB, 32GB DDR5, SSD M.2 2TB</p>
          </div>
      </div>
  </div>
</div>


 <!-- Ciclos e Curiosidades -->
 <div id="novidades" class="info-section-container">
 <div id="ciclos" class="cycles-explanation-section">
  <h2 class="section-title-small">Promoções</h2>
  <div class="about-content-main">
    <div class="info-card-promo">
       <img src="Imagens/placa-de-video-rtx-5070-windforce-oc-sff-12g-gigabyte-nvidia-geforce-12gb-gddr7-192bits-dlss-ray-tracing-9vn5070wo-00-g10_1740569969_gg.webp"> 
      </div>
    </div>
  </div>

<!-- curiosidades -->
<div id="curiosidades" class="cycles-explanation-section">
  <h2 class="section-title-small">Novidades</h2>
  <div class="about-content-main">
      <div class="info-card-promo">
       <img src="Imagens/placa-de-video-rtx-5070-windforce-oc-sff-12g-gigabyte-nvidia-geforce-12gb-gddr7-192bits-dlss-ray-tracing-9vn5070wo-00-g10_1740569969_gg.webp"> 
      </div>
        </div>
      </div>

      <div id="curiosidades" class="cycles-explanation-section">
  <h2 class="section-title-small">Em Alta</h2>
  <div class="about-content-main">
      <div class="info-card-promo">
       <img src="Imagens/placa-de-video-rtx-5070-windforce-oc-sff-12g-gigabyte-nvidia-geforce-12gb-gddr7-192bits-dlss-ray-tracing-9vn5070wo-00-g10_1740569969_gg.webp"> 
      </div>
        </div>
      </div>
    </div>

<div id="giftcard" class="explanation-section">
          <h2 class="section-title">Giftcards</h2>
          <div class="about-content-main">
            <div class="about-description-text">
                    <p>Escolha o produto - Entrega imediata!</p>
                </div>
            </div>
        </div>

 <div class="tables-section">
      <div class="info-card-container">
            <div class="info-giftcard-list">
               <div class="info-card-image">
                    <img src="Imagens/placa-de-video-rtx-5070-windforce-oc-sff-12g-gigabyte-nvidia-geforce-12gb-gddr7-192bits-dlss-ray-tracing-9vn5070wo-00-g10_1740569969_gg.webp" alt="Eclipse Anular">
                    </div>
                    <div class="info-card-text">
                        <div>
                        <p class="precosgift"><b>R$  66,00</b></p>
                    </div>
                    <div>
                        <p>Giftcard</p>
                    </div> 
                </div>
            </div>
            <div class="info-giftcard-list">
               <div class="info-card-image">
                    <img src="Imagens/placa-de-video-rtx-5070-windforce-oc-sff-12g-gigabyte-nvidia-geforce-12gb-gddr7-192bits-dlss-ray-tracing-9vn5070wo-00-g10_1740569969_gg.webp" alt="Eclipse Anular">
                    </div>
                    <div class="info-card-text">
                        <div>
                        <p class="precosgift"><b>R$  66,00</b></p>
                    </div>
                    <div>
                        <p>Giftcard</p>
                    </div> 
                </div>
            </div>
            <div class="info-giftcard-list">
               <div class="info-card-image">
                    <img src="Imagens/placa-de-video-rtx-5070-windforce-oc-sff-12g-gigabyte-nvidia-geforce-12gb-gddr7-192bits-dlss-ray-tracing-9vn5070wo-00-g10_1740569969_gg.webp" alt="Eclipse Anular">
                    </div>
                    <div class="info-card-text">
                        <div>
                        <p class="precosgift"><b>R$  66,00</b></p>
                    </div>
                    <div>
                        <p>Giftcard</p>
                    </div> 
                </div>
            </div>
            <div class="info-giftcard-list">
               <div class="info-card-image">
                    <img src="Imagens/placa-de-video-rtx-5070-windforce-oc-sff-12g-gigabyte-nvidia-geforce-12gb-gddr7-192bits-dlss-ray-tracing-9vn5070wo-00-g10_1740569969_gg.webp" alt="Eclipse Anular">
                    </div>
                    <div class="info-card-text">
                        <div>
                        <p class="precosgift"><b>R$  66,00</b></p>
                    </div>
                    <div>
                        <p>Giftcard</p>
                    </div> 
                </div>
            </div>
            <div class="info-giftcard-list">
               <div class="info-card-image">
                    <img src="Imagens/placa-de-video-rtx-5070-windforce-oc-sff-12g-gigabyte-nvidia-geforce-12gb-gddr7-192bits-dlss-ray-tracing-9vn5070wo-00-g10_1740569969_gg.webp" alt="Eclipse Anular">
                    </div>
                    <div class="info-card-text">
                        <div>
                        <p class="precosgift"><b>R$  66,00</b></p>
                    </div>
                    <div>
                        <p>Giftcard</p>
                    </div> 
                </div>
            </div>
            <div class="info-giftcard-list">
               <div class="info-card-image">
                    <img src="Imagens/placa-de-video-rtx-5070-windforce-oc-sff-12g-gigabyte-nvidia-geforce-12gb-gddr7-192bits-dlss-ray-tracing-9vn5070wo-00-g10_1740569969_gg.webp" alt="Eclipse Anular">
                    </div>
                    <div class="info-card-text">
                        <div>
                        <p class="precosgift"><b>R$  66,00</b></p>
                    </div>
                    <div>
                        <p>Giftcard</p>
                    </div> 
                </div>
            </div>    
        </div>  
    </div>
</div>

    

 <!-- Footer -->
    <footer class="footer">
        <h3>&copy; <?php echo date("Y"); ?> Sua Loja Virtual. Todos os direitos reservados.</h3> <br> <p>Original por 3ºC Informatica</p>
    </footer>

    <script>
        // JavaScript para enviar o formulário automaticamente quando um arquivo é selecionado
        document.getElementById('file-input').addEventListener('change', function() {
            document.getElementById('upload-form').submit();
        });
        
         <!--Animação da rolagem-->
  document.querySelectorAll('.nav-link-item').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
          e.preventDefault();
          const targetId = this.getAttribute('href').substring(1);
          const targetElement = document.getElementById(targetId);
          targetElement.scrollIntoView({ behavior: 'smooth' });
      });
  });
    </script>
</body>
</html>