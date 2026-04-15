<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once 'conexao.php'; // Inclui conexão PDO

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $codigo      = $_POST['codigo'];
        $nome        = $_POST['nome'];
        $data_nasc   = $_POST['data_nasc'];
        $morada      = $_POST['morada'] ?? '';
        $email       = $_POST['email'] ?? '';
        $contacto    = $_POST['contacto'] ?? '';
        $extensao_id = $_POST['extencao_id'];
        $senha       = $codigo;

        // Upload da foto
        $foto_nome = null;
        if (!empty($_FILES['foto']['name'])) {
            $foto_ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            $foto_nome = 'uploads/fotos/' . uniqid('foto_') . '.' . $foto_ext;
            move_uploaded_file($_FILES['foto']['tmp_name'], $foto_nome);
        }

        // Upload do certificado
        $certificado_nome = null;
        if (!empty($_FILES['certificado']['name'])) {
            $cert_ext = strtolower(pathinfo($_FILES['certificado']['name'], PATHINFO_EXTENSION));
            $permitidos = ['pdf', 'jpg', 'jpeg', 'png'];
            if (!in_array($cert_ext, $permitidos)) {
                throw new Exception("Certificado com extensão inválida.");
            }
            if ($_FILES['certificado']['size'] > 10 * 1024 * 1024) {
                throw new Exception("Certificado excede 10MB.");
            }
            $certificado_nome = 'uploads/certificado/' . uniqid('cert_') . '.' . $cert_ext;
            move_uploaded_file($_FILES['certificado']['tmp_name'], $certificado_nome);
        }

        // Inserir na tabela secretarias
        $sql1 = "INSERT INTO secretarias 
                (codigo, nome, data_nasc, morada, email, contacto, extencao_id, foto, certificado)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt1 = $pdo->prepare($sql1);
        $stmt1->execute([
            $codigo, $nome, $data_nasc, $morada, $email, $contacto,
            $extensao_id, $foto_nome, $certificado_nome
        ]);

        // Inserir na tabela usuarios
        $sql2 = "INSERT INTO usuarios (nome, codigo, senha, tipo, online, primeiro_acesso)
                 VALUES (?, ?, ?, 'secretaria', 0, 1)";
        $stmt2 = $pdo->prepare($sql2);
        $stmt2->execute([$nome, $codigo, $senha]);

        echo "'Secretaria cadastrada com sucesso!'";
    } catch (Exception $e) {
        echo "('Erro: " . $e->getMessage() . "')";
    }
}
?>


