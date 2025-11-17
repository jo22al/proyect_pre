<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'La Suerte')</title>
    <link href="/css/app.css" rel="stylesheet">
    <meta name="theme-color" content="#0f172a">
    <!-- Estilos embebidos para desarrollo sin compilación -->
    <style>
        :root{
            --bg:#f8fafc; /* azul muy claro */
            --card:#ffffff;
            --text:#0f172a;
            --muted:#6b7280;
            --primary:#0ea5a4; /* teal */
            --accent:#06b6d4;
            --danger:#ef4444;
        }

        *{box-sizing:border-box}
        body{font-family:Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;line-height:1.4;color:var(--text);background:var(--bg);margin:0}
        .container{max-width:980px;margin:0 auto;padding:20px}

        .site-header{background:linear-gradient(90deg,#0f172a, #0b1220);color:white}
        .header-inner{display:flex;align-items:center;justify-content:space-between;padding:12px 16px}
        .brand a{color:white;text-decoration:none;font-weight:700;font-size:1.125rem}
        .main-nav a{color:rgba(255,255,255,0.9);text-decoration:none;margin-left:16px}

        .site-footer{padding:24px 0;text-align:center;color:var(--muted);font-size:0.9rem}

        .card{background:var(--card);border-radius:10px;box-shadow:0 6px 18px rgba(15,23,42,0.06);padding:20px;margin-top:28px}
        .form-card{max-width:520px;margin:28px auto}
        .form-title{margin:0 0 12px 0;font-size:1.25rem;color:var(--text)}

        .form{display:block}
        .form-group{margin-bottom:12px}
        .form-row{display:flex;align-items:center}
        .space-between{justify-content:space-between}
        .input{width:100%;padding:10px 12px;border:1px solid #e6edf3;border-radius:8px;background:transparent;color:var(--text)}
        .input:focus{outline:none;box-shadow:0 0 0 3px rgba(6,182,212,0.12);border-color:var(--accent)}

        .btn{display:inline-block;padding:10px 16px;border-radius:8px;border:none;background:#e6eef0;color:var(--text);cursor:pointer}
        .btn-primary{background:var(--primary);color:white}
        .btn:active{transform:translateY(1px)}
        /* Botón estilo mockup (azul y más destacado) */
        .btn-guardar{background:#0d6efd;color:white;padding:8px 18px;border-radius:6px;box-shadow:0 2px 4px rgba(13,110,253,0.18)}

        /* Botones de módulos en dashboard */
        .module-btn{display:inline-flex;align-items:center;gap:8px;padding:8px 12px;border-radius:8px;color:white;text-decoration:none}
        .module-clientes{background:#0ea5a4} /* teal */
        .module-sorteos{background:#6366f1} /* indigo */
        .module-usuarios{background:#0d6efd} /* blue */
        .module-ventas{background:#ef4444} /* red */
        .module-auth{background:#6b7280} /* gray */

        .alert{padding:10px 14px;border-radius:8px;margin-bottom:12px}
        .alert-success{background:#ecfdf5;color:#065f46}
        .alert-error{background:#fff1f2;color:var(--danger)}

        .link{color:var(--accent);text-decoration:none}
        .checkbox{font-size:0.95rem}

        /* Responsive */
        @media (max-width:640px){
            .header-inner{flex-direction:column;align-items:flex-start}
            .main-nav{margin-top:8px}
            .main-nav a{display:inline-block;margin:6px 8px 0 0}
            .form-card{margin:18px;padding:16px}
        }

        @media (prefers-color-scheme:dark){
            :root{--bg:#071022;--card:#071827;--text:#e6eef6;--muted:#9aa8b2}
            .site-header{background:linear-gradient(90deg,#071827,#02101a)}
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <div class="brand">
                <a href="/">La Suerte</a>
            </div>

            <nav class="main-nav">
                <a href="/dashboard">Dashboard</a>
                <a href="/clientes">Clientes</a>
                <a href="/sorteos">Sorteos</a>
                <a href="/ventas">Ventas</a>
                <a href="/usuarios">Usuarios</a>
                <a href="/registrarse">Registrarse</a>
                <a href="/inicio-sesion">Iniciar sesión</a>
            </nav>
        </div>
    </header>

    <main class="container">
        @if(session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">&copy; {{ date('Y') }} La Suerte</div>
    </footer>
</body>
</html>
