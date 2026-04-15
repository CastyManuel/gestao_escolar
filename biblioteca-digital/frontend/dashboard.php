<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - BiblioDigital</title>
  <link rel="manifest" href="manifest.json">
  <meta name="theme-color" content="#2563eb">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="page-loader"><div class="loader-spinner"></div></div>
  <div id="navbar-container"></div>

  <main class="main-content">
    <div class="container">
      <h1 style="font-size:1.4rem; font-weight:800; margin-bottom:20px;" class="fade-in-up">
        📊 Painel Admin
      </h1>

      <!-- Stats -->
      <div class="stats-grid" id="stats-grid">
        <div class="stat-card"><div class="skeleton" style="height:80px;"></div></div>
        <div class="stat-card"><div class="skeleton" style="height:80px;"></div></div>
        <div class="stat-card"><div class="skeleton" style="height:80px;"></div></div>
        <div class="stat-card"><div class="skeleton" style="height:80px;"></div></div>
      </div>

      <!-- Tabs -->
      <div class="admin-tabs">
        <button class="admin-tab active" onclick="switchTab('books', this)">📚 Livros</button>
        <button class="admin-tab" onclick="switchTab('docs', this)">📄 Documentos</button>
        <button class="admin-tab" onclick="switchTab('users', this)">👥 Usuários</button>
        <button class="admin-tab" onclick="switchTab('plans', this)">💎 Planos</button>
      </div>

      <!-- Tab Content -->
      <div id="tab-books" class="tab-content">
        <div class="section-header">
          <h3 class="section-title">Livros</h3>
          <button class="btn btn-primary btn-sm" onclick="showAddBookModal()">+ Adicionar</button>
        </div>
        <div class="table-responsive" id="books-table-container">
          <div class="skeleton" style="height:200px;"></div>
        </div>
      </div>

      <div id="tab-docs" class="tab-content hidden">
        <div class="section-header">
          <h3 class="section-title">Documentos</h3>
          <button class="btn btn-primary btn-sm" onclick="showAddDocModal()">+ Adicionar</button>
        </div>
        <div id="docs-table-container"></div>
      </div>

      <div id="tab-users" class="tab-content hidden">
        <div class="section-header">
          <h3 class="section-title">Usuários</h3>
        </div>
        <div id="users-table-container"></div>
      </div>

      <div id="tab-plans" class="tab-content hidden">
        <div class="section-header">
          <h3 class="section-title">Planos</h3>
        </div>
        <div id="plans-table-container"></div>
      </div>

      <!-- Top Books -->
      <div class="mt-4" id="top-books-section">
        <h3 class="section-title mb-2">🏆 Livros Mais Acessados</h3>
        <div id="top-books-list"></div>
      </div>
    </div>
  </main>

  <div id="bottom-nav-container"></div>

  <script src="assets/js/app.js"></script>
  <script>
    // ============================================
    // Dashboard Init
    // ============================================
    document.addEventListener('DOMContentLoaded', async () => {
      if (!isLoggedIn() || !isAdmin()) {
        window.location.href = 'index.html';
        return;
      }
      
      document.getElementById('navbar-container').innerHTML = renderNavbar();
      document.getElementById('bottom-nav-container').innerHTML = renderBottomNav();
      
      await loadStats();
      await loadAdminBooks();
      hideLoader();
    });

    // Tab switching
    function switchTab(tab, el) {
      document.querySelectorAll('.tab-content').forEach(t => t.classList.add('hidden'));
      document.querySelectorAll('.admin-tab').forEach(t => t.classList.remove('active'));
      document.getElementById(`tab-${tab}`).classList.remove('hidden');
      el.classList.add('active');
      
      if (tab === 'users') loadAdminUsers();
      if (tab === 'docs') loadAdminDocs();
      if (tab === 'plans') loadAdminPlans();
    }

    // ============================================
    // Stats
    // ============================================
    async function loadStats() {
      try {
        const res = await api.get('stats.php');
        if (res.success) {
          const s = res.stats;
          document.getElementById('stats-grid').innerHTML = `
            <div class="stat-card">
              <div class="stat-icon blue">📚</div>
              <div class="stat-value">${formatNumber(s.total_books)}</div>
              <div class="stat-label">Livros</div>
            </div>
            <div class="stat-card">
              <div class="stat-icon green">👥</div>
              <div class="stat-value">${formatNumber(s.total_users)}</div>
              <div class="stat-label">Usuários</div>
            </div>
            <div class="stat-card">
              <div class="stat-icon amber">👁</div>
              <div class="stat-value">${formatNumber(s.total_views)}</div>
              <div class="stat-label">Visualizações</div>
            </div>
            <div class="stat-card">
              <div class="stat-icon red">⬇</div>
              <div class="stat-value">${formatNumber(s.total_downloads)}</div>
              <div class="stat-label">Downloads</div>
            </div>
          `;
          
          // Top books
          if (s.top_books && s.top_books.length > 0) {
            document.getElementById('top-books-list').innerHTML = s.top_books.map((b, i) => `
              <div class="card" style="margin-bottom:8px;">
                <div class="card-body" style="display:flex;align-items:center;gap:12px;">
                  <span style="font-weight:800;color:var(--primary);font-size:1.1rem;min-width:24px;">#${i+1}</span>
                  <div style="flex:1;">
                    <div style="font-weight:600;font-size:0.9rem;">${b.titulo}</div>
                    <div class="text-muted text-sm">${b.autor}</div>
                  </div>
                  <span class="text-muted text-sm">${formatNumber(b.acessos)} views</span>
                </div>
              </div>
            `).join('');
          }
        }
      } catch(e) { console.error(e); }
    }

    // ============================================
    // Admin Books
    // ============================================
    async function loadAdminBooks() {
      try {
        const res = await api.get('books.php?action=list&limit=100');
        if (res.success) {
          document.getElementById('books-table-container').innerHTML = `
            <table class="data-table">
              <thead>
                <tr>
                  <th>Título</th>
                  <th>Autor</th>
                  <th>Plano</th>
                  <th>Acessos</th>
                  <th>Ações</th>
                </tr>
              </thead>
              <tbody>
                ${res.books.map(b => `
                  <tr>
                    <td style="font-weight:600;">${b.titulo}</td>
                    <td>${b.autor}</td>
                    <td><span class="badge badge-${b.plano_minimo}">${b.plano_minimo === 'pro_max' ? 'PRO MAX' : b.plano_minimo.toUpperCase()}</span></td>
                    <td>${formatNumber(b.acessos)}</td>
                    <td>
                      <div style="display:flex;gap:4px;">
                        <button class="btn btn-secondary btn-sm" onclick="editBook(${b.id})">✏️</button>
                        <button class="btn btn-danger btn-sm" onclick="deleteBook(${b.id})">🗑</button>
                      </div>
                    </td>
                  </tr>
                `).join('')}
              </tbody>
            </table>
          `;
        }
      } catch(e) { console.error(e); }
    }

    function showAddBookModal() {
      openModal('Adicionar Livro', `
        <form id="add-book-form" onsubmit="handleAddBook(event)" enctype="multipart/form-data">
          <div class="form-group">
            <label class="form-label">Título</label>
            <input type="text" class="form-control" name="titulo" required maxlength="255">
          </div>
          <div class="form-group">
            <label class="form-label">Autor</label>
            <input type="text" class="form-control" name="autor" required maxlength="255">
          </div>
          <div class="form-group">
            <label class="form-label">Descrição</label>
            <textarea class="form-control" name="descricao" rows="3" maxlength="2000"></textarea>
          </div>
          <div class="form-group">
            <label class="form-label">Plano Mínimo</label>
            <select class="form-control form-select" name="plano_minimo">
              <option value="normal">Normal</option>
              <option value="pro">PRO</option>
              <option value="pro_max">PRO MAX</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Capa (imagem)</label>
            <input type="file" class="form-control" name="capa" accept="image/*">
          </div>
          <div class="form-group">
            <label class="form-label">Arquivo PDF</label>
            <input type="file" class="form-control" name="arquivo" accept=".pdf" required>
          </div>
          <button type="submit" class="btn btn-primary btn-block">Adicionar Livro</button>
        </form>
      `);
    }

    async function handleAddBook(e) {
      e.preventDefault();
      const form = document.getElementById('add-book-form');
      const fd = new FormData(form);
      
      try {
        const res = await api.postForm('books.php?action=create', fd);
        if (res.success) {
          showToast('Livro adicionado!', 'success');
          closeModal();
          loadAdminBooks();
          loadStats();
        } else {
          showToast(res.error, 'error');
        }
      } catch(e) { showToast('Erro ao adicionar', 'error'); }
    }

    async function deleteBook(id) {
      if (!confirm('Excluir este livro?')) return;
      const res = await api.delete(`books.php?action=delete&id=${id}`);
      if (res.success) {
        showToast('Livro excluído!', 'success');
        loadAdminBooks();
        loadStats();
      } else {
        showToast(res.error, 'error');
      }
    }

    function editBook(id) {
      showToast('Funcionalidade de edição disponível via API', 'info');
    }

    // ============================================
    // Admin Docs
    // ============================================
    async function loadAdminDocs() {
      try {
        const res = await api.get('documents.php?action=list');
        if (res.success) {
          document.getElementById('docs-table-container').innerHTML = `
            <table class="data-table">
              <thead>
                <tr><th>Nome</th><th>Tipo</th><th>Plano</th><th>Downloads</th><th>Ações</th></tr>
              </thead>
              <tbody>
                ${res.documents.map(d => `
                  <tr>
                    <td style="font-weight:600;">${d.nome}</td>
                    <td>${(d.tipo_arquivo || '').toUpperCase()}</td>
                    <td><span class="badge badge-${d.plano_minimo}">${d.plano_minimo === 'pro_max' ? 'PRO MAX' : d.plano_minimo.toUpperCase()}</span></td>
                    <td>${d.downloads}</td>
                    <td><button class="btn btn-danger btn-sm" onclick="deleteDoc(${d.id})">🗑</button></td>
                  </tr>
                `).join('')}
              </tbody>
            </table>
          `;
        }
      } catch(e) { console.error(e); }
    }

    function showAddDocModal() {
      openModal('Adicionar Documento', `
        <form id="add-doc-form" onsubmit="handleAddDoc(event)">
          <div class="form-group">
            <label class="form-label">Nome</label>
            <input type="text" class="form-control" name="nome" required maxlength="255">
          </div>
          <div class="form-group">
            <label class="form-label">Descrição</label>
            <textarea class="form-control" name="descricao" rows="2" maxlength="1000"></textarea>
          </div>
          <div class="form-group">
            <label class="form-label">Plano Mínimo</label>
            <select class="form-control form-select" name="plano_minimo">
              <option value="pro">PRO</option>
              <option value="pro_max">PRO MAX</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Arquivo</label>
            <input type="file" class="form-control" name="arquivo" required accept=".pdf,.doc,.docx,.xls,.xlsx,.pptx,.txt,.zip">
          </div>
          <button type="submit" class="btn btn-primary btn-block">Adicionar</button>
        </form>
      `);
    }

    async function handleAddDoc(e) {
      e.preventDefault();
      const fd = new FormData(document.getElementById('add-doc-form'));
      try {
        const res = await api.postForm('documents.php?action=create', fd);
        if (res.success) {
          showToast('Documento adicionado!', 'success');
          closeModal();
          loadAdminDocs();
        } else {
          showToast(res.error, 'error');
        }
      } catch(e) { showToast('Erro', 'error'); }
    }

    async function deleteDoc(id) {
      if (!confirm('Excluir este documento?')) return;
      const res = await api.delete(`documents.php?action=delete&id=${id}`);
      if (res.success) { showToast('Excluído!', 'success'); loadAdminDocs(); }
    }

    // ============================================
    // Admin Users
    // ============================================
    async function loadAdminUsers() {
      try {
        const res = await api.get('users.php?action=list');
        if (res.success) {
          document.getElementById('users-table-container').innerHTML = `
            <table class="data-table">
              <thead>
                <tr><th>Nome</th><th>Email</th><th>Tipo</th><th>Plano</th><th>Status</th><th>Ações</th></tr>
              </thead>
              <tbody>
                ${res.users.map(u => `
                  <tr>
                    <td style="font-weight:600;">${u.nome}</td>
                    <td class="text-muted">${u.email}</td>
                    <td><span class="badge ${u.tipo === 'admin' ? 'badge-admin' : 'badge-normal'}">${u.tipo.toUpperCase()}</span></td>
                    <td><span class="badge badge-${u.plan_slug}">${u.plan_nome}</span></td>
                    <td><span class="badge ${u.ativo ? 'badge-active' : 'badge-inactive'}">${u.ativo ? 'Ativo' : 'Inativo'}</span></td>
                    <td>
                      <div style="display:flex;gap:4px;">
                        <button class="btn btn-secondary btn-sm" onclick="toggleUserStatus(${u.id}, ${u.ativo})">
                          ${u.ativo ? '🚫' : '✅'}
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="deleteUser(${u.id})">🗑</button>
                      </div>
                    </td>
                  </tr>
                `).join('')}
              </tbody>
            </table>
          `;
        }
      } catch(e) { console.error(e); }
    }

    async function toggleUserStatus(id, currentStatus) {
      const res = await api.post('users.php?action=update', { id, ativo: currentStatus ? 0 : 1 });
      if (res.success) { showToast('Atualizado!', 'success'); loadAdminUsers(); }
    }

    async function deleteUser(id) {
      if (!confirm('Excluir este usuário?')) return;
      const res = await api.delete(`users.php?action=delete&id=${id}`);
      if (res.success) { showToast('Excluído!', 'success'); loadAdminUsers(); loadStats(); }
      else showToast(res.error, 'error');
    }

    // ============================================
    // Admin Plans
    // ============================================
    async function loadAdminPlans() {
      try {
        const res = await api.get('plans.php?action=list');
        if (res.success) {
          document.getElementById('plans-table-container').innerHTML = `
            <table class="data-table">
              <thead>
                <tr><th>Nome</th><th>Limite Livros</th><th>Download</th><th>Preço</th><th>Ações</th></tr>
              </thead>
              <tbody>
                ${res.plans.map(p => `
                  <tr>
                    <td style="font-weight:600;">${p.nome}</td>
                    <td>${p.limite_livros > 0 ? p.limite_livros : 'Ilimitado'}</td>
                    <td>${p.download_permitido ? '✅ Sim' : '❌ Não'}</td>
                    <td>R$ ${parseFloat(p.preco).toFixed(2).replace('.', ',')}</td>
                    <td><button class="btn btn-secondary btn-sm" onclick="editPlan(${p.id}, ${p.limite_livros}, ${p.download_permitido}, ${p.preco})">✏️</button></td>
                  </tr>
                `).join('')}
              </tbody>
            </table>
          `;
        }
      } catch(e) { console.error(e); }
    }

    function editPlan(id, limite, download, preco) {
      openModal('Editar Plano', `
        <form onsubmit="handleUpdatePlan(event, ${id})">
          <div class="form-group">
            <label class="form-label">Limite de Livros (0 = ilimitado)</label>
            <input type="number" class="form-control" name="limite_livros" value="${limite}" min="0">
          </div>
          <div class="form-group">
            <label class="form-label">Download Permitido</label>
            <select class="form-control form-select" name="download_permitido">
              <option value="0" ${!download ? 'selected' : ''}>Não</option>
              <option value="1" ${download ? 'selected' : ''}>Sim</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Preço (R$)</label>
            <input type="number" class="form-control" name="preco" value="${preco}" min="0" step="0.01">
          </div>
          <button type="submit" class="btn btn-primary btn-block">Salvar</button>
        </form>
      `);
    }

    async function handleUpdatePlan(e, id) {
      e.preventDefault();
      const form = e.target;
      const res = await api.post('plans.php?action=update', {
        id,
        limite_livros: parseInt(form.limite_livros.value),
        download_permitido: parseInt(form.download_permitido.value),
        preco: parseFloat(form.preco.value)
      });
      if (res.success) {
        showToast('Plano atualizado!', 'success');
        closeModal();
        loadAdminPlans();
      } else showToast(res.error, 'error');
    }
  </script>
</body>
</html>
