<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Modular PHP OOP - Lab10Web</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; color: #333; line-height: 1.6; }
        header { background-color: #1e293b; color: #fff; padding: 18px 28px; display: flex; justify-content: space-between; align-items: center; }
        header h1 { font-size: 20px; font-weight: 600; }
        header .user-badge { font-size: 13px; background: #334155; padding: 6px 12px; border-radius: 4px; }
        .layout { display: flex; min-height: calc(100vh - 115px); max-width: 1200px; margin: 20px auto; gap: 20px; padding: 0 16px; }
        aside { width: 230px; background: #fff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 16px; height: fit-content; }
        aside h3 { font-size: 14px; text-transform: uppercase; color: #64748b; margin-bottom: 12px; border-bottom: 1px solid #e2e8f0; padding-bottom: 6px; }
        aside nav { display: flex; flex-direction: column; gap: 8px; }
        aside nav a { text-decoration: none; color: #334155; padding: 8px 12px; border-radius: 4px; font-size: 14px; transition: background 0.2s; }
        aside nav a:hover { background: #e2e8f0; color: #0f172a; font-weight: 500; }
        main { flex: 1; background: #fff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 24px; }
        main h2 { margin-bottom: 16px; color: #0f172a; border-bottom: 2px solid #e2e8f0; padding-bottom: 8px; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        .data-table th, .data-table td { border: 1px solid #cbd5e1; padding: 10px 12px; text-align: left; font-size: 14px; }
        .data-table th { background-color: #f8fafc; font-weight: 600; color: #1e293b; }
        .data-table tr:nth-child(even) { background-color: #f8fafc; }
        .form-table { width: 100%; max-width: 650px; }
        .form-table td { padding: 8px 6px; vertical-align: top; }
        .form-table td:first-child { width: 140px; font-weight: 500; }
        input[type="text"], input[type="password"], input[type="date"], select, textarea {
            width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px; font-family: inherit;
        }
        .btn { display: inline-block; padding: 7px 14px; font-size: 13px; border-radius: 4px; text-decoration: none; border: none; cursor: pointer; background: #475569; color: #fff; }
        .btn:hover { opacity: 0.9; }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-warning { background: #d97706; color: #fff; }
        .btn-danger { background: #dc2626; color: #fff; }
        .alert { padding: 12px 16px; border-radius: 4px; margin-bottom: 16px; font-size: 14px; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        footer { text-align: center; padding: 16px; font-size: 13px; color: #64748b; border-top: 1px solid #e2e8f0; background: #fff; margin-top: 20px; }
    </style>
</head>
<body>
<header>
    <h1>Aplikasi Modular PHP OOP</h1>
    <div class="user-badge">Cantika Fitri Hania Nasution | NIM: 312510093 | Kelas: I252A</div>
</header>
<div class="layout">
    <?php include __DIR__ . "/sidebar.php"; ?>
    <main>
