<?php
$host = 'localhost';
$db   = 'Fotos'; 
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['nova_foto'])) {
    $nome = uniqid() . "_" . $_FILES['nova_foto']['name'];
    $destino = 'fotos/' . $nome;
    
    if (move_uploaded_file($_FILES['nova_foto']['tmp_name'], $destino)) {
        $sql = "INSERT INTO imagens (caminho) VALUES (:caminho)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':caminho' => $destino]);
        echo "<p style='color:green'>Foto enviada com sucesso!</p>";
    } else {
        echo "<p style='color:red'>Erro no upload.</p>";
    }
}

if (isset($_GET['curtir'])) {
    $id_foto = (int)$_GET['curtir'];
    $pdo->query("UPDATE imagens SET curtidas = curtidas + 1 WHERE id = $id_foto");
    header("Location: sistema_fotos.php"); 
    exit;
}

$recentes = $pdo->query("SELECT * FROM imagens ORDER BY data_upload DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
$populares = $pdo->query("SELECT * FROM imagens ORDER BY curtidas DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Galeria Social</title>
    <style>
        .galeria { display: flex; flex-wrap: wrap; gap: 20px; }
        .card { border: 1px solid #ccc; padding: 10px; width: 200px; text-align: center; }
        .card img { max-width: 100%; height: auto; }
        .btn-curtir { background: #007bff; color: white; text-decoration: none; padding: 5px 10px; border-radius: 5px; }
    </style>
</head>
<body>

    <h1>Galeria Social</h1>

    <div style="background: #f4f4f4; padding: 15px; margin-bottom: 20px;">
        <h3>Enviar nova foto anônima</h3>
        <form method="post" enctype="multipart/form-data">
            <input type="file" name="nova_foto" required>
            <input type="submit" value="Publicar">
        </form>
    </div>

    <hr>

    <h2>Feed (Mesclado: Popular & Novo)</h2>
    <div class="galeria">
        <?php
        
        $max = max(count($recentes), count($populares));
        $exibidos_ids = [];

        for ($i = 0; $i < $max; $i++) {
            if (isset($populares[$i])) {
                exibirCard($populares[$i], $exibidos_ids, "🔥 Popular");
            }
            if (isset($recentes[$i])) {
                exibirCard($recentes[$i], $exibidos_ids, "🆕 Nova");
            }
        }

        function exibirCard($foto, &$ids_ja_mostrados, $tag) {
            if (in_array($foto['id'], $ids_ja_mostrados)) return;
            
            $ids_ja_mostrados[] = $foto['id'];
            echo "
            <div class='card'>
                <small><strong>$tag</strong></small><br>
                <img src='{$foto['caminho']}'>
                <p>❤️ {$foto['curtidas']} curtidas</p>
                <a href='?curtir={$foto['id']}' class='btn-curtir'>Curtir</a>
            </div>";
        }
        ?>
    </div>

</body>
</html>