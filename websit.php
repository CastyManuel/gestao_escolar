<?php
// Conexão com o banco de dados
include 'conexao.php';

$conn = new mysqli($host, $user, $pass, $db);

// Verificar conexão
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

// Consulta SELECT
$sql = "SELECT * FROM cursos ORDER BY id DESC";
$result = $conn->query($sql);


?>


<!DOCTYPE html>@
<html lang="pt">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>EPTC - Centro de Formação</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet" />
  <!-- <script src="js/script.js" defer></script> -->
</head>
<body>

  <style>
 
/* RESET E VARIÁVEIS */
:root {
  --poppins: "Poppins", sans-serif;
  

  /* Tema claro */
  --primary-color: #f9f9f9;
  --secondary-color: #cfe8ff;
  --accent-color: #3c91e6;
  --text-color: #342e37;
  --gray: #aaaaaa;
  --radius: 12px;
  --font-main: var(--poppins);
  --transition: 0.3s ease;
  --background-color: #fff;
}

/* Tema escuro */
body.dark {
  --primary-color: #0f172a;
  --secondary-color: #1e293b;
  --accent-color: #f97316;
  --text-color: #f1f5f9;
  --gray: #94a3b8;
  --background-color: #060714;
}

/* ESTILOS GERAIS */
body {
  margin: 0;
  font-family: var(--font-main);
  background-color: var(--background-color);
  color: var(--text-color);
  line-height: 1.6;
  transition: background-color 0.3s ease, color 0.3s ease;
  overflow-x: hidden;
 
  padding: 0;
}

.container {
  max-width: 100%;
  margin: auto;
  padding: 0 15px;
}

/* HEADER */
.header {
  background-color: var(--primary-color);
  padding: 5px 0;
  position: sticky;
  top: 0;
  z-index: 1000;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.top-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.logo-area {
  display: flex;
  align-items: center;
  gap: 10px;
}

.logo-text {
  font-size: 1.5rem;
  font-weight: 800;
  color: var(--accent-color);
}

.logo-area img {
  width: 50px;
  height: 50px;
}

.menu-btn {
  display: none;
  font-size: 1.8rem;
  background: none;
  border: none;
  color: var(--text-color);
  cursor: pointer;
}

#theme-toggle {
  background: none;
  border: none;
  font-size: 1.4rem;
  cursor: pointer;
  color: var(--text-color);
  margin-left: 8px;
}

/* NAVBAR */
.navbar {
  display: flex;
  justify-content: center;
}

.navbar-list {
  list-style: none;
  padding: 0;
  margin: 0;
  display: flex;
  gap: 30px;
  flex-wrap: wrap;
}

.navbar-link {
  color: var(--text-color);
  text-decoration: none;
  font-weight: 600;
  position: relative;
  font-size: 1rem;
}

.navbar-link::after {
  content: '';
  display: block;
  width: 0;
  height: 2px;
  background: var(--accent-color);
  transition: width var(--transition);
  position: absolute;
  bottom: -6px;
  left: 0;
}

.navbar-link:hover::after {
  width: 100%;
}

/* HERO */
.hero {
  background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.8)), url('img/image1.jpg') center/cover no-repeat;
  text-align: center;
  padding: 10px 20px;
  color: var(--text-color);
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 20px;
}

.hero .container {
  display: flex;
  flex-direction: column;
  gap: 20px;
  width: 100%;
  max-width: 100%;
  padding: 0 20px;
}

.hero-content {
  flex: 1;
  text-align: center;
}

.hero-img {
  flex: 1;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}

.hero-img img {
  max-width: 100%;
  height: auto;
  margin-bottom: 10px;
}

.hero-title {
  font-size: 2.5rem;
  font-weight: 800;
  margin-bottom: 15px;
  color: var(--accent-color);
}

.hero-text {
  font-size: 1.1rem;
  max-width: 600px;
  margin: 0 auto 20px auto;
  color: var(--gray);
}

.highlight {
  margin-top: 15px;
  font-weight: 700;
  color: var(--accent-color);
}

.btn {
  display: inline-flex;
  align-items: center;
  background-color: var(--accent-color);
  color: white;
  padding: 10px 20px;
  border-radius: var(--radius);
  font-weight: 600;
  text-decoration: none;
  transition: background var(--transition);
  cursor: pointer;
  gap: 8px;
}

.btn:hover {
  background-color: #ea580c;
}

/* SEÇÕES GERAIS */
.section {
  padding: 80px 20px;
  background-color: var(--secondary-color);
}

.section:nth-of-type(even) {
  background-color: var(--primary-color);
}

