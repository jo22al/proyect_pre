<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'La Suerte')</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <meta name="theme-color" content="#0f172a">
    <style>
        :root{
            --bg:#0a0e27;
            --card:#141829;
            --text:#e6eef6;
            --muted:#9aa8b2;
            --primary:#0ea5a4;
            --accent:#06b6d4;
            --danger:#ef4444;
            --sidebar-bg:#0f1729;
        }

        *{box-sizing:border-box}
        body{font-family:Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;line-height:1.5;color:var(--text);background:var(--bg);margin:0}

        .app-wrapper{display:flex;min-height:100vh}

        .sidebar{width:250px;background:var(--sidebar-bg);padding:20px;border-right:1px solid rgba(255,255,255,0.1);position:fixed;height:100vh;overflow-y:auto}
        .sidebar-brand{font-size:1.5rem;font-weight:700;margin-bottom:32px;color:var(--primary)}
        .sidebar-menu{display:flex;flex-direction:column;gap:8px}
        .sidebar-item{padding:12px 16px;border-radius:8px;text-decoration:none;color:var(--text);transition:all 0.2s;display:flex;align-items:center;gap:12px}
        .sidebar-item:hover{background:rgba(14,165,164,0.1);color:var(--primary)}
        .sidebar-item.active{background:var(--primary);color:white}

        .main-content{flex:1;margin-left:250px;display:flex;flex-direction:column}

        .app-header{background:linear-gradient(90deg,#0f1729,#141829);border-bottom:1px solid rgba(255,255,255,0.1);padding:16px 24px;display:flex;justify-content:space-between;align-items:center}
        .app-header h1{margin:0;font-size:1.5rem}
        .header-user{display:flex;align-items:center;gap:12px;color:var(--muted)}

        .container{max-width:1200px;margin:0 auto;padding:24px;flex:1}

        .card{background:var(--card);border-radius:10px;box-shadow:0 6px 18px rgba(0,0,0,0.3);padding:20px}
        .form-card{max-width:520px;margin:28px auto}
        .form-title{margin:0 0 12px 0;font-size:1.25rem;color:var(--text)}

        .form{display:block}
        .form-group{margin-bottom:12px}
        .form-row{display:flex;align-items:center;gap:12px}
        .space-between{justify-content:space-between}
        .input{width:100%;padding:10px 12px;border:1px solid rgba(255,255,255,0.1);border-radius:8px;background:rgba(255,255,255,0.05);color:var(--text)}
        .input:focus{outline:none;box-shadow:0 0 0 3px rgba(6,182,212,0.12);border-color:var(--accent)}

        .btn{display:inline-block;padding:10px 16px;border-radius:8px;border:none;background:rgba(255,255,255,0.1);color:var(--text);cursor:pointer}
        .btn-primary{background:var(--primary);color:white}
        .btn:active{transform:translateY(1px)}

        .alert{padding:10px 14px;border-radius:8px;margin-bottom:12px}
        .alert-success{background:#065f46;color:#ecfdf5}
        .alert-error{background:#7f1d1d;color:#fff1f2}

        .link{color:var(--accent);text-decoration:none;cursor:pointer}
        .checkbox{font-size:0.95rem}

        /* Dashboard Grid */
        .stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:24px}
        .stat-card{background:var(--card);border-radius:10px;padding:16px;text-align:center;border-left:4px solid var(--primary)}
        .stat-card h3{margin:0 0 8px 0;font-size:0.9rem;color:var(--muted);text-transform:uppercase;letter-spacing:0.5px}
        .stat-card .number{font-size:2rem;font-weight:700;color:var(--primary)}

        .chart-container{background:var(--card);border-radius:10px;padding:20px;margin-bottom:16px}
        .chart-container h3{margin:0 0 16px 0;color:var(--text)}

        /* Responsive */
        @media (max-width:768px){
            .sidebar{position:fixed;left:-250px;transition:left 0.3s}
            .sidebar.active{left:0;z-index:100}
            .main-content{margin-left:0}
            .stats-grid{grid-template-columns:1fr}
            .app-header{flex-wrap:wrap}
        }

        table{width:100%;border-collapse:collapse}
        thead tr{background:rgba(255,255,255,0.05)}
        th,td{padding:12px;border:1px solid rgba(255,255,255,0.1);text-align:left}
    </style>
</head>
<body>
    <div class="app-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-brand">La Suerte</div>
            <nav class="sidebar-menu">
                <a href="/" class="sidebar-item active">
                    <span style="font-size:1.2rem">🏠</span> Inicio
                </a>
                <a href="/clientes" class="sidebar-item">
                    <span style="font-size:1.2rem">👥</span> Clientes
                </a>
                <a href="/sorteos" class="sidebar-item">
                    <span style="font-size:1.2rem">🎲</span> Sorteos
                </a>
                <a href="/ventas" class="sidebar-item">
                    <span style="font-size:1.2rem">💰</span> Ventas
                </a>
                <a href="/usuarios" class="sidebar-item">
                    <span style="font-size:1.2rem">🔐</span> Reportes
                </a>
                <hr style="margin:16px 0;border:none;border-top:1px solid rgba(255,255,255,0.1)">
                <form method="POST" action="/salir" style="margin:0">
                    @csrf
                    <button type="submit" class="sidebar-item" style="width:100%;text-align:left;background:none;border:none;cursor:pointer">
                        <span style="font-size:1.2rem">🚪</span> Salir
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <header class="app-header">
                <h1>Dashboard</h1>
                <div class="header-user">
                    <span>Admin</span>
                    <span style="width:32px;height:32px;background:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center">👤</span>
                </div>
            </header>

            <!-- Content -->
            <main class="container">
                @if(session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-error">
                        <ul style="margin:0;padding-left:16px">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
