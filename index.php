<?php
session_start();

if (!isset($_SESSION['usuario_id']) || 
    $_SESSION['tipo'] !== 'admin' || 
    !isset($_SESSION['admin_autenticado'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
      <link rel="icon" href="img/icon.png" type="image/png.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
 
    <title>Admin Panel | MCA</title>
    <link rel="stylesheet" href="styles.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  
<style>
  /* Created by Tivotal */

  /* Google Fonts(Poppins & Lato) */
  @import url("https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Poppins:wght@400;500;600;700&display=swap");

  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    list-style: none;
    text-decoration: none;
    transition: 0.3s linear;

  }

  :root {
    --poppins: "Poppins", sans-serif;
    --lato: "Poppins", sans-serif;

    --light: #f9f9f9;
    /* --blue: #3c91e6; */
    --blue:#12162b;
    
    --light-blue: #cfe8ff;
    --grey: #eee;
    --dark-grey: #aaaaaa;
    --dark: #342e37;
    --red: #db504a;
    --yellow: #ffce26;
    --light-yellow: #fff2c6;
    --orange:#8c281a;
    --light-orange: #ffe0d3;
    --card:#f9f9f9;
  }

 

  html {
    overflow-x: hidden;
  }

  body {
    background: var(--grey);
    overflow-x: hidden;
  }

  body.dark {
    --light: #0c0c1e;
    --grey: #060714;
    --dark: #fbfbfb;
    --blue:#f86008;
    --orange: #0c2b48;
    --card:#0c2b48;
    /* --bl:#f86008;
    --bvv:; */

  }
/* Overlay */
#loader-overlay {
  position: fixed;
  inset: 0;
  background: rgba(10, 20, 40, 0.75);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 9999;
  opacity: 0;
  pointer-events: none;
  transition: opacity 0.4s ease;
}

/* Mostrar */
#loader-overlay.show {
  opacity: 1;
  pointer-events: all;
}

/* Card 200x200 */
.loader-card {
  width: 200px;
  height: 200px;
  background: #12162b;
  border-radius: 18px;
  text-align: center;
  color: white;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  transform: scale(0.85);
  animation: popIn 0.4s ease forwards;
}

@keyframes popIn {
  to { transform: scale(1); }
}

/* SVG */
.progress-ring circle {
  fill: none;
  stroke-width: 10;
}

.progress-ring .bg {
  stroke: rgba(255,255,255,0.15);
}

.progress-ring .progress {
  stroke: #f4c430;
  stroke-linecap: round;
  stroke-dasharray: 377;
  stroke-dashoffset: 377;
  transition: stroke-dashoffset 0.15s linear;
}

/* Percentagem */
.percent-text {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  font-size: 26px;
  font-weight: bold;
  color: #f4c430;
}

