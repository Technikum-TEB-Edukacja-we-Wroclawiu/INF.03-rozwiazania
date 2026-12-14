<?php
$polaczenie = mysqli_connect("localhost", "root", "", "piekarnia");
mysqli_set_charset($polaczenie, "utf8mb4");
$rodzaj = $_POST["rodzaj"] ?? "";

$rodzaje = mysqli_query($polaczenie, "SELECT DISTINCT Rodzaj FROM wyroby ORDER BY Rodzaj DESC");
$wyroby = null;
if ($_SERVER["REQUEST_METHOD"] === "POST" && $rodzaj !== "") {
    $zapytanieWyroby = mysqli_prepare(
        $polaczenie,
        "SELECT Rodzaj, Nazwa, Gramatura, Cena FROM wyroby WHERE Rodzaj = ?"
    );
    mysqli_stmt_bind_param($zapytanieWyroby, "s", $rodzaj);
    mysqli_stmt_execute($zapytanieWyroby);
    $wyroby = mysqli_stmt_get_result($zapytanieWyroby);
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
    <title>PIEKARNIA</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <img class="tlo" src="wypieki.png" alt="Produkty naszej piekarni">
    <nav>
        <a href="kwerenda1.png">KWERENDA1</a>
        <a href="kwerenda2.png">KWERENDA2</a>
        <a href="kwerenda3.png">KWERENDA3</a>
        <a href="kwerenda4.png">KWERENDA4</a>
    </nav>
    <header>
        <h1>WITAMY</h1>
        <h4>NA STRONIE PIEKARNI</h4>
        <p>Wypiekamy świeże produkty z dbałością o smak i jakość.</p>
    </header>
    <main>
        <section>
            <h4>Wybierz rodzaj wypieków:</h4>
            <form method="post">
                <label for="rodzaj">Rodzaj:</label>
                <select id="rodzaj" name="rodzaj">
                    <option value="" <?= $rodzaj === "" ? "selected" : "" ?>></option>
                    <?php while ($opcja = mysqli_fetch_assoc($rodzaje)): ?>
                        <option value="<?= h($opcja["Rodzaj"]) ?>" <?= $rodzaj === $opcja["Rodzaj"] ? "selected" : "" ?>>
                            <?= h($opcja["Rodzaj"]) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <button type="submit">Wybierz</button>
            </form>
            <table>
                <thead><tr><th>Rodzaj</th><th>Nazwa</th><th>Gramatura</th><th>Cena</th></tr></thead>
                <tbody>
                    <?php if ($wyroby !== null): ?>
                        <?php while ($wyr = mysqli_fetch_assoc($wyroby)): ?>
                            <tr>
                                <td><?= h($wyr["Rodzaj"]) ?></td>
                                <td><?= h($wyr["Nazwa"]) ?></td>
                                <td><?= h((string) $wyr["Gramatura"]) ?></td>
                                <td><?= h((string) $wyr["Cena"]) ?> zł</td>
                            </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>
    <footer><p>AUTOR 00000000000</p><p>Data: 2025-01-25</p></footer>
</body>
</html>
<?php
if (isset($zapytanieWyroby)) {
    mysqli_stmt_close($zapytanieWyroby);
}
mysqli_close($polaczenie);
?>
