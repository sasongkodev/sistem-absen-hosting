@php
    $assetPath = trim((string) config('theme-admin.asset_path', 'vendor/theme-admin'), '/');
    $manifestFile = public_path($assetPath.'/.vite/manifest.json');
    $manifest = file_exists($manifestFile) ? json_decode(file_get_contents($manifestFile), true) : null;
    $entry = is_array($manifest) ? ($manifest['index.html'] ?? null) : null;
@endphp
<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <link rel="icon" type="image/svg+xml" href="{{ asset($assetPath.'/favicon.svg') }}" />
    <title>Masuk · Sistem Absen</title>
    @if ($entry && !empty($entry['css']))
      @foreach ($entry['css'] as $cssFile)
        <link rel="stylesheet" href="{{ asset($assetPath.'/'.$cssFile) }}" />
      @endforeach
    @endif
  </head>
  <body>
    <div id="root"></div>

    @if ($entry && !empty($entry['file']))
      <script type="module" src="{{ asset($assetPath.'/'.$entry['file']) }}"></script>
    @else
      <main style="max-width: 560px; margin: 48px auto; padding: 0 16px; font-family: system-ui, sans-serif; color: #0F172A;">
        <h1 style="font-size: 1.25rem; font-weight: 600;">Aset Sistem Absen belum dipublikasikan</h1>
        <p style="margin-top: 8px; color: #475569; line-height: 1.5;">
          Jalankan <code>php artisan vendor:publish --tag=theme-admin-assets --force</code> di proyek Laravel Anda
          setelah menjalankan <code>npm run build</code> pada paket <code>theme-admin</code>.
        </p>
      </main>
    @endif
  </body>
</html>
