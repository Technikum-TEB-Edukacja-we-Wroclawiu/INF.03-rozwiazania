<?php
$polaczenie = mysqli_connect("localhost", "root", "", "obuwie");
mysqli_set_charset($polaczenie, "utf8mb4");

$model = trim($_POST["model"] ?? "");
$rozmiar = filter_input(INPUT_POST, "rozmiar", FILTER_VALIDATE_INT);
$liczbaPar = filter_input(INPUT_POST, "liczba_par", FILTER_VALIDATE_INT);
$produkt = null;
$blad = null;

if ($model === "" || $rozmiar === false || $rozmiar === null || $rozmiar < 40 || $rozmiar > 43 ||
    $liczbaPar === false || $liczbaPar === null || $liczbaPar < 1) {
    $blad = "Wprowadź poprawne dane zamówienia.";
} else {
    $zapytanie = mysqli_prepare(
        $polaczenie,
        "SELECT buty.model, buty.nazwa, buty.cena, produkt.kolor, produkt.material, produkt.nazwa_pliku
         FROM buty JOIN produkt ON buty.model = produkt.model
         WHERE buty.model = ?"
    );
    mysqli_stmt_bind_param($zapytanie, "s", $model);
    mysqli_stmt_execute($zapytanie);
    $produkt = mysqli_stmt_get_result($zapytanie)->fetch_assoc();
    mysqli_stmt_close($zapytanie);
    if ($produkt === null) {
        $blad = "Nie znaleziono wybranego modelu.";
    }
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
    <title>Obuwie męskie</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><h1>Obuwie męskie</h1></header>
    <main>
        <h2>Zamówienie</h2>
        <?php if ($blad !== null): ?>
            <p><?= h($blad) ?></p>
        <?php elseif ($produkt !== null): ?>
            <article class="buty">
                <img src="<?= h($produkt["nazwa_pliku"]) ?>" alt="but męski">
                <h2><?= h($produkt["nazwa"]) ?></h2>
                <p>cena za <?= $liczbaPar ?> par: <?= h(number_format((float) $produkt["cena"] * $liczbaPar, 2, ",", " ")) ?> zł</p>
                <p>Szczegóły produktu: <?= h($produkt["kolor"]) ?>, <?= h($produkt["material"]) ?></p>
                <p>Rozmiar: <?= $rozmiar ?></p>
            </article>
        <?php endif; ?>
        <a href="index.php">Strona główna</a>
    </main>
    <footer><p>Autor strony: 00000000000</p></footer>
</body>
</html>
<?php mysqli_close($polaczenie); ?>
