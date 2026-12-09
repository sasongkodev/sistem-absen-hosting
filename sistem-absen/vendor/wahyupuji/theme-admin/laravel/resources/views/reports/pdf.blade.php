<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>{{ $title }}</title>
<style>
    @page { margin: 24px 28px; }
    body { font-family: DejaVu Sans, sans-serif; color: #0F172A; font-size: 10px; }
    h1 { font-size: 16px; margin: 0 0 4px; }
    .meta { color: #475569; margin: 0 0 14px; font-size: 10px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #CBD5E1; padding: 5px 6px; text-align: left; vertical-align: top; }
    th { background: #F1F5F9; font-weight: bold; }
    tbody tr:nth-child(even) td { background: #F8FAFC; }
</style>
</head>
<body>
    <h1>{{ $title }}</h1>
    <p class="meta">Periode: {{ $period }} &middot; Dicetak: {{ $generatedAt }}</p>

    <table>
        <thead>
            <tr>
                @foreach ($headers as $header)
                    <th>{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    @foreach ($row as $cell)
                        <td>{{ $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($headers) }}">Tidak ada data pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
