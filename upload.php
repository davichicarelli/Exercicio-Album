<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    echo "Sessão inválida.";
    exit;
}

$user_folder = "uploads/" . $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['image'])) {

    if ($_FILES['image']['error'] == UPLOAD_ERR_OK) {

        $target_file = $user_folder . "/" . basename($_FILES["image"]["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Verifica se é imagem real
        $check = getimagesize($_FILES["image"]["tmp_name"]);

        if ($check !== false) {

            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                echo "Arquivo enviado com sucesso!";
            } else {
                echo "Erro ao enviar o arquivo.";
            }

        } else {
            echo "O arquivo não é uma imagem.";
        }

    } else {
        echo "Erro no upload: " . $_FILES['image']['error'];
    }

} else {
    echo "Nenhum arquivo enviado.";
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta http-equiv="refresh" content="2; url=index.php">
<title>Upload de Imagem</title>
</head>

<body>
<p>Redirecionando para a galeria...</p>
</body>
</html>