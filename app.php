<?php
// app.php – hlavná aplikácia (len pre prihlásených)
session_start();
require 'config.php';
requireLogin();
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="sk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DevApp</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Mono:wght@400;500&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --bg: #0f0f11; --surface: #18181d; --surface2: #222229;
      --border: #2e2e38; --accent: #c8f04b; --accent2: #7c6fff;
      --danger: #ff4d6d; --text: #e8e8ef; --muted: #72727e; --radius: 10px;
    }
    html { font-size: 16px; scroll-behavior: smooth; }
    body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; line-height: 1.6; }

    /* NAV */
    .navbar { background: var(--surface); border-bottom: 1px solid var(--border); position: sticky; top: 0; z-index: 100; }
    .navbar-inner { max-width: 960px; margin: 0 auto; padding: 0 1.25rem; display: flex; align-items: center; justify-content: space-between; height: 60px; gap: 1rem; }
    .brand { font-family: 'DM Serif Display', serif; font-size: 1.4rem; color: var(--text); display: flex; align-items: center; gap: .5rem; cursor: pointer; }
    .brand .dot { width: 8px; height: 8px; background: var(--accent); border-radius: 50%; }
    .nav-links { display: flex; align-items: center; gap: .2rem; }
    .nav-links button { font-family: 'DM Sans', sans-serif; font-size: .875rem; font-weight: 500; color: var(--muted); padding: .4rem .85rem; border-radius: 6px; border: none; background: transparent; cursor: pointer; transition: color .15s, background .15s; }
    .nav-links button:hover { color: var(--text); background: var(--surface2); }
    .nav-links button.active { color: var(--accent); background: rgba(200,240,75,.08); }
    .avatar { width: 32px; height: 32px; background: var(--accent2); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: .75rem; font-weight: 600; color: #fff; text-transform: uppercase; }
    .nav-user { display: flex; align-items: center; gap: .6rem; font-size: .875rem; color: var(--muted); }
    .btn-ghost { background: transparent; color: var(--muted); border: 1px solid transparent; border-radius: 7px; padding: .35rem .8rem; font-family: 'DM Sans', sans-serif; font-size: .8rem; cursor: pointer; transition: all .15s; }
    .btn-ghost:hover { color: var(--text); background: var(--surface2); }

    /* LAYOUT */
    .container { max-width: 960px; margin: 0 auto; padding: 2.5rem 1.25rem 4rem; }
    .page { display: none; }
    .page.active { display: block; }

    /* PAGE HEADER */
    .page-header { margin-bottom: 2rem; }
    .page-header h1 { font-family: 'DM Serif Display', serif; font-size: 2rem; margin-bottom: .25rem; }
    .page-header p { color: var(--muted); font-size: .95rem; }
    .page-header-row { display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: 1rem; }

    /* CARDS */
    .card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.5rem; margin-bottom: 1.25rem; }
    .card-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.25rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border); }
    .card-title { font-family: 'DM Serif Display', serif; font-size: 1.2rem; }

    /* BUTTONS */
    .btn { display: inline-flex; align-items: center; gap: .4rem; font-family: 'DM Sans', sans-serif; font-size: .875rem; font-weight: 500; padding: .5rem 1.1rem; border-radius: 7px; border: 1px solid transparent; cursor: pointer; transition: all .15s; white-space: nowrap; }
    .btn-primary { background: var(--accent); color: #0f0f11; border-color: var(--accent); }
    .btn-primary:hover { background: #d4f567; }
    .btn-secondary { background: var(--surface2); color: var(--text); border-color: var(--border); }
    .btn-secondary:hover { background: #2a2a34; }
    .btn-sm { font-size: .8rem; padding: .35rem .8rem; }
    .btn-icon { padding: .45rem; border-radius: 7px; background: var(--surface2); border: 1px solid var(--border); color: var(--muted); cursor: pointer; transition: all .15s; display: inline-flex; align-items: center; justify-content: center; font-size: 1rem; }
    .btn-icon:hover { color: var(--text); background: #2a2a34; }
    .btn-icon.del:hover { color: var(--danger); }

    /* FORMS */
    .form-group { margin-bottom: 1.1rem; }
    label { display: block; font-size: .78rem; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; color: var(--muted); margin-bottom: .4rem; }
    input[type="text"], textarea {
      width: 100%; background: var(--surface2); border: 1px solid var(--border);
      border-radius: 7px; padding: .6rem .85rem; color: var(--text);
      font-family: 'DM Sans', sans-serif; font-size: .9rem; outline: none;
      transition: border-color .15s, box-shadow .15s;
    }
    input:focus, textarea:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(200,240,75,.12); }
    input::placeholder, textarea::placeholder { color: var(--muted); }
    textarea { resize: vertical; min-height: 44px; max-height: 120px; }
    .form-row { display: flex; gap: .75rem; }
    .form-row .form-group { flex: 1; }

    /* ALERTS */
    .alert { padding: .75rem 1rem; border-radius: 7px; font-size: .875rem; margin-bottom: 1.25rem; display: flex; align-items: center; gap: .6rem; border: 1px solid transparent; }
    .alert-success { background: rgba(200,240,75,.1); border-color: rgba(200,240,75,.3); color: var(--accent); }
    .alert-error   { background: rgba(255,77,109,.1); border-color: rgba(255,77,109,.3); color: var(--danger); }

    /* STATS */
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px,1fr)); gap: 1rem; margin-bottom: 2rem; }
    .stat-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.25rem; transition: border-color .2s; }
    .stat-card:hover { border-color: rgba(200,240,75,.3); }
    .stat-val { font-family: 'DM Serif Display', serif; font-size: 2.2rem; line-height: 1; }
    .stat-lbl { font-size: .78rem; text-transform: uppercase; letter-spacing: .07em; color: var(--muted); margin-top: .4rem; }

    /* MILESTONES */
    .milestone { display: flex; gap: 1rem; align-items: flex-start; padding: .85rem 0; border-bottom: 1px solid var(--border); }
    .milestone:last-child { border-bottom: none; }
    .mdot { width: 10px; height: 10px; border-radius: 50%; background: var(--border); margin-top: .35rem; flex-shrink: 0; }
    .mdot.done { background: var(--accent); }
    .mdot.active { background: var(--accent2); }
    .mdate { font-family: 'DM Mono', monospace; font-size: .78rem; color: var(--muted); }

    /* TODOS */
    .todo-list { display: flex; flex-direction: column; gap: .6rem; }
    .todo-item { display: flex; align-items: center; gap: 1rem; background: var(--surface); border: 1px solid var(--border); border-radius: 8px; padding: .9rem 1.1rem; transition: border-color .15s; }
    .todo-item:hover { border-color: rgba(200,240,75,.2); }
    .todo-item.done { opacity: .55; }
    .todo-item.done .todo-title { text-decoration: line-through; color: var(--muted); }
    .todo-check { width: 20px; height: 20px; border-radius: 50%; border: 2px solid var(--border); background: transparent; cursor: pointer; flex-shrink: 0; display: flex; align-items: center; justify-content: center; transition: all .15s; }
    .todo-check:hover { border-color: var(--accent); }
    .todo-check.checked { background: var(--accent); border-color: var(--accent); }
    .todo-check.checked::after { content: ''; width: 5px; height: 9px; border: 2px solid #0f0f11; border-top: none; border-left: none; transform: rotate(45deg) translateY(-1px); }
    .todo-content { flex: 1; min-width: 0; }
    .todo-title { font-weight: 500; font-size: .95rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .todo-desc { font-size: .8rem; color: var(--muted); margin-top: .1rem; }
    .todo-date { font-size: .75rem; color: var(--muted); font-family: 'DM Mono', monospace; white-space: nowrap; }
    .todo-actions { display: flex; gap: .35rem; }
    .badge { display: inline-flex; align-items: center; font-size: .72rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; padding: .2rem .6rem; border-radius: 20px; }
    .badge-done { background: rgba(200,240,75,.12); color: var(--accent); }
    .badge-pend { background: rgba(114,114,126,.12); color: var(--muted); }

    /* EDIT ROW */
    .edit-row { display: none; background: var(--surface2); border: 1px solid var(--border); border-top: none; border-radius: 0 0 8px 8px; padding: .75rem 1rem; margin-top: -.35rem; }
    .edit-row.open { display: block; }

    /* FILTER TABS */
    .filter-tabs { display: flex; gap: .35rem; }
    .tab { font-size: .8rem; padding: .35rem .8rem; border-radius: 7px; border: 1px solid var(--border); background: var(--surface2); color: var(--muted); cursor: pointer; font-family: 'DM Sans', sans-serif; font-weight: 500; transition: all .15s; }
    .tab.active { background: var(--accent); color: #0f0f11; border-color: var(--accent); }

    /* CHAT */
.chat-window {
    display: flex;
    flex-direction: column;
    height: 520px;
    background: #1a1a1f;
    border: 1px solid #2e2e38;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

.chat-msgs {
    flex: 1;
    overflow-y: auto;
    padding: 1.25rem 1rem;
    display: flex;
    flex-direction: column;
    gap: 1.1rem;
    background: #121215;
}

.chat-msg {
    display: flex;
    gap: 8px;
    align-items: flex-start;
    max-width: 85%;
}

.chat-msg.own {
    margin-left: auto;
    flex-direction: row-reverse;
}

.bubble {
    padding: 11px 15px;
    border-radius: 18px;
    font-size: 0.95rem;
    line-height: 1.45;
    position: relative;
    word-break: break-word;
}

.chat-msg:not(.own) .bubble {
    background: #2a2a32;
    border-bottom-left-radius: 4px;
}

.chat-msg.own .bubble {
    background: #c8f04b;
    color: #111;
    border-bottom-right-radius: 4px;
}

.bubble-author {
    font-size: 0.72rem;
    font-weight: 600;
    color: #7c6fff;
    margin-bottom: 4px;
}

.chat-msg.own .bubble-author {
    color: #0f0f11;
    text-align: right;
}

.bubble-time {
    font-size: 0.68rem;
    margin-top: 4px;
    opacity: 0.75;
    font-family: 'DM Mono', monospace;
    display: flex;
    align-items: center;
    gap: 8px;
    justify-content: flex-end;
}

.delete-msg {
    background: none;
    border: none;
    color: #ff4d6d;
    font-size: 0.7rem;
    cursor: pointer;
    opacity: 0.6;
    padding: 0;
}

.delete-msg:hover {
    opacity: 1;
}

/* Input */
.chat-input-area {
    padding: 1rem;
    background: #1a1a1f;
    border-top: 1px solid #2e2e38;
}

.chat-input-row {
    display: flex;
    gap: 8px;
    align-items: flex-end;
}

#chat-input {
    flex: 1;
    background: #222229;
    border: 1px solid #3a3a44;
    border-radius: 9999px;
    padding: 14px 20px;
    font-size: 0.95rem;
    resize: none;
    min-height: 52px;
    max-height: 120px;
    line-height: 1.4;
}

#chat-input:focus {
    border-color: #c8f04b;
    outline: none;
    box-shadow: 0 0 0 3px rgba(200, 240, 75, 0.15);
}

.chat-input-row button {
    width: 52px;
    height: 52px;
    border-radius: 9999px;
    background: #c8f04b;
    color: #111;
    border: none;
    font-size: 1.4rem;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    flex-shrink: 0;
}

.chat-input-row button:hover {
    background: #d4f567;
}
    /* UTILS */
    .flex { display: flex; } .gap-1 { gap: .5rem; } .gap-2 { gap: 1rem; }
    .mt-2 { margin-top: 1rem; } .mt-3 { margin-top: 1.5rem; }
    .w-full { width: 100%; } .justify-between { justify-content: space-between; }
    .items-center { align-items: center; } .wrap { flex-wrap: wrap; }
    .flex-1 { flex: 1; } .min280 { min-width: 280px; } .min260 { min-width: 260px; }
    .text-accent { color: var(--accent); } .text-accent2 { color: var(--accent2); }
    .empty { text-align: center; padding: 3rem 1rem; color: var(--muted); }
    .empty .icon { font-size: 2.5rem; margin-bottom: .75rem; opacity: .4; }
    .empty h3 { font-family: 'DM Serif Display', serif; font-size: 1.2rem; color: var(--text); margin-bottom: .35rem; }
    footer { background: var(--surface); border-top: 1px solid var(--border); padding: 1.25rem 0; }
    .footer-inner { max-width: 960px; margin: 0 auto; padding: 0 1.25rem; display: flex; justify-content: space-between; font-size: .8rem; color: var(--muted); }
    .mono { font-family: 'DM Mono', monospace; }
    .spinner { display: inline-block; width: 14px; height: 14px; border: 2px solid var(--border); border-top-color: var(--accent); border-radius: 50%; animation: spin .6s linear infinite; }
    @keyframes spin { to { transform: rotate(360deg); } }
    @media (max-width: 600px) { .form-row { flex-direction: column; } .stats-grid { grid-template-columns: 1fr 1fr; } .chat-window { height: 380px; } }
  </style>
</head>
<body>

<nav class="navbar">
  <div class="navbar-inner">
    <div class="brand" onclick="showApp('home')"><span class="dot"></span> DevApp</div>
    <div class="nav-links">
      <button id="nav-home"  class="active" onclick="showApp('home')">🏠 Domov</button>
      <button id="nav-todos"            onclick="showApp('todos')">✅ Úlohy</button>
      <button id="nav-chat"             onclick="showApp('chat')">💬 Chat</button>
    </div>
    <div class="nav-user">
      <div class="avatar"><?= strtoupper(htmlspecialchars($user['username'][0])) ?></div>
      <span><?= htmlspecialchars($user['username']) ?></span>
      <a href="logout.php" class="btn-ghost">Odhlásiť sa</a>
    </div>
  </div>
</nav>

<!-- ══ HOME ══════════════════════════════════ -->
<div id="app-home" class="page active">
  <div class="container">
    <div class="page-header">
      <h1>Vitaj späť, <?= htmlspecialchars($user['username']) ?> 👋</h1>
      <p>Tu je prehľad tvojej aktivity</p>
    </div>
    <div class="stats-grid">
      <div class="stat-card"><div class="stat-val" id="stat-total">…</div><div class="stat-lbl">Všetky úlohy</div></div>
      <div class="stat-card"><div class="stat-val text-accent"  id="stat-done">…</div><div class="stat-lbl">Dokončené</div></div>
      <div class="stat-card"><div class="stat-val text-accent2" id="stat-pend">…</div><div class="stat-lbl">Nedokončené</div></div>
      <div class="stat-card"><div class="stat-val" id="stat-msgs">…</div><div class="stat-lbl">Správy v chate</div></div>
    </div>
    <div class="flex gap-2 wrap" style="align-items:flex-start">
      <div class="card flex-1 min280">
        <div class="card-header">
          <span class="card-title">Posledné úlohy</span>
          <button class="btn btn-secondary btn-sm" onclick="showApp('todos')">Všetky</button>
        </div>
        <div id="home-todos"><div class="spinner"></div></div>
      </div>
      <div class="card flex-1 min260">
        <div class="card-header"><span class="card-title">Míľniky projektu</span></div>
        <div>
          <div class="milestone"><div class="mdot done"></div><div><div class="mdate">06.05.2026</div><div style="font-size:.9rem">Začiatok projektu — štruktúra &amp; DB</div></div></div>
          <div class="milestone"><div class="mdot active"></div><div><div class="mdate">13.05.2026</div><div style="font-size:.9rem">CRUD operácie</div></div></div>
          <div class="milestone"><div class="mdot"></div><div><div class="mdate">20.05.2026</div><div style="font-size:.9rem">Finálna verzia &amp; bezpečnosť</div></div></div>
          <div class="milestone"><div class="mdot"></div><div><div class="mdate">27.05.2026</div><div style="font-size:.9rem">Prezentácia</div></div></div>
        </div>
      </div>
    </div>
    <div class="flex gap-1 mt-3">
      <button class="btn btn-primary" onclick="showApp('todos')">+ Pridať úlohu</button>
      <button class="btn btn-secondary" onclick="showApp('chat')">💬 Otvoriť chat</button>
    </div>
  </div>
</div>

<!-- ══ TODOS ══════════════════════════════════ -->
<div id="app-todos" class="page">
  <div class="container">
    <div class="page-header-row">
      <div class="page-header" style="margin-bottom:0">
        <h1>Moje Úlohy</h1>
        <p id="todos-count" style="color:var(--muted)">načítavam…</p>
      </div>
      <div class="filter-tabs">
        <button class="tab active" onclick="setFilter('all',this)">Všetky</button>
        <button class="tab" onclick="setFilter('pending',this)">Čakajúce</button>
        <button class="tab" onclick="setFilter('done',this)">Hotové</button>
      </div>
    </div>
    <div id="todo-flash" class="alert" style="display:none;margin-top:1rem"></div>

    <div class="card mt-2">
      <div class="card-header"><span class="card-title">Pridať novú úlohu</span></div>
      <div class="form-row">
        <div class="form-group" style="flex:2">
          <label>Názov *</label>
          <input type="text" id="new-title" placeholder="Čo treba spraviť?">
        </div>
        <div class="form-group" style="flex:3">
          <label>Popis (voliteľné)</label>
          <input type="text" id="new-desc" placeholder="Viac detailov...">
        </div>
      </div>
      <button class="btn btn-primary" onclick="addTodo()">+ Pridať úlohu</button>
    </div>

    <div id="todo-list" class="todo-list"></div>
  </div>
</div>

<!-- ══ CHAT ═══════════════════════════════════ -->
<div id="app-chat" class="page">
  <div class="container">
    <div class="page-header">
      <h1>Chat</h1>
      <p style="color:var(--muted)">Komunikujte s ostatnými používateľmi</p>
    </div>
    <div class="chat-window">
      <div class="chat-msgs" id="chat-msgs"></div>
      <div class="chat-input-area">
        <div class="chat-input-row">
          <textarea id="chat-input" placeholder="Napíšte správu… (Enter = odoslať, Shift+Enter = nový riadok)"></textarea>
          <button class="btn btn-primary" onclick="sendMsg()" style="flex-shrink:0">➤</button>
        </div>
      </div>
    </div>
  </div>
</div>

<footer>
  <div class="footer-inner">
    <span>PHP Todo &amp; Chat — Školský projekt</span>
    <span class="mono" id="footer-date"></span>
  </div>
</footer>

<script>
// ══════════════════════════════════════════════
// Aktuálny používateľ (z PHP session)
// ══════════════════════════════════════════════
const ME = {
  id:       <?= json_encode($user['id']) ?>,
  username: <?= json_encode($user['username']) ?>,
};

let todoFilter   = 'all';
let lastMsgId    = 0;
let chatPollTimer = null;

// ══════════════════════════════════════════════
// NAVIGÁCIA
// ══════════════════════════════════════════════
function showApp(section) {
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  document.getElementById('app-' + section).classList.add('active');
  ['home', 'todos', 'chat'].forEach(s => {
    document.getElementById('nav-' + s).classList.toggle('active', s === section);
  });
  clearInterval(chatPollTimer);
  if (section === 'home')  loadHome();
  if (section === 'todos') loadTodos();
  if (section === 'chat') {
    loadChat();
    // Automatické obnovovanie chatu každých 5 sekúnd
    chatPollTimer = setInterval(pollChat, 5000);
  }
}

// ══════════════════════════════════════════════
// POMOCNÉ FUNKCIE
// ══════════════════════════════════════════════
function esc(s) {
  return String(s ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

async function api(url, opts = {}) {
  const res  = await fetch(url, {
    headers: { 'Content-Type': 'application/json' },
    ...opts,
  });
  const data = await res.json();
  if (!res.ok) throw new Error(data.error ?? 'Chyba servera');
  return data;
}

function flash(msg, type = 'success') {
  const el = document.getElementById('todo-flash');
  el.className  = 'alert alert-' + type;
  el.textContent = msg;
  el.style.display = 'flex';
  el.style.marginTop = '1rem';
  setTimeout(() => el.style.display = 'none', 3000);
}

// ══════════════════════════════════════════════
// HOME
// ══════════════════════════════════════════════
async function loadHome() {
  try {
    const d = await api('api_todos.php?action=stats');
    document.getElementById('stat-total').textContent = d.total;
    document.getElementById('stat-done').textContent  = d.done;
    document.getElementById('stat-pend').textContent  = d.pending;
    document.getElementById('stat-msgs').textContent  = d.msgs;

    const el = document.getElementById('home-todos');
    if (!d.recent.length) {
      el.innerHTML = '<div class="empty"><div class="icon">📝</div><p>Zatiaľ žiadne úlohy</p></div>';
      return;
    }
    el.innerHTML = '<div class="todo-list">' + d.recent.map(t => `
      <div class="todo-item ${t.completed ? 'done' : ''}">
        <div class="todo-check ${t.completed ? 'checked' : ''}"></div>
        <div class="todo-content">
          <div class="todo-title">${esc(t.title)}</div>
          ${t.description ? `<div class="todo-desc">${esc(t.description)}</div>` : ''}
        </div>
        <span class="badge ${t.completed ? 'badge-done' : 'badge-pend'}">${t.completed ? 'Hotovo' : 'Čaká'}</span>
      </div>`).join('') + '</div>';
  } catch(e) {
    document.getElementById('home-todos').innerHTML = `<p style="color:var(--danger)">${esc(e.message)}</p>`;
  }
}

// ══════════════════════════════════════════════
// TODOS
// ══════════════════════════════════════════════
function setFilter(f, btn) {
  todoFilter = f;
  document.querySelectorAll('.filter-tabs .tab').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  loadTodos();
}

async function loadTodos() {
  try {
    const d = await api(`api_todos.php?action=list&filter=${todoFilter}`);
    renderTodos(d.todos);
  } catch(e) {
    document.getElementById('todo-list').innerHTML = `<p style="color:var(--danger)">${esc(e.message)}</p>`;
  }
}

function renderTodos(todos) {
  document.getElementById('todos-count').textContent = todos.length + ' úloh zobrazených';
  const el = document.getElementById('todo-list');
  if (!todos.length) {
    el.innerHTML = '<div class="empty"><div class="icon">📝</div><h3>Žiadne úlohy</h3><p>Pridajte svoju prvú úlohu vyššie.</p></div>';
    return;
  }
  el.innerHTML = todos.map(t => `
    <div>
      <div class="todo-item ${t.completed ? 'done' : ''}" id="ti-${t.id}">
        <div class="todo-check ${t.completed ? 'checked' : ''}" onclick="toggleTodo(${t.id})"></div>
        <div class="todo-content">
          <div class="todo-title">${esc(t.title)}</div>
          ${t.description ? `<div class="todo-desc">${esc(t.description)}</div>` : ''}
        </div>
        <span class="todo-date">${esc(t.created)}</span>
        <span class="badge ${t.completed ? 'badge-done' : 'badge-pend'}">${t.completed ? 'Hotovo' : 'Čaká'}</span>
        <div class="todo-actions">
          <button class="btn-icon" onclick="openEdit(${t.id})" title="Upraviť">✏️</button>
          <button class="btn-icon del" onclick="deleteTodo(${t.id})" title="Vymazať">🗑️</button>
        </div>
      </div>
      <div class="edit-row" id="er-${t.id}">
        <div class="form-row" style="margin-bottom:.5rem">
          <div class="form-group">
            <label>Názov</label>
            <input type="text" id="et-${t.id}" value="${esc(t.title)}">
          </div>
          <div class="form-group" style="flex:2">
            <label>Popis</label>
            <input type="text" id="ed-${t.id}" value="${esc(t.description)}">
          </div>
        </div>
        <div class="flex gap-1">
          <button class="btn btn-primary btn-sm" onclick="saveEdit(${t.id})">Uložiť</button>
          <button class="btn btn-secondary btn-sm" onclick="closeEdit(${t.id})">Zrušiť</button>
        </div>
      </div>
    </div>`).join('');
}

async function addTodo() {
  const title = document.getElementById('new-title').value.trim();
  const desc  = document.getElementById('new-desc').value.trim();
  if (!title) { flash('Názov úlohy je povinný.', 'error'); return; }
  try {
    await api('api_todos.php?action=create', {
      method: 'POST',
      body:   JSON.stringify({ title, description: desc }),
    });
    document.getElementById('new-title').value = '';
    document.getElementById('new-desc').value  = '';
    flash('Úloha bola pridaná.');
    loadTodos();
  } catch(e) { flash(e.message, 'error'); }
}

async function toggleTodo(id) {
  try {
    await api('api_todos.php?action=toggle', {
      method: 'POST',
      body:   JSON.stringify({ id }),
    });
    loadTodos();
  } catch(e) { flash(e.message, 'error'); }
}

async function deleteTodo(id) {
  if (!confirm('Naozaj vymazať túto úlohu?')) return;
  try {
    await api('api_todos.php?action=delete', {
      method: 'POST',
      body:   JSON.stringify({ id }),
    });
    flash('Úloha bola vymazaná.');
    loadTodos();
  } catch(e) { flash(e.message, 'error'); }
}

function openEdit(id)  { document.getElementById('er-' + id).classList.add('open'); }
function closeEdit(id) { document.getElementById('er-' + id).classList.remove('open'); }

async function saveEdit(id) {
  const title = document.getElementById('et-' + id).value.trim();
  const desc  = document.getElementById('ed-' + id).value.trim();
  if (!title) { flash('Názov je povinný.', 'error'); return; }
  try {
    await api('api_todos.php?action=update', {
      method: 'POST',
      body:   JSON.stringify({ id, title, description: desc }),
    });
    flash('Úloha bola upravená.');
    loadTodos();
  } catch(e) { flash(e.message, 'error'); }
}

// ══════════════════════════════════════════════
// CHAT
// ══════════════════════════════════════════════
async function loadChat() {
  try {
    const d = await api('api_chat.php?action=list');
    lastMsgId = 0;
    renderMessages(d.messages, true);
  } catch(e) {
    document.getElementById('chat-msgs').innerHTML = `<p style="color:var(--danger)">${esc(e.message)}</p>`;
  }
}

async function pollChat() {
  try {
    const d = await api(`api_chat.php?action=list&since=${lastMsgId}`);
    if (d.messages.length) renderMessages(d.messages, false);
  } catch(e) { /* ticho ignoruj chybu pri pollingu */ }
}

function renderMessages(messages, replace) {
  const el  = document.getElementById('chat-msgs');
  const atBottom = el.scrollHeight - el.scrollTop - el.clientHeight < 60;

  if (replace) {
    if (!messages.length) {
      el.innerHTML = '<div class="empty"><div class="icon">💬</div><h3>Žiadne správy</h3><p>Buďte prvý, kto napíše.</p></div>';
      return;
    }
    el.innerHTML = '';
  }

  messages.forEach(m => {
    if (m.id > lastMsgId) lastMsgId = m.id;
    const own  = m.user_id == ME.id;
    const av   = esc(m.username[0].toUpperCase());
    const time = m.created ? m.created.slice(11, 16) : '';
    const div  = document.createElement('div');
    div.className = 'chat-msg' + (own ? ' own' : '');
    div.innerHTML = `
      ${!own ? `<div class="avatar" style="width:28px;height:28px;font-size:.65rem;flex-shrink:0">${av}</div>` : ''}
      <div>
        <div class="bubble">
          ${!own ? `<div class="bubble-author">${esc(m.username)}</div>` : ''}
          <div class="bubble-text">${esc(m.message).replace(/\n/g,'<br>')}</div>
          <div class="bubble-time">${time}
           
          </div>
        </div>
      </div>`;
    el.appendChild(div);
  });

  if (replace || atBottom) el.scrollTop = el.scrollHeight;
}

async function sendMsg() {
  const inp     = document.getElementById('chat-input');
  const message = inp.value.trim();

  if (!message) return;

  inp.value = '';

  try {

    const res = await fetch('api_chat.php?action=send', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({ message })
    });

    const text = await res.text();

    console.log(text);

    const d = JSON.parse(text);

    if (d.error) {
      throw new Error(d.error);
    }

    // reload celého chatu namiesto append
    await loadChat();

  } catch(e) {

    inp.value = message;

    alert(e.message);

  }
}

// Enter na odoslanie v chate
document.getElementById('chat-input').addEventListener('keydown', e => {
  if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); sendMsg(); }
});

// ══════════════════════════════════════════════
// INIT
// ══════════════════════════════════════════════
document.getElementById('footer-date').textContent = new Date().toLocaleDateString('sk-SK');
loadHome(); // načítaj štatistiky pri štarte
</script>
</body>
</html>