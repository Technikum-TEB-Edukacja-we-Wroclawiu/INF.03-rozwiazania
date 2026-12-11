<?php
session_start();
unset($_SESSION['uzytkownik']);
session_destroy();
header('Location: login.php');
exit;
