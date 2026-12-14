<?php
$polaczenie = mysqli_connect("localhost", "root", "", "szachy");
mysqli_set_charset($polaczenie, "utf8mb4");
$najlepsi = mysqli_query(
    $polaczenie,
    "SELECT pseudonim, tytul, ranking, klasa
     FROM zawodnicy WHERE ranking > 2787 ORDER BY ranking DESC"
);
$losowi = null;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $losowi = mysqli_query(
        $polaczenie,
        "SELECT pseudonim, klasa FROM zawodnicy ORDER BY RAND() LIMIT 2"
    );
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
    <title>KOŁO SZACHOWE</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header><h2>Koło szachowe <em>gambit piona</em></h2></header>
    <main>
        <section class="lewy">
            <h4>Polecane linki</h4>
            <ul>
                <li><a href="kwerenda1.png">kwerenda1</a></li>
                <li><a href="kwerenda2.png">kwerenda2</a></li>
                <li><a href="kwerenda3.png">kwerenda3</a></li>
                <li><a href="kwerenda4.png">kwerenda4</a></li>
            </ul>
            <img src="logo.png" alt="Logo koła">
        </section>
        <section class="prawy">
            <h3>Najlepsi gracze naszego koła</h3>
            <table>
                <thead><tr><th>Pozycja</th><th>Pseudonim</th><th>Tytuł</th><th>Ranking</th><th>Klasa</th></tr></thead>
                <tbody>
                    <?php $pozycja = 1; ?>
                    <?php while ($zawodnik = mysqli_fetch_assoc($najlepsi)): ?>
                        <tr>
                            <td><?= $pozycja++ ?></td>
                            <td><?= h($zawodnik["pseudonim"]) ?></td>
                            <td><?= h($zawodnik["tytul"]) ?></td>
                            <td><?= h((string) $zawodnik["ranking"]) ?></td>
                            <td><?= h($zawodnik["klasa"]) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <form method="post"><button type="submit">Losuj nową parę graczy</button></form>
            <?php if ($losowi !== null): ?>
                <h4>
                    <?php while ($zawodnik = mysqli_fetch_assoc($losowi)): ?>
                        <?= h($zawodnik["pseudonim"]) ?> <?= h($zawodnik["klasa"]) ?>
                    <?php endwhile; ?>
                </h4>
            <?php endif; ?>
            <p>W szachach każda figura ma własny sposób poruszania się, a planowanie kilku ruchów naprzód rozwija strategię.</p>
        </section>
    </main>
    <footer><p>Autor strony: 00000000000</p></footer>
</body>
</html>
<?php mysqli_close($polaczenie); ?>
