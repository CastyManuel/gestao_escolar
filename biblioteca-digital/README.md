# 📚 BiblioDigital - Biblioteca Digital

Sistema completo de biblioteca digital com PHP + MySQL.

## Requisitos

- PHP 7.4+ (com extensão PDO MySQL)
- MySQL 5.7+ ou MariaDB 10+
- Servidor Apache/Nginx

## Instalação

### 1. Banco de Dados
```sql
mysql -u root -p < database/script.sql
```

### 2. Configuração
Edite `backend/config.php`:
- `DB_HOST` - Host do MySQL
- `DB_NAME` - Nome do banco (`biblioteca_digital`)
- `DB_USER` - Usuário MySQL
- `DB_PASS` - Senha MySQL
- `SITE_URL` - URL base do projeto

### 3. Permissões
```bash
chmod -R 775 uploads/
```

### 4. Apache (.htaccess)
Crie `.htaccess` na raiz se necessário para rewrite.

## Acesso Admin

- **Email:** admin@biblioteca.com
- **Senha:** admin123

## Estrutura

```
biblioteca-digital/
├── database/script.sql      # Schema MySQL
├── backend/
│   ├── config.php           # Configuração e conexão
│   ├── auth.php             # Login, registro, logout
│   ├── books.php            # CRUD livros
│   ├── documents.php        # CRUD documentos
│   ├── users.php            # CRUD usuários (admin)
│   ├── plans.php            # Gestão de planos
│   ├── stats.php            # Estatísticas dashboard
│   └── serve.php            # Servir PDFs (sem download)
├── frontend/
│   ├── index.html           # Página principal
│   ├── login.html           # Login
│   ├── register.html        # Registro
│   ├── dashboard.html       # Painel admin
│   ├── manifest.json        # PWA
│   ├── sw.js                # Service Worker
│   └── assets/
│       ├── css/style.css    # Design system
│       └── js/app.js        # Core JavaScript
└── uploads/
    ├── livros/              # PDFs e capas
    └── documentos/          # Documentos download
```

## Planos

| Plano    | Livros | Download | Preço    |
|----------|--------|----------|----------|
| Normal   | 5      | ❌       | Grátis   |
| PRO      | 50     | ✅       | R$ 19,90 |
| PRO MAX  | ∞      | ✅       | R$ 39,90 |

## Segurança

- Senhas com `password_hash()` (bcrypt)
- PDO com prepared statements (anti SQL injection)
- Validação e sanitização de inputs
- Controle de sessão PHP
- Arquivos servidos inline (sem download direto de livros)
