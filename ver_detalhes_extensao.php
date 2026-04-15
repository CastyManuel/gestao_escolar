<?php
 $pdo =new PDO(
        "mysql:host=mysql.hostinger.com;dbname=u637017574_pcmoc;charset=utf8",
        "u637017574_pcmoc",
        "Eptc04049898"
    );
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

$tipo = $_GET['tipo'] ?? '';
$id = (int) ($_GET['id'] ?? 0);

if ($tipo === 'extensao' && $id > 0) {
    // Buscar a extensão pelo id
    $stmt = $pdo->prepare("SELECT * FROM extencoes WHERE id = ?");
    $stmt->execute([$id]);
    $extensao = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($extensao && !empty($extensao['codigo_extencao'])) {
        $codigo_extensao = $extensao['codigo_extencao'];

        // Total de cursos
        $stmtCursos = $pdo->prepare("SELECT COUNT(*) FROM extensao_cursos WHERE codigo_extensao = ?");
        $stmtCursos->execute([$codigo_extensao]);
        $total_cursos = $stmtCursos->fetchColumn();

        // Total de alunos
        $stmtAlunos = $pdo->prepare("SELECT COUNT(*) FROM alunos WHERE codigo_extensao = ?");
        $stmtAlunos->execute([$codigo_extensao]);
        $total_alunos = $stmtAlunos->fetchColumn();

        // Total de professores
        $stmtProfs = $pdo->prepare("SELECT COUNT(*) FROM professores WHERE codigo_extencao = ?");
        $stmtProfs->execute([$codigo_extensao]);
        $total_professores = $stmtProfs->fetchColumn();

        // Nome do secretário
        $stmtSec = $pdo->prepare("SELECT nome FROM secretarias WHERE codigo = ? LIMIT 1");
        $stmtSec->execute([$codigo_extensao]);
        $secretario = $stmtSec->fetchColumn();
        ?>
        <h2><?= htmlspecialchars($extensao['nome']) ?></h2>
        <img src="img/icon.png" width="120" style="border-radius: 60px; margin-bottom: 10px;">
        <p><strong>Localização:</strong> <?= htmlspecialchars($extensao['localizacao']) ?></p>
        <p><strong>Código:</strong> <?= htmlspecialchars($codigo_extensao) ?></p>
        <hr>
        <p><strong>Total de Cursos:</strong> <?= $total_cursos ?></p>
        <p><strong>Total de Alunos:</strong> <?= $total_alunos ?></p>
        <p><strong>Total de Professores:</strong> <?= $total_professores ?></p>
        <p><strong>Secretário:</strong> <?= htmlspecialchars($secretario ?? 'Não Definido') ?></p>
        <?php
    } else {
        echo "<p>Extensão não encontrada ou 'codigo_extensao' não definido.</p>";
    }
} else {
    echo "<p>Parâmetros inválidos.</p>";
}
?>
