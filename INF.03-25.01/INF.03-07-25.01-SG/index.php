<?php
$polaczenie = mysqli_connect("localhost", "root", "", "wykaz");
mysqli_set_charset($polaczenie, "utf8mb4");
$filtr = "";
$wynik = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $filtr = trim($_POST["filtr"] ?? "");
    $wzorzec = $filtr . "%";
    $zapytanie = mysqli_prepare(
        $polaczenie,
        "SELECT miasta.nazwa AS miasto, wojewodztwa.nazwa AS wojewodztwo
         FROM miasta
         JOIN wojewodztwa ON miasta.id_wojewodztwa = wojewodztwa.id
         WHERE miasta.nazwa LIKE ?
         ORDER BY miasta.nazwa ASC"
    );
    mysqli_stmt_bind_param($zapytanie, "s", $wzorzec);
    mysqli_stmt_execute($zapytanie);
    $wynik = mysqli_stmt_get_result($zapytanie);
}

function h(string $tekst): string
{
    return htmlspecialchars($tekst, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wyszukiwarka miast</title>
    <link rel="icon" href="fav.png">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="kontener">
        <header><img src="baner.jpg" alt="Polska"></header>
        <section class="lewy-gorny">
            <h4>Podaj początek nazwy miasta</h4>
            <form method="post">
                <label for="filtr">Nazwa:</label>
                <input id="filtr" name="filtr" value="<?= h($filtr) ?>" required>
                <button type="submit">Szukaj</button>
            </form>
        </section>
        <section class="lewy-dolny">
            <p>Egzamin INF.03</p>
            <p>Autor: 00000000000</p>
        </section>
        <main class="prawy">
            <h1>Wyniki wyszukiwania miast z uwzględnieniem filtra:</h1>
            <?php if ($wynik !== null): ?>
                <p class="filtr"><?= h($filtr) ?></p>
                <table>
                    <thead><tr><th>Miasto</th><th>Województwo</th></tr></thead>
                    <tbody>
                        <?php while ($wiersz = mysqli_fetch_assoc($wynik)): ?>
                            <tr>
                                <td><?= h($wiersz["miasto"]) ?></td>
                                <td><?= h($wiersz["wojewodztwo"]) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
<?php
if (isset($zapytanie)) {
    mysqli_stmt_close($zapytanie);
}
mysqli_close($polaczenie);
?>
