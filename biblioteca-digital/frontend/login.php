<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - BiblioDigital</title>
  <link rel="manifest" href="manifest.json">
  <meta name="theme-color" content="#2563eb">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="page-loader">
    <div class="loader-spinner"></div>
  </div>

  <div class="auth-container">
    <div class="auth-card">
      <div class="auth-logo">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
          <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
        </svg>
        <span style="font-size:1.3rem; font-weight:800;">BiblioDigital</span>
      </div>
      
      <h2 class="auth-title">Bem-vindo de volta</h2>
      <p class="auth-subtitle">Entre na sua conta para continuar</p>

      <form id="login-form" onsubmit="handleLogin(event)">
        <div class="form-group">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" id="email" placeholder="seu@email.com" required maxlength="255">
        </div>
        <div class="form-group">
          <label class="form-label">Senha</label>
          <input type="password" class="form-control" id="senha" placeholder="••••••••" required minlength="6" maxlength="100">
        </div>
        <button type="submit" class="btn btn-primary btn-block btn-lg" id="btn-login">
          Entrar
        </button>
      </form>

      <div class="auth-link">
        Não tem conta? <a href="register.html">Criar conta</a>
      </div>
    </div>
  </div>

  <script src="assets/js/app.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      if (isLoggedIn()) window.location.href = 'index.html';
      hideLoader();
    });

    async function handleLogin(e) {
      e.preventDefault();
      const btn = document.getElementById('btn-login');
      btn.disabled = true;
      btn.textContent = 'Entrando...';

      try {
        const res = await api.post('auth.php?action=login', {
          email: document.getElementById('email').value.trim(),
          senha: document.getElementById('senha').value
        });

        if (res.success) {
          setUser(res.user);
          showToast('Login realizado!', 'success');
          setTimeout(() => {
            window.location.href = res.user.tipo === 'admin' ? 'dashboard.html' : 'index.html';
          }, 500);
        } else {
          showToast(res.error || 'Erro no login', 'error');
          btn.disabled = false;
          btn.textContent = 'Entrar';
        }
      } catch(err) {
        showToast('Erro de conexão', 'error');
        btn.disabled = false;
        btn.textContent = 'Entrar';
      }
    }
  </script>
</body>
</html>
