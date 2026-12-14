<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#F7F7F8" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#0E0E10" media="(prefers-color-scheme: dark)">
    <title>@yield('titre') · {{ config('app.name') }}</title>
    <style>
        :root { --bg:#f7f7f8; --surface:#fff; --fg:#18181b; --muted:#52525b; --line:#e4e4e7; --accent:#18181b; --accent-fg:#fff; }
        @media (prefers-color-scheme: dark) {
            :root { --bg:#0e0e10; --surface:#161618; --fg:#ececee; --muted:#a1a1aa; --line:rgba(255,255,255,.08); --accent:#ececee; --accent-fg:#111113; }
        }
        * { box-sizing: border-box; }
        body { margin:0; min-height:100vh; min-height:100dvh; display:flex; align-items:center; justify-content:center; padding:24px;
               background:var(--bg); color:var(--fg); font-family:Inter,system-ui,-apple-system,"Segoe UI",Roboto,sans-serif; line-height:1.5; }
        main { width:100%; max-width:420px; background:var(--surface); border:1px solid var(--line); border-radius:16px; padding:32px 28px; text-align:center; box-shadow:0 1px 2px rgba(0,0,0,.04); }
        .code { font-family:"JetBrains Mono",ui-monospace,monospace; font-size:14px; color:var(--muted); letter-spacing:.08em; margin:0 0 8px; }
        h1 { font-size:22px; line-height:1.3; margin:0 0 8px; font-weight:600; }
        p { margin:0 0 24px; color:var(--muted); font-size:15px; }
        a.bouton { display:inline-flex; align-items:center; justify-content:center; min-height:44px; padding:0 20px; border-radius:8px; background:var(--accent); color:var(--accent-fg);
                   text-decoration:none; font-weight:500; font-size:15px; transition:opacity 140ms cubic-bezier(.2,0,0,1); }
        a.bouton:hover { opacity:.88; }
        a.bouton:focus-visible { outline:2px solid var(--fg); outline-offset:2px; }
    </style>
</head>
<body>
    <main>
        <p class="code">@yield('code')</p>
        <h1>@yield('titre')</h1>
        <p>@yield('message')</p>
        <a class="bouton" href="/">Retour à l'accueil</a>
    </main>
</body>
</html>