/* Texto */
.loader-card p {
  margin-top: 10px;
  font-size: 14px;
  opacity: 0.8;
}


  
  .success-box {
    position: fixed;
    top: 30px;
    right: 30px;
    background-color: #e0ffe4;
    border-left: 5px solid #28a745;
    padding: 15px 20px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: Arial, sans-serif;
    z-index: 9999;
    opacity: 0;
    transform: translateY(-20px);
    transition: all 0.4s ease;
  }
  
  .success-box.show {
    opacity: 1;
    transform: translateY(0);
  }
  
  .success-icon i {
    color: #28a745;
    font-size: 1.5rem;
    animation: pop 0.4s ease-out;
  }
  
  .success-message {
    font-size: 0.95rem;
    color: #155724;
  }
  
  @keyframes pop {
    0% { transform: scale(0.5); opacity: 0; }
    100% { transform: scale(1); opacity: 1; }
  }
  

  .sidebar {
    position: fixed;
    top: 0;
    left: 0;
    background: var(--light);
    height: 100%;
    width: 280px;
    z-index: 2000;
    font-family: var(--lato);
    transition: 0.3s ease;
    overflow-x: hidden;
    scrollbar-width: none;
  }

  .sidebar.hide {
    width: 60px;
  }

  .sidebar::-webkit-scrollbar {
    display: none;
  }

  .sidebar .logo {
    font-size: 24px;
    font-weight: 700;
    height: 56px;
    display: flex;
    align-items: center;
    color: var(--blue);
    position: sticky;
    top: 0;
    left: 0;
    background: var(--light);
    z-index: 500;
    padding-bottom: 20px;
    box-sizing: content-box;
    
  }

  .sidebar .logo i {
    min-width: 60px;
    display: flex;
    justify-content: center;
  }

 .sidebar .logo img{
  width: 50px;
  height: 50px;
  margin-top: 5px;
 }
  .sidebar .side-menu {
    width: 100%;
    margin-top: 48px;
  }

  .sidebar .side-menu li {
    height: 48px;
    margin-left: 6px;
    background: transparent;
    border-radius: 48px 0 0 48px;
    padding: 4px;
  }

  .sidebar .side-menu li.active {
    position: relative;
    background: var(--grey);
  }

  .sidebar .side-menu li.active::before {
    content: "";
    position: absolute;
    height: 40px;
    width: 40px;
    border-radius: 50%;
    right: 0;
    top: -40px;
    z-index: -1;
    box-shadow: 20px 20px 0 var(--grey);
  }

  .sidebar .side-menu li.active::after {
    content: "";
    position: absolute;
    height: 40px;
    width: 40px;
    border-radius: 50%;
    right: 0;
    bottom: -40px;
    z-index: -1;
    box-shadow: 20px -20px 0 var(--grey);
  }

  .sidebar .side-menu li a {
    height: 100%;
    width: 100%;
    background: var(--light);
    display: flex;
    align-items: center;
    border-radius: 48px;
    font-size: 16px;
    color: var(--dark);
    white-space: nowrap;
    overflow-x: hidden;
  }

  .sidebar.hide .side-menu li a {
    width: calc(48px - (4px * 2));
    transition: 0.3s ease;
  }

  .sidebar .side-menu li.active a {
    color: var(--blue);
  }

  .sidebar .side-menu.top li a:hover {
    color: var(--blue);
  }

  .sidebar .side-menu li a.logout {
    color: var(--red);
  }

  .sidebar .side-menu li a i {
    min-width: calc(60px - ((4px + 6px) * 2));
    display: flex;
    justify-content: center;
  }

  .content {
    position: relative;
    width: calc(100% - 280px);
    left: 280px;
    transition: 0.3s ease;
  }

  .sidebar.hide ~ .content {
    width: calc(100% - 60px);
    left: 60px;
  }

  .content nav {
    height: 56px;
    background: var(--light);
    padding: 0 24px;
    display: flex;
    align-items: center;
    gap: 24px;
    font-family: var(--lato);
    position: sticky;
    top: 0;
    left: 0;
    z-index: 1000;
  }

  .content nav::before {
    content: "";
    position: absolute;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    left: 0;
    bottom: -40px;
    box-shadow: -20px -20px 0 var(--light);
  }

  .content nav a {
    color: var(--dark);
  }

  .content nav .fa-bars {
    cursor: pointer;
    color: var(--dark);
  }

  .content nav .nav-link {
    font-size: 16px;
    transition: 0.3s ease;
  }

  .content nav .nav-link:hover {
    color: var(--blue);
  }

  .content nav form {
    max-width: 400px;
    width: 400px;
    margin-right: auto;
  }

  .content nav form .form-input {
    display: flex;
    align-items: center;
    height: 36px;
  }

  .content nav form .form-input input {
      flex-grow: 1;
      padding: 0 16px;
      height: 100%;
      border: none;
      background: var(--grey);
      border-radius: 36px 0 0 36px;
      outline: none;
      width: 100%;
      color: var(--dark);
  }

  .content nav form .form-input button {
    width: 36px;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--blue);
    color: var(--light);
    font-size: 18px;
    border: none;
    outline: none;
    border-radius: 0 36px 36px 0;
    cursor: pointer;
  }

  .content nav .switch-mode {
    display: block;
    min-width: 50px;
    height: 25px;
    border-radius: 25px;
    background: var(--grey);
    cursor: pointer;
    position: relative;
  }

  .content nav .switch-mode::before {
    content: "";
    position: absolute;
    top: 2px;
    left: 2px;
    bottom: 2px;
    width: calc(25px - 4px);
    background: var(--blue);
    border-radius: 50%;
    transition: 0.3s ease;
  
  }

  .content nav #switch-mode:checked + .switch-mode::before {
    left: calc(100% - (25px - 4px) - 2px);
  }

  .content nav .notification {
    font-size: 20px;
    position: relative;
    cursor: pointer;
  }

  .content nav .notification .num {
    position: absolute;
    top: -6px;
    right: -6px;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    border: 2px solid var(--light);
    background: var(--red);
    color: var(--light);
    font-weight: 700;
    font-size: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .notificacao-conteudo h3 {
    margin-bottom: 10px;
    font-size: 18px;
  }
  
  .notificacao-conteudo ul {
    list-style: none;
    padding: 0;
    margin: 0;
    width: 100%;
  }

  .notificacao-conteudo ul li {
    padding: 10px;
    border-bottom: 1px solid #ddd;
    cursor: pointer;
    transition: background 0.3s;
  }
  
  .notificacao-conteudo ul li:hover {
    background: #f9f9f9;
  }
  
  #detalheNotificacao h4 {
    margin-bottom: 5px;
    font-size: 16px;
  }
  
  #detalheNotificacao p {
    font-size: 14px;
    color: #333;
  }


  .notificacao-central {
    position: fixed;
    top: 20%;
    left: 50%;
    transform: translateX(-50%);
    width: 50%;
    max-height: 60vh;
    background: var(--light);
    box-shadow: 0 0 10px rgba(0,0,0,0.3);
    padding: 20px;
    z-index: 999;
    overflow-y: auto;
    border-radius: 10px;
  }
  


  
  .notificacao-central li.nao-lida {
    font-weight: bold;
    position: relative;
  }
  
  .notificacao-central li.nao-lida::before {
    content: '';
    width: 8px;
    height: 8px;
    background: red;
    border-radius: 50%;
    position: absolute;
    left: 5px;
    top: 15px;
  }
  
  .notificacao-central li {
    width: 100%;
  }
  
  #detalheNotificacao {
    display: none;
    margin-top: 20px;
    padding: 10px;
    border-top: 1px solid #ccc;
  }
  
  #detalheNotificacao button {
    margin-top: 10px;
  }
  

  .content nav .profile img {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    object-fit: cover;
  }

  .content main {
    width: 100%;
    padding: 36px 24px;
    font-family: var(--poppins);
    max-height: calc(100vh - 56px);
    overflow-y: auto;
  }

  .content main .head-title {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
  }

  .content main .head-title .left h1 {
    font-size: 36px;
    font-weight: 600;
    margin-bottom: 10px;
    color: var(--dark);
  }

  .content main .head-title .left .breadcrumb {
    display: flex;
    align-items: center;
    gap: 16px;
  }

  .content main .head-title .left .breadcrumb i {
    color: var(--dark);
  }

  .content main .head-title .left .breadcrumb li a {
    color: var(--dark-grey);
    pointer-events: none;
  }

  .content main .head-title .left .breadcrumb li a.active {
    color: var(--blue);
    pointer-events: unset;
  }

  .content main .head-title .download-btn {
    height: 36px;
    padding: 0 16px;
    border-radius: 36px;
    background: var(--blue);
    color: var(--light);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    font-weight: 500;
  }

  .content main .box-info {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 24px;
    margin-top: 36px;
  }

  .content main .box-info li {
    padding: 24px;
    background: var(--light);
    border-radius: 20px;
    display: flex;
    align-items: center;
    gap: 24px;
  }

  .content main .box-info li i {
    width: 80px;
    height: 80px;
    border-radius: 10px;
    font-size: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .content main .box-info li:nth-child(1) i {
    background: var(--light-orange);
    color: var(--orange);
  }

  .content main .box-info li:nth-child(2) i {
    background: var(--light-blue);
    color: var(--blue);
  }

  .content main .box-info li:nth-child(3) i {
    background: var(--light-yellow);
    color: var(--yellow);
  }

  .content main .box-info li .text h3 {
    font-size: 24px;
    font-weight: 600;
    color: var(--dark);
  }

  .content main .box-info li .text p {
    color: var(--dark);
  }

  .content main .table-data {
    display: flex;
    flex-wrap: wrap;
    gap: 24px;
    margin-top: 24px;
    width: 100%;
    color: var(--dark);
  }

  .content main .table-data > div {
    border-radius: 20px;
    background: var(--light);
    padding: 24px;
    overflow-x: auto;
  }

  .content main .table-data .head {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 24px;
  }

  .content main .table-data .head h3 {
    margin-right: auto;
    font-size: 24px;
    font-weight: 600;
  }

  .content main .table-data .head i {
    cursor: pointer;
  }

  .content main .table-data .order {
    flex-grow: 1;
    flex-basis: 500px;
  }

  .content main .table-data .order table {
    width: 100%;
    border-collapse: collapse;
  }

  .content main .table-data .order table th {
    padding-bottom: 12px;
    font-size: 13px;
    text-align: left;
    border-bottom: 1px solid var(--grey);
  }

  .content main .table-data .order table td {
    padding: 16px 0;
  }

  .content main .table-data .order table td:first-child {
    display: flex;
    align-items: center;
    gap: 12px;
    padding-left: 6px;
  }

  .content main .table-data .order table td img {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    object-fit: cover;
  }

  .content main .table-data .order table tr:hover {
    background: var(--grey);
  }

  .content main .table-data .order table tr td .status {
    font-size: 10px;
    padding: 6px 16px;
    color: var(--light);
    border-radius: 20px;
    font-weight: 700;
  }

  .content main .table-data .order table tr td .status.pending {
    background: var(--orange);
  }

  .content main .table-data .order table tr td .status.process {
    background: var(--yellow);
  }

  .content main .table-data .order table tr td .status.complete {
    background: var(--blue);
  }

  .content main .todo {
    flex-grow: 1;
    flex-basis: 300px;
  }

  .content main .todo .todo-list {
    width: 100%;
  }

  .content main .todo .todo-list li {
    width: 100%;
    margin-bottom: 16px;
    background: var(--grey);
    border-radius: 10px;
    padding: 14px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .content main .todo .todo-list li i {
    cursor: pointer;
  }

  .content main .todo .todo-list li.completed {
    border-left: 10px solid var(--blue);
  }

  .content main .todo .todo-list li.not-completed {
    border-left: 10px solid var(--orange);
  }

  .content main .todo .todo-list li:last-child {
    margin-bottom: 0;
  }

  ::-webkit-scrollbar {
    width: 0.5rem;
    height: 0.5rem;
  }

  ::-webkit-scrollbar-track {
    background: #d9d9d9;
  }

  ::-webkit-scrollbar-thumb {
    background: var(--blue);
    border-radius: 5rem;
  }

  .status-dot {
    display: inline-block;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    margin-right: -48px;
    margin-top: 20px;
    
  }
  
  .status-dot.online {
    height: 10px;
    width: 10px;
    background-color: green;
    border-radius: 50%;
    display: inline-block;
    margin-left: 5px;
  }
  
  .status-dot.offline {
    height: 10px;
    width: 10px;
    background-color: red;
    border-radius: 50%;
    display: inline-block;
    margin-left: 5px;
  }
  
  .on {
    color: green;
    font-weight: bold;
  }
  
  .of {
    color: red;
    font-weight: bold;
  }
  
  
/* cursos  */
/* FORMULÁRIO FIXO */
.form-curso-overlay {
  position: fixed;
  top: 60px;
  left: 50%;
  transform: translateX(-50%);
  background: var(--light);
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
  width: 90%;
  max-width: 500px;
  z-index: 999;
  display: none; /* Começa escondido */
}

.form-curso-overlay input,
.form-curso-overlay textarea,
.form-curso-overlay button {
  width: 100%;
  margin-bottom: 12px;
  padding: 10px;
  border: 1px solid var(--dark-grey);
  border-radius: 8px;
  font-family: var(--lato);
  outline: none;
  background: #fff;
  box-sizing: border-box;
}

.form-curso-overlay input:focus,
.form-curso-overlay textarea:focus {
  border-color: var(--blue);
}

.form-curso-overlay button {
  background: var(--blue);
  color: white;
  font-weight: bold;
  cursor: pointer;
  border: none;
  transition: background 0.3s;
}

.form-curso-overlay button:hover {
  background: var(--blue);
}

/* BARRA DE PESQUISA + BOTÃO "+" */
.header-extensao {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 25px;
  margin-bottom: 15px;
  gap: 10px;
}

.pesquisa-extensao {
  flex: 1;
  padding: 10px 15px;
  border: 1px solid var(--dark-grey);
  border-radius: 8px;
  font-family: var(--lato);
  outline: none;
}

.btn-add {
  padding: 10px 16px;
  background: var(--orange);
  color: #fff;
  border: none;
  border-radius: 8px;
  font-weight: bold;
  cursor: pointer;
  font-family: var(--poppins);
  transition: background 0.3s;
}

.btn-add:hover {
  background: var(--orange);
}

/* LISTA DE CURSOS - FLEX COM WRAP */
.lista-cursos {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
  margin-top: 20px;
}

/* CARD DO CURSO */
.card-curso {
  background: var(--light);
  border-radius: 10px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  padding: 10px;
  text-align: center;
  transition: transform 0.3s ease;
  width: 250px;        /* largura fixa para o card */
  flex: 0 0 auto;      /* impede que o card encolha */
}

.card-curso:hover {
  transform: scale(1.03);
}

.card-curso img {
  width: 100%;               /* ocupa toda a largura do card */
  height: 300px;             /* altura fixa */
  object-fit: contain;       /* mostra a imagem inteira, sem cortar */
  border-radius: 8px;
  margin-bottom: 10px;
  background: #f4f4f4;       /* cor de fundo para imagens com fundo transparente */
}

.card-curso h3 {
  margin: 10px 0 4px;
  font-size: 18px;
}

.card-curso small {
  color: #555;
  font-size: 14px;
}

.btns {
  margin-top: 10px;
  display: flex;
  justify-content: space-between;
}

.btn-editar {
  background: var(--blue);
  color: white;
  border: none;
  padding: 6px 10px;
  border-radius: 5px;
  cursor: pointer;
}

.btn-eliminar {
  background: var(--red);
  color: white;
  border: none;
  padding: 6px 10px;
  border-radius: 5px;
  cursor: pointer;
}

/* FIM - CARD DO CURSO */



/* inicio messagens  */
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

.lista-mensagens {
  list-style: none;
  padding: 0;
}

.lista-mensagens li {
  background: var(--light);
  margin-bottom: 10px;
  padding: 15px;
  border-radius: 8px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

.remetente-info {
  font-size: 14px;
  color: var(--dark-grey);
  display: flex;
  justify-content: space-between;
}

.mensagem-conteudo {
  margin-top: 10px;
  font-size: 15px;
}

.botoes {
  margin-top: 10px;
  border: none;
  width: auto;
  height: 40px;
  background-color: var(--blue);
  padding: 10px;
  border-radius: 20px;
  cursor: pointer;
  color: var(--light);
}

.btn-excluir, .btn-responder {
  background: none;
  border: none;
  font-size: 18px;
  cursor: pointer;
  margin-right: 10px;
}

.btn-excluir:hover {
  color: var(--red);
}

.btn-responder:hover {
  color: var(--blue);
}

.sem-mensagens {
  text-align: center;
  padding: 20px;
  color: var(--dark-grey);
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
}

.form-envio textarea {
  width: 100%;
  height: 100px;
  margin-bottom: 10px;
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
}

.form-envio textarea {
  resize: none;
  min-height: 120px;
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
/* fim messagens */


/* extencao */
.header-extensao {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 20px;
  flex-wrap: wrap;
  gap: 10px;
}

.pesquisa-extensao {
  padding: 8px 12px;
  border: 1px solid #ccc;
  border-radius: 6px;
  min-width: 250px;
}

.btn-add {
  background-color: var(--blue);
  color: white;
  padding: 10px 16px;
  border-radius: 6px;
  cursor: pointer;
  border: none;
  white-space: nowrap;
}



#form-extensao {
  position: fixed;
  top: 100px;
  left: 50%;
  transform: translateX(-50%);
  z-index: 1000;
  background: var(--light);
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 8px 16px rgba(0,0,0,0.3);
  display: none;
  width: 90%;
  max-width: 600px;
}

#btn-fechar-form {
  float: right;
  background-color: crimson;
  color: white;
  padding: 6px 12px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}

.extensao-container {
  display: flex;
  flex-wrap: wrap;
  gap: 16px;
  margin-top: 20px;
}

.card-extensao {
  background: #f4f4f4;
  border-radius: 12px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  width: 260px;
  padding: 16px;
  position: relative;
  transition: transform 0.3s ease;
}

.card-extensao:hover {
  transform: scale(1.05);
}

.card-extensao img {
  width: 100%;
  height: 120px;
  object-fit: cover;
  border-radius: 8px;
}

.card-extensao h3 {
  margin: 10px 0 4px;
}

.card-extensao small {
  color: gray;
}

.btns {
  display: flex;
  justify-content: space-between;
  margin-top: 10px;
}

.btns button {
  padding: 6px 10px;
  border: none;
  cursor: pointer;
  border-radius: 6px;
}


  /* Estilo para os inputs e botão do formulário */
  #form-extensao input[type="text"],
  #form-extensao select,
  #form-extensao button[type="submit"] {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
    margin-bottom: 12px;
    outline: none;
    font-size: 14px;
    box-sizing: border-box;
  }

  #form-extensao input:focus,
  #form-extensao select:focus {
    border-color: #198754;
    box-shadow: 0 0 5px rgba(25, 135, 84, 0.4);
  }

  #form-extensao button[type="submit"] {
    background-color: #198754;
    color: white;
    font-weight: bold;
    border: none;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }

  #form-extensao button[type="submit"]:hover {
    background-color: #146c43;
  }

  /* Estilo dos cursos em grade com checkboxes */
  .cursos-container {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    border: 1px solid #ccc;
    border-radius: 10px;
    padding: 12px;
    background: #fafafa;
    max-height: 220px;
    overflow-y: auto;
  }

  .curso-checkbox {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 8px 12px;
    display: flex;
    align-items: center;
    gap: 6px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    cursor: pointer;
    transition: all 0.2s ease;
    flex: 1 1 calc(50% - 20px); /* ajusta duas por linha, depois quebra */
  }

  .curso-checkbox input {
    accent-color: #198754;
    cursor: pointer;
  }


  .curso-checkbox:hover {
    background-color: #f1fdf5;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
  }

  /* Remove outlines e bordas agressivas */
  input, button {
    outline: none;
  }


