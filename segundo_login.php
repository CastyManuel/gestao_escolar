<?php
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'admin') {
    header("Location: login.php");
    exit;
}

date_default_timezone_set('Africa/Maputo');

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $pin = trim($_POST["senha"] ?? '');

    try {
        $pdo = new PDO(
            "mysql:host=localhost;dbname=u411708895_mca_academy",
            "u411708895_mca_academy",
            "MCAAcademy010498",
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        $stmt = $pdo->prepare("SELECT senha FROM usuarios WHERE id = ?");
        $stmt->execute([$_SESSION['usuario_id']]);
        $dados = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($dados) {

            // PIN precisa ter pelo menos 5 caracteres
            if (strlen($pin) < 5) {
                $erro = "PIN inválido!";
            } else {

                // Separa senha e data
                $senha_digitada = substr($pin, 0, -4); // remove md
                $data_digitada  = substr($pin, -4);    // pega md

                $data_atual = date("md");

                if (
                    password_verify($senha_digitada, $dados['senha']) &&
                    $data_digitada === $data_atual
                ) {
                    $_SESSION['admin_autenticado'] = true;
                    header("Location: index.php");
                    exit;
                } else {
                    $erro = "PIN incorreto!";
                }
            }
        } else {
            $erro = "Utilizador não encontrado!";
        }

    } catch (PDOException $e) {
        $erro = "Erro de ligação!";
    }
}
?>

<!-- HTML do segundo login (pin) -->
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
 <link rel="shortcut icon" href="logo.png" type="image/svg+xml" />
<title>Confirmação Admin | MCA</title>

<style>
:root {
  --azul:   #12162b;
  --amarelo:  #8c281a;
  --branco: #ffffff;
  
,
}

/* Reset básico */
* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
  font-family: "Segoe UI", Tahoma, sans-serif;
}

body {
  background: linear-gradient(135deg, var(--azul), #07162f);
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
}

/* Card */
.form-card {
  background: var(--branco);
  width: 100%;
  max-width: 380px;
  padding: 35px 30px;
  border-radius: 14px;
  box-shadow: 0 15px 40px rgba(0,0,0,0.4);
  text-align: center;
  position: relative;
}

/* Título */
.form-card h2 {
  color: var(--azul);
  margin-bottom: 10px;
}

.form-card p {
  color: #444;
  margin-bottom: 25px;
  font-size: 14px;
}

/* Input */
.form-card input {
  width: 100%;
  padding: 14px;
  border-radius: 8px;
  border: 2px solid #ddd;
  font-size: 15px;
  margin-bottom: 20px;
  outline: none;
  transition: 0.3s;
}

.form-card input:focus {
  border-color: var(--amarelo);
}

/* Botão */
.form-card button {
  width: 100%;
  padding: 14px;
  background: var(--amarelo);
  color: var(--azul);
  font-weight: bold;
  font-size: 15px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  transition: 0.3s;
}

.form-card button:hover {
  background: #ffd633;
}

/* Erro */
.erro {
  margin-top: 15px;
  color: #e74c3c;
  font-size: 14px;
}

/* Spinner overlay */
.loading {
  position: absolute;
  inset: 0;
  background: rgba(10,31,68,0.9);
  display: none;
  justify-content: center;
  align-items: center;
  border-radius: 14px;
}

/* Spinner circular */
.spinner {
  width: 55px;
  height: 55px;
  border: 6px solid rgba(255,255,255,0.3);
  border-top: 6px solid var(--amarelo);
  border-radius: 50%;
  animation: spin 1s linear infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

/* Texto do loading */
.loading span {
  color: white;
  margin-top: 15px;
  font-size: 14px;
}
</style>
</head>

<body>

<form method="POST" class="form-card" onsubmit="mostrarLoader()">
  
  <h2>Área Administrativa</h2>
  <p>Confirme o acesso inserindo o PIN de segurança</p>

  <input type="password" name="senha" placeholder="PIN administrativo" required>

  <button type="submit">Confirmar Acesso</button>

  <?php if (isset($erro)): ?>
    <div class="erro"><?= $erro ?></div>
  <?php endif; ?>

  <!-- Loader -->
  <div class="loading" id="loading">
    <div style="text-align:center">
      <div class="spinner"></div>
      <span>Validando acesso...</span>
    </div>
  </div>

</form>

<script>
function mostrarLoader() {
  document.getElementById("loading").style.display = "flex";
}
</script>

</body>
</html>
