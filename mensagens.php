<?php
session_start();

// Simulação de login
$usuario_id = 'ADM001';

try {
 $pdo = new PDO(
         "mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498"
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Mensagens</title>
    <style>
        /* :root {
            --grey: #f0f0f0;
            --light: #ffffff;
            --blue: #007bff;
            --red: #dc3545;
            --dark: #343a40;
            --dark-grey: #6c757d;
            --poppins: 'Poppins', sans-serif;
        } */

      

        .mensagens-container {
            max-width: 800px;
            margin: auto;
            background: var(--grey);
            padding: 20px;
            border-radius: 10px;
        }

        .mensagens-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .menu-tabs {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }

        .menu-tabs button {
            padding: 10px 20px;
            border: none;
            background: var(--grey);
            cursor: pointer;
            margin: 0 10px;
            border-radius: 5px;
            font-weight: bold;
        }

        .menu-tabs button.active {
            background: var(--blue);
            color: white;
        }

        .lista-mensagens {
            list-style: none;
            padding: 0;
        }

        .lista-mensagens li {
            background: var(--light);
            border: 1px solid var(--grey);
            margin-bottom: 10px;
            padding: 15px;
            border-radius: 8px;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .remetente-info {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            color: var(--dark-grey);
        }

        .mensagem-conteudo {
            margin-top: 10px;
            font-size: 15px;
        }

        .botoes {
            margin-top: 10px;
            text-align: right;
        }

        .btn-excluir {
            background: var(--red);
            color: white;
            border: none;
        
            border-radius: 6px;
            cursor: pointer;
        }

        .sem-mensagens {
            text-align: center;
            color: var(--dark-grey);
            padding: 30px 0;
        }

        .form-envio {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: var(--light);
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
            z-index: 1000;
            display: none;
        }

        .form-envio textarea {
            width: 100%;
            margin-bottom: 10px;
            resize: none;
            min-height: 120px;
        }

        .form-envio select,
        .form-envio input[type="number"],
        .form-envio textarea,
        .form-envio button {
            font-family: var(--poppins);
            padding: 10px;
            border: 1px solid var(--grey);
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 10px;
            width: 100%;
        }

        .form-envio button[type="submit"] {
            background: var(--blue);
            color: white;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: background 0.3s;
        }

        .form-envio button[type="submit"]:hover {
            background: var(--dark);
        }

        .form-envio button[type="button"] {
            background: var(--red);
            color: white;
            border: none;
            cursor: pointer;
            transition: background 0.3s;
        }

        .form-envio button[type="button"]:hover {
            background: #a7332b;
        }

        .botoes button {
            padding: 8px 14px;
            border-radius: 6px;
           
            color: white;
            border: none;
            margin-left: 5px;
        }
    </style>

    <script>
        function toggleForm2() {
            var form = document.getElementById('formEnvio');
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }

        function responderMensagem(id, remetente_id) {
            toggleForm2();
            document.getElementById('destinatario_id').value = remetente_id;
            document.getElementById('mensagem_id').value = id;
        }
    </script>
</head>
<body>

<div class="mensagens-container">
    <div class="mensagens-header">
        <h2>📨 Minhas Mensagens</h2>
        <button class="btn-add" onclick="toggleForm2()">✉️ Nova Mensagem</button>
    </div>


    <div class="menu-tabs">
        <button class="tab-btn active" data-tipo="recebidas">Recebidas</button>
        <button class="tab-btn" data-tipo="enviadas">Enviadas</button>
    </div>

    <ul class="lista-mensagens" id="mensagens-lista">
        <!-- Mensagens serão carregadas aqui via JS -->
    </ul>
    
</div>

<!-- Formulário de envio -->
<div id="formEnvio" class="form-envio">
    <form action="enviar_mensagem.php" method="POST">
        <input type="hidden" name="remetente_id" value="<?= $usuario_id ?>">
        <input type="hidden" name="mensagem_id" id="mensagem_id">

        <label>ID Destinatário:</label>
        <input type="text" name="destinatario_id" id="destinatario_id" required>

        <label>Mensagem:</label>
        <textarea name="mensagem" required></textarea>

        <button class="btn-add" type="submit">Enviar</button>
        <button class="btn-add" type="button" onclick="toggleForm2()">Fechar</button>
    </form>
</div>
<script src="js/mensagens.js"></script> <!-- JS separado -->
</body>
</html>
