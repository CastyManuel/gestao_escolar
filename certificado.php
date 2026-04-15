<?php
$aluno_id = $_GET['id'];
 $pdo = new PDO(
     "mysql:host=localhost;dbname=u411708895_mca_academy", "u411708895_mca_academy", "MCAAcademy010498"
    , [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

// 1. Verificar se aluno está elegível
$sqlCheck = " 
SELECT a.nome, p.resultado_final, a.pagamento_confirmado,
       a.data_inicio, c.duracao,
       DATE_ADD(a.data_inicio, INTERVAL CAST(SUBSTRING_INDEX(c.duracao, ' ', 1) AS UNSIGNED) MONTH) AS data_fim,
       CURDATE() AS hoje
FROM pauta p
JOIN alunos a ON a.id = p.aluno_id
JOIN cursos c ON c.id = a.curso_id
WHERE a.id = :id
";

$stmt = $pdo->prepare($sqlCheck);
$stmt->execute(['id' => $aluno_id]);
$alunoCheck = $stmt->fetch(PDO::FETCH_ASSOC);

// Validação de elegibilidade
if (
  !$alunoCheck ||
  $alunoCheck['resultado_final'] !== 'Aprovado' ||
  !$alunoCheck['pagamento_confirmado'] ||
  $alunoCheck['data_fim'] > $alunoCheck['hoje']
) {
  die("❌ Este aluno ainda não está elegível para o certificado.");
}

// 2. Buscar nome do aluno, curso e nota final
$sql = "SELECT a.nome AS aluno, c.nome AS curso, p.nota_final
        FROM pauta p
        JOIN alunos a ON a.id = p.aluno_id
        JOIN cursos c ON c.id = a.curso_id
        WHERE a.id = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $aluno_id]);
$dados = $stmt->fetch();

// Função para transformar nota em extenso
function extenso($valor) {
    $valores = [  
        10 => 'Dez', 11 => 'Onze', 12 => 'Doze', 13 => 'Treze', 14 => 'Catorze',
        15 => 'Quinze', 16 => 'Dezesseis', 17 => 'Dezessete', 18 => 'Dezoito', 19 => 'Dezenove', 20 => 'Vinte'
    ];
    return isset($valores[$valor]) ? $valores[$valor] : $valor;
}


// Extrai os dados retornados do banco
$inicio = new DateTime($alunoCheck['data_inicio']);
$fim = new DateTime($alunoCheck['data_fim']);

// Função para nome do mês em português
function mesPorExtenso($mes) {
    $meses = [
        1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril',
        5 => 'Maio', 6 => 'Junho', 7 => 'Julho', 8 => 'Agosto',
        9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro'
    ];
    return $meses[(int)$mes];
}

// Monta os nomes dos meses e o ano final
$mes_inicio = mesPorExtenso($inicio->format('n'));
$mes_fim = mesPorExtenso($fim->format('n'));
$ano = $fim->format('Y');

// Exemplo de uso na frase do certificado:
$periodo = "no período de $mes_inicio à $mes_fim de $ano";
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Certificado</title>
  <style>
body {
  margin: 10px;
  padding: 0;
  font-family: "Poppins", sans-serif;
  
    justify-self: center;
    align-items: center;
}

.certificado {
  position: relative;
  width: 1123px;
  height: 794px;
  background-image: url('certificado_image.png'); /* Substitua com sua imagem real */
  background-size: cover;
  background-repeat: no-repeat;
  padding: 60px 80px;
  box-sizing: border-box;
}

.texto {
  position: absolute;
  padding: auto;
  top: 230px;
  left: 180px;
  width: calc(100% - 300px); /* 180px esquerda + 120px direita */
  text-align: justify; /* <-- Agora justificado */
  color: #000;
  padding: 10px;
  box-sizing: border-box;
}

.texto h1 {
  font-size: 32px;
  margin: 0;
  text-align: center;
}

.texto h2 {
  font-size: 24px;
  margin: 15px 0;
  color: #0b2e59;
  text-align: center;
}

.texto p {
  font-size: 1.3rem;
  line-height: 1.6;
  margin: 20px 0;
  word-break: break-word;
}

.nome{
 color: #0c2b48;
  font-size: 1.6rem;
}
.nota{
  color: #0c2b48;
  font-size: 1.4rem;
}
.certificado-num {
  position: absolute;
  bottom: 40px;
  left: 80px;
  font-size: 14px;
}
button:hover {
  background-color: #10557c;
  transform: scale(1.03);
}



  </style>
