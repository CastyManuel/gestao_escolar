<?php
require_once 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Conexão com o banco via PDO
 $pdo = new PDO(  "mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498", [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

// Obter data atual no formato YYYY-MM-DD
$dataAtual = date('Y-m-d');

// Consulta os relatórios com data atual
$sql = "SELECT * FROM relatorios WHERE data_relatorio = :data_relatorio";
$stmt = $pdo->prepare($sql);
$stmt->execute([':data_relatorio' => $dataAtual]);

$relatorios = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Criação do HTML com estilos
$html = '
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th { background-color: #343a40; color: white; }
    th, td { border: 1px solid #999; padding: 6px; text-align: center; }
    tr:nth-child(even) { background-color: #f2f2f2; }

    .entrada { color: green; font-weight: bold; }
    .saida { color: red; font-weight: bold; }
    .neutro { color: #007bff; font-weight: bold; }
</style>
';

$html .= '<h2 style="text-align: center;">Relatórios do dia ' . date('d/m/Y') . '</h2>';
$html .= '<table>
    <tr>
        <th>Código</th>
        <th>Extensão</th>
        <th>Total Entradas</th>
        <th>Total Despesas</th>
        <th>Total Plataforma</th>
        <th>Mensalidades</th>
        <th>Inscrições</th>
        <th>Diversos</th>
        <th>Tipo</th>
    </tr>';

foreach ($relatorios as $rel) {
    $html .= '<tr>
        <td>' . htmlspecialchars($rel['codigo_extensao']) . '</td>
        <td>' . htmlspecialchars($rel['nome_extensao']) . '</td>
        <td class="entrada">' . number_format($rel['total_entradas'], 2, ',', '.') . '</td>
        <td class="saida">' . number_format($rel['total_despesas'], 2, ',', '.') . '</td>
        <td class="neutro">' . number_format($rel['total_plataforma'], 2, ',', '.') . '</td>
        <td class="entrada">' . number_format($rel['total_mensalidades'], 2, ',', '.') . '</td>
        <td class="entrada">' . number_format($rel['total_inscricoes'], 2, ',', '.') . '</td>
        <td class="neutro">' . number_format($rel['total_diversos'], 2, ',', '.') . '</td>
        <td>' . htmlspecialchars($rel['tipo_relatorio']) . '</td>
    </tr>';
}

$html .= '</table>';

// Instância do Dompdf
$options = new Options();
$options->set('defaultFont', 'DejaVu Sans');
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);

// Define o tamanho do papel e a orientação
$dompdf->setPaper('A4', 'landscape');

// Renderiza o HTML para PDF
$dompdf->render();

// Exibe o PDF no navegador
$dompdf->stream("relatorios_" . date('Ymd') . ".pdf", ["Attachment" => false]);
exit;
