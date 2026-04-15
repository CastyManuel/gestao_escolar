<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="BiblioDigital - Sua biblioteca digital moderna. Acesse milhares de livros e documentos.">
  <title>BiblioDigital - Biblioteca Digital</title>
  <link rel="manifest" href="manifest.json">
  <meta name="theme-color" content="#2563eb">
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%232563eb'%3E%3Cpath d='M4 19.5A2.5 2.5 0 0 1 6.5 17H20V2H6.5A2.5 2.5 0 0 0 4 4.5v15z'/%3E%3C/svg%3E">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <!-- Page Loader -->
  <div class="page-loader">
    <div class="loader-spinner"></div>
  </div>

  <!-- Navbar -->
  <div id="navbar-container"></div>

  <!-- Main Content -->
  <main class="main-content">
    <div class="container">
      <!-- Hero Section -->
      <div style="text-align:center; padding:20px 0 28px;" class="fade-in-up">
        <h1 style="font-size:1.6rem; font-weight:800; color:var(--text); margin-bottom:6px;">
          📚 BiblioDigital
        </h1>
        <p style="color:var(--text-light); font-size:0.9rem;">
          Sua biblioteca digital. Leia a qualquer hora, em qualquer lugar.
        </p>
      </div>

      <!-- Search -->
      <div class="search-bar">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="11" cy="11" r="8"></circle>
          <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
        <input type="text" id="search-input" placeholder="Pesquisar livros..." oninput="debounceSearch()">
      </div>

      <!-- Categories -->
      <div class="category-pills" id="categories-container">
        <button class="pill active" data-id="0" onclick="filterCategory(0, this)">Todos</button>
      </div>

      <!-- Books Section -->
      <div class="section-header" id="books">
        <h2 class="section-title">Livros</h2>
        <span class="text-muted text-sm" id="books-count"></span>
      </div>
      <div class="books-grid" id="books-grid"></div>

      <!-- Load More -->
      <div class="text-center mt-4" id="load-more-container" style="display:none;">
        <button class="btn btn-secondary" onclick="loadMoreBooks()">Carregar mais</button>
      </div>

      <!-- Documents Section -->
      <div class="section-header mt-4" id="docs" style="padding-top:16px;">
        <h2 class="section-title">📄 Documentos</h2>
      </div>
      <div id="docs-grid" style="display:grid; gap:12px;"></div>

      <!-- Plans Section -->
      <div id="plans" style="padding-top:24px;">
        <div class="section-header">
          <h2 class="section-title">💎 Planos</h2>
        </div>
        <div class="plans-grid" id="plans-grid"></div>
      </div>
    </div>
  </main>

  <!-- Bottom Nav -->
  <div id="bottom-nav-container"></div>

  <script src="assets/js/app.js"></script>
  <script>
    // State
    let currentPage = 1;
    let currentSearch = '';
    let currentCategory = 0;
    let totalPages = 1;
    let searchTimeout;

    // Init
    document.addEventListener('DOMContentLoaded', async () => {
      document.getElementById('navbar-container').innerHTML = renderNavbar();
      document.getElementById('bottom-nav-container').innerHTML = renderBottomNav('home');
      
      // Show skeletons
      document.getElementById('books-grid').innerHTML = renderBookSkeletons(8);
      
      // Load data in parallel
      await Promise.all([
        loadCategories(),
        loadBooks(),
        loadDocuments(),
        loadPlans()
      ]);
      
      hideLoader();
    });

    // Load Categories
    async function loadCategories() {
      try {
        // Categories are loaded from books endpoint context, using static for now
        const container = document.getElementById('categories-container');
        const res = await api.get('books.php?action=list&limit=1');
        // We'll just use the pill buttons already there plus fetch categories from a simple endpoint
      } catch(e) { console.error(e); }
    }

    // Load Books
    async function loadBooks(append = false) {
      try {
        const params = new URLSearchParams({
          action: 'list',
          page: currentPage,
          limit: 12,
          search: currentSearch,
          category: currentCategory
        });
        
        const res = await api.get(`books.php?${params}`);
        
        if (res.success) {
          const grid = document.getElementById('books-grid');
          const html = res.books.map((book, i) => renderBookCard(book, i)).join('');
          
          if (append) {
            grid.innerHTML += html;
          } else {
            grid.innerHTML = html || '<div class="empty-state"><h3>Nenhum livro encontrado</h3><p class="text-muted">Tente outra pesquisa</p></div>';
          }
          
          totalPages = res.pages;
          document.getElementById('books-count').textContent = `${res.total} livro(s)`;
          document.getElementById('load-more-container').style.display = 
            currentPage < totalPages ? 'block' : 'none';
        }
      } catch(e) {
        document.getElementById('books-grid').innerHTML = 
          '<div class="empty-state"><h3>Erro ao carregar livros</h3></div>';
      }
    }

    // Render Book Card
    function renderBookCard(book, index) {
      const planBadges = { pro: 'PRO', pro_max: 'PRO MAX' };
      const badge = planBadges[book.plano_minimo] || '';
      const coverUrl = book.capa 
        ? `${API_URL}/../uploads/livros/${book.capa}` 
        : '';
      
      return `
        <div class="book-card" style="animation-delay: ${index * 0.05}s">
          <div class="book-card-cover" onclick="viewBook(${book.id}, '${book.titulo.replace(/'/g, "\\'")}')">
            ${coverUrl 
              ? `<img src="${coverUrl}" alt="${book.titulo}" loading="lazy">` 
              : `<span class="cover-placeholder">📖</span>`
            }
            ${badge ? `<span class="book-card-badge">${badge}</span>` : ''}
          </div>
          <div class="book-card-info">
            <div class="book-card-title">${book.titulo}</div>
            <div class="book-card-author">${book.autor}</div>
          </div>
          <div class="book-card-footer">
            <span class="book-card-views">👁 ${formatNumber(book.acessos)}</span>
            <button class="btn btn-primary btn-sm" onclick="viewBook(${book.id}, '${book.titulo.replace(/'/g, "\\'")}')">
              Ver
            </button>
          </div>
        </div>
      `;
    }

    // View Book
    async function viewBook(id, title) {
      if (!requireLogin()) return;
      
      showToast('Carregando livro...', 'info');
      const res = await api.get(`books.php?action=view&id=${id}`);
      
      if (res.success) {
        openViewer(title, res.book.arquivo_url);
      } else if (res.upgrade_required) {
        showUpgradeModal(res.error);
      } else {
        showToast(res.error || 'Erro ao abrir livro', 'error');
      }
    }

    // Search
    function debounceSearch() {
      clearTimeout(searchTimeout);
      searchTimeout = setTimeout(() => {
        currentSearch = document.getElementById('search-input').value.trim();
        currentPage = 1;
        document.getElementById('books-grid').innerHTML = renderBookSkeletons(8);
        loadBooks();
      }, 400);
    }

    // Filter Category
    function filterCategory(id, el) {
      document.querySelectorAll('.pill').forEach(p => p.classList.remove('active'));
      el.classList.add('active');
      currentCategory = id;
      currentPage = 1;
      document.getElementById('books-grid').innerHTML = renderBookSkeletons(8);
      loadBooks();
    }

    // Load More
    function loadMoreBooks() {
      currentPage++;
      loadBooks(true);
    }

    // Load Documents
    async function loadDocuments() {
      try {
        const res = await api.get('documents.php?action=list');
        if (res.success && res.documents.length > 0) {
          const grid = document.getElementById('docs-grid');
          grid.innerHTML = res.documents.map(doc => `
            <div class="card" style="animation: fadeInUp 0.5s ease forwards;">
              <div class="card-body" style="display:flex; align-items:center; justify-content:space-between; gap:12px;">
                <div>
                  <div style="font-weight:600; font-size:0.9rem;">${doc.nome}</div>
                  <div class="text-muted text-sm">${doc.tipo_arquivo ? doc.tipo_arquivo.toUpperCase() : 'DOC'} · ${formatSize(doc.tamanho || 0)}</div>
                </div>
                <div style="display:flex; align-items:center; gap:8px;">
                  <span class="badge badge-${doc.plano_minimo}">${doc.plano_minimo === 'pro_max' ? 'PRO MAX' : doc.plano_minimo.toUpperCase()}</span>
                  <button class="btn btn-primary btn-sm" onclick="downloadDoc(${doc.id})">⬇</button>
                </div>
              </div>
            </div>
          `).join('');
        } else {
          document.getElementById('docs-grid').innerHTML = '<p class="text-muted text-sm">Nenhum documento disponível.</p>';
        }
      } catch(e) { console.error(e); }
    }

    // Download Document
    async function downloadDoc(id) {
      if (!requireLogin()) return;
      
      const user = getUser();
      if (user.plano === 'normal') {
        showUpgradeModal('Seu plano não permite downloads. Faça upgrade para PRO ou PRO MAX.');
        return;
      }
      
      window.open(`${API_URL}/documents.php?action=download&id=${id}`, '_blank');
    }

    // Load Plans
    async function loadPlans() {
      try {
        const res = await api.get('plans.php?action=list');
        if (res.success) {
          const grid = document.getElementById('plans-grid');
          grid.innerHTML = res.plans.map((plan, i) => `
            <div class="plan-card ${i === 1 ? 'featured' : ''}">
              <div class="plan-name">${plan.nome}</div>
              <div class="plan-price">
                ${plan.preco > 0 ? `R$ ${parseFloat(plan.preco).toFixed(2).replace('.', ',')}` : 'Grátis'}
                ${plan.preco > 0 ? '<span>/mês</span>' : ''}
              </div>
              <ul class="plan-features">
                <li>${plan.limite_livros > 0 ? `Até ${plan.limite_livros} livros` : 'Livros ilimitados'}</li>
                <li>${plan.download_permitido ? 'Download de documentos' : 'Sem download'}</li>
                <li>${plan.prioridade ? 'Prioridade no sistema' : 'Acesso padrão'}</li>
              </ul>
              <button class="btn ${i === 1 ? 'btn-primary' : 'btn-secondary'} btn-block">
                ${plan.preco > 0 ? 'Assinar' : 'Plano atual'}
              </button>
            </div>
          `).join('');
        }
      } catch(e) { console.error(e); }
    }

    // Upgrade Modal
    function showUpgradeModal(message) {
      openModal('🔒 Acesso Restrito', `
        <div class="upgrade-banner" style="margin:0;">
          <h3>Upgrade Necessário</h3>
          <p>${message}</p>
          <a href="index.html#plans" class="btn btn-accent" onclick="closeModal()">
            Ver Planos
          </a>
        </div>
      `);
    }
  </script>
</body>
</html>