/* fim */

/* inicio analitics */

.analytics-section h2 {
  text-align: center;
  margin-bottom: 30px;
}

.cards-container {
  display: flex;
  gap: 20px;
  justify-content: center;
  flex-wrap: wrap;
  margin-bottom: 40px;
}

.stat-card {
  flex: 1;
  min-width: 220px;
  max-width: 250px;
  padding: 20px;
  border-radius: 15px;
  color: white;
  font-size: 20px;
  transition: transform 0.3s;
  text-align: center;
}

.stat-card:hover {
  transform: translateY(-5px);
}

.green { background-color: #28a745; }
.blue { background-color: #3c91e6; }
.red { background-color: #db504a; }

.charts-wrapper {
  display: flex;
  flex-direction: column;
  gap: 40px;
}

.chart-duo {
  display: flex;
  gap: 30px;
  justify-content: center;
}

.chart-duo canvas {
  width: 100%;
  max-width: 500px;
  height: 100px;
  background-color: var(--light-blue);
  padding: 10px;
  border-radius: 12px;
}

.chart-full canvas {
  width: 100%;
  max-width: 100%;
  height: 200px;
  margin: auto;
  background-color: var(--grey);
  border-radius: 12px;
  padding: 10px;
}
/* fim analitics */


/* inicio equipa */



/* fim equipa */

  




  #notificacoesPopup {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background-color: rgba(0, 0, 0, 0.5);
  display: none;
  align-items: center;
  justify-content: center;
  z-index: 9999;
}

.notificacoes-content {
  background: white;
  padding: 20px;
  border-radius: 10px;
  width: 400px;
  max-height: 80vh;
  overflow-y: auto;
  box-shadow: 0 0 10px rgba(0,0,0,0.25);
}

#listaNotificacoes li {
  padding: 10px;
  border-bottom: 1px solid #ccc;
  cursor: pointer;
  position: relative;
}

#listaNotificacoes li .fechar {
  position: absolute;
  right: 10px;
  top: 10px;
  color: red;
  cursor: pointer;
}

.notification {
  position: relative;
  display: inline-block;
  cursor: pointer;
}

.btn-fechar {
  background-color: #ff4d4d; /* vermelho suave */
  color: white;
  padding: 10px 20px;
  border: none;
  border-radius: 8px;
  font-size: 16px;
  font-weight: bold;
  cursor: pointer;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  transition: background-color 0.3s ease, transform 0.2s ease;
}

.btn-fechar:hover {
  background-color: #e60000;
  transform: scale(1.05);
}

.btn-fechar:active {
  transform: scale(0.97);
}


.notification .num {
  position: absolute;
  top: -8px;
  right: -8px;
  background: red;
  color: white;
  font-size: 12px;
  padding: 2px 6px;
  border-radius: 50%;
  display: none;
  text-align: center;
  min-width: 20px;
  height: 20px;
  line-height: 16px;
}

  .profile {
  position: relative;
  display: inline-block;
}



  .welcome-container {
    display: flex;
    align-items: center;
    gap: 20px;
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 8px rgb(0 0 0 / 0.1);
    max-width: 800px;
    margin-bottom: 40px;
  }

  .welcome-text {
    flex: 1;
  }

  .welcome-text h2 {
    margin: 0 0 8px 0;
    font-size: 24px;
  }

  .welcome-text p {
    margin: 4px 0 0 0;
    font-size: 16px;
    color: #555;
  }

  .current-time {
    font-weight: bold;
    font-size: 18px;
    color: #007700;
    margin-top: 8px;
  }

  .welcome-photo {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #007700;
  }

  /* Carrossel */
  .carousel {
    max-width: 800px;
    overflow: hidden;
    border-radius: 12px;
    box-shadow: 0 4px 8px rgb(0 0 0 / 0.1);
    background: white;
    padding: 10px 0;
  }

  .carousel-track {
    display: flex;
    gap: 15px;
    transition: transform 0.5s ease;
  }

  .carde {
    min-width: 200px;
    background: #4a90e2;
    color: white;
    padding: 20px;
    border-radius: 10px;
    flex-shrink: 0;
    box-shadow: 0 3px 6px rgba(0,0,0,0.2);
    text-align: center;
  }

  .carde h3 {
    margin: 0 0 10px 0;
  }

  .carde p {
    font-size: 14px;
  }