.section-title {
  text-align: center;
  font-size: 2.5rem;
  color: var(--accent-color);
  margin-bottom: 20px;
}

.section-subtitle {
  text-align: center;
  font-size: 1.25rem;
  color: var(--gray);
  margin-bottom: 40px;
}
.benefits{
  fle
}

.grid,
.grid-list {
  display: grid;
  gap: 30px;
}

.grid {
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
}

.grid-list {
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
}

.features-list {
  list-style: disc;
  padding-left: 20px;
  color: var(--gray);
}

.benefit-card {
  background-color: var(--primary-color);
  padding: 10px;
  border-radius: var(--radius);
  text-align: center;
  color: var(--text-color);
  font-weight: 600;
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.25);
}

.cta-img img {
  width: 100%;
  height: 100%;
}

.benefit-card img {
  width: 100%;
  height: 90%;
}


.about-img img {
  width: 100%;
}

/* FOOTER */
.footer {
  background-color: var(--primary-color);
  color: var(--gray);
  padding: 60px 20px 30px;
}

.footer .grid {
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  margin-bottom: 30px;
}

.footer-title {
  color: var(--accent-color);
  margin-bottom: 15px;
  font-weight: 700;
  font-size: 1.2rem;
}

.footer a {
  color: var(--text-color);
  text-decoration: none;
  display: block;
  margin-bottom: 8px;
  transition: color var(--transition);
}

.footer a:hover {
  color: var(--accent-color);
}

.footer-copy {
  text-align: center;
  font-size: 0.875rem;
  color: #64748b;
  border-top: 1px solid #334155;
  padding-top: 15px;
  margin-top: 20px;
}

/* RESPONSIVO */
@media (max-width: 768px) {
  .navbar {
    display: none;
    flex-direction: column;
    align-items: center;
    background-color: var(--primary-color);
    width: 100%;
  }

  .hero-img {
    display: none;
  }

  .navbar.active {
    display: flex;
  }

  .navbar-list {
    flex-direction: column;
    gap: 20px;
  }

  .menu-btn {
    display: block;
  }

  .logo-text {
    font-size: 1.2rem;
  }

  .logo-area img {
    width: 45px;
    height: 45px;
  }

  #theme-toggle {
    font-size: 1.3rem;
  }

  .hero {
    flex-direction: row;
    padding: 40px 40px;
  }

  .hero .container {
    flex-direction: row;
  }

  .hero-content,
  .hero-img {
    flex: 1;
  }

  .hero-title {
    font-size: 2rem;
  }

  .hero-text {
    font-size: 1rem;
  }
}

@media (max-width: 480px) {
  .container {
    padding: 0 10px;
  }

  .navbar-list {
    gap: 15px;
  }

  .navbar-link {
    font-size: 0.95rem;
  }

  .logo-text {
    font-size: 1.1rem;
  }

  .hero-title {
    font-size: 1rem;
  }
}

@media (max-width: 360px) {
  .hero-title {
    font-size: 1.3rem;
  }
 
  .hero-text {
    font-size: 0.7rem;
  }
  .section-title{
    font-size: 1.8rem;
  }
  .btn {
    padding: 10px 20px;
  }
}

@media (max-width: 320px) {
  .navbar-list {
    gap: 10px;
  }
}

/* Adicione mais estilos conforme necessário */

  </style>
  <!-- Header -->
  <header class="header">
  <div class="container">
    <div class="top-bar">
      <div class="logo-area">
        <img src="img/icon.png" alt="EPTC Logo" width="60" height="60" />
        <h1 class="logo-text">EPTC</h1>
      </div>

      <button id="menu-toggle" class="menu-btn">☰</button>
      <button id="theme-toggle">🌙</button>
    </div>

    <nav class="navbar" id="navbar">
      <ul class="navbar-list">
        <li><a href="#home" class="navbar-link">Início</a></li>
        <li><a href="#about" class="navbar-link">Sobre</a></li>
        <li><a href="#benefits" class="navbar-link">Benefícios</a></li>
        <li><a href="#courses" class="navbar-link">Cursos</a></li>
        <li><a href="#services" class="navbar-link">Serviços</a></li>
        <li><a href="#contact" class="navbar-link">Contacto</a></li>
      </ul>
    </nav>
  </div>
</header>

<!-- Hero Section -->
<section class="hero" id="home">
  <div class="container">
    <div class="hero-content">
      <h2 class="hero-title">Escolha o curso ideal para você</h2>
      <p class="hero-text">
        Estamos focados no seu desenvolvimento intelectual. Garanta sua vaga e transforme sua carreira com nossos cursos técnicos e profissionais.
      </p>
      <a href="pre_inscricao.php" class="btn">Inscrever-se Já</a>
    </div>
    <div class="hero-img">
      <img src="img/icon.png" alt="Imagem Hero" />
      <p class="highlight">Inscrição grátis até 24 de Maio! 🚀</p>
    </div>
  </div>
