<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Dados do formulário
        $codigo      = $_POST['codigo'];
        $nome        = $_POST['nome'];
        $data_nasc   = $_POST['data_nasc'];
        $morada      = $_POST['morada'] ?? '';
        $email       = $_POST['email'] ?? '';
        $contacto    = $_POST['contacto'] ?? '';
        $extensao_id = $_POST['extencao_id'];
        $senha       = password_hash($codigo, PASSWORD_DEFAULT);

        // Diretórios de destino
        $dir_foto        = 'upload/fotos/';
        $dir_certificado = 'upload/certificados/';

        // Criar diretórios se não existirem
        if (!is_dir($dir_foto)) {
            mkdir($dir_foto, 0777, true);
        }
        if (!is_dir($dir_certificado)) {
            mkdir($dir_certificado, 0777, true);
        }

        // Foto
        $caminho_foto = null;
        if (!empty($_FILES['foto']['tmp_name'])) {
            $nome_foto = uniqid('foto_') . '.' . pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $caminho_foto = $dir_foto . $nome_foto;

            if (!move_uploaded_file($_FILES['foto']['tmp_name'], $caminho_foto)) {
                throw new Exception("Erro ao salvar a foto.");
            }
        }

        // Certificado
        $caminho_certificado = null;
        if (!empty($_FILES['certificado']['tmp_name'])) {
            $ext = strtolower(pathinfo($_FILES['certificado']['name'], PATHINFO_EXTENSION));
            $permitidos = ['pdf', 'jpg', 'jpeg', 'png'];

            if (!in_array($ext, $permitidos)) {
                throw new Exception("Extensão de certificado inválida.");
            }

            if ($_FILES['certificado']['size'] > 10 * 1024 * 1024) {
                throw new Exception("Certificado excede o tamanho permitido de 10MB.");
            }

            $nome_certificado = uniqid('cert_') . '.' . $ext;
            $caminho_certificado = $dir_certificado . $nome_certificado;

            if (!move_uploaded_file($_FILES['certificado']['tmp_name'], $caminho_certificado)) {
                throw new Exception("Erro ao salvar o certificado.");
            }
        }

        // Inserção na tabela funcionarios
        $sql1 = "INSERT INTO funcionarios 
                (codigo, nome, data_nasc, morada, email, contacto, tipo, extensao_id, foto, certificado)
                VALUES (?, ?, ?, ?, ?, ?, 'Secretaria', ?, ?, ?)";
        $stmt1 = $pdo->prepare($sql1);
        $stmt1->execute([
            $codigo, $nome, $data_nasc, $morada, $email, $contacto,
            $extensao_id, $caminho_foto, $caminho_certificado
        ]);

        // Inserção na tabela usuarios
        $sql2 = "INSERT INTO usuarios (nome, codigo, senha, tipo, online, primeiro_acesso)
                 VALUES (?, ?, ?, 'secretaria', 0, 1)";
        $stmt2 = $pdo->prepare($sql2);
        $stmt2->execute([$nome, $codigo, $senha]);

        echo "<script>alert('Secretaria cadastrada com sucesso!'); window.location.href='listar_funcionarios.php';</script>";
    } catch (Exception $e) {
        echo "<script>alert('Erro: " . $e->getMessage() . "'); history.back();</script>";
    }
} else {
    echo "Acesso inválido.";
}
?>

