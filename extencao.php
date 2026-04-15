<?php
$pdo = new PDO(
         "mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498"
    );


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nome'], $_POST['codigo'], $_POST['localizacao'])) {
    $nome = $_POST['nome'];
    $codigo = $_POST['codigo'];
    $localizacao = $_POST['localizacao'];
    $cursos = $_POST['cursos'] ?? [];

    try {
        // Inserir a extensão
        $stmt = $pdo->prepare("INSERT INTO extencoes (nome, codigo_extencao, localizacao) VALUES (?, ?, ?)");
        $stmt->execute([$nome, $codigo, $localizacao]);
        $id_extensao = $pdo->lastInsertId();

        // Inserir cursos relacionados, se houver
        if (!empty($cursos)) {
            foreach ($cursos as $id_curso) {
                $pdo->prepare("INSERT INTO cursos_extensao (id_extensao, id_curso) VALUES (?, ?)")
                    ->execute([$id_extensao, $id_curso]);
            }
        }

        // Redireciona para evitar reenvio ao atualizar
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();
    } catch (PDOException $e) {
        echo "Erro ao cadastrar extensão: " . $e->getMessage();
    }
}
?>


<style>
.modal-detalhes {
  display: none;
  position: fixed;
  z-index: 1000;
  top: 0; left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.6);
  justify-content: center;
  align-items: center;
  animation: fadeIn 0.3s ease-in-out;
}

.modal-content-detalhes {
  background: var(--card);
  padding: 30px;
  border-radius: 10px;
  width: 400px;
  max-height: 90vh;
  overflow-y: auto;
  animation: slideUp 0.4s ease;
  position: relative;
}

.modal-content-detalhes .fechar {
  position: absolute;
  top: 10px; right: 15px;
  font-size: 20px;
  cursor: pointer;
  color: var(--red);
  font-weight: bold;
}

.btn-atribuir {
  background: var(--blue);
  color: white;
  border: none;
  padding: 10px 20px;
  margin-top: 10px;
  border-radius: 5px;
  cursor: pointer;
}

#form-extensao {
  position: fixed;
  top: 10%;
  left: 50%;
  transform: translateX(-50%);
  width: 90%;
  max-width: 500px;
  max-height: 80vh; /* Impede que passe da tela */
  overflow-y: auto; /* Habilita rolagem interna */
  background: white;
  padding: 20px;
  box-shadow: 0 0 10px rgba(0,0,0,0.3);
  border-radius: 10px;
  z-index: 1000;
}

.cursos-container {
  max-height: 300px;
  overflow-y: auto;
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 6px;
  background: #f9f9f9;
  margin-bottom: 20px;
}

.curso-checkbox {
  display: block;
  margin-bottom: 5px;
}

.popup {
  display: none;
  position: fixed;
  top: 0; left: 0; right: 0; bottom: 0;
  background-color: rgba(0,0,0,0.6);
  z-index: 1000;
  animation: fadeIn 0.3s;
}

.popup-content {
  background-color: #fff;
  margin: 5% auto;
  padding: 20px;
  border-radius: 10px;
  width: 80%;
  max-width: 400px;
  animation: slideIn 0.4s ease;
  position: relative;
}

.popup .close {
  position: absolute;
  top: 10px; right: 15px;
  font-size: 20px;
  cursor: pointer;
}

#detalhes-popup {
  position: fixed;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  background-color: white;
  border: 1px solid #ccc;
  padding: 20px;
  z-index: 9999;
  width: 400px;
  max-width: 90%;
  box-shadow: 0 5px 15px rgba(0,0,0,0.3);
  border-radius: 8px;
  display: none;
}

.btn-fechar-popup {
  background-color: transparent;
  color: #333;
  border: none;
  font-size: 18px;
  float: right;
  cursor: pointer;
}

.btn-fechar-popup:hover {
  color: red;
}



.form-container {
  transition: opacity 0.5s ease;
}

.fade-in {
  display: block !important;
  opacity: 1;
}

.fade-out {
  opacity: 0;
  transition: opacity 0.5s ease;
}



