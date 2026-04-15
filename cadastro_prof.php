<?php
// conexão PDO
 $pdo = new PDO("mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498", [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

// Obter cursos
$cursos = $pdo->query("SELECT id, nome FROM cursos")->fetchAll();
// Obter extensões para o select
$extensoes = $pdo->query("SELECT codigo_extencao, nome FROM extencoes")->fetchAll();

$professorCadastrado = false;
$codigoGerado = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $_POST['nome'];
    $data_nasc = $_POST['data_nasc'];
    $morada = $_POST['morada'];
    $email = $_POST['email'];
    $contacto = $_POST['contacto'];
    $tipo_contrato = $_POST['tipo_contrato'];
    $observacao = $_POST['observacao'];
    $curso_id = $_POST['curso_id'];
    $codigo_extensao = $_POST['codigo_extencao'] ?? null;

    // Foto
    $foto = null;
    if ($_FILES['foto']['error'] == 0) {
        $diretorioUpload = 'uploads/fotos/';
        $nomeFoto = uniqid() . '_' . $_FILES['foto']['name'];
        $caminhoFoto = $diretorioUpload . $nomeFoto;

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $caminhoFoto)) {
            $foto = $caminhoFoto;
        } else {
            echo "Erro ao fazer o upload da foto.";
            exit;
        }
    }

    // Certificado (PDF)
    $certificado = null;
    if ($_FILES['certificado']['error'] == 0) {
        if ($_FILES['certificado']['type'] === "application/pdf") {
            if ($_FILES['certificado']['size'] <= 10 * 1024 * 1024) {
                $certificado = file_get_contents($_FILES['certificado']['tmp_name']);
            } else {
                echo "O certificado excede o limite de 10MB.";
                exit;
            }
        } else {
            echo "O arquivo de certificado deve ser um PDF.";
            exit;
        }
    }

    // Gerar código e senha
    $ultimo = $pdo->query("SELECT MAX(id) as max_id FROM professores")->fetch()['max_id'] ?? 0;
    $codigo = str_pad(2601 + $ultimo + 1, 6, "0", STR_PAD_LEFT);
    $senha = password_hash($codigo, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO professores 
        (codigo, nome, data_nasc, morada, email, contacto, foto, certificado, tipo_contrato, observacao, curso_id, codigo_extencao, senha)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    try {
        $stmt->execute([
            $codigo, $nome, $data_nasc, $morada, $email, $contacto,
            $foto, $certificado, $tipo_contrato, $observacao, $curso_id, $codigo_extensao, $senha
        ]);
        echo "Professor cadastrado com sucesso! Código: $codigo";
    } catch (PDOException $e) {
        echo "Erro ao cadastrar: " . $e->getMessage();
    }
    exit; // para AJAX só retornar isso e parar
}
?>
 n