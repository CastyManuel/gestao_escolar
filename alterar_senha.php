<?php if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nova_senha = $_POST["nova_senha"];
    $confirmar = $_POST["confirmar"];

    if ($nova_senha !== $confirmar) {
        $erro = "As senhas não coincidem!";
    } elseif (strlen($nova_senha) < 6) {
        $erro = "A nova senha deve ter pelo menos 6 caracteres.";
    } else {
        $senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);

        try {
     
            $pdo = new PDO("mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498", [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ]);

            $stmt = $pdo->prepare("UPDATE usuarios SET senha = ?, primeiro_acesso = 0 WHERE id = ?");
            $stmt->execute([$senha_hash, $_SESSION['usuario_id']]);

            // Verifica tipo de usuário para redirecionar corretamente
            if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] === 'ADM001') {
                header("Location: painel_admin.php"); // ou outro painel do admin
            } else {
                header("Location: painel_secretaria.php");
            }
            exit;
        } catch (PDOException $e) {
            $erro = "Erro ao atualizar a senha: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Alterar Senha</title>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <style>
      
        .div-senha{
            background: #f6f6f6;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .box {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            max-width: 400px;
            width: 100%;
        }
        input, button {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            outline:none;
        }
        button {
            background-color: #0f172a;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #e64a19;
        }
        .erro {
            color: red;
        }
    </style>
</head>
<body>
    <div class="div-senha">
    <div class="box">
        <h2> Altere sua Senha <i class="fas fa-lock"></i></h2>
        <?php if (!empty($erro)) echo "<p class='erro'>$erro</p>"; ?>
        <form method="POST">
            <input type="password" name="nova_senha" placeholder="Nova Senha" required>
            <input type="password" name="confirmar" placeholder="Confirmar Senha" required>
            <button type="submit">Atualizar Senha</button>
        </form>
    </div>
    </div>
</body>
</html>
