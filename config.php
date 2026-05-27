    <?php
    // ── Nastavenia databázy ──────────────────────
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'devapp');
    define('DB_USER', 'root');
    define('DB_PASS', 'root');          // zmeň na svoje heslo ak ho máš
    define('DB_CHARSET', 'utf8mb4');
    
    function getPDO(): PDO {
        static $pdo = null;
        if ($pdo === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }
        return $pdo;
    }
    
    // ── Session helper ───────────────────────────
    function requireLogin(): void {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (empty($_SESSION['user_id'])) {
            header('Location: index.php');
            exit;
        }
    }
    
    function currentUser(): array {
        return [
            'id'       => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
        ];
    }
    
    // ── CSRF helper ──────────────────────────────
    function csrfToken(): string {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }
    
    function verifyCsrf(): void {
        $token = $_POST['csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (!hash_equals($_SESSION['csrf'] ?? '', $token)) {
            http_response_code(403);
            exit('Neplatný CSRF token.');
        }
    }
