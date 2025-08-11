<?php
include('protect.php');
include('conexao.php');

// Processar upload da foto se o formulário foi enviado
if(isset($_FILES['foto_perfil'])) {
    $target_dir = "uploads/profile_pics/";
    
    // Criar diretório se não existir
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $target_file = $target_dir . basename($_FILES["foto_perfil"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    // Verificar se é uma imagem real
    $check = getimagesize($_FILES["foto_perfil"]["tmp_name"]);
    if($check === false) {
        $uploadOk = 0;
    }
    
    // Verificar tamanho do arquivo (max 2MB)
    if ($_FILES["foto_perfil"]["size"] > 2000000) {
        $uploadOk = 0;
    }
    
    // Permitir apenas certos formatos
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
        $uploadOk = 0;
    }
    
    // Se tudo estiver ok, tentar fazer upload
    if ($uploadOk == 1) {
        // Gerar nome único para o arquivo
        $new_filename = "user_".$_SESSION['id']."_".time().".".$imageFileType;
        $destination = $target_dir . $new_filename;
        
        if (move_uploaded_file($_FILES["foto_perfil"]["tmp_name"], $destination)) {
            // Atualizar no banco de dados
            $update_sql = "UPDATE usuarios SET foto_perfil = '$destination' WHERE id = '".$_SESSION['id']."'";
            $mysqli->query($update_sql);
            
            // Atualizar a sessão se necessário
            $_SESSION['foto_perfil'] = $destination;
        }
    }
}

// Buscar dados do usuário
$usuario_id = $_SESSION['id'];
$sql_usuario = "SELECT nome, email, foto_perfil, xp FROM usuarios WHERE id = '$usuario_id'";
$query_usuario = $mysqli->query($sql_usuario);
$dados_usuario = $query_usuario->fetch_assoc();

// Atribuir dados para exibição
$nome_usuario = $dados_usuario['nome'];
$email_usuario = $dados_usuario['email'];
$foto_perfil_usuario = !empty($dados_usuario['foto_perfil']) ? $dados_usuario['foto_perfil'] : 'assets/img/default_profile.png';
$xp_usuario = $dados_usuario['xp'] ?? 0;

?>