#profileDropdown {
  display: none;
  position: fixed;
  top: 60px; /* ajuste dependendo da posição da imagem */
  right: 20px;
  background-color: white;
  border: 1px solid #ccc;
  border-radius: 8px;
  padding: 12px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
  z-index: 1000;
  width: 180px;
}

#profileDropdown p {
  margin: 0 0 10px;
  font-weight: bold;
  color: #333;
}

.botao-link {
  display: block;
  margin-bottom: 10px;
  text-decoration: none; /* remove sublinhado */
  color: white;
  background: linear-gradient(135deg, #4a90e2, #007bff);
  padding: 8px 12px;
  border-radius: 8px;
  color: white;
  font-weight: bold;
  text-align: center;
  transition: background 0.3s ease, transform 0.2s ease;
}



.botao-link:hover {
  text-decoration: none;
  background: linear-gradient(135deg, #357ABD, #0056b3);
  transform: scale(1.03);
}

#profileDropdown button {
  background-color: #f44336;
  color: white;
  border: none;
  padding: 5px 10px;
  border-radius: 4px;
  cursor: pointer;
}

#profileDropdown button:hover {
  background-color: #d32f2f;
}


@media (max-width: 768px) {
    .sidebar {
      width: 200px;
    }

    .content {
      width: calc(100% - 200px);
      left: 200px;
    }

    .content nav .nav-link {
      display: none;
    }
  }

  @media (max-width: 576px) {
    .content nav form .form-input input {
      display: none;
    }

    .content nav form .form-input button {
      width: auto;
      height: auto;
      background: transparent;
      border-radius: none;
      color: var(--dark);
    }

    .content nav form.show .form-input input {
      display: block;
      width: 100%;
    }

    .content nav form.show .form-input button {
      width: 36px;
      height: 36px;
      border-radius: 0 36px 36px 0;
      color: var(--light);
      background: var(--red);
    }

    .content nav form.show ~ .notification,
    .content nav form.show ~ .profile {
      display: none;
    }

    .content main .table-data .head {
      min-width: 420px;
    }

    .content main .table-data .order table {
      min-width: 420px;
    }

    .content main .table-data .todo .todo-list {
      min-width: 420px;
      
    }

   
  }






  /* Estilos de responsividade */
@media (max-width: 768px) {
  table {
      width: 100%;
      font-size: 12px;
  }

  form {
      width: 100%;
  }

  img {
      width: 100%;
      height: auto;
  }
}

/* Botões estilizados */
a {
  text-decoration: none;
  color: #007bff;
  padding: 5px;
}

a:hover {
  color: #0056b3;
}


</style>
    <!--css file-->
    
  </head>
  <body>
    <section class="sidebar">
      <a href="#" class="logo">
        <img src="img/icon.png" alt="">
        <span class="text">Admin Painel</span>
      </a>

      <ul class="side-menu top">
        <li class="active">
          <a href="#" class="nav-link"  id="admin">
            <i class="fas fa-border-all"></i>
            <span class="text">Dashboard</span>
          </a>  
        </li>
        <li>
          <a href="#" id="myStore" class="nav-link">
          <i class="fas fa-book-open"></i>
            <span class="text">Cursos</span>
          </a>
        </li>

        <li>
          <a href="#" class="nav-link" id="extencao">
          
          <i class="fas fa-building-columns"></i>
            <span class="text">Extencoes</span>
          </a>
        </li>

        <li >
          <a href="#" id="analytics" class="nav-link">
          <i class="fas fa-file-alt"></i>
            <span class="text">Arquivos</span>
          </a>
        </li>
        <li>
          <a href="#"id="messagem" class="nav-link">
            <i class="fas fa-message"></i>
            <span class="text">Message</span>
          </a>
        </li>

     

        <li>
          <a href="#" class="nav-link" id="equipa">
            <i class="fas fa-people-group"></i>
            <span class="text">Equipa</span>
          </a>
        </li>
     

          <li>
          <a href="#" class="nav-link" id="financeiro">
          <i class="fas fa-coins"></i>
            <span class="text">Financas</span>
          </a>
        </li>
    

         <li>
          <a href="#"id="relatorio" class="nav-link">
        <i class="fas fa-clipboard-list"></i> 
            <span class="text">Relatorio</span>
          </a>
        </li>
  </ul>
      <ul class="side-menu">
        <li>
          <a href="#" id="certificado" class="nav-link">
          <i class="fas fa-graduation-cap"></i>
            <span class="text">Certificados</span>
          </a>
        </li>
       <li> 
  <a href="logout.php" class="logout">
    <i class="fas fa-right-from-bracket"></i>
    <span class="text">Logout</span>
  </a>
</li>

      </ul>
    </section>

    <section class="content">
      <nav>
        <i class="fas fa-bars menu-btn"></i>
        <a href="websit.php" class="nav-link">MCA Academy</a>
        <form action="#">
          <div class="form-input">
            <input type="search" placeholder="search..." />
            <button class="search-btn">
              <i class="fas fa-search search-icon"></i>
            </button>
          </div>
        </form>

        <input type="checkbox" hidden id="switch-mode" />
        <label for="switch-mode" class="switch-mode"></label>

<!-- Ícone de notificação -->
<a href="#" class="notification" onclick="toggleNotificacoes()" id="notificacaoIcone">
  <i class="fas fa-bell"></i>
  <span class="num" id="numNotificacoes">0</span>
</a>


<!-- DIV de notificações -->
<div id="notificacoesPopup">
  <div class="notificacoes-content">
    <h3>Notificações</h3>
    <ul id="listaNotificacoes"></ul>
    <button onclick="fecharNotificacoes()" class="btn-fechar">Fechar</button>


  </div>
</div>

       <a href="#" class="profile" onclick="toggleDropdown(event)">
  <img src="profile.png" alt="Foto de perfil" />
</a>

<div id="profileDropdown">
  <p id="nomeAdmin">MCA01 </p>
  <a href="alterar_senha.php" class="botao-link">Alterar senha</a>
  <button onclick="fecharDropdown()">Fechar</button>
</div>
      </nav>





      <main class="" id="content">




      
     <div class="welcome-container">
  <div class="welcome-text">
    <h2>Bem-vindo, Administrador!</h2>
    <p>Mais um dia juntos — vou facilitar a tua vida.</p>
    <div class="current-time" id="currentTime">Carregando hora...</div>
  </div>
  <img
    src="img/log.jpg"
    alt="Foto do administrador"
    class="welcome-photo"
  />
</div>
      </main>

    
    </section>
    
<!-- Loader Central -->
<div id="loader-overlay">
  <div class="loader-card">
    <div style="position:relative; width:140px; height:140px; margin:auto;">
      <svg class="progress-ring" width="140" height="140">
        <circle class="bg" cx="70" cy="70" r="60"></circle>
        <circle class="progress" cx="70" cy="70" r="60"></circle>
      </svg>
      <div class="percent-text">0%</div>
    </div>
    <p>Carregando...</p>
  </div>
</div>



  
    <script>
      /* Created by Tivotal */



let sideMenu = document.querySelectorAll(".nav-link");
sideMenu.forEach((item) => {
  let li = item.parentElement;

  item.addEventListener("click", () => {
    sideMenu.forEach((link) => {
      link.parentElement.classList.remove("active");
    });
    li.classList.add("active");
  });
});

let menuBar = document.querySelector(".menu-btn");
let sideBar = document.querySelector(".sidebar");
menuBar.addEventListener("click", () => {
  sideBar.classList.toggle("hide");
});

let switchMode = document.getElementById("switch-mode");
switchMode.addEventListener("change", (e) => {
  if (e.target.checked) {
    document.body.classList.add("dark");
  } else {
    document.body.classList.remove("dark");
  }
});

let searchFrom = document.querySelector(".content nav form");
let searchBtn = document.querySelector(".search-btn");
let searchIcon = document.querySelector(".search-icon");
searchBtn.addEventListener("click", (e) => {
  if (window.innerWidth < 576) {
    e.preventDefault();
    searchFrom.classList.toggle("show");
    if (searchFrom.classList.contains("show")) {
      searchIcon.classList.replace("fa-search", "fa-times");
    } else {
      searchIcon.classList.replace("fa-times", "fa-search");
    }
  }
});

