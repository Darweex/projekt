<?php
// api_todos.php – AJAX endpoint pre správu úloh
session_start();
require 'config.php';
requireLogin();

header('Content-Type: application/json; charset=utf-8');

$user   = currentUser();
$pdo    = getPDO();
$action = $_GET['action'] ?? $_POST['action'] ?? '';

// ── Pomocná funkcia ──────────────────────────
function jsonOut(mixed $data, int $code = 200): void {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// ══════════════════════════════════════════════
// GET – načítaj úlohy
// ══════════════════════════════════════════════
if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'list') {
    $filter = $_GET['filter'] ?? 'all';

    $sql = 'SELECT id, title, description, completed,
                   DATE_FORMAT(created_at, "%Y-%m-%d") AS created
            FROM todos
            WHERE user_id = ?';

    $params = [$user['id']];

    if ($filter === 'done')    { $sql .= ' AND completed = 1'; }
    if ($filter === 'pending') { $sql .= ' AND completed = 0'; }

    $sql .= ' ORDER BY created_at DESC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $todos = $stmt->fetchAll();

    // Prekonvertuj completed na bool
    foreach ($todos as &$t) {
        $t['completed'] = (bool)$t['completed'];
    }

    jsonOut(['todos' => $todos]);
}

// ══════════════════════════════════════════════
// POST – vytvor úlohu
// ══════════════════════════════════════════════
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'create') {
    $data  = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $title = trim($data['title'] ?? '');
    $desc  = trim($data['description'] ?? '');

    if ($title === '') jsonOut(['error' => 'Názov úlohy je povinný.'], 422);

    $stmt = $pdo->prepare(
        'INSERT INTO todos (user_id, title, description, completed) VALUES (?, ?, ?, 0)'
    );
    $stmt->execute([$user['id'], $title, $desc]);
    $newId = (int)$pdo->lastInsertId();

    $row = $pdo->prepare(
        'SELECT id, title, description, completed,
                DATE_FORMAT(created_at, "%Y-%m-%d") AS created
         FROM todos WHERE id = ?'
    );
    $row->execute([$newId]);
    $todo = $row->fetch();
    $todo['completed'] = false;

    jsonOut(['todo' => $todo]);
}

// ══════════════════════════════════════════════
// POST – prepni completed
// ══════════════════════════════════════════════
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'toggle') {
    $data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $id   = (int)($data['id'] ?? 0);

    $stmt = $pdo->prepare(
        'UPDATE todos SET completed = NOT completed
         WHERE id = ? AND user_id = ?'
    );
    $stmt->execute([$id, $user['id']]);

    if ($stmt->rowCount() === 0) jsonOut(['error' => 'Úloha nenájdená.'], 404);

    $row = $pdo->prepare('SELECT completed FROM todos WHERE id = ?');
    $row->execute([$id]);
    $t = $row->fetch();

    jsonOut(['id' => $id, 'completed' => (bool)$t['completed']]);
}

// ══════════════════════════════════════════════
// POST – uprav úlohu
// ══════════════════════════════════════════════
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'update') {
    $data  = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $id    = (int)($data['id']          ?? 0);
    $title = trim($data['title']        ?? '');
    $desc  = trim($data['description']  ?? '');

    if ($title === '') jsonOut(['error' => 'Názov je povinný.'], 422);

    $stmt = $pdo->prepare(
        'UPDATE todos SET title = ?, description = ?
         WHERE id = ? AND user_id = ?'
    );
    $stmt->execute([$title, $desc, $id, $user['id']]);

    if ($stmt->rowCount() === 0) jsonOut(['error' => 'Úloha nenájdená.'], 404);

    jsonOut(['id' => $id, 'title' => $title, 'description' => $desc]);
}

// ══════════════════════════════════════════════
// POST – zmaž úlohu
// ══════════════════════════════════════════════
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'delete') {
    $data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $id   = (int)($data['id'] ?? 0);

    $stmt = $pdo->prepare('DELETE FROM todos WHERE id = ? AND user_id = ?');
    $stmt->execute([$id, $user['id']]);

    if ($stmt->rowCount() === 0) jsonOut(['error' => 'Úloha nenájdená.'], 404);

    jsonOut(['deleted' => $id]);
}

// ══════════════════════════════════════════════
// GET – štatistiky pre domovskú stránku
// ══════════════════════════════════════════════
if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'stats') {
    $s = $pdo->prepare(
        'SELECT
           COUNT(*)                        AS total,
           SUM(completed = 1)              AS done,
           SUM(completed = 0)              AS pending
         FROM todos WHERE user_id = ?'
    );
    $s->execute([$user['id']]);
    $stats = $s->fetch();

    $m = $pdo->prepare('SELECT COUNT(*) AS msgs FROM messages WHERE user_id = ?');
    $m->execute([$user['id']]);
    $msgs = $m->fetch();

    // 5 posledných úloh
    $r = $pdo->prepare(
        'SELECT id, title, description, completed,
                DATE_FORMAT(created_at, "%Y-%m-%d") AS created
         FROM todos WHERE user_id = ?
         ORDER BY created_at DESC LIMIT 5'
    );
    $r->execute([$user['id']]);
    $recent = $r->fetchAll();
    foreach ($recent as &$t) $t['completed'] = (bool)$t['completed'];

    jsonOut([
        'total'   => (int)$stats['total'],
        'done'    => (int)$stats['done'],
        'pending' => (int)$stats['pending'],
        'msgs'    => (int)$msgs['msgs'],
        'recent'  => $recent,
    ]);
}

jsonOut(['error' => 'Neznáma akcia.'], 400);