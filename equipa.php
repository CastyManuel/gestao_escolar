<?php
session_start();

// Define as variáveis com valores padrão se ainda não estiverem definidas
$professorCadastrado = $_SESSION['professor_sucesso'] ?? false;
$codigoGerado = $_SESSION['codigo_gerado'] ?? null;

// Limpa da sessão após ler
unset($_SESSION['professor_sucesso'], $_SESSION['codigo_gerado']);
// Conexão PDO
 $pdo = new PDO(
      "mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498"
    , [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);
$extensoes = $pdo->query("SELECT codigo_extencao, nome FROM extencoes")->fetchAll(PDO::FETCH_ASSOC);
// Obter cursos, secretarias e professores
$cursos = $pdo->query("SELECT id, nome FROM cursos")->fetchAll();
$secretarias = $pdo->query("SELECT * FROM secretarias")->fetchAll();
$professores = $pdo->query("SELECT * FROM professores")->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Secretaria</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
       .form-container {
  position: fixed;
  top: 100px;
  display: none;
  background: white;
  z-index: 1000;
  padding: 30px;
  width: 100%;
  max-width: 800px;
  border-radius: 16px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
  animation: slideUp 0.6s ease-out;
  transition: opacity 0.3s ease;
}
/* Spinner dentro do botão */
.button-spinner {
  border: 3px solid #f3f3f3;
  border-top: 3px solid #fff;
  border-radius: 50%;
  width: 18px;
  height: 18px;
  animation: spin 1s linear infinite;
  display: inline-block;
  vertical-align: middle;
  margin-left: 8px;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}


h2 {
  text-align: center;
}
.grid {
  display: grid;
  gap: 15px;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
}



h2 {
  text-align: center;
  color: #0f172a;
  margin-bottom: 25px;
  font-size: 1.5rem;
}

form {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.form-group {
  display: flex;
  flex-direction: column;
}

.form-row {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

label {
  margin-bottom: 6px;
  color: #333;
  font-size: 0.95rem;
}

input, select {
  padding: 10px;
  border-radius: 8px;
  border: 1px solid #ccc;
  font-size: 1rem;
  width: 100%;
  outline: none;
}
select{
  cursor: pointer;
}
input[type="file"] {
  padding: 6px;
  cursor: pointer;
}

button {
  padding: 12px;
  background: #0f172a;
  color: white;
  border: none;
  border-radius: 10px;
  font-size: 1rem;
  cursor: pointer;
  transition: background 0.3s;
}

button:hover {
  background: #f97316;
}


.card {
  background:var(--card);
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  text-align: center;
  cursor: pointer;
  transition: transform 0.2s ease;
  }
  .card:hover {
  transform: scale(1.03);
  }
  .card p, h3{
    color: var(--blue);
  }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(80px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Inputs lado a lado em telas maiores */
        @media (min-width: 700px) {
            .form-row {
                flex-direction: row;
            }
            .form-group {
                flex: 1;
            }
            
        }
    </style>
</head>
<body>

<?php if ($professorCadastrado && $codigoGerado): ?>
    <div id="sucesso" style="
        position: fixed;
        top: 20px;
        right: 20px;
        background-color: #d4edda;
        color: #155724;
        padding: 15px 20px;
        border-left: 5px solid #28a745;
        box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        z-index: 9999;
        border-radius: 6px;
        font-family: Arial, sans-serif;
    ">
        ✅ Professor cadastrado com sucesso!<br>
        Código gerado: <strong><?= htmlspecialchars($codigoGerado) ?></strong>
    </div>

    <script>
        setTimeout(() => {
            const div = document.getElementById("sucesso");
            if (div) div.style.display = "none";
        }, 5000);
    </script>
<?php endif; ?>



<div class="head-title">
  <div class="left">
    <h1>Equipa da Instituição</h1>
    <ul class="breadcrumb">
      <li><a href="#">Equipa da EPTC</a></li>
      <i class="fas fa-chevron-right"></i>
      <li><a href="#" class="active">equipa</a></li>
    </ul>
    <div class="header-extensao">
      <input type="text" id="pesquisa" class="pesquisa-extensao" placeholder="Pesquisar a equipa..." onkeyup="filtrarExtensoes()">
      <button class="btn-add" onclick="toggleFormS()">+ Secretaria</button>
      <button class="btn-add" onclick="toggleFormP()">+ Professor</button>
    </div>
  </div>
</div>

<!-- Formulário de Professor -->
<div class="form-container" id="form-professor">
    <button id="btn-fechar-form" onclick="toggleFormP()">X</button>
    <h2>Cadastro de Professor</h2>
      <div id="mensagemCadastro" style="margin-top:15px;"></div>
    <form id="form-cadastro-professor" method="POST" enctype="multipart/form-data">
        <div class="grid">
            <input type="text" name="nome" placeholder="Nome completo" required>
            <input type="date" name="data_nasc" required>
            <input type="text" name="morada" placeholder="Morada" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="tel" name="contacto" placeholder="Contacto" required>
            <input type="file" name="foto" accept="image/*" required>
            <input type="file" name="certificado" accept="application/pdf" required>
            <select name="tipo_contrato" required>
                <option value="">Tipo de contrato</option>
                <option value="Permanente">Permanente</option>
                <option value="Temporário">Temporário</option>
            </select>
            <select name="observacao" required>
                <option value="">Observação</option>
                <option value="Ativo">Ativo</option>
                <option value="Demitido">Demitido</option>
                <option value="Suspenso">Suspenso</option>
            </select>
            <select name="curso_id" required>
                <option value="">Curso</option>
                <?php foreach ($cursos as $curso): ?>
                    <option value="<?= $curso['id'] ?>"><?= htmlspecialchars($curso['nome']) ?></option>
                <?php endforeach; ?>
            </select>
          <select name="codigo_extensao" required>
    <option value="">Extensão</option>
    <?php foreach ($extensoes as $ext): ?>
        <option value="<?= htmlspecialchars($ext['codigo_extencao']) ?>">
            <?= htmlspecialchars($ext['nome']) ?>
        </option>
    <?php endforeach; ?>
</select>

        </div>
        <br>
        <button type="submit">Cadastrar Professor</button>
    </form>

  
</div>


<!-- Formulário de Secretaria -->
<div class="form-container" id="form-secretaria">
    <button id="btn-fechar-form" onclick="toggleFormS()">X</button>
    <h2>Cadastro de Secretaria</h2>
    <div id="mensagemCadastroS" style="margin-top:15px;"></div>
    <form id="form-secretaria" method="POST" enctype="multipart/form-data">
        <div class="form-row">
            <div class="form-group">
                <label for="codigo">Código</label>
                <input type="text" name="codigo" id="codigo" required>
            </div>
            <div class="form-group">
                <label for="nome">Nome</label>
                <input type="text" name="nome" id="nome" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="data_nasc">Data de Nascimento</label>
                <input type="date" name="data_nasc" id="data_nasc" required>
            </div>
            <div class="form-group">
                <label for="morada">Morada</label>
                <input type="text" name="morada" id="morada">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email">
            </div>
            <div class="form-group">
                <label for="contacto">Contacto</label>
                <input type="text" name="contacto" id="contacto">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="foto">Foto (JPG/PNG)</label>
                <input type="file" name="foto" id="foto" accept="image/*">
            </div>
            <div class="form-group">
                <label for="certificado">Certificado (PDF/JPG)</label>
                <input type="file" name="certificado" id="certificado" accept=".pdf, image/*">
            </div>
        </div>
        <div class="form-group">
            <label for="extencao_id">Extensão</label>
            <select name="extencao_id" id="extencao_id" required>
                <option value="">Selecione...</option>
                <?php
                $extensoes = $pdo->query("SELECT id, nome FROM extencoes");
                while ($ext = $extensoes->fetch(PDO::FETCH_ASSOC)) {
                    echo "<option value='{$ext['id']}'>{$ext['nome']}</option>";
                }
                ?>
            </select>
        </div>
        <button type="submit">Cadastrar</button>
    </form>
</div>

<!-- Lista de Secretarias -->
<h2>Secretarias</h2>
<div class="grid">
<?php foreach ($secretarias as $sec): ?>
    <div class="card" onclick="verDetalhes('sec', <?= $sec['id'] ?>)">
        <img src="<?= $sec['foto'] ?>" style="width:100px;height:100px;border-radius:50%;">
        <h3><?= $sec['nome'] ?></h3>
        <p><?= $sec['email'] ?></p>
    </div>
<?php endforeach; ?>
</div>

<!-- Lista de Professores -->
<h2>Professores</h2>
<div class="grid">
<?php foreach ($professores as $prof): ?>
    <div class="card" onclick="verDetalhes('prof', <?= $prof['id'] ?>)">
        <img src="<?= $prof['foto'] ?>" style="width:100px;height:100px;border-radius:50%;">
        <h3><?= $prof['nome'] ?></h3>
        <p><?= $prof['email'] ?></p>
         <p>Acess Code- <span style="color: var(--blue); background-color: read; "> <?= $prof['codigo'] ?>  </span> </p>
    </div>
<?php endforeach; ?>
</div>

<!-- Popup de Detalhes -->
<div id="detalhes-popup" class="form-container">
    <button onclick="fecharDetalhes()">X</button>
    <div id="detalhes-conteudo">Carregando...</div>
</div>



</body>
</html>
