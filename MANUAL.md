# 📘 Catalyst Manual - Panduan Lengkap

Panduan point-by-point untuk **Mini-Framework** PHP Native MVC Catalyst.

---

## 📑 Table of Contents

1. [Setup & Installation](#1-setup--installation)
2. [Folder Structure](#2-folder-structure)
3. [Routing](#3-routing)
4. [Controllers](#4-controllers)
5. [Models & Database](#5-models--database)
6. [Views & Layouts](#6-views--layouts)
7. [Helper Functions](#7-helper-functions)
8. [Authentication](#8-authentication)
9. [Error Handling](#9-error-handling)
10. [Libs & Third Party](#10-libs--third-party)
11. [Best Practices](#11-best-practices)

---

## 1. Setup & Installation

### 1.1 Requirements

| Software | Version | Keterangan |
|----------|---------|------------|
| PHP | 8.4+ | Wajib (menggunakan typed properties & modern syntax) |
| MySQL | 5.7+ / MariaDB 10.3+ | Database |
| Apache | 2.4+ | Dengan mod_rewrite aktif |

### 1.2 Langkah Installation

1. **Clone/Copy project** ke direktori web server.
2. **Buat database** dengan nama `catalyst_db`.
3. **Import schema** dari `database/schema.sql`.
4. **Edit config** di `config/Database.php` sesuai kredensial Anda.
5. **Set permissions** folder agar bisa dibaca oleh web server.

---

## 2. Folder Structure

### 2.1 Root Directory

```
project/
├── app/              # Logika aplikasi (Controller, Model, View)
├── config/           # File konfigurasi (Database, dsb)
├── core/             # Engine Mini-Framework (Router, Base Classes)
├── libs/             # Library pihak ketiga (Non-Composer)
├── public/           # Public assets (CSS, JS, Images)
├── database/         # Script SQL & Migrasi
├── index.php         # Entry point (Front Controller)
└── .htaccess         # Konfigurasi Apache (URL Rewriting)
```

### 2.2 Core Directory (The Engine)

- `Controller.php`: Base class untuk semua controller.
- `Model.php`: Base class untuk interaksi database.
- `Router.php`: Menangani pemetaan URL ke logic.
- `functions.php`: Kumpulan helper functions global.

---

## 3. Routing

### 3.1 Definisi Route

File: `index.php`

```php
// Route dengan Controller
$router->get('/path', 'Controller@method');

// Route dengan Closure
$router->get('/path', function() {
    echo "Hello World";
});
```

---

## 4. Controllers

### 4.1 Struktur Controller

Setiap controller di `app/controllers/` harus meng-extend `Controller`.

```php
class UserController extends Controller {
    
    public function index(): void {
        $users = (new User())->getAll();
        
        $this->view('users/index', [
            'title' => 'Daftar Pengguna',
            'users' => $users
        ]);
    }
}
```

### 4.2 Base Methods

- `$this->view(path, data, layout)`: Merender view.
- `$this->redirect(url)`: Melakukan pengalihan halaman.
- `$this->isPost()`: Mengecek method request.

---

## 5. Models & Database

### 5.1 Base Model

Extend class `Model` untuk mendapatkan fitur database standar.

```php
class User extends Model {
    public function getAll(): array {
        return $this->query("SELECT * FROM users");
    }
}
```

### 5.2 Helper Query

- `$this->query($sql, $types, $params)`: Ambil banyak data.
- `$this->queryOne($sql, $types, $params)`: Ambil satu data.

---

## 6. Views & Layouts

### 6.1 Layout Engine

View dirender di dalam layout. Secara default menggunakan layout `main`.

```php
// Menggunakan layout berbeda
$this->view('auth/login', $data, 'auth');
```

---

## 7. Helper Functions

| Function | Description | Example |
|----------|-------------|---------|
| `view()` | Render view global | `view('home/index')` |
| `redirect()` | Redirect URL | `redirect('/home')` |
| `e()` | Escape XSS (Wajib di View) | `<?= e($data) ?>` |
| `dd()` | Debugging (Dump & Die) | `dd($variable)` |

---

## 10. Libs & Third Party

Folder `libs/` digunakan untuk menaruh library PHP yang tidak menggunakan Composer atau library buatan sendiri yang bersifat standalone.

**Cara Penggunaan:**
1. Masukkan file library ke folder `libs/`.
2. Pastikan nama file sama dengan nama class (misal: `Mailer.php`).
3. Class tersebut akan ter-autoload otomatis oleh `index.php`.

---

## 11. Best Practices

1. **Gunakan `e()`** di setiap output variabel pada View untuk mencegah XSS.
2. **Jangan tulis SQL** di Controller. Gunakan Model.
3. **Gunakan Prepared Statements** (sudah didukung di Base Model) untuk mencegah SQL Injection.
4. **Namespace**: Mini-framework ini menggunakan autoloading sederhana berbasis folder.

---

**Catalyst Manual** - Mini-Framework Edition | PHP 8.4+
