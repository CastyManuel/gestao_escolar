<?php
 $pdo = new PDO( "mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498");

// Função para gerar código único
function gerarCodigoUnico($conn) {
    $prefixo = "2500";
    $numero = 1;

    while (true) {
        $codigo = $prefixo . str_pad($numero, 2, "0", STR_PAD_LEFT);

        $stmt = $conn->prepare("
            SELECT COUNT(*) FROM (
                SELECT codigo_estudante FROM alunos WHERE codigo_estudante = ?
                UNION
                SELECT codigo_estudante FROM alunos_pre WHERE codigo_estudante = ?
            ) AS combinados
        ");
        $stmt->execute([$codigo, $codigo]);
        $existe = $stmt->fetchColumn();

        if ($existe == 0) return $codigo;

        $numero++;
    }
}

// Gerar o código
$novoCodigo = gerarCodigoUnico($conn);

// Submissão
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $_POST['nome'];
    $data_nasc = $_POST['data_nasc'];
    $morada = $_POST['morada'];
    $bi = $_POST['bi'];
    $contacto = $_POST['contacto'];
    $email = $_POST['email'];
    $curso_id = $_POST['curso_id'];
    $senha = password_hash($novoCodigo, PASSWORD_DEFAULT);

    // Uploads
    $foto = $_FILES['foto']['name'];
    $certificado = $_FILES['certificado']['name'];
    $foto_path = "uploads/fotos/" . $foto;
    $cert_path = "uploads/certificados/" . $certificado;

    if (!is_dir("uploads/fotos")) mkdir("uploads/fotos", 0777, true);
    if (!is_dir("uploads/certificados")) mkdir("uploads/certificados", 0777, true);

    move_uploaded_file($_FILES['foto']['tmp_name'], $foto_path);
    move_uploaded_file($_FILES['certificado']['tmp_name'], $cert_path);

    // Inserção
    $sql = "INSERT INTO alunos_pre (codigo_estudante, nome_completo, data_nascImento, morada, bi, contacto, email, certificado, foto, curso_id, senha)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$novoCodigo, $nome, $data_nasc, $morada, $bi, $contacto, $email, $cert_path, $foto_path, $curso_id, $senha]);

    // Sucesso
    echo "
    <div style='
        background: #d4edda;
        color: #155724;
        text-align: center;
        padding: 50px;
        margin: 50px auto;
        border-radius: 10px;
        max-width: 600px;
        font-family: Arial, sans-serif;
        animation: fadeIn 1s ease-in-out;
    '>
        <style>
            @keyframes fadeIn {
                from { opacity: 0; }
                to { opacity: 1; }
            }
            .btn-ok {
                margin-top: 20px;
                padding: 10px 20px;
                background-color: #28a745;
                color: white;
                border: none;
                border-radius: 5px;
                cursor: pointer;
                font-size: 1rem;
            }
            .btn-ok:hover {
                background-color: #218838;
            }
        </style>
        <h2>Bem-vindo, $nome!</h2>
        <p>O seu código de estudante é: <strong>$novoCodigo</strong></p>
         <p>Caro: <strong>$nome</strong> Leve o seu codigo e vai num desses estabelicimentos!</p>
        // <button class='btn-ok' onclick=\"window.location.href='login.php'\">OK</button>
    </div>
    ";
    exit;
}
?>

<!-- FORMULÁRIO -->
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Pré-inscrição</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(to right, #e3ffe7, #d9e7ff);
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 900px;
      margin: 50px auto;
      padding: 30px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.2);
      animation: fadeIn 1s ease;
    }

    @keyframes fadeIn {
      from {opacity: 0;}
      to {opacity: 1;}
    }

    .grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    input, select {
      width: 100%;
      padding: 10px;
      border-radius: 5px;
      border: 1px solid #ccc;
      outline: none;
    }

    button {
      width: 100%;
      padding: 15px;
      background:#0f172a;
      color: white;
      font-size: 1rem;
      border: none;
      border-radius: 5px;
      transition: background 0.3s;
      cursor: pointer;
    }

    button:hover {
      background:rgb(247, 58, 0);
    }

    label {
      font-weight: bold;
      margin-bottom: 5px;
      display: block;
      color:rgb(247, 58, 0);
    }

    img {
      max-width: 100px;
      margin-top: 10px;
      border-radius: 5px;
      display: none;
    }

    @media (max-width: 768px) {
      .grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Pré-inscrição</h2>
    <img src="../assets/image/icon.png" alt="">
    <form method="POST" enctype="multipart/form-data">
      <div class="grid">
        <div><input type="text" name="nome" placeholder="Nome completo" required></div>
        <div><input type="date" name="data_nasc" required></div>
        <div><input type="text" name="morada" placeholder="Morada" required></div>
        <div><input type="text" name="bi" pattern="^[0-9]{12}[A-Z]{1}$" placeholder="BI (12 dígitos + letra)" required></div>
        <div><input type="tel" name="contacto" pattern="^[0-9]{12}$" placeholder="Contacto (12 números)" required></div>
        <div><input type="email" name="email" placeholder="Email" required></div>

        <div>
          <select name="curso_id" required>
            <option value="">-- Seleciona o curso --</option>
            <?php
            $cursos = $conn->query("SELECT id, nome FROM cursos");
            foreach ($cursos as $curso) {
                echo "<option value='{$curso['id']}'>{$curso['nome']}</option>";
            }
            ?>
          </select>
        </div>

        <div>
          <label>Certificado:</label>
          <input type="file" name="certificado" accept="application/pdf" required onchange="mostrarPreview(this, 'cert_preview')">
          <img id="cert_preview" alt="Pré-visualização certificado">
        </div>

        <div>
          <label>Foto:</label>
          <input type="file" name="foto" accept="image/*" required onchange="mostrarPreview(this, 'foto_preview')">
          <img id="foto_preview" alt="Pré-visualização foto">
        </div>
      </div>
      <br><button type="submit">Finalizar Inscrição</button>
    </form>
  </div>

 <script src="js.js"></script>
</body>
</html>
