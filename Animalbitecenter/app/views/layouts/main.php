<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($appName) ?></title>
    <style>
        body { font-family: "Trebuchet MS", "Segoe UI", Arial, sans-serif; margin: 0; background: #9b4f24; color: #2d180d; position: relative; min-height: 100vh; }
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: url("<?= htmlspecialchars($basePath) ?>/assets/images/system-bg.png") center center / cover no-repeat;
            opacity: 0.6;
            z-index: -2;
        }
        body::after {
            content: "";
            position: fixed;
            inset: 0;
            background: rgba(155, 79, 36, 0.28);
            z-index: -1;
        }
        .shell { background: #f7edc9; min-height: 100vh; margin: 24px; border-radius: 0; box-shadow: 0 8px 24px rgba(58, 29, 8, 0.25); overflow: hidden; }
        .layout { display: grid; grid-template-columns: 250px 1fr; min-height: 100vh; }
        .sidebar { background: #4a220f; color: #f7edc9; padding: 24px 16px; border-right: 4px solid #9b4f24; }
        .sidebar .brand { margin: 0 0 20px; font-size: 1.05rem; font-weight: 900; letter-spacing: 0.4px; text-transform: uppercase; }
        .sidebar nav { display: flex; flex-direction: column; gap: 8px; padding: 0; }
        .sidebar nav a { color: #f7edc9; text-decoration: none; font-weight: 900; padding: 10px 12px; border-radius: 10px; letter-spacing: 0.35px; text-transform: uppercase; font-size: 0.78rem; }
        .sidebar nav a.active, .sidebar nav a:hover { background: #efbe39; color: #2d180d; }
        .sidebar .user-meta { margin-top: 12px; margin-bottom: 14px; color: #f2d8a8; font-size: 0.83rem; }
        .main-area { display: flex; flex-direction: column; }
        .topbar { background: #9b4f24; color: #fff2cf; padding: 16px 24px; border-bottom: 4px solid #7d3f1b; }
        .topbar .brand { margin: 0; font-size: 1.35rem; font-weight: 900; letter-spacing: 0.5px; text-transform: uppercase; }
        .footer { margin-top: auto; background: #4a220f; color: #f7edc9; text-align: center; padding: 12px 16px; font-weight: 700; font-size: 0.85rem; letter-spacing: 0.3px; }
        .container { width: 100%; margin: 16px auto 28px; background: #f7edc9; border-radius: 20px; padding: 26px 24px 36px; }
        .page-title { margin: 0 0 8px; }
        .page-subtitle { margin: 0 0 20px; color: #7d4f31; font-weight: 600; }
        .toolbar { display: flex; justify-content: space-between; gap: 12px; margin-bottom: 12px; align-items: center; flex-wrap: wrap; }
        .toolbar .search-input { width: 300px; max-width: 100%; margin: 0; background: #fff8df; }
        table { width: 100%; border-collapse: separate; border-spacing: 0; margin-top: 8px; overflow: hidden; border-radius: 12px; }
        th, td { border: 1px solid #d8b587; padding: 11px; text-align: left; vertical-align: top; }
        th { background: #f1d8a3; color: #4b230d; }
        td { background: #fff8df; }
        label { font-weight: 700; color: #5c2f12; display: block; margin-bottom: 4px; }
        input, select, textarea, button { width: 100%; padding: 10px; margin: 0 0 12px; border-radius: 10px; border: 1px solid #c89965; background: #fff8df; font: inherit; color: #2d180d; }
        input:focus, select:focus, textarea:focus { outline: 2px solid #f4cf63; border-color: #9b4f24; }
        textarea { resize: vertical; }
        .actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .inline { display: inline; margin: 0; }
        .btn { display: inline-block; width: auto; padding: 10px 15px; border: 2px solid rgba(0, 0, 0, 0.15); cursor: pointer; border-radius: 10px; text-decoration: none; font-weight: 900; color: #2d180d; margin: 0; text-transform: uppercase; letter-spacing: 0.3px; font-size: 0.78rem; }
        .btn-primary { background: #efbe39; }
        .btn-secondary { background: #4a220f; color: #fceec8; }
        .btn-danger { background: #b53a23; color: #fff6dc; }
        .btn:hover { filter: brightness(0.95); }
        .empty-state { text-align: center; color: #875737; padding: 20px 0; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .panel { background: #fff7de; border: 1px solid #d8b587; border-radius: 16px; padding: 18px; box-shadow: inset 0 0 0 1px #f3ddb2; }
        .dashboard-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; margin: 14px 0 18px; }
        .dashboard-card { background: #fff8df; border: 1px solid #d8b587; border-radius: 12px; padding: 14px; }
        .dashboard-card h3 { margin: 0 0 8px; font-size: 0.95rem; text-transform: uppercase; color: #5c2f12; }
        .dashboard-card p { margin: 0; color: #7d4f31; }
        .facade { margin-top: 18px; border-radius: 16px; border: 1px solid #d8b587; overflow: hidden; background: linear-gradient(120deg, #4a220f 0%, #6b2f12 45%, #9b4f24 100%); color: #fff6dc; display: grid; grid-template-columns: 1.5fr 1fr; min-height: 220px; }
        .facade-copy { padding: 22px 24px; }
        .facade-kicker { display: inline-block; font-size: 0.72rem; font-weight: 900; letter-spacing: 0.5px; text-transform: uppercase; background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.18); padding: 6px 10px; border-radius: 999px; margin-bottom: 10px; }
        .facade-title { margin: 0 0 8px; font-size: 1.35rem; font-weight: 900; letter-spacing: 0.3px; text-transform: uppercase; }
        .facade-text { margin: 0; color: rgba(255, 246, 220, 0.92); font-weight: 600; line-height: 1.45; max-width: 52ch; }
        .facade-visual { position: relative; padding: 18px; display: flex; align-items: center; justify-content: center; background: radial-gradient(circle at 30% 30%, rgba(239, 190, 57, 0.35), transparent 55%); }
        .facade-card { width: min(320px, 100%); background: rgba(255, 246, 220, 0.12); border: 1px solid rgba(255, 255, 255, 0.22); border-radius: 14px; padding: 14px 14px 12px; backdrop-filter: blur(2px); }
        .facade-card h4 { margin: 0 0 8px; font-size: 0.82rem; letter-spacing: 0.35px; text-transform: uppercase; color: #ffeec9; }
        .facade-metrics { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .facade-metric { background: rgba(0, 0, 0, 0.16); border: 1px solid rgba(255, 255, 255, 0.16); border-radius: 12px; padding: 10px; }
        .facade-metric .label { font-size: 0.72rem; font-weight: 800; letter-spacing: 0.4px; text-transform: uppercase; color: rgba(255, 246, 220, 0.75); }
        .facade-metric .value { margin-top: 6px; font-size: 1.05rem; font-weight: 900; color: #ffeec9; }
        .facade-stripes { position: absolute; inset: 0; opacity: 0.35; background-image: repeating-linear-gradient(135deg, rgba(255,255,255,0.14) 0, rgba(255,255,255,0.14) 2px, transparent 2px, transparent 10px); pointer-events: none; }
        .auth-shell { max-width: 420px; margin: 64px auto; background: #fff7de; border: 1px solid #d8b587; border-radius: 16px; padding: 22px; }
        .auth-shell h2 { margin-top: 0; }
        .alert { background: #fee4e2; color: #912018; border: 1px solid #fecdca; border-radius: 10px; padding: 10px; margin-bottom: 12px; }
        @media (max-width: 768px) {
            .shell { margin: 0; border-radius: 0; min-height: 100vh; }
            .layout { grid-template-columns: 1fr; }
            .sidebar { border-right: 0; border-bottom: 4px solid #9b4f24; }
            .sidebar nav { flex-direction: row; flex-wrap: wrap; }
            .topbar, .container { padding-left: 16px; padding-right: 16px; }
            .container { margin: 10px auto 20px; padding-bottom: 22px; }
            .grid-2 { grid-template-columns: 1fr; }
            .dashboard-grid { grid-template-columns: 1fr; }
            .facade { grid-template-columns: 1fr; min-height: unset; }
            .facade-visual { padding-top: 8px; padding-bottom: 22px; }
        }
    </style>
</head>
<body data-base-path="<?= htmlspecialchars($basePath) ?>">
<?php if (!($isLoggedIn ?? false)): ?>
<div class="auth-shell">
    <?php require $viewPath; ?>
</div>
<?php else: ?>
<div class="shell">
    <div class="layout">
        <aside class="sidebar">
            <h2 class="brand">Animal Bite Center</h2>
            <p class="user-meta">Welcome, <?= htmlspecialchars((string) (($currentUser['full_name'] ?? $currentUser['username'] ?? 'User'))) ?></p>
            <nav>
                <a href="<?= htmlspecialchars($basePath) ?>/" data-nav="/">Dashboard</a>
                <a href="<?= htmlspecialchars($basePath) ?>/patients" data-nav="/patients">Patients</a>
                <a href="<?= htmlspecialchars($basePath) ?>/schedules" data-nav="/schedules">Scheduling</a>
            </nav>
            <form method="post" action="<?= htmlspecialchars($basePath) ?>/logout">
                <button class="btn btn-danger" type="submit">Log Out</button>
            </form>
        </aside>
        <main class="main-area">
            <header class="topbar">
                <h1 class="brand"><?= htmlspecialchars($appName) ?></h1>
            </header>
            <div class="container">
                <div class="panel">
                    <?php require $viewPath; ?>
                </div>
            </div>
            <footer class="footer">All rights reserve 2026</footer>
        </main>
    </div>
</div>
<?php endif; ?>
<script>
    (function () {
        const path = window.location.pathname;
        const appBasePath = document.body.getAttribute('data-base-path') || '';
        const relativePath = path.startsWith(appBasePath) ? (path.slice(appBasePath.length) || '/') : path;
        document.querySelectorAll('a[data-nav]').forEach((link) => {
            const target = link.getAttribute('data-nav');
            if (relativePath === target || (target !== '/' && relativePath.startsWith(target))) {
                link.classList.add('active');
            }
        });

        document.querySelectorAll('form[data-confirm]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                const message = form.getAttribute('data-confirm') || 'Are you sure?';
                if (!window.confirm(message)) {
                    event.preventDefault();
                }
            });
        });

        const searchInput = document.querySelector('[data-table-search]');
        const table = document.querySelector('[data-table]');
        if (searchInput && table) {
            searchInput.addEventListener('input', () => {
                const query = searchInput.value.toLowerCase().trim();
                table.querySelectorAll('tbody tr').forEach((row) => {
                    row.style.display = row.innerText.toLowerCase().includes(query) ? '' : 'none';
                });
            });
        }
    })();
</script>
</body>
</html>
