<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'] ?? '';
    $haslo = $_POST['haslo'] ?? '';
    if ($login === 'admin' && $haslo === 'TajneHaslo321*') {
        session_regenerate_id(true);
        $_SESSION['uzytkownik'] = $login;
        header('Location: wyniki.php');
        exit;
    }
    $blad = 'Nieprawidłowy login lub hasło.';
}
?>
<!doctype html>
<html lang="pl">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Zaloguj się</title><link rel="stylesheet" href="styl.css"></head>
<body>
<header><h1>Portal laboratorium</h1></header>
<main class="logowanie">
    <h2>Zaloguj się do systemu</h2>
    <?php if (isset($blad)): ?><p role="alert"><?= htmlspecialchars($blad, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
    <form method="post" action="login.php">
        <label for="login">Login:</label><input id="login" name="login" type="text" required>
        <label for="haslo">Hasło:</label><input id="haslo" name="haslo" type="password" required>
        <button type="submit">Zaloguj</button>
    </form>
</main>
<footer><p>Wykonał: WPISZ_NUMER_ZDAJĄCEGO</p></footer>
</body>
</html>
