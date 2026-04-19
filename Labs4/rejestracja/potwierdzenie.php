<?php
$imie = $_POST["imie_nazwisko"] ?? '';
$email = $_POST["email"] ?? '';
$gatunek = $_POST["gatunek"] ?? '';
$pora = $_POST["pora"] ?? '';
$liczba_osob = $_POST["liczba_osob"] ?? '';

$kolorNaglowka = "white";
switch ($gatunek) {
    case "horror": $kolorNaglowka = "darkred"; break;
    case "sci-fi": $kolorNaglowka = "darkblue"; break;
    case "dramat": $kolorNaglowka = "darkgray"; break;
    case "komedia": $kolorNaglowka = "gold"; break;
    case "thriller": $kolorNaglowka = "darkgreen"; break;
    default: $kolorNaglowka = "transparent"; break;
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Potwierdzenie rejestracji</title>
    <link rel="stylesheet" href="../styles/style.css">
    <style>
        header { background-color: <?php echo $kolorNaglowka; ?>; color: white; padding: 10px; }
    </style>
</head>
<body>
    <header>
        <h1>Dziękujemy za rejestrację, <?php echo htmlspecialchars($imie); ?>!</h1>
    </header>

    <h2>Twoje dane zgłoszeniowe:</h2>
    <table border="1" style="border-collapse: collapse; text-align: left;">
        <tr><th>Imię i nazwisko</th><td><?php echo htmlspecialchars($imie); ?></td></tr>
        <tr><th>Adres email</th><td><?php echo htmlspecialchars($email); ?></td></tr>
        <tr><th>Gatunek</th><td><?php echo htmlspecialchars($gatunek); ?></td></tr>
        <tr><th>Pora seansu</th><td><?php echo htmlspecialchars($pora); ?></td></tr>
        <tr><th>Liczba uczestników</th><td><?php echo htmlspecialchars($liczba_osob); ?></td></tr>
    </table>
    
    <br>
    <a href="index.html">Powrót do formularza</a>
</body>
</html>