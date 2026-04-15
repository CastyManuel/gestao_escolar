<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Criar Conta - BiblioDigital</title>
  <link rel="manifest" href="manifest.json">
  <meta name="theme-color" content="#2563eb">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="page-loader"><div class="loader-spinner"></div></div>

  <div class="auth-container">
    <div class="auth-card">
      <div class="auth-logo">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
          <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
        </svg>
        <span style="font-size:1.3rem; font-weight:800;">BiblioDigital</span>
      </div>
      
      <h2 class="auth-title">Criar conta</h2>
      <p class="auth-subtitle">Comece a ler hoje mesmo</p>

      <form id="register-form" onsubmit="handleRegister(event)">
        <div class="form-group">
          <label class="form-label">Nome completo</label>
          <input type="text" class="form-control" id="nome" placeholder="Seu nome" required minlength="3" maxlength="100">
        </div>
        <div class="form-group">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" id="email" placeholder="seu@email.com" required maxlength="255">
        </div>
        <div class="form-group">
          <label class="form-label">Senha</label>
          <input type="password" class="form-control" id="senha" placeholder="Mínimo 6 caracteres" required minlength="6" maxlength="100">
        </div>
        <div class="form-group">
          <label class="form-label">Confirmar senha</label>
          <input type="password" class="form-control" id="senha2" placeholder="Repita a senha" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block btn-lg" id="btn-register">
          Criar conta
        </button>
      </form>

      <div class="auth-link">
        Já tem conta? <a href="login.html">Entrar</a>
      </div>
    </div>
  </div>

  <script src="assets/js/app.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      if (isLoggedIn()) window.location.href = 'index.html';
      hideLoader();
    });

    async function handleRegister(e) {
      e.preventDefault();
      
      const senha = document.getElementById('senha').value;
      const senha2 = document.getElementById('senha2').value;
      
      if (senha !== senha2) {
        showToast('As senhas não coincidem', 'error');
        return;
      }

      const btn = document.getElementById('btn-register');
      btn.disabled = true;
      btn.textContent = 'Criando...';

      try {
        const res = await api.post('auth.php?action=register', {
          nome: document.getElementById('nome').value.trim(),
          email: document.getElementById('email').value.trim(),
          senha: senha
        });

        if (res.success) {
          setUser(res.user);
          showToast('Conta criada com sucesso!', 'success');
          setTimeout(() => window.location.href = 'index.html', 500);
        } else {
          showToast(res.error || 'Erro no cadastro', 'error');
          btn.disabled = false;
          btn.textContent = 'Criar conta';
        }
      } catch(err) {
        showToast('Erro de conexão', 'error');
        btn.disabled = false;
        btn.textContent = 'Criar conta';
      }
    }
  </script>
</body>
</html>
