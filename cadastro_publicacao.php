<!-- cadastro_publicacao.php -->
<?php
// Conectar ao banco de dados
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tipo = $_POST['tipo'];
    $conteudo = $_POST['conteudo'];
    $status = 'suspenso'; // Por padrão, a publicação começa suspensa

    // Upload de imagem (se for tipo 'foto')
    $imagem_url = '';
    if ($tipo == 'foto' && isset($_FILES['imagem'])) {
        $imagem_url = 'uploads/' . basename($_FILES['imagem']['name']);
        move_uploaded_file($_FILES['imagem']['tmp_name'], $imagem_url);
    }

    // Inserir no banco de dados
    $sql = "INSERT INTO publicidade (tipo, conteudo, imagem_url, status) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->bind_param("ssss", $tipo, $conteudo, $imagem_url, $status);
    $stmt->execute();

    echo "Publicação cadastrada com sucesso!";
}
?>

<form action="cadastro_publicacao.php" method="POST" enctype="multipart/form-data">
    <label for="tipo">Tipo de Publicação:</label>
    <select name="tipo" required>
        <option value="texto">Texto</option>
        <option value="foto">Foto</option>
        <option value="video">Vídeo</option>
    </select><br>

    <label for="conteudo">Conteúdo:</label><br>
    <textarea name="conteudo" rows="4" cols="50" required></textarea><br>

    <div id="imagem-section" style="display: none;">
        <label for="imagem">Imagem (se aplicável):</label>
        <input type="file" name="imagem" accept="image/*"><br>
    </div>

    <label for="status">Status:</label>
    <select name="status" disabled>
        <option value="suspenso">Suspenso</option>
        <option value="publicado">Publicado</option>
    </select><br><br>

    <button type="submit">Cadastrar Publicação</button>
</form>

<script>
    // Mostrar o campo de imagem se o tipo for 'foto'
    document.querySelector('select[name="tipo"]').addEventListener('change', function() {
        var imagemSection = document.getElementById('imagem-section');
        if (this.value === 'foto') {
            imagemSection.style.display = 'block';
        } else {
            imagemSection.style.display = 'none';
        }
    });
</script>
