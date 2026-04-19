<?php
require_once 'db.php';

$id = (int)($_GET["id"] ?? 0);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $tytul = $_POST['tytul'];
    $rezyser = $_POST['rezyser'];
    $rok = $_POST['rok'];
    $gatunek = $_POST['gatunek'];
    $ocena = $_POST['ocena'];

    $stmt = $pdo->prepare("UPDATE filmy SET tytul = ?, rezyser = ?, rok = ?, gatunek = ?, ocena = ? WHERE id = ?");
    $stmt->execute([$tytul, $rezyser, $rok, $gatunek, $ocena, $id]);

    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM filmy WHERE id = ?");
$stmt->execute([$id]);
$film = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$film) {
    die("Film o podanym ID nie istnieje.");
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Edycja filmu</title>
</head>
<body>
    <h1>Edytuj film</h1>
    <form method="post">
        <label>Tytuł: <input type="text" name="tytul" value="<?= htmlspecialchars($film['tytul']) ?>" required></label><br>
        <label>Reżyser: <input type="text" name="rezyser" value="<?= htmlspecialchars($film['rezyser']) ?>" required></label><br>
        <label>Rok: <input type="number" name="rok" value="<?= htmlspecialchars($film['rok']) ?>" required></label><br>
        <label>Gatunek: <input type="text" name="gatunek" value="<?= htmlspecialchars($film['gatunek']) ?>" required></label><br>
        <label>Ocena: <input type="number" step="0.1" min="0" max="10" name="ocena" value="<?= htmlspecialchars($film['ocena']) ?>"></label><br>
        <button type="submit">Zapisz zmiany</button>
    </form>
    <br>
    <a href="index.php">Anuluj i powróć</a>
</body>
</html>