<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Canteen Inventory</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <style>
    :root{
        --bg:#fdf8ff;--s:#fff;--ink:#1e0b38;--ink2:#3d2060;--ink3:#9878c0;
        --rose:#e8a0bc;--rosed:#c4607e;--lavbadge:#d4b8f4;--peach:#f5d4e8;
        --gold:#c9a84c;--goldl:#e8d090;--softpur:#ede0ff;--red:#c05050;
        --sh:4px 4px 0px #1e0b38;--shl:6px 6px 0px #1e0b38;
    }
    *,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
    html{scroll-behavior:smooth}
    body{font-family:"Space Grotesk",sans-serif;background:var(--bg);color:var(--ink);min-height:100vh;-webkit-font-smoothing:antialiased}
    nav{position:sticky;top:0;z-index:500;background:#110020;border-bottom:3px solid var(--ink);padding:0 52px;height:72px;display:flex;align-items:center;gap:4px}
    .nl{display:flex;align-items:center;gap:10px;margin-right:auto;text-decoration:none}
    .nlb{display:flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,var(--rose) 0%,#9b5de5 100%);box-shadow:0 0 0 1px rgba(232,160,188,0.4),0 4px 14px rgba(155,93,229,0.4);font-size:17px;flex-shrink:0}
    .nlt{font-family:"Space Mono",monospace;font-size:.95rem;font-weight:700;color:#fff;letter-spacing:.08em;text-transform:uppercase;line-height:1.1}
    .nls{display:block;font-size:.58rem;color:rgba(232,160,188,0.7);letter-spacing:.18em;font-family:"Space Grotesk",sans-serif;font-weight:500;text-transform:uppercase;margin-top:2px}
    .nl-divider{width:1px;height:28px;background:rgba(255,255,255,0.1);margin:0 6px}
    .nav-links{display:flex;align-items:center;gap:4px}
    .nav-links a{color:#7755aa;text-decoration:none;font-size:.78rem;font-weight:600;letter-spacing:.06em;text-transform:uppercase;padding:7px 14px;border:1.5px solid transparent;transition:all .14s}
    .nav-links a:hover{color:#d4b8f4;border-color:#443366}
    .nav-links a.cta{background:var(--rose);color:var(--ink);border-color:var(--rosed);box-shadow:3px 3px 0 var(--rosed)}
    .nav-links a.cta:hover{background:var(--rosed);color:#fff}
    .page{max-width:1440px;margin:0 auto;padding:52px 56px 120px;animation:up .35s ease both}
    @keyframes up{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:translateY(0)}}
    .ph{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:44px;gap:22px;flex-wrap:wrap}
    .ey{font-size:.82rem;font-weight:600;letter-spacing:.15em;text-transform:uppercase;color:var(--ink3);margin-bottom:8px;font-family:"Space Mono",monospace}
    .pt{font-family:"Space Mono",monospace;font-size:3.2rem;font-weight:700;line-height:1;letter-spacing:-.03em;color:var(--ink)}
    .pt .a{background:var(--rose);padding:0 6px;color:var(--ink)}
    .card{background:var(--s);border:2px solid var(--ink);box-shadow:var(--shl)}
    .ci{padding:44px}
    table{width:100%;border-collapse:collapse}
    thead th{padding:16px 24px;text-align:left;font-family:"Space Mono",monospace;font-size:.76rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--ink);background:var(--peach);border-bottom:2px solid var(--ink);white-space:nowrap}
    tbody td{padding:18px 24px;font-size:1.02rem;color:var(--ink2);border-bottom:1.5px solid #f0e4f8;vertical-align:middle;transition:background .1s}
    tbody tr:last-child td{border-bottom:none}
    tbody tr:hover td{background:#fdf4ff}
    .tp{color:var(--ink)!important;font-weight:600}
    .ta{color:var(--rosed)!important;font-weight:700;font-family:"Space Mono",monospace}
    .tm{color:var(--ink3)!important;font-size:.78rem;font-family:"Space Mono",monospace}
    .et{text-align:center;padding:48px 16px!important;color:var(--ink3)!important;font-family:"Space Mono",monospace;font-size:.8rem}
    .badge{display:inline-block;padding:3px 9px;font-family:"Space Mono",monospace;font-size:.7rem;font-weight:700;letter-spacing:.06em;border:1.5px solid var(--ink);background:var(--bg);color:var(--ink);white-space:nowrap}
    .brose{background:var(--rose);border-color:var(--rosed);color:#4a0020}
    .blav{background:var(--lavbadge);border-color:#8860d0;color:#1e0b50}
    .bpeach{background:var(--peach);border-color:#cc8090;color:#5a1030}
    .bgold{background:var(--goldl);border-color:var(--gold);color:#5a3a00}
    .bred{background:var(--red);border-color:#882222;color:#fff}
    .btn{display:inline-flex;align-items:center;gap:7px;padding:10px 20px;font-family:"Space Grotesk",sans-serif;font-size:.82rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;text-decoration:none;border:2px solid var(--ink);cursor:pointer;transition:all .14s;white-space:nowrap;background:var(--s);color:var(--ink);box-shadow:var(--sh)}
    .btn:hover{transform:translate(-2px,-2px);box-shadow:6px 6px 0 var(--ink)}
    .btn:active{transform:translate(2px,2px);box-shadow:2px 2px 0 var(--ink)}
    .btnrose{background:var(--rose)}
    .btngold{background:var(--goldl);border-color:var(--gold);box-shadow:4px 4px 0 var(--gold)}
    .btngold:hover{box-shadow:6px 6px 0 var(--gold)}
    .btng{background:transparent;box-shadow:none}
    .btng:hover{background:#f0e8ff;box-shadow:var(--sh)}
    .btnf{width:100%;justify-content:center;padding:17px 28px}
    .btnsm{padding:9px 18px;font-size:.84rem;box-shadow:3px 3px 0 var(--ink)}
    .btnsm:hover{transform:translate(-1px,-1px);box-shadow:4px 4px 0 var(--ink)}
    .fg{display:grid;grid-template-columns:1fr 1fr;gap:26px 32px}
    .sf{grid-column:1/-1}
    .fgp{display:flex;flex-direction:column;gap:9px}
    label{font-family:"Space Mono",monospace;font-size:.76rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--ink2)}
    input[type=text],input[type=email],input[type=number],select{width:100%;background:var(--softpur);border:2px solid var(--ink);color:var(--ink);font-family:"Space Grotesk",sans-serif;font-size:1.02rem;font-weight:500;padding:13px 16px;outline:none;transition:box-shadow .14s,background .14s;appearance:none;-webkit-appearance:none;border-radius:0}
    input::placeholder{color:var(--ink3)}
    input:focus,select:focus{box-shadow:3px 3px 0 var(--rosed);background:#fff;border-color:var(--rosed)}
    select{background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%231e0b38' stroke-width='2' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 12px center;padding-right:34px;cursor:pointer}
    select option{background:#fff;color:var(--ink)}
    .error{font-size:.76rem;color:var(--red);font-weight:600;margin-top:4px}
    .sr{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;margin-bottom:44px}
    .sb{border:2px solid var(--ink);background:var(--s);padding:26px 30px;box-shadow:var(--sh)}
    .sbl{font-family:"Space Mono",monospace;font-size:.72rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--ink3);margin-bottom:8px}
    .sbv{font-family:"Space Mono",monospace;font-size:1.7rem;font-weight:700;color:var(--ink);line-height:1}
    .sbv.gold{color:var(--gold)}
    .sbv.rose{color:var(--rosed)}
    .sh2{display:flex;align-items:center;gap:16px;margin:40px 0 24px}
    .sh2l{font-family:"Space Mono",monospace;font-size:.68rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--ink);white-space:nowrap;background:var(--rose);padding:3px 10px;border:1.5px solid var(--rosed)}
    .sh2ln{flex:1;height:2px;background:var(--ink);opacity:.08}
    .alert{background:var(--softpur);border:2px solid #8860d0;padding:18px 26px;margin-bottom:32px;font-size:1rem;font-weight:600;color:#3d1080;box-shadow:3px 3px 0 #8860d0;display:flex;align-items:center;gap:10px}
    .alert::before{content:"OK";font-family:"Space Mono",monospace;font-size:.65rem;font-weight:700;background:#8860d0;color:#fff;padding:2px 6px}
    @media(max-width:1280px){.page{padding:40px 40px 90px}}
    @media(max-width:640px){.fg{grid-template-columns:1fr}.sr{grid-template-columns:1fr 1fr}.pt{font-size:2.2rem}nav{padding:0 20px;height:64px}.page{padding:28px 20px 60px}}
    </style>
</head>
<body>
<nav>
    <a class="nl" href="{{ route('products.index') }}">
        <div class="nlb">🍱</div>
        <div class="nl-divider"></div>
        <div>
            <div class="nlt">Canteen</div>
            <span class="nls">Inventory OS</span>
        </div>
    </a>
    <div class="nav-links">
        <a href="{{ route('products.index') }}">Products</a>
        <a href="{{ route('suppliers.index') }}">Suppliers</a>
        <a href="{{ route('stock-entries.create') }}" class="cta">+ Stock Entry</a>
    </div>
</nav>
<div class="page">
    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif
    @yield('content')
</div>
</body>
</html>