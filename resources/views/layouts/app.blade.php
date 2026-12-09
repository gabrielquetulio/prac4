<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Mural Monitoring') | Public Mural Condition Monitoring</title>
    <style>
        *{box-sizing:border-box} body{font-family:Arial,sans-serif;margin:0;background:#f3f4f6;color:#1f2937}
        nav{background:#1e3a5f;color:#fff;padding:12px 24px;display:flex;gap:18px;align-items:center}
        nav a{color:#fff;text-decoration:none} nav .brand{font-weight:bold;margin-right:auto}
        nav form{margin:0} nav button{background:none;border:1px solid #fff;color:#fff;padding:5px 12px;border-radius:4px;cursor:pointer}
        main{max-width:1100px;margin:24px auto;padding:0 16px}
        .card{background:#fff;border-radius:8px;padding:20px;box-shadow:0 1px 3px rgba(0,0,0,.1);margin-bottom:20px}
        table{width:100%;border-collapse:collapse;font-size:14px} th,td{padding:9px 8px;border-bottom:1px solid #e5e7eb;text-align:left}
        th{background:#f9fafb}
        .btn{display:inline-block;padding:7px 14px;border-radius:4px;border:0;cursor:pointer;text-decoration:none;font-size:14px;color:#fff;background:#2563eb}
        .btn.gray{background:#6b7280}.btn.red{background:#dc2626}.btn.green{background:#16a34a}.btn.sm{padding:4px 9px;font-size:13px}
        label{display:block;font-weight:bold;margin:12px 0 4px;font-size:14px}
        input,select,textarea{width:100%;padding:8px;border:1px solid #d1d5db;border-radius:4px;font-size:14px}
        .err{color:#b91c1c;font-size:13px;margin-top:3px}
        .alert{padding:10px 14px;border-radius:4px;margin-bottom:16px}.ok{background:#dcfce7;color:#166534}
        .badge{padding:2px 9px;border-radius:12px;font-size:12px;font-weight:bold}
        .Urgent{background:#fee2e2;color:#991b1b}.Scheduled{background:#fef3c7;color:#92400e}.Routine{background:#dcfce7;color:#166534}
        .row{display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end}.row>div{flex:1;min-width:160px}
        .actions{display:flex;gap:6px;flex-wrap:wrap}.actions form{margin:0}
    </style>
</head>
<body>
@auth
<nav>
    <span class="brand">Mural Condition Monitoring</span>
    <a href="{{ route('inspections.index') }}">Inspections</a>
    <a href="{{ route('inspections.create') }}">Add Inspection</a>
    <a href="{{ route('reports.index') }}">Reports</a>
    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Logout</button></form>
</nav>
@endauth
<main>
    @if(session('success'))<div class="alert ok">{{ session('success') }}</div>@endif
    @yield('content')
</main>
</body>
</html>