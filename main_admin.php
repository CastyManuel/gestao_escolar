<?php

 $pdo = new PDO(
         "mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498"
    );

// Contadores
$totalAlunos = $pdo->query("SELECT COUNT(*) FROM alunos")->fetchColumn();
$totalProfessores = $pdo->query("SELECT COUNT(*) FROM professores")->fetchColumn();
$totalSecretarias = $pdo->query("SELECT COUNT(*) FROM secretarias")->fetchColumn();

$secretarias = $pdo->query("SELECT * FROM secretarias")->fetchAll(PDO::FETCH_ASSOC);
$consulta = $pdo->query("SELECT nome, online, data_criacao, hora_online FROM usuarios");
$secretarias = $consulta->fetchAll(PDO::FETCH_ASSOC);

?>
<style>
  .download-btn {
  text-decoration: none;
  background: linear-gradient(135deg, #4a90e2, #007bff);
  color: white;
  padding: 10px 15px;
  border-radius: 8px;
  font-weight: bold;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  transition: background 0.3s ease;
}

.download-btn:hover {
  background: linear-gradient(135deg, #357ABD, #0056b3);
}
  .popup-relatorio {
  display: none;
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background-color: rgba(0, 0, 0, 0.5);
  justify-content: center;
  align-items: center;
  z-index: 9999;
}

.popup-relatorio.active {
  display: flex;
}

.popup-content {
  background: white;
  padding: 25px;
  border-radius: 10px;
  text-align: center;
  width: 300px;
  box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
}

.popup-content h3 {
  margin-bottom: 20px;
}

.botao-relatorio {
  display: block;
  margin: 10px 0;
  padding: 10px;
  background-color: #007bff;
  color: white;
  text-decoration: none;
  border-radius: 6px;
  transition: background 0.3s ease;
}

.botao-relatorio:hover {
  background-color: #0056b3;
}

.fechar {
  margin-top: 15px;
  background-color: #ccc;
  padding: 8px 12px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}
.menu-opcoes {
  background: white;
  border-radius: 12px;
  padding: 10px;
  max-width: 300px;
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
  transition: all 0.3s ease;
  text-align: center;
  z-index: 9999;
}

.menu-opcoes button {
  background: linear-gradient(to right, #ff416c, #ff4b2b);
  color: white;
  border: none;
  padding: 10px 15px;
  margin: 5px;
  border-radius: 8px;
  cursor: pointer;
  font-weight: bold;
  transition: background 0.3s;
}

.menu-opcoes button:hover {
  background: linear-gradient(to right, #ff4b2b, #ff416c);
}

.lembrete-texto {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 10px;
  background: #f4f4f4;
  border-radius: 8px;
}

.lembrete-texto p {
  margin: 0;
  flex: 1;
}

.fas.fa-ellipsis-vertical {
  cursor: pointer;
  margin-left: 10px;
}


.fechar:hover {
  background-color: #aaa;
}


</style>
<!-- ------------------------------------------------------- -->
<div class="head-title">
    <div class="left">
      <h1>Dashboard</h1>
      <ul class="breadcrumb">
        <li>
          <a href="#" >Dashboard</a>
        </li>
        <i class="fas fa-chevron-right"></i>
        <li>
          <a href="#" class="active">Home</a>
        </li>
      </ul>
    </div>

  <!-- Botão que aciona a janela -->
<a href="#" class="download-btn" onclick="toggleRelatorioPopup(event)">
  <i class="fas fa-cloud-download-alt"></i>
  <span class="text">Baixar Relatório</span>
</a>


<div id="relatorio-popup" class="popup-relatorio">
  <div class="popup-content">
    <h3>Escolher Relatório</h3>
    <a href="/aluno_relatorio.php" class="botao-relatorio">Alunos em Débito / Multas</a>
    <a href="/gerar_pdf.php" class="botao-relatorio">Entradas e Saídas</a>
    <a href="/relatorio_normal.php" class="botao-relatorio">Relatório Normal</a>
    <button onclick="toggleRelatorioPopup(event)" class="fechar">Fechar</button>
  </div>
</div>

       <!-- <a href="#"  class="download-btn">
      <i class="fas fa-cloud-download-alt"></i>
      <span class="text">Relatorio</span>
    </a> -->
  </div>

  <div class="box-info">
    <li>
      <i class="fas fa-calendar-check"></i>
      <span class="text">
        <h3>Secretarias</h3>
  <p><?= $totalSecretarias ?></p>
      </span>
    </li>
    <li>
      <i class="fas fa-people-group"></i>
      <span class="text">
        <h3>Professores</h3>
  <p><?= $totalProfessores ?></p>
      </span>
    </li>
    <li>
    <i class="fas fa-user-graduate"></i>
      <span class="text">
        <h3>Alunos</h3>
        <p><?= $totalAlunos ?></p>
      </span>
    </li>
  </div>

  <div class="table-data">
    <div class="order">
      <div class="head">
        <h3>Exteçoes Ativos</h3>
        <i class="fas fa-search"></i>
        <i class="fas fa-filter"></i>
      </div>

      <table>
  <thead>
    <tr>
      <th>User</th>
      <th>Última Entrada</th>
      <th>Última Saída</th>
      <th>Status</th>
    
    </tr>
  </thead>
  <tbody>
    <?php foreach ($secretarias as $s): ?>
      <tr>
        <td>
        <?php if ($s['online'] ?? false): ?>
            <span class="status-dot online"></span>
          <?php else: ?>
            <span class="status-dot offline"></span>
            <?php endif; ?>
          <img src="img/icon.png" alt="Foto" style="width:30px;height:30px;border-radius:50%;" />
          <span><?= htmlspecialchars($s['nome']) ?></span>
          
         
        </td>
        <td><?= isset($s['data_criacao']) ? date(' H:i', strtotime($s['data_criacao'])) : '—' ?></td>
        <!-- <td><?= isset($s['ultima_entrada']) ? date('d-m-Y H:i:s', strtotime($s['ultima_entrada'])) : '—' ?></td> -->
        <td><?= isset($s['ultima_saida']) ? date('d-m-Y H:i:s', strtotime($s['ultima_saida'])) : '—' ?></td>
        <td>
          <?php if ($s['online'] ?? false): ?>
            <span class="on">Online</span>
          <?php else: ?>
            <span class="of">Offline</span>
          <?php endif; ?>
        </td>
   
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

    </div>

  <div class="todo">
  <div class="head">
    <h3>Lembretes</h3>
    <i class="fas fa-plus" id="btn-add-simple"></i>
    <i class="fas fa-filter"></i>
  </div>

  <!-- Form Inline -->
  <div id="add-form-inline" style="display:none; margin:10px 0;">
    <form id="formLembreteInline">
      <input type="text" name="lembrete" id="inline-input" placeholder="Novo lembrete" required>
      <button type="submit">Adicionar</button>
    </form>
  </div>

  <ul class="todo-list" id="todo-list"></ul>

</div>

<!-- Modal -->
<div id="modal-form" style="
  display: none;
  position: fixed;
  top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  justify-content: center;
  align-items: center;
 

">
  <div style="
    background: #fff;
    padding: 30px 25px;
    border-radius: 12px;
    max-width: 400px;
    width: 90%;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    text-align: center;
  ">
    <h3 style="margin-bottom: 20px; font-size: 20px; color: #333;">Novo Lembrete</h3>
    <form id="formLembreteModal">
      <input type="text" id="modal-input" name="lembrete" placeholder="Digite o lembrete" required style="
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 16px;
      ">
      <button type="submit" style="
        padding: 10px 20px;
        background: #4CAF50;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
        transition: background 0.3s;
      ">Inserir</button>
    </form>
    <button onclick="document.getElementById('modal-form').style.display='none'" style="
      margin-top: 10px;
      padding: 8px 20px;
      background: red;

      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 14px;
      transition: background 0.3s;
    ">Cancelar</button>
  </div>
</div>



  </div>

  <script src="app.js"></script>