</head>
<body>
<div id="carregamento" style="
  position: fixed;
  top: 0; left: 0;
  width: 100vw;
  height: 100vh;
  background: rgba(255, 255, 255, 0.99);
  z-index: 9999;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  font-family: 'Poppins', sans-serif;
  transition: opacity 1s ease;
">
  <p style="font-size: 1.4rem; color: #0c2b48;">⏳ Aguarda estamos a preparar tudo pra te...</p>
  <p id="quase" style="font-size: 1.2rem; color: #0c2b48; display: none;">⚠️ Está quase pronto...</p>
  <p id="paciencia" style="font-size: 1.1rem; color: #b30000; display: none;">😅 Paciência por favor...</p>
  <div style="width: 80%; background: #ccc; border-radius: 8px; margin-top: 20px;">
    <div id="barra" style="
      width: 0%;
      height: 25px;
      background: #0c2b48;
      border-radius: 8px;
      transition: width 0.3s ease;
    "></div>
  </div>
  <p id="percentual" style="margin-top: 10px; font-weight: bold; color: #333;">0%</p>
</div>




  <div style="text-align: center; margin-top: 40px;">
    <h1 style="font-family: 'Poppins', sans-serif; font-size: 28px; color: #0c2b48;">
      Parabéns, <?= htmlspecialchars($dados['aluno']) ?>!
    </h1>
    <p style="font-size: 18px; color: #444; font-family: 'Poppins', sans-serif; max-width: 800px; margin: 10px auto;">
      Por ter concluído com êxito a sua formação, estamos imensamente felizes por tudo. <br>
      Gratos somos! Abaixo está o seu certificado: 
    </p>

<button onclick="window.location.href='index.php'" style="
  background-color: #ccc;
  color: #333;
  padding: 10px 20px;
  font-size: 16px;
  font-family: 'Poppins', sans-serif;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  box-shadow: 0 3px 8px rgba(0, 0, 0, 0.2);
  transition: background-color 0.3s, transform 0.2s;
">
  ⬅️ Voltar
</button>


<button onclick="gerarPDF()" style="
  background-color: #0c2b48;
  color: #fff;
  padding: 12px 24px;
  font-size: 16px;
  font-family: 'Poppins', sans-serif;
  border: none;
  border-radius: 8px;
  cursor: pointer;
 margin-bottom: 10px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  transition: background-color 0.3s, transform 0.2s;
">
  📄 Baixar Certificado
</button>


  </div>
  <div class="certificado">
    <div class="texto">
      
   <p> 
  Certificamos que, <strong class="nome"><?= htmlspecialchars($dados['aluno']) ?></strong>
  frequentou o curso de <strong><?= htmlspecialchars($dados['curso']) ?></strong>,
  XIV edição, tendo sido aprovado com a classificação final de
  <strong class="nota"><?= $dados['nota_final'] ?> (<?= extenso((int)$dados['nota_final']) ?>)</strong> Valores,
  <?= $periodo ?>.
</p>
    </div>

    <div class="certificado-num"> <?= 1000 + $aluno_id ?></div>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js"></script>
  <script>
    function gerarPDF() {
      const certificado = document.querySelector(".certificado");
    html2pdf(certificado, {
  margin: 0,
  filename: 'certificado.pdf',
  image: { type: 'jpeg', quality: 1 },
  html2canvas: { scale: 4 },
  jsPDF: { unit: 'pt', format: 'a4', orientation: 'landscape' }
});

    }



document.addEventListener("DOMContentLoaded", function () {
  const barra = document.getElementById("barra");
  const porcentagem = document.getElementById("percentual");
  const divLoading = document.getElementById("carregamento");
  const quaseMsg = document.getElementById("quase");
  const pacienciaMsg = document.getElementById("paciencia");

  let progresso = 0;
  let tempoMaximo = 0;

  const intervalo = setInterval(() => {
    progresso += 1;
    tempoMaximo += 1;

    barra.style.width = progresso + "%";
    porcentagem.textContent = progresso + "%";

    if (progresso === 80) {
      quaseMsg.style.display = "block";
    }

    if (tempoMaximo > 15) {
      pacienciaMsg.style.display = "block";
    }

    if (progresso >= 100) {
      clearInterval(intervalo);
      divLoading.style.opacity = 0;
      setTimeout(() => {
        divLoading.style.display = "none";
      }, 1000);
    }
  }, 100); // 100ms x 100 = 10 segundos
});


  </script>

  <!-- Botão para baixar PDF -->
  

</body>
</html>
