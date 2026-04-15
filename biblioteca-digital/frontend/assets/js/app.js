/**
 * Biblioteca Digital - Core JavaScript
 * Módulo principal: API, Auth, UI Utils
 */

// ============================================
// CONFIGURAÇÃO
// ============================================
const API_URL = 'http://localhost/biblioteca-digital/backend';

// ============================================
// API Helper
// ============================================
const api = {
  async get(endpoint) {
    const res = await fetch(`${API_URL}/${endpoint}`, { credentials: 'include' });
    return res.json();
  },
  async post(endpoint, data) {
    const res = await fetch(`${API_URL}/${endpoint}`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'include',
      body: JSON.stringify(data)
    });
    return res.json();
  },
  async postForm(endpoint, formData) {
    const res = await fetch(`${API_URL}/${endpoint}`, {
      method: 'POST',
      credentials: 'include',
      body: formData
    });
    return res.json();
  },
  async delete(endpoint) {
    const res = await fetch(`${API_URL}/${endpoint}`, {
      method: 'DELETE',
      credentials: 'include'
    });
    return res.json();
  }
};

// ============================================
// Toast Notifications
// ============================================
function showToast(message, type = 'info') {
  let container = document.querySelector('.toast-container');
  if (!container) {
    container = document.createElement('div');
    container.className = 'toast-container';
    document.body.appendChild(container);
  }
  
  const icons = {
    success: '✓',
    error: '✕',
    warning: '⚠',
    info: 'ℹ'
  };
  
  const toast = document.createElement('div');
  toast.className = `toast ${type}`;
  toast.innerHTML = `<span>${icons[type] || 'ℹ'}</span><span>${message}</span>`;
  container.appendChild(toast);
  
  setTimeout(() => {
    toast.style.opacity = '0';
    toast.style.transform = 'translateX(100%)';
    toast.style.transition = 'all 0.3s ease';
    setTimeout(() => toast.remove(), 300);
  }, 3500);
}

// ============================================
// Page Loader
// ============================================
function hideLoader() {
  const loader = document.querySelector('.page-loader');
  if (loader) {
    setTimeout(() => loader.classList.add('hidden'), 300);
  }
}

function showLoader() {
  const loader = document.querySelector('.page-loader');
  if (loader) loader.classList.remove('hidden');
}

// ============================================
// Auth State
// ============================================
function getUser() {
  const data = localStorage.getItem('bd_user');
  return data ? JSON.parse(data) : null;
}

function setUser(user) {
  localStorage.setItem('bd_user', JSON.stringify(user));
}

function clearUser() {
  localStorage.removeItem('bd_user');
}

function isLoggedIn() {
  return getUser() !== null;
}

function isAdmin() {
  const user = getUser();
  return user && user.tipo === 'admin';
}

function requireLogin() {
  if (!isLoggedIn()) {
    window.location.href = 'login.html';
    return false;
  }
  return true;
}

// ============================================
// Modal
// ============================================
function openModal(title, content, footer = '') {
  closeModal();
  const overlay = document.createElement('div');
  overlay.className = 'modal-overlay';
  overlay.onclick = (e) => { if (e.target === overlay) closeModal(); };
  
  overlay.innerHTML = `
    <div class="modal">
      <div class="modal-header">
        <h3>${title}</h3>
        <button class="modal-close" onclick="closeModal()">&times;</button>
      </div>
      <div class="modal-body">${content}</div>
      ${footer ? `<div class="modal-footer">${footer}</div>` : ''}
    </div>
  `;
  document.body.appendChild(overlay);
  document.body.style.overflow = 'hidden';
}

function closeModal() {
  const overlay = document.querySelector('.modal-overlay');
  if (overlay) {
    overlay.remove();
    document.body.style.overflow = '';
  }
}

// ============================================
// Skeleton Loading
// ============================================
function renderBookSkeletons(count = 8) {
  let html = '';
  for (let i = 0; i < count; i++) {
    html += `
      <div class="book-card">
        <div class="skeleton skeleton-cover"></div>
        <div class="skeleton skeleton-text"></div>
        <div class="skeleton skeleton-text-sm"></div>
      </div>
    `;
  }
  return html;
}

