<section class="manual">
    <h1>Catalyst Manual</h1>
    <p class="lead">Panduan lengkap penggunaan mini-framework PHP Native MVC</p>
    
    <nav class="manual-toc">
        <h2>Table of Contents</h2>
        <ul>
            <li><a href="#setup">1. Setup & Installation</a></li>
            <li><a href="#structure">2. Folder Structure</a></li>
            <li><a href="#routing">3. Routing</a></li>
            <li><a href="#controllers">4. Controllers</a></li>
            <li><a href="#models">5. Models & Database</a></li>
            <li><a href="#views">6. Views & Layouts</a></li>
            <li><a href="#helpers">7. Helper Functions</a></li>
            <li><a href="#auth">8. Authentication</a></li>
        </ul>
    </nav>
    
    <article id="setup">
        <h2>1. Setup & Installation</h2>
        <h3>Requirements</h3>
        <ul>
            <li>PHP 8.4+</li>
            <li>MySQL / MariaDB</li>
            <li>Apache with mod_rewrite</li>
        </ul>
        
        <h3>Steps</h3>
        <ol>
            <li>Clone project ke folder web server</li>
            <li>Import <code>database/schema.sql</code></li>
            <li>Edit <code>config/Database.php</code></li>
            <li>Pastikan <code>.htaccess</code> aktif</li>
        </ol>
    </article>
    
    <article id="structure">
        <h2>2. Folder Structure</h2>
        <pre><code>project/
├── app/
│   ├── controllers/    # Extends Controller
│   ├── models/         # Extends Model
│   └── views/          # Layout & Templates
├── config/             # DB Configuration
├── core/               # Engine: Router, Controller, Model
├── libs/               # Library pihak ketiga
├── public/assets/      # CSS, JS, Images
├── index.php           # Front Controller
└── .htaccess           # Apache rewrite</code></pre>
    </article>
    
    <article id="routing">
        <h2>3. Routing</h2>
        <p>Routes di <code>index.php</code>:</p>
        <pre><code>// GET route
$router->get('/', 'PageController@home');

// POST route
$router->post('/login', 'AuthController@login');</code></pre>
    </article>
    
    <article id="controllers">
        <h2>4. Controllers</h2>
        <pre><code>class PageController extends Controller {
    public function home() {
        $this->view('home/index', ['title' => 'Home']);
    }
}</code></pre>
    </article>
    
    <article id="models">
        <h2>5. Models & Database</h2>
        <pre><code>class User extends Model {
    public function getAll() {
        return $this->query("SELECT * FROM users");
    }
    
    public function findByEmail($email) {
        return $this->queryOne("SELECT * FROM users WHERE email = ?", "s", [$email]);
    }
}</code></pre>
    </article>
    
    <article id="helpers">
        <h2>6. Helper Functions</h2>
        <pre><code>$this->view('page', $data); // Render view
$this->redirect('/path');  // Redirect
e($data);                  // Escape XSS
isLoggedIn();              // Auth check
dd($var);                  // Debug dump</code></pre>
    </article>
</section>
