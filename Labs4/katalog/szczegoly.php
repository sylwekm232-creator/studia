<?php
$id = $_GET["id"] ?? null;

$filmy = [
    1 => [
        "tytuł" => "Incepcja",
        "obraz" => "https://via.placeholder.com/150",
        "rok" => 2010,
        "reżyser" => "Christopher Nolan",
        "gatunek" => "sci-fi",
        "opis" => "Złodziej wykrada sekrety z podświadomości podczas snu.",
        "ocena" => 8.8
    ],
    2 => [
        "tytuł" => "Interstellar",
        "obraz" => "https://via.placeholder.com/150",
        "rok" => 2014,
        "reżyser" => "Christopher Nolan",
        "gatunek" => "sci-fi",
        "opis" => "Podróż badaczy przez tunel czasoprzestrzenny, by ocalić ludzkość.",
        "ocena" => 8.7
    ],
    3 => [
        "tytuł" => "Parasite",
        "obraz" => "https://via.placeholder.com/150",
        "rok" => 2019,
        "reżyser" => "Bong Joon-ho",
        "gatunek" => "thriller",
        "opis" => "Biedna rodzina podstępem zatrudnia się w domu bogaczy.",
        "ocena" => 8.5
    ]
];

$film_znaleziony = array_key_exists($id, $filmy);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Szczegóły filmu</title>
    <link rel="stylesheet" href="../styles/style.css">
</head>
<body>
    <?php if ($film_znaleziony): ?>
        <?php $film = $filmy[$id]; ?>
        <h1><?php echo htmlspecialchars($film["tytuł"]); ?></h1>
        <img src="<?php echo htmlspecialchars($film["obraz"]); ?>" alt="Plakat">
        
        <table border="1" style="border-collapse: collapse;">
            <tr><td>Rok</td><td><?php echo htmlspecialchars($film["rok"]); ?></td></tr>
            <tr><td>Reżyser</td><td><?php echo htmlspecialchars($film["reżyser"]); ?></td></tr>
            <tr><td>Gatunek</td><td><?php echo htmlspecialchars($film["gatunek"]); ?></td></tr>
        </table>
        
        <p><?php echo htmlspecialchars($film["opis"]); ?></p>
        <p><strong>Ocena IMDb:</strong> <?php echo htmlspecialchars($film["ocena"]); ?></p>
    <?php else: ?>
        <p>Nie znaleziono filmu o podanym identyfikatorze.</p>
    <?php endif; ?>

    <br>
    <a href="index.php">Powrót do listy filmów</a>
</body>
</html>