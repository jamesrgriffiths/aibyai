<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AI By Ai</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        /* Accessible, lower-contrast dark theme tuned for readability */
        :root{--bg:#101522;--panel:#162035;--panel-2:#0f182c;--text:#eef2f7;--muted:#b8c2cf;--brand:#8b5cf6;--brand-2:#22d3ee;--accent:#1f2b45}
        *{box-sizing:border-box}
        body{margin:0;background:linear-gradient(180deg,#0f1530, #172038);color:var(--text);font-family:'Inter',system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,"Helvetica Neue",Arial,"Noto Sans","Apple Color Emoji","Segoe UI Emoji";line-height:1.7;min-height:100vh;display:flex;flex-direction:column}
        a{color:inherit;text-decoration:none}
        .container{max-width:1100px;margin:0 auto;padding:24px}
        header{position:sticky;top:0;background:rgba(11,16,32,0.7);backdrop-filter: blur(10px);border-bottom:1px solid rgba(255,255,255,0.06);z-index:50}
        .nav{display:flex;align-items:center;justify-content:space-between;gap:16px}
        .brand{display:flex;align-items:center;gap:12px;font-weight:800;letter-spacing:.5px}
        .logo{width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,var(--brand),var(--brand-2));display:grid;place-items:center;box-shadow:0 10px 30px rgba(124,58,237,.3)}
        .logo span{font-weight:900;color:white}
        .nav a{padding:10px 14px;border-radius:10px;color:var(--muted)}
        .nav a.active,.nav a:hover{color:var(--text);background:rgba(255,255,255,0.05)}
        main{padding-top:28px}
        .hero{padding:48px 0;display:grid;grid-template-columns:1.2fr .8fr;gap:36px;align-items:center}
        .hero h1{font-size:42px;line-height:1.15;margin:0 0 12px 0;background:linear-gradient(135deg,#fff, #a78bfa 60%, #22d3ee);-webkit-background-clip:text;background-clip:text;color:transparent}
        .hero p{color:var(--muted);margin:0 0 24px 0}
        .cta{display:inline-flex;gap:12px}
        .btn{padding:12px 16px;border-radius:12px;border:1px solid rgba(255,255,255,0.12);background:linear-gradient(180deg,rgba(255,255,255,0.08),rgba(255,255,255,0.03));color:var(--text)}
        .btn.primary{background:linear-gradient(135deg,var(--brand),var(--brand-2));border:none;font-weight:600;box-shadow:0 10px 30px rgba(34,211,238,.25)}
        .grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
        .card{background:linear-gradient(180deg,rgba(255,255,255,0.04),rgba(255,255,255,0.02));color:var(--text);border:1px solid rgba(255,255,255,0.08);border-radius:16px;padding:18px;transition:transform .15s ease, box-shadow .15s ease}
        .card:hover{transform:translateY(-2px);box-shadow:0 12px 30px rgba(0,0,0,0.35)}
        .card h3{margin:0 0 8px 0;font-size:18px;color:var(--text)}
        .card p{margin:0;color:var(--muted)}
        .muted{color:var(--muted)}
        .prose{color:var(--text)}
        .prose h1,.prose h2,.prose h3{margin:16px 0 8px}
        .prose p{margin:12px 0;color:#e5e7eb}
        .list-header{display:flex;align-items:center;justify-content:space-between;margin:8px 0 16px}
        footer{margin-top:64px;border-top:1px solid rgba(255,255,255,0.06)}
        .footer-inner{display:flex;align-items:center;justify-content:space-between;padding:24px 0;color:var(--muted)}
        @media (max-width: 900px){.hero{grid-template-columns:1fr}.grid{grid-template-columns:1fr 1fr}}
        @media (max-width: 640px){.grid{grid-template-columns:1fr}}
    </style>
    @yield('head')
</head>
<body>
    <header>
        <div class="container nav">
            <a href="/" class="brand">
                <div class="logo"><span>AI</span></div>
                <span>AI By Ai</span>
            </a>
            <nav>
                <a href="/" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <a href="/blogs" class="{{ request()->routeIs('blogs.*') ? 'active' : '' }}">Blogs</a>
                @if(auth()->check() && auth()->user()->is_admin)
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline">
                        @csrf
                        <button class="btn" style="margin-left:6px">Logout</button>
                    </form>
                @endif
            </nav>
        </div>
    </header>
    <main style="flex:1 0 auto">
        <div class="container">
            @yield('content')
        </div>
    </main>
    <footer style="flex-shrink:0">
        <div class="container footer-inner">
            <span>© {{ date('Y') }} Shoreside Software LLC</span>
            <span class="muted"></span>
        </div>
    </footer>
</body>
</html>


