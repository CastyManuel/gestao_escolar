<?php
 $pdo = new PDO(
         "mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498"
    , [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

// Buscar todas despesas com JOIN na tabela de extensoes
$stmt = $pdo->prepare("
    SELECT d.*, 
           e.nome
    FROM despesas d 
    LEFT JOIN extencoes e ON d.codigo_extensao = e.codigo_extencao 
    ORDER BY d.data_saida DESC
");
$stmt->execute();
$despesas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>EPTC - Histórico de Despesas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f7fa;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            padding: 40px 20px;
            background: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .header img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
        }

        .header h1 {
            margin: 10px 0 5px;
            font-size: 32px;
            color: #333;
        }

        .header p {
            color: #777;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #007bff;
            color: white;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .entrada {
            color: green;
        }

        .saida {
            color: red;
        }

        .download-btn {
            margin-top: 20px;
            display: inline-block;
            background-color: #28a745;
            color: white;
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 5px;
        }

        .download-btn i {
            margin-right: 5px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <img src="logo.png" alt="Logo EPTC"> <!-- Substitua "logo.png" com o caminho do seu logo -->
        <h1>EPTC</h1>
        <p>Histórico de Todas as Despesas</p>
    </div>

    <a href="gerar_pdf.php" class="download-btn"><i class="fas fa-file-download"></i> Baixar PDF</a>

    <table>
        <thead>
            <tr>
                <th>Tipo</th>
                <th>Descrição</th>
                <th>Valor</th>
                <th>Data</th>
                <th>Extensão</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($despesas as $item): 
                $tipo = $item['tipo_despesa'];
                $descricao = htmlspecialchars($item['descricao']);
                $valor = number_format($item['valor'], 2, ',', '.');
                $data = date('d/m/Y', strtotime($item['data_saida']));
                $nomeExtensao = strtolower($item['codigo_extensao']) === 'admin' ? "Administrador" : $item['nome'];

                if ($tipo === 'entrada') {
                    $icon = "<i class='fas fa-arrow-down entrada'></i> Entrada";
                    $classe = 'entrada';
                } else {
                    $icon = "<i class='fas fa-arrow-up saida'></i> Saída";
                    $classe = 'saida';
                }
            ?>
            <tr>
                <td class="<?= $classe ?>"><?= $icon ?></td>
                <td><?= $descricao ?></td>
                <td><?= $valor ?> MZN</td>
                <td><?= $data ?></td>
                <td><?= $nomeExtensao ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