window.addEventListener("resize", () => {
  if (window.innerWidth > 576) {
    searchIcon.classList.replace("fa-times", "fa-search");
    searchFrom.classList.remove("show");
  }
  if (window.innerWidth < 768) {
    sideBar.classList.add("hide");
  }
});

if (window.innerWidth < 768) {
  sideBar.classList.add("hide");
}

const loader = document.getElementById('loader-overlay');
const progressCircle = document.querySelector('.progress-ring .progress');
const percentText = document.querySelector('.percent-text');

const radius = 60;
const circumference = 2 * Math.PI * radius;

progressCircle.style.strokeDasharray = circumference;
progressCircle.style.strokeDashoffset = circumference;

/* Atualizar percentagem */
function setProgress(percent) {
  const offset = circumference - (percent / 100) * circumference;
  progressCircle.style.strokeDashoffset = offset;
  percentText.textContent = percent + '%';
}

/* Mostrar loader */
function showLoader() {
  setProgress(0);
  loader.classList.add('show');

  let percent = 0;
  window.loaderInterval = setInterval(() => {
    if (percent < 90) {
      percent++;
      setProgress(percent);
    }
  }, 20);
}

/* Esconder loader */
function hideLoader() {
  clearInterval(window.loaderInterval);
  setProgress(100);

  setTimeout(() => {
    loader.classList.remove('show');
    setProgress(0);
  }, 400);
}
// document.getElementById('admin').addEventListener('click', function(event) {
//   event.preventDefault();
//   loadContent('main_admin.php');
// });

// document.getElementById('extencao').addEventListener('click', function(event) {
//   event.preventDefault();
//   loadContent('extencao.php');
// });

// document.getElementById('myStore').addEventListener('click', function(event) {
//   event.preventDefault();
//   loadContent('cursos.php');
// });

// document.getElementById('analytics').addEventListener('click', function(event) {
//   event.preventDefault();
//   loadContent('arquivos.php');
// });

// document.getElementById('messagem').addEventListener('click', function(event) {
//   event.preventDefault();
//   loadContent('mensagens.php');
// });

// document.getElementById('equipa').addEventListener('click', function(event) {
//   event.preventDefault();
//   loadContent('equipa.php');
// });

// document.getElementById('financeiro').addEventListener('click', function(event) {
//   event.preventDefault();
//   loadContent('financas.php');
// });

// document.getElementById('relatorio').addEventListener('click', function(event) {
//   event.preventDefault();
//   loadContent('relatorios_diarios.php');
// });

// document.getElementById('certificado').addEventListener('click', function(event) {
//   event.preventDefault();
//   loadContent('certificados_liberados.php');
// });

// 🔁 Delegação de eventos do menu (SOLUÇÃO FINAL)
document.addEventListener('click', function (e) {
  const link = e.target.closest('.nav-link');
  if (!link) return;

  e.preventDefault();

  // menu ativo
  document.querySelectorAll('.side-menu li').forEach(li => {
    li.classList.remove('active');
  });

  const li = link.closest('li');
  if (li) li.classList.add('active');

  // navegação
  switch (link.id) {
    case 'admin':
      loadContent('main_admin.php');
      break;
    case 'myStore':
      loadContent('cursos.php');
      break;
    case 'extencao':
      loadContent('extencao.php');
      break;
    case 'analytics':
      loadContent('arquivos.php');
      break;
    case 'messagem':
      loadContent('mensagens.php');
      break;
    case 'equipa':
      loadContent('equipa.php');
      break;
    case 'financeiro':
      loadContent('financas.php');
      break;
    case 'relatorio':
      loadContent('relatorios_diarios.php');
      break;
    case 'certificado':
      loadContent('certificados_liberados.php');
      break;
  }
});

// messgens 
function toggleForm2() {
  const form = document.getElementById('formEnvio');
  form.style.display = (form.style.display === 'none' || form.style.display === '') ? 'block' : 'none';
}

function responderMensagem(id, tipo) {
  document.getElementById('formEnvio').style.display = 'block';
  document.getElementById('destinatario_id').value = id;
  document.getElementById('destinatario_tipo').value = tipo;
}
// fim messagens






function loadContent(page) {
  const contentArea = document.getElementById('content');
  if (!contentArea) return;

  showLoader(); // 🔄 MOSTRA OVERLAY + SVG

  fetch(page)
    .then(response => response.text())
    .then(data => {
      contentArea.innerHTML = data;

      // ⚙️ Inicializações após carregar HTML
      setTimeout(() => {
        inicializarCursos?.();
        inicializarCadastroProfessor?.();
        inicializarCadastroSecretaria?.();
        inicializarFinanceForm?.();
        inicializarLembretes?.();
        inicializarGraficoFinanceiro?.();
        inicializarUploadArquivo?.();

        carregarMensagens?.('recebidas');

        document.querySelectorAll('.tab-btn').forEach(btn => {
          btn.addEventListener('click', () => {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            carregarMensagens?.(btn.dataset.tipo);
          });
        });

        const btnAddSimple = document.getElementById('btn-add-simple');
        if (btnAddSimple) {
          btnAddSimple.addEventListener('click', () => {
            const modal = document.getElementById('modal-form');
            if (modal) modal.style.display = 'flex';
          });
        }

        const formNovaExtensao = document.getElementById('form-nova-extensao');
        if (formNovaExtensao) {
          formNovaExtensao.removeEventListener('submit', handleNovaExtensaoSubmit);
          formNovaExtensao.addEventListener('submit', handleNovaExtensaoSubmit);
        }

        hideLoader(); // ✅ ESCONDE loader quando tudo terminou
      }, 50);
    })
    .catch(error => {
      console.error('Erro ao carregar a página:', error);
      hideLoader(); // ❗ Esconde loader mesmo em erro
    });
}


// messgens 
function toggleForm2() {
  const form = document.getElementById('formEnvio');
  form.style.display = (form.style.display === 'none' || form.style.display === '') ? 'block' : 'none';
}

function responderMensagem(id, tipo) {
  document.getElementById('formEnvio').style.display = 'block';
  document.getElementById('destinatario_id').value = id;
  document.getElementById('destinatario_tipo').value = tipo;
}
// fim messagens







// Fora da função, para poder ser reutilizada
function carregarMensagens(tipo) {
  const lista = document.getElementById('mensagens-lista');
  if (!lista) return;

  lista.innerHTML = '<li class="sem-mensagens">🔄 Carregando...</li>';

  fetch('carregar_mensagens.php?tipo=' + tipo)
    .then(response => response.text())
    .then(html => {
      lista.innerHTML = html;

      document.querySelectorAll('.mensagem-item').forEach(el => {
        el.addEventListener('click', () => {
          const id = el.dataset.id;
          fetch(`atualizar_lida.php?id=${id}`);
        });
      });

      document.querySelectorAll('.btn-excluir').forEach(btn => {
        btn.addEventListener('click', (e) => {
          e.stopPropagation();
          const id = btn.dataset.id;
          if (confirm("Deseja excluir esta mensagem?")) {
            fetch(`eliminar_mensagem.php?id=${id}`)
              .then(() => carregarMensagens(document.querySelector('.tab-btn.active').dataset.tipo));
          }
        });
      });
    })
    .catch(() => {
      lista.innerHTML = '<li class="sem-mensagens">❌ Erro ao carregar mensagens.</li>';
    });
}



function inicializarGraficoFinanceiro() {
  const dataContainer = document.getElementById('balance-data');
  if (!dataContainer) return;

  const meses = JSON.parse(dataContainer.dataset.meses);
  const entradas = JSON.parse(dataContainer.dataset.entradas);
  const saidas = JSON.parse(dataContainer.dataset.saidas);
  const receita = JSON.parse(dataContainer.dataset.receita);

  const ctx = document.getElementById('balanceChart').getContext('2d');
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: meses,
      datasets: [
        {
          label: 'Entradas',
          data: entradas,
          backgroundColor: 'rgba(75, 192, 192, 0.6)'
        },
        {
          label: 'Saídas',
          data: saidas,
          backgroundColor: 'rgba(255, 99, 132, 0.6)'
        },
        {
          label: 'Receita (Entradas - Saídas)',
          data: receita,
          backgroundColor: 'rgba(54, 162, 235, 0.6)'
        }
      ]
    },
    options: {
      responsive: true,
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            callback: value => value.toLocaleString('pt-MZ', {
              style: 'currency',
              currency: 'MZN'
            })
          }
        }
      }
    }
  });
}




