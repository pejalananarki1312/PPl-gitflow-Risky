<?php
require_once __DIR__ . '/index.php';

$galleryItems = [];
if (basename($_SERVER['SCRIPT_FILENAME'] ?? '') === 'gallery.php') {
    $response = fetchNewsData($apiKey, 'science');
    $galleryItems = $response['data']['articles'] ?? [];
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Galeri Proyek - REST Client</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">Portal Berita REST Client</a>
        <div class="navbar-nav">
            <a class="nav-link" href="index.php">Berita Utama</a>
            <a class="nav-link active" href="gallery.php">Galeri Berita</a>
        </div>
    </div>
</nav>

<div class="container">
    <h2 class="mb-4">Galeri Berita Sains</h2>
    <div class="row g-4">
        <?php foreach (array_slice($galleryItems, 0, 6) as $item): ?>
            <?php if (!empty($item['urlToImage'])): ?>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <img src="<?= htmlspecialchars($item['urlToImage']) ?>" class="card-img-top" alt="Gambar Berita" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <p class="card-text fw-semibold"><?= htmlspecialchars($item['title'] ?? '') ?></p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>