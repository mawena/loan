<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('titre') · Loan</title>
    <meta name="description" content="@yield('description')">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="theme-color" content="#F7F7F8" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#0E0E10" media="(prefers-color-scheme: dark)">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="icon" href="/favicon.ico" sizes="48x48">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="manifest" href="/manifest.webmanifest">
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('titre') · Loan">
    <meta property="og:description" content="@yield('description')">
    <meta property="og:image" content="{{ url('/og.png') }}">
    <meta name="twitter:card" content="summary_large_image">
    <style>
        :root { --bg:#f7f7f8; --surface:#fff; --fg:#18181b; --muted:#52525b; --line:#e4e4e7; --accent:#18181b; --accent-fg:#fff; }
        @media (prefers-color-scheme: dark) {
            :root { --bg:#0e0e10; --surface:#161618; --fg:#ececee; --muted:#a1a1aa; --line:rgba(255,255,255,.08); --accent:#ececee; --accent-fg:#111113; }
        }
        * { box-sizing:border-box; }
        body { margin:0; background:var(--bg); color:var(--fg); font-family:Inter,system-ui,-apple-system,"Segoe UI",Roboto,sans-serif; line-height:1.65; font-size:16px; }
        header, main, footer { width:100%; max-width:760px; margin:0 auto; padding-left:20px; padding-right:20px; }
        header { padding-top:20px; padding-bottom:8px; display:flex; justify-content:space-between; align-items:center; }
        header a { color:var(--fg); text-decoration:none; font-weight:600; min-height:44px; display:inline-flex; align-items:center; }
        main { padding-top:16px; padding-bottom:32px; }
        article { background:var(--surface); border:1px solid var(--line); border-radius:16px; padding:28px 24px; }
        h1 { font-size:26px; line-height:1.25; margin:0 0 4px; }
        h2 { font-size:18px; margin:28px 0 8px; }
        .date { color:var(--muted); font-size:14px; margin:0 0 20px; }
        p, li, dd { color:var(--fg); } dt { font-weight:600; margin-top:12px; } dd { margin:0; color:var(--muted); }
        a { color:var(--fg); text-underline-offset:3px; }
        a:focus-visible { outline:2px solid var(--fg); outline-offset:2px; border-radius:4px; }
        ul { padding-left:20px; }
        footer { padding-top:8px; padding-bottom:40px; color:var(--muted); font-size:14px; display:flex; flex-wrap:wrap; gap:4px 20px; }
        footer a { color:var(--muted); min-height:44px; display:inline-flex; align-items:center; }
    </style>
    <script defer src="https://stats.mawena.cloud/script.js" data-website-id="{{ config('services.umami.id') }}" data-do-not-track="true"></script>
</head>
<body>
    <header><a href="/">&larr; Loan</a></header>
    <main><article>@yield('corps')</article></main>
    <footer>
        <a href="/mentions-legales">Mentions légales</a>
        <a href="/confidentialite">Confidentialité</a>
        <a href="/cgu">Conditions d'utilisation</a>
    </footer>
</body>
</html>