</section>

  <!-- Sobre Nós -->
  <section class="section" id="about">
    <div class="container grid">
      <div class="about-img">
        <img src="img/img3.jpg" alt="Sobre Nós" />
      </div>
      <div class="about-content">
        <h2 class="section-title">Quem Somos</h2>
        <p>
          A EPTC é uma instituição de ensino focada no futuro, inovação e formação profissional. Temos uma equipa de instrutores qualificados e diversas áreas de formação.
        </p>
        <ul class="features-list">
          <li>Instrutores com experiência de mercado</li>
          <li>Certificação reconhecida</li>
          <li>Aulas práticas e teóricas</li>
          <li>Ambiente acolhedor e profissional</li>
        </ul>
      </div>
    </div>
  </section>

  <!-- Benefícios -->
  <section class="section" id="benefits">
    <div class="container">
      <h2 class="section-title">Por que aprender conosco?</h2>
      <p class="section-subtitle">Conheça os benefícios exclusivos de estudar na EPTC</p>
      <div class="grid-list">
        <div class="benefit-card">Infraestrutura moderna</div>
        <div class="benefit-card">Flexibilidade de horários</div>
        <div class="benefit-card">Apoio individual ao aluno</div>
        <div class="benefit-card">Parcerias com empresas</div>
      </div>
    </div>
  </section>

   <!-- Cursos -->
   <section class="section" id="courses">
    <div class="container">
      <h2 class="section-title">Nossos Cursos</h2>
      <p class="section-subtitle">Cursos técnicos  e profissionais para todos os níveis</p>
      <div class="grid-list">
        <?php if ($result->num_rows > 0) {
            $contador = 0;
            while ($row = $result->fetch_assoc()) {
                if ($contador > 0 && $contador % 10 === 0) {
                    echo '</div><div class="grid-list">';
                }
                echo '<div class="benefit-card">';
                echo '<img src="'.$row['imagem'].'" alt="Imagem do Curso" />';
                echo '  <a href="pre_inscricao.php" class="btn">Inscrever-se Já</a>';
                // echo '<p>' . $row['descricao'] . '</p>';
                echo '</div>';
                $contador++;
            }
        } else {
            echo "<p>Nenhum curso encontrado.</p>";
        } ?>
      </div>
    </div>
  </section>

  <!-- Serviços -->
  <section class="section" id="services">
    <div class="container grid">
      <div class="cta-content">
        <h2 class="section-title">Nossos Serviços</h2>
        <p>
          Oferecemos além dos cursos: consultoria, orientação profissional, eventos, workshops e muito mais para o teu crescimento.
        </p>
        <a href="tel:+258877642199" class="btn">Fale Connosco</a>
      </div>
      <div class="cta-img">
        <img src="img/img2.jpg" alt="Serviços EPTC" />
      </div>
    </div>
  </section>

  <!-- Contacto / Newsletter -->
  <section class="section" id="contact">
    <div class="container">
      <h2 class="section-title">Entre em contacto</h2>
      <p class="section-subtitle">Preencha com seu número e entraremos em contacto</p>
      <form action="https://eptc_contacto.php" method="POST" class="newsletter-form">
        <input type="tel" name="phone_number" placeholder="Seu número de telefone" required />
        <button type="submit" class="btn">Contactar</button>
      </form>
    </div>
  </section>

  <!-- Rodapé -->
  <footer class="footer">
    <div class="container grid">
      <div>
        <h3 class="footer-title">EPTC</h3>
        <p>Centro de Formação Profissional e Técnica.</p>
      </div>
      <div>
        <h3 class="footer-title">Links Rápidos</h3>
        <ul>
          <li><a href="#about">Sobre</a></li>
          <li><a href="#courses">Cursos</a></li>
          <li><a href="#services">Serviços</a></li>
          <li><a href="#contact">Contacto</a></li>
        </ul>
      </div>
      <div>
        <h3 class="footer-title">Contacto</h3>
        <p>Telefone: <a href="tel:+258877642199">+258 87 764 2199</a></p>
        <p>Email: eptc@instituto.edu.mz</p>
      </div>
    </div>
    <p class="footer-copy">© 2025 EPTC. Todos os direitos reservados.</p>
  </footer>



  <script src="alunos.js"></script>
</body>
</html>
