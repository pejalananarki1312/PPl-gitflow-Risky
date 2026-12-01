<?php
// Membaca GitHub Secret (API_KEY) saat di-test di GitHub Actions,
// atau memakai key lokal di bawah ini saat dijalankan di laptop kamu.
$apiKey = getenv('API_KEY') ?: '';

function fetchNewsData(string $apiKey, string $category = 'technology'): array
{
    if (empty($apiKey)) {
        return ['code' => 401, 'raw' => '', 'data' => []];
    }

    $url = "https://newsapi.org/v2/top-headlines?country=us&category={$category}&apiKey={$apiKey}";

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_USERAGENT => 'PPL-Gitflow-Risky-Client/1.0',
        CURLOPT_TIMEOUT => 10
    ]);

    $raw = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return [
        'code' => $httpCode,
        'raw' => (string)$raw,
        'data' => json_decode((string)$raw, true) ?? []
    ];
}

// Jalankan fetch hanya jika file ini diakses langsung lewat browser
$articles = [];
if (basename($_SERVER['SCRIPT_FILENAME'] ?? '') === 'index.php') {
    $response = fetchNewsData($apiKey, 'technology');
    $articles = $response['data']['articles'] ?? [];
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>REST Client - Berita Teknologi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">Portal Berita REST Client</a>
        <div class="navbar-nav">
            <a class="nav-link active" href="index.php">Berita Utama</a>
            <a class="nav-link" href="gallery.php">Galeri Berita</a>
        </div>
    </div>
</nav>

<div class="container">
    <h2 class="mb-4">Top Headlines - Teknologi</h2>
    <?php if (empty($articles)): ?>
        <div class="alert alert-warning">Data berita tidak tersedia atau API Key belum dikonfigurasi.</div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach (array_slice($articles, 0, 6) as $news): ?>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($news['title'] ?? 'Tanpa Judul') ?></h5>
                            <p class="card-text text-muted"><?= htmlspecialchars($news['description'] ?? 'Tidak ada deskripsi.') ?></p>
                        </div>
                        <div class="card-footer bg-white border-0">
                            <a href="<?= htmlspecialchars($news['url'] ?? '#') ?>" target="_blank" class="btn btn-sm btn-primary">Baca Selengkapnya</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>