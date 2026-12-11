<?php
require_once __DIR__ . '/../db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$obiekt = null;
$db = polaczZBaza('islandia');
$wodospady = mysqli_query($db, "SELECT nazwa FROM obiekty WHERE panstwo = 'Islandia' AND idRodzaj = 10");
$siedliska = mysqli_query($db, "SELECT nazwa FROM obiekty WHERE panstwo = 'Islandia' AND idRodzaj = 14");
$wodospady = mysqli_fetch_all($wodospady, MYSQLI_ASSOC);
$siedliska = mysqli_fetch_all($siedliska, MYSQLI_ASSOC);
if ($id !== false && $id !== null) {
    $stmt = mysqli_prepare($db, 'SELECT o.plik, o.nazwa, o.nazwaCechy, o.wartoscCechy, o.opis, r.rodzaj FROM obiekty AS o JOIN rodzaje AS r ON r.idRodzaj = o.idRodzaj WHERE o.idObiekt = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $obiekt = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) ?: null;
    mysqli_stmt_close($stmt);
}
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
    <h2>Opis miejsca</h2>
    <section>
        <?php if ($obiekt): ?>
            <img src="pliki1/<?= h($obiekt['plik']) ?>" alt="<?= h($obiekt['nazwa']) ?>">
            <h2><?= h($obiekt['nazwa']) ?></h2>
            <h3><?= h($obiekt['rodzaj']) ?></h3>
            <p><?= h($obiekt['nazwaCechy']) ?>: <?= h($obiekt['wartoscCechy']) ?></p>
            <p><?= h($obiekt['opis']) ?></p>
        <?php else: ?>
            <p>Nie znaleziono obiektu. Wybierz zdjęcie z <a href="islandia.php">galerii</a>.</p>
        <?php endif; ?>
    </section>
</main>
<footer><hr><p>Autor: WPISZ_NUMER_ZDAJĄCEGO</p></footer>
</body>
</html>
