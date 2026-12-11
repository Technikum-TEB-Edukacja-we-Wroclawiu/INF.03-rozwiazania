<?php
function polaczZBaza(string $nazwa): mysqli
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $polaczenie = mysqli_connect('localhost', 'root', '', $nazwa);
    mysqli_set_charset($polaczenie, 'utf8mb4');

    return $polaczenie;
}

function h(string|int|null $wartosc): string
{
    return htmlspecialchars((string) $wartosc, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