// Função para enviar formulário de curso (chamada dentro de inicializarCursos)
// Função para enviar formulário de curso (chamada dentro de inicializarCursos)
function enviarFormulario(event) {
  event.preventDefault();

  const form = event.target;
  const formData = new FormData(form);

  // 🔹 CONTROLE DO BOTÃO E SPINNER
  const btnSubmit = form.querySelector('button[type="submit"]');
  const btnTexto = btnSubmit.querySelector('.btn-texto');
  const btnSpinner = btnSubmit.querySelector('.btn-spinner');

  // 🔒 Desabilita botão e mostra spinner
  btnSubmit.disabled = true;
  if (btnTexto) btnTexto.style.display = 'none';
  if (btnSpinner) btnSpinner.style.display = 'inline-block';

  fetch('curso_processa.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.text())
  .then(data => {
    const mensagemDiv = document.getElementById('mensagemCadastro');
    mensagemDiv.innerHTML = data;
    mensagemDiv.style.padding = '10px';
    mensagemDiv.style.borderRadius = '8px';
    mensagemDiv.style.backgroundColor = '#d9fbee';
    mensagemDiv.style.color = '#0b6e4f';
    mensagemDiv.style.textAlign = 'center';

    form.reset();

    setTimeout(() => {
      mensagemDiv.innerHTML = '';
    }, 5000);
  })
  .catch(error => {
    console.error('Erro no envio do formulário:', error);
    document.getElementById('mensagemCadastro').innerHTML =
      "<div style='color:red;'>Erro ao enviar o formulário.</div>";
  })
  .finally(() => {
    // 🔓 Restaura botão
    btnSubmit.disabled = false;
    if (btnTexto) btnTexto.style.display = 'inline';
    if (btnSpinner) btnSpinner.style.display = 'none';
  });
}

function handleNovaExtensaoSubmit(e) {
  e.preventDefault();

  const form = this;
  const formData = new FormData(form);

  // 🔹 Spinner também aqui (se existir botão)
  const btnSubmit = form.querySelector('button[type="submit"]');
  const btnTexto = btnSubmit?.querySelector('.btn-texto');
  const btnSpinner = btnSubmit?.querySelector('.btn-spinner');

  if (btnSubmit) {
    btnSubmit.disabled = true;
    if (btnTexto) btnTexto.style.display = 'none';
    if (btnSpinner) btnSpinner.style.display = 'inline-block';
  }

  fetch('extencao_processa.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.text())
  .then(result => {
    document.getElementById('confirmacao').style.display = 'block';
    form.reset();

    // Recarregar lista de extensões automaticamente
    loadContent('extencao.php');
  })
  .catch(error => {
    console.error('Erro ao cadastrar extensão:', error);
  })
  .finally(() => {
    if (btnSubmit) {
      btnSubmit.disabled = false;
      if (btnTexto) btnTexto.style.display = 'inline';
      if (btnSpinner) btnSpinner.style.display = 'none';
    }
  });
}

function filtrarCursos() {
  const termo = document.getElementById('pesquisa').value.toLowerCase();
  document.querySelectorAll('.card-curso').forEach(card => {
    const nome = card.getAttribute('data-nome');
    card.style.display = nome.includes(termo) ? 'block' : 'none';
  });
}

function inicializarCursos() {
  cursoEmEdicao = null;

  // Para evitar múltiplos listeners
  const pesquisaInput = document.getElementById('pesquisa');
  if (pesquisaInput) {
    pesquisaInput.removeEventListener('keyup', filtrarCursos);
    pesquisaInput.addEventListener('keyup', filtrarCursos);
  }

  const formCadastro = document.getElementById('formCadastroCurso');
  if (formCadastro) {
    formCadastro.removeEventListener('submit', enviarFormulario);
    formCadastro.addEventListener('submit', enviarFormulario);
  }
}






function inicializarCadastroProfessor() {
  const formCadastroProf = document.getElementById('form-cadastro-professor');
  if (!formCadastroProf) return;

  formCadastroProf.removeEventListener('submit', enviarFormularioProfessor);
  formCadastroProf.addEventListener('submit', enviarFormularioProfessor);
}

function enviarFormularioProfessor(event) {
  event.preventDefault();
  console.log('Submit professor ok!');  // DEBUG

  const form = event.target;
  const btn = form.querySelector('button[type="submit"]');
  const originalText = btn.textContent;

  // Desabilita o botão e adiciona spinner
  btn.disabled = true;
  btn.textContent = 'Processando...';
  const spinner = document.createElement('span');
  spinner.classList.add('button-spinner');
  btn.appendChild(spinner);

  const formData = new FormData(form);

  fetch('cadastro_prof.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.text())
  .then(data => {
    const mensagemDiv = document.getElementById('mensagemCadastro');
    if (!mensagemDiv) {
      console.warn('Elemento mensagemCadastro não encontrado');
      return;
    }
    mensagemDiv.innerHTML = data;
    mensagemDiv.style.padding = '10px';
    mensagemDiv.style.borderRadius = '8px';
    mensagemDiv.style.backgroundColor = '#d9fbee';
    mensagemDiv.style.color = '#0b6e4f';
    mensagemDiv.style.textAlign = 'center';
    form.reset();
    setTimeout(() => mensagemDiv.innerHTML = '', 5000);
  })
  .catch(error => {
    console.error('Erro no envio do formulário:', error);
    const mensagemDiv = document.getElementById('mensagemCadastro');
    if (mensagemDiv) {
      mensagemDiv.innerHTML = "<div style='color:red;'>Erro ao enviar o formulário.</div>";
    }
  })
  .finally(() => {
    // Reabilita botão e remove spinner
    btn.disabled = false;
    btn.textContent = originalText;
  });
}


function inicializarCadastroSecretaria() {
  const formCadastroSec = document.querySelector('#form-secretaria form');
  if (!formCadastroSec) return;

  // Remove listener antigo para evitar múltiplos handlers
  formCadastroSec.removeEventListener('submit', enviarFormularioSecretaria);
  formCadastroSec.addEventListener('submit', enviarFormularioSecretaria);
}

function enviarFormularioSecretaria(event) {
  event.preventDefault();
  console.log('Submit secretaria ok!');  // DEBUG

  const form = event.target;
  const btn = form.querySelector('button[type="submit"]');
  const originalText = btn.textContent;

  // Desabilita o botão e adiciona spinner
  btn.disabled = true;
  btn.textContent = 'Processando...';
  const spinner = document.createElement('span');
  spinner.classList.add('button-spinner');
  btn.appendChild(spinner);

  const formData = new FormData(form);

  fetch('cadastro_secretaria.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.text())
  .then(data => {
    const mensagemDiv = document.getElementById('mensagemCadastroS');
    if (!mensagemDiv) {
      console.warn('Elemento mensagemCadastroS não encontrado');
      return;
    }
    mensagemDiv.innerHTML = data;
    mensagemDiv.style.padding = '10px';
    mensagemDiv.style.borderRadius = '8px';
    mensagemDiv.style.backgroundColor = '#d9fbee';
    mensagemDiv.style.color = '#0b6e4f';
    mensagemDiv.style.textAlign = 'center';
    form.reset();
    setTimeout(() => mensagemDiv.innerHTML = '', 5000);
  })
  .catch(error => {
    console.error('Erro no envio do formulário:', error);
    const mensagemDiv = document.getElementById('mensagemCadastroS');
    if (mensagemDiv) {
      mensagemDiv.innerHTML = "<div style='color:red;'>Erro ao enviar o formulário.</div>";
    }
  })
  .finally(() => {
    // Reabilita botão e remove spinner
    btn.disabled = false;
    btn.textContent = originalText;
  });
}


function inicializarFinanceForm() {
  const formFinance = document.getElementById('financeForm');
  if (!formFinance) return;

  formFinance.removeEventListener('submit', enviarFormularioFinanceiro);
  formFinance.addEventListener('submit', enviarFormularioFinanceiro);
}

function enviarFormularioFinanceiro(event) {
  event.preventDefault();
  console.log('Submit financeiro ok!'); // DEBUG

  const form = event.target;
  const formData = new FormData(form);

  fetch('adicionar_despesaadmin.php', {
    method: 'POST',
    body: formData,
    credentials: 'include'
  })
  .then(res => res.json())
  .then(data => {
    if (data.status === 'sucesso') {
      const mensagemDiv = document.getElementById('mensagemFinanceiro');
      if (mensagemDiv) {
        mensagemDiv.innerHTML = "Movimentação adicionada com sucesso!";
        mensagemDiv.style.padding = '10px';
        mensagemDiv.style.borderRadius = '8px';
        mensagemDiv.style.backgroundColor = '#d4edda';
        mensagemDiv.style.color = '#155724';
        mensagemDiv.style.textAlign = 'center';
        setTimeout(() => mensagemDiv.innerHTML = '', 4000);
      }

      form.reset();
      carregarMovimentacoes(); // ✅ Atualiza tabela
      loadPage('financas');    // ✅ Recarrega totais
    } else {
      alert(data.mensagem || 'Erro ao adicionar movimentação.');
    }
  })
  .catch(() => {
    alert('Erro ao processar a requisição');
  });
}



function toggleFormArqo() {
    var form = document.getElementById("formContainerarquivo");
    if (form.style.display === "none" || form.style.display === "") {
      form.style.display = "block";
    } else {
      form.style.display = "none";
    }
  }

  function inicializarUploadArquivo() {
  const form = document.getElementById('uploadForm');
  if (!form) return;

  const progressContainer = document.getElementById('progressContainer');
  const progressBar = document.getElementById('progressBar');
  const confirmacao = document.getElementById('confirmacao');

  form.addEventListener('submit', function (e) {
    e.preventDefault();

    const formData = new FormData(form);

    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'upload.php', true); // Sempre envia para upload.php

    xhr.upload.addEventListener('progress', function (e) {
      if (e.lengthComputable) {
        const percent = (e.loaded / e.total) * 100;
        progressContainer.style.display = 'block';
        progressBar.style.width = percent + '%';
      }
    });

    xhr.onload = function () {
      if (xhr.status === 200 && xhr.responseText.trim() === 'ok') {
        confirmacao.style.display = 'block';
        setTimeout(() => {
          confirmacao.style.display = 'none';
        }, 3000);

        form.reset();
        progressContainer.style.display = 'none';
        progressBar.style.width = '0%';

        recarregarListaArquivos();
      } else {
        alert('Erro ao enviar o arquivo.');
      }
    };

    xhr.onerror = function () {
      alert('Erro na conexão com o servidor.');
    };

    xhr.send(formData);
  });
}

function recarregarListaArquivos() {
  fetch('arquivos.php')
    .then(response => response.text())
    .then(data => {
      const parser = new DOMParser();
      const doc = parser.parseFromString(data, 'text/html');
      const novaGrid = doc.querySelector('.file-grid');
      const atualGrid = document.querySelector('.file-grid');
      if (novaGrid && atualGrid) {
        atualGrid.innerHTML = novaGrid.innerHTML;
      }
    })
    .catch(error => console.error('Erro ao recarregar a lista:', error));
}

document.addEventListener('DOMContentLoaded', () => {
  inicializarUploadArquivo();
});


    function filtrarExtensoes() {
    const pesquisa = document.getElementById('pesquisa').value.toLowerCase();
    const cards = document.querySelectorAll('.file-card');

    cards.forEach(card => {
      const descricao = card.querySelector('.descricao').textContent.toLowerCase();
      if (descricao.includes(pesquisa)) {
        card.style.display = '';
      } else {
        card.style.display = 'none';
      }
    });
  }
// function filtrarExtensoes() {
//   const termo = document.getElementById('pesquisa').value.toLowerCase();
//   const cards = document.querySelectorAll('.file-card');

//   cards.forEach(card => {
//     const descricao = card.querySelector('.descricao').textContent.toLowerCase();
//     if (descricao.includes(termo)) {
//       card.style.display = 'flex';
//     } else {
//       card.style.display = 'none';
//     }
//   });
// }


function mostrarFormularioExtensao() {
  const popup = document.getElementById("detalhes-popup");
  const form = document.getElementById("form-extensao");

  // Animação de saída
  popup.classList.add("fade-out");
  setTimeout(() => {
    popup.style.display = "none";
    popup.classList.remove("fade-out");

    // Animação de entrada
    form.style.display = "block";
    form.classList.add("fade-in");
  }, 500);

  carregarCursosNaoRelacionados();
}

function voltarParaDetalhes() {
  const form = document.getElementById("form-extensao1");
  const popup = document.getElementById("detalhes-popup");

  form.classList.add("fade-out");
  setTimeout(() => {
    form.style.display = "none";
    form.classList.remove("fade-out");

    popup.style.display = "block";
    popup.classList.add("fade-in");
  }, 500);
}


function carregarCursosNaoRelacionados() {
  const container = document.getElementById("lista-cursos1");
  const extensaoId = /* pegue dinamicamente, ou use um valor fixo temporário */ 1;

  fetch(`cursos-disponiveis.php?extensao_id=${extensaoId}`)
    .then(res => res.text())
    .then(html => {
      container.innerHTML = html;
    })
    .catch(err => {
      container.innerHTML = "<p>Erro ao carregar cursos.</p>";
    });
}





// inicio extencao 
function toggleForm1() {
  const form = document.getElementById('form-extensao');
  form.style.display = (form.style.display === 'none' || form.style.display === '') ? 'block' : 'none';
}

function toggleForm02() {
  const form = document.getElementById('form-extensao');
  form.style.display = (form.style.display === 'none' || form.style.display === '') ? 'block' : 'none';
}

// function filtrarExtensoes() {
//   const termo = document.getElementById('pesquisa').value.toLowerCase();
//   document.querySelectorAll('.card-extensao').forEach(card => {
//     const nome = card.getAttribute('data-nome');
//     card.style.display = nome.includes(termo) ? 'block' : 'none';
//   });
// }

// Força esconder o formulário no início (caso inline não funcione)

// fim extencao

// cursos

// 
// mostras as dives pequenas
function toggleDropdown(event) {
    event.preventDefault();
    const dropdown = document.getElementById("profileDropdown");
    dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
  }

  function fecharDropdown() {
    document.getElementById("profileDropdown").style.display = "none";
  }

  // Fecha ao clicar fora
  window.addEventListener("click", function (e) {
    const profile = document.querySelector(".profile");
    const dropdown = document.getElementById("profileDropdown");

    if (!profile.contains(e.target) && !dropdown.contains(e.target)) {
      dropdown.style.display = "none";
    }
  });


  function toggleRelatorioPopup(event) {
  event.preventDefault();
  const popup = document.getElementById("relatorio-popup");
  popup.classList.toggle("active");
}








document.getElementById('btn-add-simple').onclick = () => {
  const form = document.getElementById('add-form-inline');
  form.style.display = form.style.display === 'none' ? 'block' : 'none';
};

// Adiciona lembrete via AJAX simples
document.getElementById('inline-add').onclick = () => {
  const value = document.getElementById('inline-input').value;
  if (value.trim() !== "") {
    fetch('inserir_lembrete.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: 'texto=' + encodeURIComponent(value)
    })
    .then(res => res.text())
    .then(() => {
      document.getElementById('inline-input').value = '';
      carregarLembretes();
    });
  }
};

// Adiciona lembrete com formulário modal
document.getElementById('modal-submit').onclick = () => {
  const value = document.getElementById('modal-input').value;
  if (value.trim() !== "") {
    fetch('inserir_lembrete.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: 'texto=' + encodeURIComponent(value)
    })
    .then(res => res.text())
    .then(() => {
      document.getElementById('modal-input').value = '';
      document.getElementById('modal-form').style.display = 'none';
      carregarLembretes();
    });
  }
};

// Inicializar e ligar formulários
function inicializarLembretes() {
  carregarLembretes();

  // Inline
  const formInline = document.getElementById('formLembreteInline');
  if (formInline) {
    formInline.addEventListener('submit', enviarLembrete);
  }

  // Modal
  const formModal = document.getElementById('formLembreteModal');
  if (formModal) {
    formModal.addEventListener('submit', enviarLembrete);
  }
}

// Chamando quando a página estiver pronta
document.addEventListener("DOMContentLoaded", () => {
  inicializarLembretes();
});


function enviarLembrete(event) {
  event.preventDefault();

  const form = event.target;
  const formData = new FormData(form);

  fetch('adicionar_lembrete.php', {
    method: 'POST',
    body: formData
  })
    .then(res => res.json())
    .then(data => {
      if (data.status === 'sucesso') {
        alert('Lembrete adicionado com sucesso!');
        form.reset();
        document.getElementById('modal-form').style.display = 'none';
        carregarLembretes();
      } else {
        alert(data.mensagem || 'Erro ao adicionar lembrete.');
      }
    })
    .catch(err => {
      console.error('Erro real:', err);
      alert('Erro ao processar requisição.');
    });
}

function carregarLembretes() {
  fetch('carregar_lembretes.php')
    .then(res => res.json())
    .then(data => {
      console.log("Lembretes recebidos:", data); // DEBUG

      const list = document.getElementById('todo-list');
      if (!list) {
        console.warn('Elemento #todo-list não encontrado');
        return;
      }

      list.innerHTML = '';

      // Limita a 5 lembretes
      const ultimos5 = data.slice(0, 5);

      ultimos5.forEach(item => {
        // Criar item de lista
        const li = document.createElement('li');
        li.className = item.silenciado == 1 ? 'completed' : 'not-completed';

        // Conteúdo principal do lembrete
        li.innerHTML = `
          <div class="lembrete-texto">
            <p>${item.texto}</p>
            <i class="fas fa-ellipsis-vertical" onclick="toggleMenu(this, ${item.id})"></i>
          </div>
        `;

        // Criar o menu de opções (fora do .lembrete-texto)
        const menu = document.createElement('div');
        menu.className = 'menu-opcoes';
        menu.style.display = 'none';
        menu.setAttribute('data-id', item.id);
        menu.innerHTML = `
          <button onclick="excluir(${item.id})">🗑 Excluir</button>
          <button onclick="silenciar(${item.id})">🔇 Silenciar</button>
        `;

        // Adicionar lembrete e menu à lista
        list.appendChild(li);
        list.appendChild(menu);
      });
    })
    .catch(err => {
      console.error("Erro ao carregar lembretes:", err);
    });
}

function toggleMenu(icon, id) {
  const menus = document.querySelectorAll('.menu-opcoes');
  menus.forEach(menu => {
    if (menu.getAttribute('data-id') == id) {
      menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
    } else {
      menu.style.display = 'none';
    }
  });
}




function excluir(id) {
  fetch('excluir_lembrete.php?id=' + id)
    .then(() => carregarLembretes());
}

function silenciar(id) {
  fetch('silenciar_lembrete.php?id=' + id)
    .then(() => carregarLembretes());
}

// Botão para abrir o form inline
document.getElementById('btn-add-simple').addEventListener('click', () => {
  const formInline = document.getElementById('add-form-inline');
  formInline.style.display = formInline.style.display === 'none' ? 'block' : 'none';
});

// Inicializa na carga
document.addEventListener('DOMContentLoaded', inicializarLembretes);


function toggleForm() {
  const form = document.getElementById('formCurso');
  form.style.display = (form.style.display === 'none' || form.style.display === '') ? 'block' : 'none';
}

function verDetalhesex(tipo, id) {
  fetch(`ver_detalhes_extensao.php?tipo=${tipo}&id=${id}`)
    .then(response => response.text())
    .then(data => {
      document.getElementById("detalhes-conteudo").innerHTML = data;
      document.getElementById("detalhes-popup").style.display = "block";
    });
}

function fecharDetalhes() {
  document.getElementById("detalhes-popup").style.display = "none";
}



// fim cursos


function atualizarContador(qtd) {
  const contador = document.getElementById("numNotificacoes");
  contador.textContent = qtd;
  contador.style.display = qtd > 0 ? "inline-block" : "none";
}

function toggleNotificacoes() {
  const popup = document.getElementById("notificacoesPopup");
  popup.style.display = "flex";

  fetch("notificacoes.php")
    .then(response => response.json())
    .then(data => {
      const lista = document.getElementById("listaNotificacoes");
      lista.innerHTML = "";

      atualizarContador(data.length);

      if (data.length === 0) {
        lista.innerHTML = "<li>Sem novas notificações.</li>";
      } else {
        data.forEach(n => {
          const item = document.createElement("li");
          item.dataset.id = n.id;
          item.innerHTML = `
            <strong>${n.titulo}</strong><br>${n.mensagem}
            <span class="fechar" title="Eliminar notificação">&times;</span>
          `;
          
          // Clicar na notificação → marcar como lida e decrementar
          item.addEventListener("click", function (e) {
            if (e.target.classList.contains("fechar")) return; // Ignorar se clicou no botão fechar
            marcarComoLida(n.id);
            item.remove();
            atualizarContador(document.querySelectorAll("#listaNotificacoes li").length - 1);
          });

          // Botão de eliminar
          item.querySelector(".fechar").addEventListener("click", function () {
            eliminarNotificacao(n.id, item);
          });

          lista.appendChild(item);
        });
      }
    })
    .catch(error => {
      console.error("Erro ao carregar notificações:", error);
    });
}

function fecharNotificacoes() {
  document.getElementById("notificacoesPopup").style.display = "none";
}

function marcarComoLida(id) {
  fetch("marcar_lida.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: "id=" + id
  });
}

