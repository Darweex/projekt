<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

function jsonOut(mixed $data, int $code = 200): void {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

try {

    require 'config.php';
    requireLogin();

    $user   = currentUser();
    $pdo    = getPDO();
    $action = $_GET['action'] ?? $_POST['action'] ?? '';

    // ══════════════════════════════════════════════
    // GET – načítaj správy
    // ══════════════════════════════════════════════
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'list') {

        $since = (int)($_GET['since'] ?? 0);

        $sql = 'SELECT m.id, m.user_id, u.username,
                       m.message,
                       DATE_FORMAT(m.created_at, "%Y-%m-%d %H:%i") AS created
                FROM messages m
                JOIN users u ON u.id = m.user_id';

        $params = [];

        if ($since > 0) {
            $sql .= ' WHERE m.id > ?';
            $params[] = $since;
        }

        $sql .= ' ORDER BY m.created_at ASC LIMIT 100';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        jsonOut([
            'messages' => $stmt->fetchAll()
        ]);
    }

    // ══════════════════════════════════════════════
    // SEND
    // ══════════════════════════════════════════════
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'send') {

        $data = json_decode(file_get_contents('php://input'), true) ?? $_POST;

        $message = trim($data['message'] ?? '');

        if ($message === '') {
            jsonOut(['error' => 'Prázdna správa'], 422);
        }

        $stmt = $pdo->prepare(
            'INSERT INTO messages (user_id, message)
             VALUES (?, ?)'
        );

        $stmt->execute([
            $user['id'],
            $message
        ]);

        jsonOut([
            'success' => true
        ]);
    }

    jsonOut([
        'error' => 'Neznáma akcia'
    ], 400);

} catch (Throwable $e) {

    jsonOut([
        'error' => $e->getMessage()
    ], 500);

}