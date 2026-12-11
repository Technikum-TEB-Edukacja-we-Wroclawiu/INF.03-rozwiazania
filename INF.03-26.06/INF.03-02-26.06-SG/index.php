<?php
require_once __DIR__ . '/../db.php';

$db = polaczZBaza('wodospady');
$kontynenty = mysqli_fetch_all(mysqli_query($db, 'SELECT idKontynent, nazwa FROM kontynenty'), MYSQLI_ASSOC);
$idKontynentu = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 6;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idObiekt = filter_input(INPUT_POST, 'idObiekt', FILTER_VALIDATE_INT);
    $idTurysta = filter_input(INPUT_POST, 'idTurysta', FILTER_VALIDATE_INT);
    if ($idObiekt && $idTurysta) {
        $stmt = mysqli_prepare($db, 'INSERT INTO osiagniecia (idObiekt, idTurysta) VALUES (?, ?)');
        mysqli_stmt_bind_param($stmt, 'ii', $idObiekt, $idTurysta);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

$stmt = mysqli_prepare($db, 'SELECT idObiekt, panstwo, nazwa, wartoscCechy FROM obiekty WHERE idRodzaj = 10 AND idKontynent = ?');
mysqli_stmt_bind_param($stmt, 'i', $idKontynentu);
mysqli_stmt_execute($stmt);
$obiekty = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
mysqli_stmt_close($stmt);
$turyści = mysqli_query($db, 'SELECT idTurysta, nick FROM turysci');
$turyści = mysqli_fetch_all($turyści, MYSQLI_ASSOC);
mysqli_close($db);
?>
<!doctype html>
<html lang="pl">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Wodospady</title><link rel="stylesheet" href="styl.css"></head>
<body>
<header><h2>Łowcy wodospadów</h2></header>
<main>
    <aside><?php foreach ($kontynenty as $kontynent): ?><a href="?id=<?= h($kontynent['idKontynent']) ?>"><?= h($kontynent['nazwa']) ?></a><?php endforeach; ?></aside>
    <section>
        <table><thead><tr><th>Identyfikator</th><th>Państwo</th><th>Nazwa wodospadu</th><th>Wysokość</th></tr></thead>
            <tbody><?php foreach ($obiekty as $obiekt): ?><tr><td><?= h($obiekt['idObiekt']) ?></td><td><?= h($obiekt['panstwo']) ?></td><td><?= h($obiekt['nazwa']) ?></td><td><?= h($obiekt['wartoscCechy']) ?></td></tr><?php endforeach; ?></tbody>
        </table>
        <h4>Wpisz osiągnięcie do bazy</h4>
        <form method="post">
            <label for="obiekt">Identyfikator wodospadu</label><input id="obiekt" name="idObiekt" type="number" required>
            <label for="turysta">Turysta</label><select id="turysta" name="idTurysta"><?php foreach ($turyści as $turysta): ?><option value="<?= h($turysta['idTurysta']) ?>"><?= h($turysta['nick']) ?></option><?php endforeach; ?></select>
            <button type="submit">Wpisz</button>
        </form>
    </section>
    <article><h3>Wodospady w Polsce</h3><?php foreach (['kamienczyk.jpg', 'siklawica.jpg', 'siklawa.jpg', 'wilczki.jpg'] as $plik): ?><img src="pliki2/<?= h($plik) ?>" alt="wodospad"><?php endforeach; ?></article>
</main>
<footer><p>Autor: WPISZ_NUMER_ZDAJĄCEGO</p></footer>
</body>
</html>