function eliminarNotificacao(id, elemento) {
  fetch("eliminar_notificacao.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: "id=" + id
  }).then(() => {
    elemento.remove();
    atualizarContador(document.querySelectorAll("#listaNotificacoes li").length);
  });
}

document.addEventListener("DOMContentLoaded", () => {
  // Atualiza o número de notificações imediatamente
  atualizarContadorInicial();

  // Atualiza o número de notificações a cada 10 segundos
  setInterval(atualizarContadorInicial, 10000);
});
function atualizarContadorInicial() {
  fetch("notificacoes.php")
    .then(res => res.json())
    .then(data => {
      console.log("Notificações recebidas automaticamente:", data.length);
      atualizarContador(data.length);
    });
} 








function atualizarContadorInicial() {
  fetch("notificacoes.php")
    .then(res => res.json())
    .then(data => atualizarContador(data.length));
}

// fim Notification
// arquivos
const form = document.getElementById('uploadForm');
const formContainer = document.getElementById('formContainerarquivo');
const progressContainer = document.getElementById('progressContainer');
const progressBar = document.getElementById('progressBar');

function toggleFormArq() {
  if (formContainer.style.display === 'none' || formContainer.style.display === '') {
    formContainer.style.display = 'block';
    setTimeout(() => formContainer.style.opacity = '1', 10);
  } else {
    formContainer.style.opacity = '0';
    setTimeout(() => formContainer.style.display = 'none', 300);
  }
}





