<?php
try {
     $pdo = new PDO(
        "mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498"
    , [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}

$stmt = $pdo->query("SELECT * FROM arquivos ORDER BY data_upload DESC");
$arquivos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
 

<?php
if (isset($_GET['del'])) {
  $id = intval($_GET['del']);
  $stmt = $pdo->prepare("SELECT caminho FROM arquivos WHERE id = :id");
  $stmt->execute([':id' => $id]);
  $arq = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($arq) {
    unlink($arq['caminho']);
    $stmt = $pdo->prepare("DELETE FROM arquivos WHERE id = :id");
    $stmt->execute([':id' => $id]);
  }

  header("Location: arquivos.php");
  exit;
}
?>


<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Gestão de Arquivos</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
 :root {
      --light: #f9f9f9;
      --blue: #0c2b48;
      --light-blue: #cfe8ff;
      --grey: #eee;
      --dark-grey: #aaaaaa;
      --dark: #342e37;
      --red: #db504a;
      --yellow: #ffce26;
      --light-yellow: #fff2c6;
      --orange: #f86008;
      --light-orange: #ffe0d3;
    }


 
    h1 {
      text-align: center;
      color: var(--blue);
    }

    .form-container {
      background: white;
      position: fixed;
        z-index: 999;
      display:none;
      padding: 1rem;
      border-radius: 10px;
      max-width: 500px;
      margin: auto;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .form-container input[type="file"],
    .form-container textarea,
    .form-container button {
      width: 100%;
      margin-top: 10px;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid var(--dark-grey);
    }

    .form-container button {
      background: var(--blue);
      color: white;
      cursor: pointer;
    }

    #progressContainer {
      width: 100%;
      background: var(--grey);
      height: 20px;
      border-radius: 10px;
      margin-top: 10px;
      display: none;
    }

    #progressBar {
      height: 100%;
      background: var(--orange);
      width: 0%;
      border-radius: 10px;
      transition: width 0.3s ease;
    }

    .file-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(150px, 2fr));
      gap: 1rem;
      margin-top: 2rem;
    }

    .file-card {
      width: 150px;
      height: 150px;
      background: white;
      border-left: 5px solid var(--blue);
      border-radius: 10px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
      overflow: hidden;
      text-align: center;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: 5px;
      position: relative;
    }

    .file-card i.fas {
      font-size: 36px;
      color: var(--orange);
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      width: 100%;
    }

    .file-card .descricao {
      font-size: 0.7rem;
      color: var(--dark);
      margin: 2px 0;
      word-break: break-word;
    }

    .file-card small {
      font-size: 0.6rem;
      color: var(--dark-grey);
    }

    .file-card .actions {
      display: flex;
      justify-content: space-around;
      margin-top: 4px;
    }

    .file-card .actions a {
      text-decoration: none;
      color: white;
      padding: 3px 6px;
      font-size: 0.7rem;
      border-radius: 4px;
    }

    .file-card .download {
     color: var(--blue);
    }

    .file-card .delete {
      color: var(--red);
    }
  </style>
</head>
<body>

<div class="head-title">
  <div class="left">
    <h1>Gestor de Arquivos</h1>
    <ul class="breadcrumb">
      <li><a href="#">Extensões da Instituição</a></li>
      <i class="fas fa-chevron-right"></i>
      <li><a href="#" class="active">Instituição</a></li>
    </ul>

    <div class="header-extensao">
      <input type="text" id="pesquisa" class="pesquisa-extensao" placeholder="Pesquisar extensão..." onkeyup="filtrarExtensoes()">
    
      <div style="text-align:center; margin: 1rem;">
        <button class="btn-add" onclick="toggleFormArqo()">+Novo Upload</button>
      </div>
    </div>
  </div>
</div>

<div class="form-container" id="formContainerarquivo">
  <div id="confirmacao" style="display:none; text-align:center; background: rgb(141, 248, 155); color: var(--blue); padding: 10px; margin: 10px; border-radius: 8px;">
    Arquivo enviado com sucesso!
  </div>
  <button onclick="toggleFormArqo()" style="float:right;background:red;color:#fff;border:none;border-radius:50%;width:30px;height:30px;">X</button>

  <form id="uploadForm" enctype="multipart/form-data" method="post">
    <input type="file" name="arquivo" required>
    <textarea name="descricao" placeholder="Descrição do arquivo..."></textarea>
    <button type="submit">Subir Arquivo</button>
    <div id="progressContainer" style="display:none; height: 10px; background:#ddd; margin-top:5px;">
      <div id="progressBar" style="height: 100%; background:green; width:0;"></div>
    </div>
  </form>
</div>

<div class="file-grid">
  <?php foreach ($arquivos as $arq): 
    $icone = match (true) {
      str_contains($arq['tipo'], 'image') => 'fa-file-image',
      str_contains($arq['tipo'], 'pdf') => 'fa-file-pdf',
      str_contains($arq['tipo'], 'zip') => 'fa-file-zipper',
      str_contains($arq['tipo'], 'word') => 'fa-file-word',
      str_contains($arq['tipo'], 'excel') => 'fa-file-excel',
      str_contains($arq['tipo'], 'video') => 'fa-file-video',
      default => 'fa-file'
    };
  ?>
  <div class="file-card">
    <i class="fas <?= $icone ?>"></i>
    <div class="descricao"><?= htmlspecialchars($arq['descricao']) ?></div>
    <small><?= date('d/m/Y H:i', strtotime($arq['data_upload'])) ?></small>
    <div class="actions">
      <a class="download" href="<?= $arq['caminho'] ?>" download><i class="fas fa-download"></i></a>
      <a class="delete" href="?del=<?= $arq['id'] ?>"><i class="fas fa-trash-alt"></i></a>
    </div>
  </div>
  <?php endforeach; ?>
</div>



</body>
</html>

