<?php
$polaczenie = mysqli_connect("localhost", "root", "", "zdobywcy");
mysqli_set_charset($polaczenie, "utf8mb4");
$komunikat = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nazwisko = trim($_POST["nazwisko"] ?? "");
    $imie = trim($_POST["imie"] ?? "");
    $funkcja = trim($_POST["funkcja"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $dozwoloneFunkcje = ["uczestnik", "przewodnik", "zaopatrzeniowiec", "organizator", "ratownik"];

    if ($nazwisko === "" || $imie === "" || !in_array($funkcja, $dozwoloneFunkcje, true) ||
        filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $komunikat = "Wprowadź poprawne dane.";
    } else {
        $dodaj = mysqli_prepare(
            $polaczenie,
            "INSERT INTO osoby (nazwisko, imie, funkcja, email) VALUES (?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($dodaj, "ssss", $nazwisko, $imie, $funkcja, $email);
        mysqli_stmt_execute($dodaj);
        mysqli_stmt_close($dodaj);
        $komunikat = "Dane zostały zapisane.";
    }
}

$osoby = mysqli_query($polaczenie, "SELECT nazwisko, imie, funkcja, email FROM osoby");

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
    <title>ZDOBYWCY GÓR</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header><h1>Klub zdobywców gór polskich</h1></header>
    <nav>
        <a href="kwerenda1.png">kwerenda1</a>
        <a href="kwerenda2.png">kwerenda2</a>
        <a href="kwerenda3.png">kwerenda3</a>
        <a href="kwerenda4.png">kwerenda4</a>
    </nav>
    <main>
        <section class="lewy">
            <img src="logo.png" alt="logo zdobywcy">
            <h3>razem z nami:</h3>
            <ul>
                <li>wyjazdy</li>
                <li>szkolenia</li>
                <li>rekreacja</li>
                <li>wypoczynek</li>
                <li>wyzwania</li>
            </ul>
        </section>
        <section class="prawy">
            <h2>Dołącz do naszego zespołu!</h2>
            <p>Wpisz swoje dane do formularza:</p>
            <form method="post">
                <label for="nazwisko">Nazwisko: </label>
                <input id="nazwisko" name="nazwisko" required>
                <label for="imie">Imię: </label>
                <input id="imie" name="imie" required>
                <label for="funkcja">Funkcja: </label>
                <select id="funkcja" name="funkcja">
                    <option>uczestnik</option>
                    <option>przewodnik</option>
                    <option>zaopatrzeniowiec</option>
                    <option>organizator</option>
                    <option>ratownik</option>
                </select>
                <label for="email">Email: </label>
                <input id="email" name="email" type="email" required>
                <button type="submit">Dodaj</button>
            </form>
            <?php if ($komunikat !== ""): ?><p><?= h($komunikat) ?></p><?php endif; ?>
            <table>
                <thead><tr><th>Nazwisko</th><th>Imię</th><th>Funkcja</th><th>Email</th></tr></thead>
                <tbody>
                    <?php while ($osoba = mysqli_fetch_assoc($osoby)): ?>
                        <tr>
                            <td><?= h($osoba["nazwisko"]) ?></td>
                            <td><?= h($osoba["imie"]) ?></td>
                            <td><?= h($osoba["funkcja"]) ?></td>
                            <td><?= h($osoba["email"]) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>
    </main>
    <footer><p>Stronę wykonał: 00000000000</p></footer>
</body>
</html>
<?php mysqli_close($polaczenie); ?>
