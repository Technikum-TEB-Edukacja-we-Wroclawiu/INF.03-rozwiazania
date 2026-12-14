<?php
$polaczenie = mysqli_connect("localhost", "root", "", "obuwie");
mysqli_set_charset($polaczenie, "utf8mb4");

$modele = mysqli_query($polaczenie, "SELECT model FROM produkt");
$produkty = mysqli_query(
    $polaczenie,
    "SELECT buty.model, buty.nazwa, buty.cena, produkt.nazwa_pliku
     FROM buty JOIN produkt ON buty.model = produkt.model"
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
    <title>Obuwie męskie</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><h1>Obuwie męskie</h1></header>
    <main>
        <form action="zamow.php" method="post">
            <label for="model" class="kontrolka">Model: </label>
            <select id="model" name="model" class="kontrolka" required>
                <?php while ($wiersz = mysqli_fetch_assoc($modele)): ?>
                    <option value="<?= h($wiersz["model"]) ?>"><?= h($wiersz["model"]) ?></option>
                <?php endwhile; ?>
            </select>
            <label for="rozmiar" class="kontrolka">Rozmiar: </label>
            <select id="rozmiar" name="rozmiar" class="kontrolka">
                <?php foreach (range(40, 43) as $rozmiar): ?>
                    <option value="<?= $rozmiar ?>"><?= $rozmiar ?></option>
                <?php endforeach; ?>
            </select>
            <label for="liczba-par" class="kontrolka">Liczba par: </label>
            <input id="liczba-par" name="liczba_par" type="number" min="1" step="1" class="kontrolka" required>
            <button type="submit" class="kontrolka">Zamów</button>
        </form>
        <?php while ($produkt = mysqli_fetch_assoc($produkty)): ?>
            <article class="buty">
                <img src="<?= h($produkt["nazwa_pliku"]) ?>" alt="but męski">
                <h2><?= h($produkt["nazwa"]) ?></h2>
                <h5>Model: <?= h($produkt["model"]) ?></h5>
                <h4>Cena: <?= h((string) $produkt["cena"]) ?></h4>
            </article>
        <?php endwhile; ?>
    </main>
    <footer><p>Autor strony: 00000000000</p></footer>
</body>
</html>
<?php mysqli_close($polaczenie); ?>
