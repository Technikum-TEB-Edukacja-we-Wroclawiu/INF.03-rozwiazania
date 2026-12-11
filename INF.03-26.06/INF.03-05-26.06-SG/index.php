<?php
require_once __DIR__ . '/../db.php';

$db = polaczZBaza('antyki');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kup'])) {
    $idMeble = filter_var($_POST['kup'], FILTER_VALIDATE_INT);
    if ($idMeble !== false && $idMeble > 0) {
        $stmt = mysqli_prepare($db, 'INSERT INTO zakupy (idKlienci, idMeble, sztuk) VALUES (1, ?, 1)');
        mysqli_stmt_bind_param($stmt, 'i', $idMeble);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

$kategorie = [1 => 'Sofy', 2 => 'Fotele', 3 => 'Komody'];
$foldery = [1 => 'sofy', 2 => 'fotele', 3 => 'komody'];
$produkty = [];
$stmtProdukty = mysqli_prepare($db, 'SELECT idMeble, nazwa, plik, styl, cena, opis FROM meble WHERE czyNowy = 1 AND cena <= 1000 AND kategoria = ? ORDER BY cena ASC');
foreach ($kategorie as $id => $nazwa) {
    mysqli_stmt_bind_param($stmtProdukty, 'i', $id);
    mysqli_stmt_execute($stmtProdukty);
    $produkty[$id] = mysqli_fetch_all(mysqli_stmt_get_result($stmtProdukty), MYSQLI_ASSOC);
}
mysqli_stmt_close($stmtProdukty);

$stmtKoszyk = mysqli_prepare($db, 'SELECT m.nazwa, m.cena, z.sztuk FROM meble AS m JOIN zakupy AS z ON z.idMeble = m.idMeble WHERE z.idKlienci = 1');
mysqli_stmt_execute($stmtKoszyk);
$koszyk = mysqli_fetch_all(mysqli_stmt_get_result($stmtKoszyk), MYSQLI_ASSOC);
mysqli_stmt_close($stmtKoszyk);
mysqli_close($db);
$koszt = array_sum(array_map(static fn(array $pozycja): float => (float) $pozycja['cena'] * (int) $pozycja['sztuk'], $koszyk));
?>
<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sprzedaż antyków</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
<header><h1>Najlepsze antyki w mieście</h1></header>
<main>
    <section>
        <?php foreach ($kategorie as $id => $nazwa): ?>
            <h2>- <?= h($nazwa) ?> -</h2>
            <?php foreach ($produkty[$id] as $mebel): ?>
                <article class="mebel">
                    <img class="obraz" src="pliki5/<?= h($foldery[$id]) ?>/<?= h($mebel['plik']) ?>" alt="mebel">
                    <div class="informacje">
                        <h3><?= h($mebel['nazwa']) ?></h3>
                        <h4>styl <?= h($mebel['styl']) ?></h4>
                        <h3>CENA: <?= h($mebel['cena']) ?> zł</h3>
                        <form method="post"><button type="submit" name="kup" value="<?= h($mebel['idMeble']) ?>">KUP</button></form>
                    </div>
                    <p class="opis"><?= h($mebel['opis']) ?></p>
                </article>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </section>
    <aside>
        <h2>Koszyk</h2>
        <p>Zalogowano: Anna Kowalska</p>
        <ol><?php foreach ($koszyk as $pozycja): ?>
            <li><?= h($pozycja['nazwa']) ?>, cena: <?= h($pozycja['cena']) ?></li>
        <?php endforeach; ?></ol>
        <p>Koszt całkowity: <?= h(number_format($koszt, 2, ',', ' ')) ?></p>
    </aside>
</main>
<footer><p>Stronę wykonał: WPISZ_NUMER_ZDAJĄCEGO</p></footer>
</body>
</html>