form.addEventListener('submit', function (e) {
  e.preventDefault();

  const xhr = new XMLHttpRequest();
  const formData = new FormData(form);

  xhr.open('POST', '', true);

  xhr.upload.addEventListener('loadstart', () => {
    progressContainer.style.display = 'block';
    progressBar.style.width = '0';
  });

  xhr.upload.addEventListener('progress', (e) => {
    if (e.lengthComputable) {
      const percent = (e.loaded / e.total) * 100;
      progressBar.style.width = percent + '%';
    }
  });

  xhr.onload = () => {
    if (xhr.status === 200) {
      location.reload();
    } else {
      alert('Erro ao enviar!');
    }
  };

  xhr.send(formData);
});
// fim arquivos
//equipa
function toggleFormS() {
  const form = document.getElementById('form-secretaria');
  form.style.display = (form.style.display === 'none' || form.style.display === '') ? 'block' : 'none';
}

function toggleFormP() {
  const form = document.getElementById('form-professor');
  form.style.display = (form.style.display === 'none' || form.style.display === '') ? 'block' : 'none';
}


function toggleFormP() {
  const form = document.getElementById("form-professor");
  form.style.display = form.style.display === "block" ? "none" : "block";
}

function toggleFormS() {
  const form = document.getElementById("form-secretaria");
  form.style.display = form.style.display === "block" ? "none" : "block";
}

function verDetalhes(tipo, id) {
  fetch(`ver_detalhes.php?tipo=${tipo}&id=${id}`)
  .then(response => response.text())
  .then(data => {
      document.getElementById("detalhes-conteudo").innerHTML = data;
      document.getElementById("detalhes-popup").style.display = "block";
  });
}

function fecharDetalhes() {
  document.getElementById("detalhes-popup").style.display = "none";
}
// fim equipa

// suceesso cadastro

function showSuccessMessage(text = "Cadastro realizado com sucesso!") {
  const box = document.getElementById('successBox');
  const msg = box.querySelector('.success-message');
  msg.innerText = text;
  box.classList.add('show');
  box.classList.remove('hidden');

  setTimeout(() => {
    box.classList.remove('show');
    box.classList.add('hidden');
  }, 10000); // 10 segundos
}



// financas




// relatorio
function carregarRelatorio(tipo) {
    const conteudo = document.getElementById("conteudo-relatorio");
    conteudo.innerHTML = "Carregando relatório...";

    fetch(`?ajax=1&tipo=${tipo}`)
        .then(res => res.text())
        .then(html => {
            conteudo.innerHTML = html;
        })
        .catch(err => {
            console.error(err);
            conteudo.innerHTML = "<p>Erro ao carregar relatório.</p>";
        });
}



// Atualiza hora atual a cada segundo
  function updateTime() {
    const now = new Date();
    const formatted = now.toLocaleTimeString('pt-PT', { hour12: false });
    document.getElementById('currentTime').textContent = `Hora Atual: ${formatted}`;
  }
  setInterval(updateTime, 1000);
  updateTime(); // roda na inicialização

  // Carrossel automático
  const track = document.getElementById('carouselTrack');
  const cards = track.children;
  let index = 0;

  function scrollCarousel() {
    index++;
    if (index > cards.length - 3) { // mostra 3 cards, volta ao início
      index = 0;
    }
    const cardWidth = cards[0].offsetWidth + 15; // largura + gap
    track.style.transform = `translateX(-${index * cardWidth}px)`;
  }

  setInterval(scrollCarousel, 3000); // muda a cada 3 segundos



    </script>
 <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>
  
</html>