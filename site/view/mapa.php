<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($ponto->nome) ?></title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="public/css/mapa.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
</head>
<body>
    <header>
        <h1><?= htmlspecialchars($ponto->nome) ?></h1>
    </header>
    <main>
        <p><?= htmlspecialchars($ponto->descricao) ?></p>
        <div id="map"></div>
        <div class="menu">
            <a href="index.php?action=listar" class="btn">Voltar à Lista</a>
        </div>
    </main>

    <script>
        var map = L.map('map').setView([<?= $ponto->latitude ?>, <?= $ponto->longitude ?>], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(map);
        L.marker([<?= $ponto->latitude ?>, <?= $ponto->longitude ?>])
            .addTo(map)
            .bindPopup("<?= addslashes($ponto->nome) ?>")
            .openPopup();
    </script>
</body>
</html>