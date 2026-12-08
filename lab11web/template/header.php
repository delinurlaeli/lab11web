<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab10Web - Praktikum 11 Autentikasi & Session PHP</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f4f6f9; color: #333; line-height: 1.6; }
        header { background: #1e3a8a; color: #fff; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; }
        header h1 { font-size: 1.25rem; }
        .container { display: flex; max-width: 1100px; margin: 24px auto; gap: 20px; padding: 0 16px; }
        aside { width: 240px; flex-shrink: 0; }
        aside nav { background: #fff; border-radius: 8px; padding: 12px; box-shadow: 0 2px 6px rgba(0,0,0,0.06); display: flex; flex-direction: column; gap: 6px; }
        aside nav a { text-decoration: none; color: #1e293b; padding: 10px 14px; border-radius: 6px; font-weight: 500; transition: background 0.2s; }
        aside nav a:hover { background: #e2e8f0; color: #1e3a8a; }
        main { flex: 1; }
        .card { background: #fff; border-radius: 8px; padding: 24px; box-shadow: 0 2px 6px rgba(0,0,0,0.06); }
        .auth-card { max-width: 450px; margin: 0 auto; }
        h2 { margin-bottom: 16px; color: #0f172a; }
        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.9rem; }
        input[type="text"], input[type="email"], input[type="password"], textarea {
            width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.95rem;
        }
        .btn { display: inline-block; padding: 9px 16px; border: none; border-radius: 6px; cursor: pointer; text-decoration: none; font-size: 0.9rem; font-weight: 600; }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-primary:hover { background: #1d4ed8; }
        .btn-secondary { background: #475569; color: #fff; }
        .btn-danger { background: #dc2626; color: #fff; }
        .btn-sm { padding: 5px 10px; font-size: 0.8rem; }
        .alert { padding: 12px; border-radius: 6px; margin-bottom: 16px; font-size: 0.9rem; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .data-table, .table-info { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .data-table th, .data-table td, .table-info th, .table-info td { padding: 10px 12px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        .data-table th { background: #f8fafc; font-weight: 600; }
        .table-info th { width: 30%; color: #475569; }
        .badge { background: #dbeafe; color: #1e40af; padding: 3px 10px; border-radius: 12px; font-size: 0.8rem; font-weight: 600; }
        .auth-link { margin-top: 14px; font-size: 0.9rem; }
        footer { text-align: center; padding: 20px; color: #64748b; font-size: 0.85rem; margin-top: 40px; }
    </style>
</head>
<body>
<header>
    <h1>Modular Web PHP - Praktikum 11</h1>
    <div>
        <?php if (Auth::check()): ?>
            <span>Halo, <?= htmlspecialchars(Auth::user()["nama"], ENT_QUOTES, "UTF-8") ?> (<?= htmlspecialchars(Auth::user()["role"], ENT_QUOTES, "UTF-8") ?>)</span>
        <?php else: ?>
            <span>Guest Mode</span>
        <?php endif; ?>
    </div>
</header>
<div class="container">
    <aside>
        <?php include __DIR__ . "/sidebar.php"; ?>
    </aside>
    <main>
