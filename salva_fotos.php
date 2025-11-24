<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Foto Recebida</title>
</head>
<body>
    <?php
    if (isset($_FILES['figura'])) {
        
        $nome_arquivo = $_FILES['figura']['name'];
        $temp_local   = $_FILES['figura']['tmp_name'];
        
        $destino = 'fotos/' . $nome_arquivo;

        if (move_uploaded_file($temp_local, $destino)) {
            echo "<h3>Arquivo recebido com sucesso!</h3>";
            
            echo "<img src='$destino' width='300px' alt='Foto enviada'>";
            
        } else {
            echo "<h3>Erro ao salvar o arquivo na pasta 'fotos'. Verifique as permissões.</h3>";
        }
    } else {
        echo "Nenhum arquivo enviado.";
    }
    ?>
    <br><br>
    <a href="formulario.html">Voltar</a>
</body>
</html>