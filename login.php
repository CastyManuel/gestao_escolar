<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $codigo = $_POST["codigo"] ?? '';
    $senha = $_POST["senha"] ?? '';

    try {
        $pdo = new PDO(
       "mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498"
, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);

        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE codigo = ?");
        $stmt->execute([$codigo]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && ($usuario['senha'] === $senha || password_verify($senha, $usuario['senha']))) {

            // Atualiza status online e hora atual
            $pdo->prepare("UPDATE usuarios 
                SET online = 1, 
                    ultima_entrada = NOW(), 
                    total_entradas = total_entradas + 1 
                WHERE id = ?")->execute([$usuario['id']]);

            // Iniciar sessão
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['codigo'] = $usuario['codigo'];
           
            $_SESSION['tipo'] = $usuario['tipo'];

            if ($usuario['primeiro_acesso']) {
                header("Location: alterar_senha.php");
                exit;
            }

            // Redirecionar conforme tipo de usuário
            if ($usuario['tipo'] === 'admin') {
                header("Location: segundo_login.php"); // Página para confirmação de segurança extra
            } elseif ($usuario['tipo'] === 'secretaria') {
                header("Location: painel_secretaria.php"); // Painel das secretárias
            } else {
                // Caso não reconheça o tipo
                $erro = "Tipo de usuário desconhecido.";
            }

            exit;
        } else {
            $erro = "Código ou senha inválidos!";
        }

    } catch (PDOException $e) {
        $erro = "Erro no sistema: " . $e->getMessage();
    }
}
?>



<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Login | MCA</title>
     <link rel="shortcut icon" href="logo.png" type="image/svg+xml" />
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #12162b, #8c281a);
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }
        .login-box {
            background-color: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            width: 90%;
            max-width: 350px;
            text-align: center;
        }
        .login-box h2 {
            margin-bottom: 20px;
            color: #8c281a;
        }
        .login-box img {
            width: 100px;
            height: 100px;
        }
        .login-box input {
            width: 100%;
            padding: 12px;
            margin: 10px -10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            outline: none;
        }
        .login-box button {
            width: 100%;
            padding: 12px;
            background-color: #0f172a;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        .login-box button:hover {
            background-color: #8c281a;
        }
        .erro {
            color: red;
        }
    </style>
</head>
<body>
<div class="login-box">
    <img src="img/icon.png" alt="Logo">
    <h2>Login do Sistema</h2>
    <?php if (!empty($erro)) echo "<p class='erro'>$erro</p>"; ?>
    <form method="POST">
        <input type="text" name="codigo" placeholder="Código" required>
        <input type="password" name="senha" placeholder="Senha" required>
        <button type="submit">Entrar</button>
    </form>
</div>
</body>
</html>
