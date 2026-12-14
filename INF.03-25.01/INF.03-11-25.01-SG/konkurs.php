<?php
$polaczenie = mysqli_connect("localhost", "root", "", "konkurs");
mysqli_set_charset($polaczenie, "utf8mb4");
$wynik = mysqli_query(
    $polaczenie,
    "SELECT nazwa, opis, cena FROM nagrody ORDER BY RAND() LIMIT 5"
);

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
    <title>WOLONTARIAT SZKOLNY</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header><h1>KONKURS - WOLONTARIAT SZKOLNY</h1></header>
    <main>
        <section class="lewy">
            <h3>Konkursowe nagrody</h3>
            <form method="get"><button type="submit">Losuj nowe nagrody</button></form>
            <table>
                <thead><tr><th>Nr</th><th>Nazwa</th><th>Opis</th><th>Wartość</th></tr></thead>
                <tbody>
                    <?php $numer = 1; while ($nagroda = mysqli_fetch_assoc($wynik)): ?>
                        <tr>
                            <td><?= $numer++ ?></td>
                            <td><?= h($nagroda["nazwa"]) ?></td>
                            <td><?= h($nagroda["opis"]) ?></td>
                            <td><?= h((string) $nagroda["cena"]) ?> zł</td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>
        <section class="prawy">
            <img src="puchar.png" alt="Puchar dla wolontariusza">
            <h4>Polecane linki</h4>
            <ul>
                <li><a href="kwerenda1.png">Kwerenda1</a></li>
                <li><a href="kwerenda2.png">Kwerenda2</a></li>
                <li><a href="kwerenda3.png">Kwerenda3</a></li>
                <li><a href="kwerenda4.png">Kwerenda4</a></li>
            </ul>
        </section>
    </main>
    <footer><p>Numer zdającego: 00000000000</p></footer>
</body>
</html>
<?php mysqli_close($polaczenie); ?>
