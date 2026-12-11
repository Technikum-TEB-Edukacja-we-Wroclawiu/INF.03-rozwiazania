<?php
require_once __DIR__ . '/../db.php';

$db = polaczZBaza('islandia');
$wodospady = mysqli_query($db, "SELECT nazwa FROM obiekty WHERE panstwo = 'Islandia' AND idRodzaj = 10");
$siedliska = mysqli_query($db, "SELECT nazwa FROM obiekty WHERE panstwo = 'Islandia' AND idRodzaj = 14");
$obiekty = mysqli_query($db, "SELECT idObiekt, plik, nazwa FROM obiekty WHERE panstwo = 'Islandia'");
$wodospady = mysqli_fetch_all($wodospady, MYSQLI_ASSOC);
$siedliska = mysqli_fetch_all($siedliska, MYSQLI_ASSOC);
$obiekty = mysqli_fetch_all($obiekty, MYSQLI_ASSOC);
mysqli_close($db);
?>
<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Islandia</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
<header><h1><a href="islandia.php">Zwiedzaj Islandię</a></h1></header>
<aside>
    <h3>Do zwiedzania</h3>
    <ul>
        <li>Wodospady:<ol><?php foreach ($wodospady as $wiersz): ?><li><?= h($wiersz['nazwa']) ?></li><?php endforeach; ?></ol></li>
        <li>Siedliska zwierząt:<ol><?php foreach ($siedliska as $wiersz): ?><li><?= h($wiersz['nazwa']) ?></li><?php endforeach; ?></ol></li>
    </ul>
</aside>
<main>
    <h2>Galeria</h2>
    <section>
        <?php foreach ($obiekty as $obiekt): ?>
            <?php if ($obiekt['plik'] !== ''): ?>
                <a href="obiekty.php?id=<?= h($obiekt['idObiekt']) ?>">
                    <img class="miniatura" src="pliki1/<?= h($obiekt['plik']) ?>" alt="<?= h($obiekt['nazwa']) ?>" title="<?= h($obiekt['nazwa']) ?>">
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
    </section>
</main>
<footer><hr><p>Autor: WPISZ_NUMER_ZDAJĄCEGO</p></footer>
</body>
</html>
