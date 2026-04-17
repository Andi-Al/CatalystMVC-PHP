# 🦾 Catalyst PHP — Mini-Framework

> Native PHP MVC mini-framework yang **simple, lightweight, dan production-ready**. Implementasi referensi utama untuk ekosistem CatalystMVC multi-language.

![PHP Version](https://img.shields.io/badge/PHP-8.4%2B-blue)
![License](https://img.shields.io/badge/License-MIT-green)
![Architecture](https://img.shields.io/badge/Architecture-MVC-orange)

---

## 📑 Table of Contents

- [Overview](#-overview)
- [Key Features](#-key-features)
- [Architecture](#-architecture)
- [Requirements](#-requirements)
- [Quick Start](#-quick-start)
- [Routing](#-routing)
- [Controllers](#-controllers)
- [Models](#-models)
- [Views & Layouts](#-views--layouts)
- [Helper Functions](#-helper-functions)
- [Database](#-database)
- [Security](#-security)
- [Deployment](#-deployment)
- [Project Structure](#-project-structure)
- [License](#-license)

---

## 🔎 Overview

Catalyst PHP adalah **mini-framework** MVC native PHP yang dirancang untuk:

- **Belajar** — Memahami arsitektur MVC dari dasar tanpa abstraksi framework berat
- **Membangun** — Struktur siap pakai untuk aplikasi web skala kecil hingga menengah
- **Reference** — Blueprint untuk porting ke bahasa lain (Go, Rust, Java, Python, dll)

> **Zero Dependencies** — Murni PHP native. Tidak memerlukan Composer untuk berjalan secara default.

---

## ✨ Key Features

| Feature | Deskripsi |
|---------|-----------|
| 🏗️ **MVC Pattern** | Pemisahan ketat Model, View, dan Controller |
| 🚀 **Zero Dependencies** | Tanpa Composer, tanpa library pihak ketiga secara default |
| 🛣️ **Elegant Routing** | Routing berbasis closure & controller method |
| 🎨 **Layout Engine** | Sistem template dengan multiple layouts |
| 🔒 **Security** | XSS protection, prepared statements, session management |
| 🛠️ **Helper Functions** | `dd()`, `redirect()`, `e()`, `setFlash()`, `flash()` |
| 📦 **Libs Support** | Folder `libs/` khusus untuk library tambahan/pihak ketiga |

---

## 🏛️ Architecture

### Front Controller Pattern

Semua request masuk melalui satu titik entri (`index.php`) → Router memetakan URL ke Controller → Controller berinteraksi dengan Model → Controller me-render View dengan Layout.

```
HTTP Request → .htaccess → index.php → Router → Controller → Model → View → Response
```

### Design Principles

1. **Convention over Configuration** — Struktur folder yang konsisten
2. **Thin Controllers, Fat Models** — Logika bisnis di Model, Controller hanya alur
3. **Layouts > Duplikasi** — Wrapper template untuk header/footer yang reusable
4. **Base Classes** — Menggunakan `Core\Controller` dan `Core\Model` untuk standarisasi

---

## 📋 Requirements

| Komponen | Versi | Keterangan |
|----------|-------|------------|
| PHP | 8.4+ | Native, menggunakan fitur modern PHP |
| Database | MySQL / MariaDB | Untuk penyimpanan data |
| Web Server | Apache (mod_rewrite) atau Nginx | URL rewriting |
| Composer | Opsional | Jika ingin menambah library di `vendor/` |

---

## 🚀 Quick Start

### 1. Clone & Setup

```bash
cd PHP/
```

### 2. Database Setup

```bash
# Buat database
mysql -u root -p -e "CREATE DATABASE catalyst_db;"

# Import schema
mysql -u root -p catalyst_db < database/schema.sql
```

### 3. Configuration

Edit `config/Database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'your_password');
define('DB_NAME', 'catalyst_db');
```

### 4. Run

```bash
# Built-in PHP server (development)
php -S localhost:8000

# Akses: http://localhost:8000
```

---

## 🛣️ Routing

Routing didefinisikan di `index.php`:

```php
// Closure route
$router->get('/', function () {
    view('home/index');
});

// Controller route
$router->get('/admin/dashboard', 'AdminController@dashboard');
```

### Route Methods

| Method | Deskripsi |
|--------|-----------|
| `$router->get($uri, $callback)` | Handle GET request |
| `$router->post($uri, $callback)` | Handle POST request |

---

## 🎮 Controllers

Lokasi: `app/controllers/`

Semua controller harus meng-extend `Controller` (Core).

```php
class PageController extends Controller {
    public function home() {
        $this->view('home/index', ['title' => 'Home Page']);
    }
}
```

### Core Controller Features
- `$this->view($path, $data, $layout)` — Render view
- `$this->redirect($url)` — Redirect dengan base path otomatis
- `$this->isPost()` — Cek apakah request berupa POST

---

## 🗄️ Models

Lokasi: `app/models/`

Semua model sebaiknya meng-extend `Model` (Core).

```php
class User extends Model {
    public function findByEmail($email) {
        return $this->queryOne("SELECT * FROM users WHERE email = ?", "s", [$email]);
    }
}
```

### Core Model Features
- `$this->db` — Akses langsung ke koneksi mysqli
- `$this->query($sql, $types, $params)` — Execute & fetch all
- `$this->queryOne($sql, $types, $params)` — Execute & fetch single row

---

## 🎨 Views & Layouts

### Views

Lokasi: `app/views/`

```php
<!-- app/views/home/index.php -->
<h1><?= e($title) ?></h1>
<p>Selamat datang di Catalyst PHP Mini-Framework!</p>
```

### Layouts

Lokasi: `app/views/layouts/`

| Layout | Kegunaan |
|--------|----------|
| `main.php` | Halaman publik (default) |
| `auth.php` | Halaman login/register |
| `admin.php` | Halaman admin dashboard |

---

## 🛠️ Helper Functions

| Fungsi | Deskripsi | Contoh |
|--------|-----------|--------|
| `view($path, $data = [], $layout = 'main')` | Render view (fungsi global) | `view('home/index', $data)` |
| `e($string)` | Escape HTML (XSS protection) | `<?= e($user->name) ?>` |
| `redirect($url)` | Redirect ke URL | `redirect('/login')` |
| `dd($var)` | Dump & Die (debugging) | `dd($data)` |
| `setFlash($key, $message)` | Simpan flash message | `setFlash('success', 'Berhasil!')` |
| `flash($key)` | Ambil & hapus flash message | `flash('success')` |

---

## 🗃️ Database

### Connection

Koneksi menggunakan Singleton pattern untuk efisiensi.

```php
$db = Database::getInstance()->getConnection();
```

---

## 🔐 Security

| Threat | Protection |
|--------|-----------|
| **XSS** | Helper `e()` menggunakan `htmlspecialchars()` |
| **SQL Injection** | Base Model menggunakan Prepared Statements |
| **Session Hijacking** | Regenerate session ID otomatis |

---

## 📁 Project Structure

```
PHP/
├── app/
│   ├── controllers/      # Logika permintaan (extends Controller)
│   ├── models/           # Operasi database (extends Model)
│   └── views/            # Template UI
├── config/
│   └── Database.php      # Konfigurasi database
├── core/
│   ├── Controller.php    # Base Controller
│   ├── Model.php         # Base Model
│   ├── Router.php        # Engine routing
│   └── functions.php     # Helper functions global
├── database/
│   └── schema.sql        # Skema database
├── libs/                 # Library tambahan (Non-Composer)
├── public/
│   └── assets/           # CSS, JS, Images, Fonts
├── vendor/               # Library Composer
├── index.php             # Front Controller (entry point)
├── .htaccess             # Apache URL rewriting
├── README.md             # Dokumentasi utama
└── MANUAL.md             # Panduan lengkap pengembangan
```

---

## 👤 Default Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | `admin@catalyst.local.dev` | `admin123` |

---

## 📝 License

**MIT License** — Part of 🦾 Catalyst-core-fullstack

---

<p align="center">
  <b>Catalyst PHP</b> — A Lightweight Native PHP MVC Mini-Framework.
</p>
