<?php
$polaczenie = mysqli_connect("localhost", "root", "", "firma");
mysqli_set_charset($polaczenie, "utf8mb4");
$wynik = mysqli_query($polaczenie, "SELECT Data, Temat FROM szkolenia ORDER BY Data ASC");
$linie = [];
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Firma szkoleniowa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="kontener">
        <header><img src="baner.jpg" alt="Szkolenia"></header>
        <nav>
            <ul>
                <li><a href="index.html">Strona główna</a></li>
                <li><a href="szkolenia.php">Szkolenia</a></li>
            </ul>
        </nav>
        <main>
            <?php while ($wiersz = mysqli_fetch_assoc($wynik)):
                $linia = $wiersz["Data"] . " " . $wiersz["Temat"];
                $linie[] = $linia;
            ?>
                <p><?= htmlspecialchars($linia, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
            <?php endwhile; ?>
        </main>
        <footer>
            <h2>Firma szkoleniowa, ul. Główna 1, 23-456 Warszawa</h2>
            <p>Autor: 00000000000</p>
        </footer>
    </div>
</body>
</html>
<?php
if (file_put_contents("harmonogram.txt", implode(PHP_EOL, $linie) . PHP_EOL, LOCK_EX) === false) {
    throw new RuntimeException("Nie udało się zapisać harmonogramu.");
}
mysqli_close($polaczenie);
?>
