<?php
session_start();
if (!isset($_SESSION['uzytkownik'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../db.php';
$db = polaczZBaza('laboratorium');
$wyniki = mysqli_query($db, "SELECT p.imie, p.nazwisko, p.pesel, z.data AS data_zlecenia, w.data AS data_wykonania, w.plik FROM Pacjent AS p JOIN Zlecenie AS z ON z.idPacjenta = p.id LEFT JOIN Wynik AS w ON w.idZlecenia = z.id");
?>
<!doctype html>
<html lang="pl">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Przeglądaj wyniki</title><link rel="stylesheet" href="styl.css"></head>
<body>
<header>
    <h1>Portal laboratorium</h1>
    <p>Witaj, <strong><?= h($_SESSION['uzytkownik']) ?></strong></p>
    <p><a href="wyloguj.php">Wyloguj</a></p>
</header>
<main><h2>Wyniki pacjentów</h2>
    <div class="tabela"><table>
        <thead><tr><th>Imię pacjenta</th><th>Nazwisko pacjenta</th><th>PESEL</th><th>Data zlecenia</th><th>Data wykonania</th><th>Wynik</th></tr></thead>
        <tbody>
        <?php while ($wiersz = mysqli_fetch_assoc($wyniki)): ?>
            <tr>
                <td><?= h($wiersz['imie']) ?></td><td><?= h($wiersz['nazwisko']) ?></td><td><?= h($wiersz['pesel']) ?></td>
                <td><?= h($wiersz['data_zlecenia']) ?></td><td><?= h($wiersz['data_wykonania']) ?></td>
                <td><?php if ($wiersz['plik'] !== null && $wiersz['plik'] !== ''): ?>
                    <a href="pliki20/<?= h(basename($wiersz['plik'])) ?>" target="_blank" rel="noopener">wynik</a>
                <?php endif; ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table></div>
</main>
<footer><p>Wykonał: WPISZ_NUMER_ZDAJĄCEGO</p></footer>
</body>
</html>
<?php mysqli_close($db); ?>
