<?php
$polaczenie = mysqli_connect("localhost", "root", "", "mieszalnia");
mysqli_set_charset($polaczenie, "utf8mb4");
$dataOd = "";
$dataDo = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $dataOd = $_POST["data_od"] ?? "";
    $dataDo = $_POST["data_do"] ?? "";
    $poczatek = DateTimeImmutable::createFromFormat("!Y-m-d", $dataOd);
    $koniec = DateTimeImmutable::createFromFormat("!Y-m-d", $dataDo);
    if ($poczatek === false || $koniec === false ||
        $poczatek->format("Y-m-d") !== $dataOd || $koniec->format("Y-m-d") !== $dataDo ||
        $poczatek > $koniec) {
        $blad = "Wybierz poprawny zakres dat.";
    } else {
        $zapytanie = mysqli_prepare(
            $polaczenie,
            "SELECT klienci.Nazwisko, klienci.Imie, zamowienia.id,
                    zamowienia.kod_koloru, zamowienia.pojemnosc, zamowienia.data_odbioru
             FROM klienci
             JOIN zamowienia ON klienci.id = zamowienia.id_klienta
             WHERE zamowienia.data_odbioru BETWEEN ? AND ?
             ORDER BY zamowienia.data_odbioru ASC"
        );
        mysqli_stmt_bind_param($zapytanie, "ss", $dataOd, $dataDo);
        mysqli_stmt_execute($zapytanie);
        $wynik = mysqli_stmt_get_result($zapytanie);
    }
} else {
    $wynik = mysqli_query(
        $polaczenie,
        "SELECT klienci.Nazwisko, klienci.Imie, zamowienia.id,
                zamowienia.kod_koloru, zamowienia.pojemnosc, zamowienia.data_odbioru
         FROM klienci
         JOIN zamowienia ON klienci.id = zamowienia.id_klienta
         ORDER BY zamowienia.data_odbioru ASC"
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
    <title>Mieszalnia farb</title>
    <link rel="icon" href="fav.png">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><img src="baner.png" alt="Mieszalnia farb"></header>
    <section class="formularz">
        <form method="post">
            <label for="data-od">Data odbioru od: </label>
            <input id="data-od" name="data_od" type="date" value="<?= h($dataOd) ?>" required>
            <label for="data-do">do: </label>
            <input id="data-do" name="data_do" type="date" value="<?= h($dataDo) ?>" required>
            <button type="submit">Wyszukaj</button>
        </form>
        <?php if (isset($blad)): ?><p><?= h($blad) ?></p><?php endif; ?>
    </section>
    <main>
        <table>
            <thead>
                <tr>
                    <th>Nr zamówienia</th><th>Nazwisko</th><th>Imię</th>
                    <th>Kolor</th><th>Pojemność [ml]</th><th>Data odbioru</th>
                </tr>
            </thead>
            <tbody>
                <?php if (isset($wynik)): ?>
                    <?php while ($wiersz = mysqli_fetch_assoc($wynik)):
                        $kolor = preg_match('/^#[0-9A-Fa-f]{6}$/', $wiersz["kod_koloru"])
                            ? $wiersz["kod_koloru"]
                            : "#FFFFFF";
                    ?>
                        <tr>
                            <td><?= h((string) $wiersz["id"]) ?></td>
                            <td><?= h($wiersz["Nazwisko"]) ?></td>
                            <td><?= h($wiersz["Imie"]) ?></td>
                            <td style="background-color: <?= h($kolor) ?>"><?= h($wiersz["kod_koloru"]) ?></td>
                            <td><?= h((string) $wiersz["pojemnosc"]) ?></td>
                            <td><?= h($wiersz["data_odbioru"]) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
    <footer><h3>Egzamin INF.03</h3><p>Autor: 00000000000</p></footer>
</body>
</html>
<?php
if (isset($zapytanie)) {
    mysqli_stmt_close($zapytanie);
}
mysqli_close($polaczenie);
?>
