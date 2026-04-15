

<?php
$pdo = new PDO(
         "mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498"
    );

// Mensagem de confirmação
if (isset($_GET['sucesso'])) {
    echo "<div style='background: var(--light-blue); color: var(--blue); padding: 10px; border-radius: 8px; margin: 10px 0; text-align:center;'>Curso cadastrado com sucesso!</div>";
}

// Exclusão
if (isset($_GET['excluir'])) {
    $idExcluir = intval($_GET['excluir']);
    $pdo->prepare("DELETE FROM cursos WHERE id = ?")->execute([$idExcluir]);
    header("Location: cursos.php?sucesso=1");
    exit;
}
?>

<style>
.card-detalhe {
  position: fixed;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  background: white;
  border-radius: 16px;
  padding: 25px;
  width: 400px;
  z-index: 999;
  box-shadow: 0 5px 15px rgba(0,0,0,0.2);
  display: none;
}
.card-detalhe h3 {
  margin-top: 0;
}
.backdrop {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.4);
  z-index: 998;
  display: none;
}
.card-curso img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: 12px;
}
.card-curso {
  width: 270px;
  height: 170px;
  position: relative;
  overflow: hidden;
}
.card-curso button {
  position: absolute;
  bottom: 10px;
  right: 10px;
  background: var(--blue);
  color: white;
  border: none;
  padding: 6px 10px;
  border-radius: 6px;
  cursor: pointer;
  z-index: 2;
}
/* ===== BOTÃO COM SPINNER (CURSO) ===== */
#formCadastroCurso button[type="submit"] {
  display: flex;              /* OBRIGATÓRIO para o spinner aparecer */
  align-items: center;
  justify-content: center;
  gap: 8px;
  position: relative;
}

#formCadastroCurso .btn-spinner {
  display: none;
  align-items: center;
  justify-content: center;
}

#formCadastroCurso button[disabled] {
  opacity: 0.7;
  cursor: not-allowed;
}

</style>

<!-- Botão + Pesquisar -->
<div class="header-extensao">
  <input type="text" id="pesquisa" class="pesquisa-extensao" placeholder="Pesquisar curso..." onkeyup="filtrarCursos()">
  <button class="btn-add" onclick="toggleForm()">+ Novo Curso</button>
</div>

<!-- Backdrop -->
<div class="backdrop" id="backdrop" onclick="fecharDetalhe()"></div>

<!-- Card Detalhe Curso -->
<div class="card-detalhe" id="cardDetalheCurso">
  <button onclick="fecharDetalhe()" style="float:right;background:red;color:#fff;border:none;border-radius:50%;width:30px;height:30px;">X</button>
  <h3 id="detalheNome">Curso</h3>
  <p><strong>Código:</strong> <span id="detalheCodigo"></span></p>
  <p><strong>Duração:</strong> <span id="detalheDuracao"></span></p>
  <p><strong>Créditos:</strong> <span id="detalheCredito"></span></p>
  <p><strong>Preço:</strong> <span id="detalhePreco"></span> MZN</p>
  <p><strong>Alunos:</strong> <span id="detalheAlunos"></span></p>
  <p><strong>Extensões:</strong> <span id="detalheExtensoes"></span></p>
  <p><strong>Turmas:</strong> <span id="detalheTurmas"></span></p>
  <button onclick="abrirEdicao()" style="margin-top: 10px; background: green; color: white; border: none; padding: 8px 12px; border-radius: 6px;">Editar Curso</button>
</div>

<!-- Formulário FIXO -->
<div class="form-curso-overlay" id="formCurso" style="display:none">
  <button onclick="toggleForm()" style="float:right;background:red;color:#fff;border:none;border-radius:50%;width:30px;height:30px;">X</button>
  <h3 id="formTitulo" style="margin-top:0;">Cadastrar Curso</h3>
  <div id="mensagemCadastro" style="margin-bottom: 10px;"></div>
  <form id="formCadastroCurso" method="post" enctype="multipart/form-data">
    <input type="hidden" name="id" id="cursoId">
    <input type="text" name="nome" id="cursoNome" placeholder="Nome do Curso" required>
    <input type="text" name="duracao" id="cursoDuracao" placeholder="Duração (ex: 3 anos)" required>
    <input type="number" step="0.01" name="preco" id="cursoPreco" placeholder="Preço do Curso (MZN)" required>
    <input type="number" name="peso" id="cursoPeso" placeholder="Créditos do Curso" required>
    <textarea name="descricao" id="cursoDescricao" placeholder="Descrição do Curso" rows="4" required></textarea>
    <input type="file" name="foto" id="cursoFoto" accept="image/*">
    <button type="submit">
  <span class="btn-texto">Salvar Curso</span>
  <span class="btn-spinner">
    <svg width="18" height="18" viewBox="0 0 50 50">
      <circle cx="25" cy="25" r="20"
        stroke="#fff"
        stroke-width="5"
        fill="none"
        stroke-linecap="round">
        <animateTransform
          attributeName="transform"
          type="rotate"
          from="0 25 25"
          to="360 25 25"
          dur="1s"
          repeatCount="indefinite"/>
      </circle>
    </svg>
  </span>
</button>


  </form>
</div>

<!-- Lista de Cursos -->
<div class="lista-cursos" style="display: flex; flex-wrap: wrap; gap: 20px; margin-top: 20px;">
  <?php
  $stmt = $pdo->query("SELECT * FROM cursos ORDER BY id DESC");
  while ($curso = $stmt->fetch()) {
    $idCurso = $curso['id'];
    $imagem = $curso['imagem'];

    $qtdAlunos = $pdo->query("SELECT COUNT(*) FROM alunos WHERE curso_id = $idCurso")->fetchColumn();
    $qtdExtensoes = $pdo->query("SELECT COUNT(*) FROM extensao_cursos WHERE codigo_curso = $idCurso")->fetchColumn();
    $qtdTurmas = $pdo->query("SELECT COUNT(*) FROM turmas WHERE curso_id = $idCurso")->fetchColumn();
  ?>
    <div class="card-curso" data-nome="<?= strtolower($curso['nome']) ?>">
      <img src="<?= $imagem ?>" alt="Foto do curso">
   
<button onclick='mostrarDetalhescurso(<?= json_encode($curso) ?>, <?= $qtdAlunos ?>, <?= $qtdExtensoes ?>, <?= $qtdTurmas ?>)'>Editar</button>
    </div>
  <?php } ?>
</div>