// ============================================
// Navbar
// ============================================
function renderNavbar() {
  const user = getUser();
  const initial = user ? user.nome.charAt(0).toUpperCase() : '?';
  
  return `
    <nav class="navbar">
      <a href="index.html" class="navbar-brand">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
          <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
        </svg>
        BiblioDigital
      </a>
      <div class="navbar-actions">
        ${user ? `
          ${user.tipo === 'admin' ? '<a href="dashboard.html" class="btn btn-sm btn-secondary">Admin</a>' : ''}
          <div class="navbar-avatar" onclick="showUserMenu()">${initial}</div>
        ` : `
          <a href="login.html" class="btn btn-sm btn-primary">Entrar</a>
        `}
      </div>
    </nav>
  `;
}

function showUserMenu() {
  const user = getUser();
  if (!user) return;
  
  const planBadge = {
    normal: 'badge-normal',
    pro: 'badge-pro',
    pro_max: 'badge-pro_max'
  };
  
  openModal('Minha Conta', `
    <div style="text-align:center; margin-bottom:16px;">
      <div class="navbar-avatar" style="width:60px;height:60px;font-size:1.5rem;margin:0 auto 12px;">
        ${user.nome.charAt(0).toUpperCase()}
      </div>
      <h3 style="font-size:1.1rem;font-weight:700;">${user.nome}</h3>
      <p class="text-muted text-sm">${user.email}</p>
      <span class="badge ${planBadge[user.plano] || 'badge-normal'}" style="margin-top:8px;">
        ${(user.plano_nome || user.plano || 'Normal').toUpperCase()}
      </span>
    </div>
    <hr style="border:none;border-top:1px solid var(--border);margin:16px 0;">
    <button class="btn btn-accent btn-block mb-2" onclick="window.location.href='index.html#plans'">
      ⬆ Upgrade de Plano
    </button>
    <button class="btn btn-danger btn-block" onclick="logout()">
      Sair da Conta
    </button>
  `);
}

async function logout() {
  await api.get('auth.php?action=logout');
  clearUser();
  closeModal();
  window.location.href = 'login.html';
}

// ============================================
// Bottom Navigation
// ============================================
function renderBottomNav(active = 'home') {
  return `
    <nav class="bottom-nav">
      <a href="index.html" class="nav-item ${active === 'home' ? 'active' : ''}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
          <polyline points="9 22 9 12 15 12 15 22"></polyline>
        </svg>
        Início
      </a>
      <a href="index.html#books" class="nav-item ${active === 'books' ? 'active' : ''}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
          <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
        </svg>
        Livros
      </a>
      <a href="index.html#docs" class="nav-item ${active === 'docs' ? 'active' : ''}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
          <polyline points="14 2 14 8 20 8"></polyline>
        </svg>
        Docs
      </a>
      <button class="nav-item" onclick="showUserMenu()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
          <circle cx="12" cy="7" r="4"></circle>
        </svg>
        Perfil
      </button>
    </nav>
  `;
}

// ============================================
// Book Viewer
// ============================================
function openViewer(title, url) {
  const viewer = document.createElement('div');
  viewer.className = 'viewer-container';
  viewer.id = 'book-viewer';
  viewer.innerHTML = `
    <div class="viewer-header">
      <h4>${title}</h4>
      <button onclick="closeViewer()" style="background:none;border:none;color:white;font-size:1.3rem;">&times;</button>
    </div>
    <div class="viewer-body">
      <iframe src="${url}#toolbar=0&navpanes=0" sandbox="allow-same-origin allow-scripts"></iframe>
    </div>
  `;
  document.body.appendChild(viewer);
  document.body.style.overflow = 'hidden';
}

function closeViewer() {
  const viewer = document.getElementById('book-viewer');
  if (viewer) {
    viewer.remove();
    document.body.style.overflow = '';
  }
}

// ============================================
// Utility: Format numbers
// ============================================
function formatNumber(n) {
  if (n >= 1000000) return (n / 1000000).toFixed(1) + 'M';
  if (n >= 1000) return (n / 1000).toFixed(1) + 'K';
  return n.toString();
}

// ============================================
// Utility: Format file size
// ============================================
function formatSize(bytes) {
  if (bytes >= 1073741824) return (bytes / 1073741824).toFixed(1) + ' GB';
  if (bytes >= 1048576) return (bytes / 1048576).toFixed(1) + ' MB';
  if (bytes >= 1024) return (bytes / 1024).toFixed(1) + ' KB';
  return bytes + ' B';
}

// ============================================
// Init
// ============================================
document.addEventListener('DOMContentLoaded', () => {
  hideLoader();
});
