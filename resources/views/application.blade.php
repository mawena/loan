<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
  <title>{{ $titre ?? 'Loan' }}</title>
  <meta name="description" content="{{ $description ?? '' }}" />
  <link rel="canonical" href="{{ url(request()->path() === '/' ? '/' : request()->path()) }}" />
  <meta name="robots" content="{{ ($indexable ?? false) ? 'index, follow' : 'noindex, nofollow' }}" />
  <meta name="theme-color" content="#F7F7F8" media="(prefers-color-scheme: light)" />
  <meta name="theme-color" content="#0E0E10" media="(prefers-color-scheme: dark)" />
  <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
  <link rel="icon" href="/favicon.ico" sizes="48x48" />
  <link rel="apple-touch-icon" href="/apple-touch-icon.png" />
  <link rel="manifest" href="/manifest.webmanifest" />
  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="Loan" />
  <meta property="og:locale" content="fr_FR" />
  <meta property="og:title" content="{{ $titre ?? 'Loan' }}" />
  <meta property="og:description" content="{{ $description ?? '' }}" />
  <meta property="og:url" content="{{ url(request()->path() === '/' ? '/' : request()->path()) }}" />
  <meta property="og:image" content="{{ url('/og.png') }}" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="{{ $titre ?? 'Loan' }}" />
  <meta name="twitter:description" content="{{ $description ?? '' }}" />
  <meta name="twitter:image" content="{{ url('/og.png') }}" />
  <script defer src="https://stats.mawena.cloud/script.js" data-website-id="{{ config('services.umami.id') }}" data-do-not-track="true"></script>
  <link rel="stylesheet" type="text/css" href="{{ asset('loader.css') }}" />
  <script>window.portierActif = @json((bool) config('services.portier.actif'))</script>
  @vite(['resources/js/main.js'])
</head>

<body>
  <div id="app">
    <div id="loading-bg">
      <div class="loading-logo">
        <img src="{{ asset('logo.png') }}" alt="Logo" style="width: 86px; height: auto;" />
      </div>
      <div class=" loading">
        <div class="effect-1 effects"></div>
        <div class="effect-2 effects"></div>
        <div class="effect-3 effects"></div>
      </div>
    </div>
  </div>
  
  <script>
    const loaderColor = localStorage.getItem('vuexy-initial-loader-bg') || '#FFFFFF'
    const primaryColor = localStorage.getItem('vuexy-initial-loader-color') || '#7367F0'

    if (loaderColor)
      document.documentElement.style.setProperty('--initial-loader-bg', loaderColor)
    if (loaderColor)
      document.documentElement.style.setProperty('--initial-loader-bg', loaderColor)

    if (primaryColor)
      document.documentElement.style.setProperty('--initial-loader-color', primaryColor)
    </script>
  </body>
</html>
