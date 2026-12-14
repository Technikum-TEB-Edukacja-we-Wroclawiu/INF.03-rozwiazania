<?php
$polaczenie = mysqli_connect("localhost", "root", "", "kalendarz");
mysqli_set_charset($polaczenie, "utf8mb4");

$dniTygodnia = [
    1 => "poniedziałek",
    2 => "wtorek",
    3 => "środa",
    4 => "czwartek",
    5 => "piątek",
    6 => "sobota",
    7 => "niedziela"
];
$dzisiaj = new DateTimeImmutable();
$dataDzisiaj = $dzisiaj->format("m-d");
$zapytanie = mysqli_prepare($polaczenie, "SELECT imiona FROM imieniny WHERE data = ?");
mysqli_stmt_bind_param($zapytanie, "s", $dataDzisiaj);
mysqli_stmt_execute($zapytanie);
$wynikDzisiaj = mysqli_stmt_get_result($zapytanie)->fetch_assoc();
$imionaDzisiaj = $wynikDzisiaj["imiona"] ?? "brak danych";

$dataFormularza = "";
$imionaFormularza = null;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $dataFormularza = $_POST["data"] ?? "";
    $data = DateTimeImmutable::createFromFormat("!Y-m-d", $dataFormularza);
    if ($data === false || $data->format("Y-m-d") !== $dataFormularza) {
        $blad = "Wybierz poprawną datę.";
    } else {
        $dataBazy = $data->format("m-d");
        mysqli_stmt_bind_param($zapytanie, "s", $dataBazy);
        mysqli_stmt_execute($zapytanie);
        $wiersz = mysqli_stmt_get_result($zapytanie)->fetch_assoc();
        $imionaFormularza = $wiersz["imiona"] ?? "brak danych";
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
    <title>Kalendarz imienin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><h1>Kalendarz imienin</h1></header>
    <section id="napis"><p>Sprawdź, kto obchodzi imieniny</p></section>
    <main>
        <section class="lewy">
            <h2>Dzisiaj</h2>
            <p>Dzisiaj jest <?= h($dniTygodnia[(int) $dzisiaj->format("N")]) ?>,
                <?= h($dzisiaj->format("d-m-Y")) ?>, imieniny: <?= h($imionaDzisiaj) ?></p>
        </section>
        <section class="srodkowy">
            <form method="post">
                <label for="data">Wybierz datę:</label>
                <input id="data" name="data" type="date" value="<?= h($dataFormularza) ?>" required>
                <button type="submit">Sprawdź</button>
            </form>
            <?php if (isset($blad)): ?>
                <p><?= h($blad) ?></p>
            <?php elseif ($imionaFormularza !== null): ?>
                <p>Dnia <?= h($dataFormularza) ?> są imieniny: <?= h($imionaFormularza) ?></p>
            <?php endif; ?>
        </section>
        <section class="prawy">
            <img src="kalendarz.png" alt="Kalendarz">
        </section>
    </main>
    <footer><p>Autor strony: 00000000000</p></footer>
</body>
</html>
<?php
mysqli_stmt_close($zapytanie);
mysqli_close($polaczenie);
?>