@keyframes slideIn {
  from { transform: translateY(-50px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}

@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}


@keyframes fadeIn {
  from { opacity: 0 }
  to { opacity: 1 }
}

@keyframes slideUp {
  from { transform: translateY(50px); opacity: 0 }
  to { transform: translateY(0); opacity: 1 }
}


</style>
<div class="head-title">
  <div class="left">
    <h1>Extensões da Instituição</h1>
    <ul class="breadcrumb">
      <li><a href="#">Extensões da Instituição</a></li>
      <i class="fas fa-chevron-right"></i>
      <li><a href="#" class="active">Instituição</a></li>
    </ul>

    <div class="header-extensao">
      <input type="text" id="pesquisa" class="pesquisa-extensao" placeholder="Pesquisar extensão..." onkeyup="filtrarExtensoes()">
      <button class="btn-add" onclick="toggleForm1()">+ Nova Extensão</button>
    </div>
  </div>
</div>

<!-- Formulário sobreposto -->
<div id="form-extensao">
  <button id="btn-fechar-form" onclick="toggleForm02()">X</button>
  <h3>Nova Extensão</h3>
  <div id="confirmacao" style="display:none; margin-top:10px; padding:15px; background:#d4edda; color:#155724; border:1px solid #c3e6cb; border-radius:5px;">
  Extensão cadastrada com sucesso!
</div>
  <form id="form-nova-extensao" method="POST">
    <label>Nome da Extensão:</label><br>
    <input type="text" name="nome" required placeholder="Ex: Luanda Sul"><br><br>

    <label>Código da Extensão (credencial da secretaria):</label><br>
    <input type="text" name="codigo" required placeholder="ex: ext-luanda"><br><br>

    <label>Localização:</label><br>
    <input type="text" name="localizacao" required><br><br>

    <label>Selecionar Cursos para essa Extensão:</label><br>
<div class="cursos-container">
  <?php
  $cursos = $pdo->query("SELECT * FROM cursos")->fetchAll();
  foreach ($cursos as $curso) {
    $id = $curso['id'];
    $nome = $curso['nome'];
    $codigo = $curso['codigo']; // Substitua caso o nome do campo for diferente
    echo "
      <label class='curso-checkbox'>
        <input type='checkbox' name='cursos[]' value='{$id}'>
        <span>{$nome} ({$codigo})</span>
      </label>
    ";
  }
  ?>
</div><br>


    <button type="submit" style="background: #198754; color: white; padding: 10px 20px; border: none; border-radius: 6px;">Cadastrar Extensão</button>
  </form>
</div>

<!-- Modal de Detalhes da Extensão -->
<div id="modal-detalhes" class="modal-detalhes">
  <div class="modal-content-detalhes">
    <span class="fechar" onclick="fecharModalDetalhes()">×</span>
    <h3>Detalhes da Extensão</h3>
    <p><strong>Nome:</strong> <span id="detalhes-nome"></span></p>
    <p><strong>Localização:</strong> <span id="detalhes-localizacao"></span></p>
    <p><strong>Código:</strong> <span id="detalhes-codigo"></span></p>
    <p><strong>Total de Cursos Atribuídos:</strong> <span id="total-atribuido">0</span></p>

    <form action="atribuir_cursos.php" method="POST">
    <input type="hidden" name="id_extensao" id="form-id-extensao">

      <label>Selecionar Cursos:</label>
      <div class="cursos-container">
        <?php
        $cursos = $pdo->query("SELECT * FROM cursos")->fetchAll();
        foreach ($cursos as $curso) {
          echo "<label><input type='checkbox' name='cursos[]' value='{$curso['id']}'> {$curso['nome']}</label><br>";
        }
        ?>
      </div>
      <br>
   
    </form>
  </div>
</div>

<!-- Lista de extensões -->
<div class="extensao-container">
  <?php
  $exts = $pdo->query("SELECT * FROM extencoes")->fetchAll();
  foreach ($exts as $ext) {
  ?>
  <div class="card-extensao" onclick="verDetalhesex('extensao', <?= $ext['id'] ?>)">
      <img src="img/icon.png" alt="Logo da Extensão">
      <h3><?= $ext['nome'] ?></h3>
      <small>Local: <?= $ext['localizacao'] ?></small><br>
      <small>Código: <?= $ext['codigo_extencao'] ?></small>

      <div class="btns">
      <button class="btn-editar" onclick="abrirModalDetalhes( '<?= addslashes($ext['nome']) ?>', '<?= addslashes($ext['localizacao']) ?>', '<?= addslashes($ext['codigo_extencao']) ?>','<?= $ext['id'] ?>')"style="background:#0d6efd;color:white;">Edita </button>
        <button style="background:#dc3545;color:white;">Eliminar</button>
      </div>
    </div>
  <?php } ?>
</div>
<!-- Popup de Detalhes -->
<!-- Popup de Detalhes -->
<div id="detalhes-popup" class="form-container" style="display:none;">
  <button onclick="fecharDetalhes()" class="btn-fechar-popup">X</button>
  <div id="detalhes-conteudo">Carregando...</div>
  <button type="button" class="btn-atribuir" onclick="mostrarFormularioExtensao()">Atribuir Cursos</button>
</div>

<div id="form-extensao1" style="display:none;">
  <button id="btn-fechar-form" onclick="voltarParaDetalhes()">X</button>
  <h3>Nova Extensão</h3>

  <div id="confirmacao" style="display:none; margin-top:10px; padding:15px; background:#d4edda; color:#155724; border:1px solid #c3e6cb; border-radius:5px;">
    Extensão cadastrada com sucesso!
  </div>

  <form id="form-nova-extensao1" method="POST">
    
    <label>Selecionar Cursos para essa Extensão:</label><br>
    <div class="cursos-container" id="lista-cursos1">
      <!-- Cursos aparecerão aqui via PHP ou JS -->
    </div><br>

    <button type="submit" style="background: #198754; color: white; padding: 10px 20px; border: none; border-radius: 6px;">Cadastrar Extensão</button>
  </form>
</div>



