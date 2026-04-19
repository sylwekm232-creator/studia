<?php
require_once 'db.php';

// Dodawanie danych (CREATE)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $tytul = $_POST['tytul'];
    $rezyser = $_POST['rezyser'];
    $rok = $_POST['rok'];
    $gatunek = $_POST['gatunek'];
    $ocena = $_POST['ocena'];

    $stmt = $pdo->prepare("INSERT INTO filmy (tytul, rezyser, rok, gatunek, ocena) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$tytul, $rezyser, $rok, $gatunek, $ocena]);

    header("Location: index.php");
    exit;
}

// Odczyt danych (READ)
$filmy = $pdo->query("SELECT * FROM filmy ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Panel maratonu filmowego</title>
    <link rel="stylesheet" href="../styles/style.css">
</head>
<body>
    <header>
        <h1>Panel maratonu filmowego</h1>
    </header>
    <main>
        <table border="1" style="border-collapse: collapse; width: 100%; text-align: left;">
            <tr>
                <th>ID</th>
                <th>Tytuł</th>
                <th>Reżyser</th>
                <th>Rok</th>
                <th>Gatunek</th>
                <th>Ocena IMDb</th>
                <th>Akcje</th>
            </tr>
            <?php foreach ($filmy as $film): ?>
            <tr>
                <td><?= htmlspecialchars($film['id']) ?></td>
                <td><?= htmlspecialchars($film['tytul']) ?></td>
                <td><?= htmlspecialchars($film['rezyser']) ?></td>
                <td><?= htmlspecialchars($film['rok']) ?></td>
                <td><?= htmlspecialchars($film['gatunek']) ?></td>
                <td><?= htmlspecialchars($film['ocena']) ?></td>
                <td>
                    <a href="edit.php?id=<?= $film['id'] ?>" style="color: blue;">Edytuj</a> |
                    <a href="delete.php?id=<?= $film['id'] ?>" style="color: red;" onclick="return confirm('Czy na pewno chcesz usunąć ten film?')">Usuń</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>

        <h2>Dodaj nowy film</h2>
        <form method="post">
            <label>Tytuł: <input type="text" name="tytul" required></label><br>
            <label>Reżyser: <input type="text" name="rezyser" required></label><br>
            <label>Rok: <input type="number" name="rok" required></label><br>
            <label>Gatunek: <input type="text" name="gatunek" required></label><br>
            <label>Ocena: <input type="number" step="0.1" min="0" max="10" name="ocena"></label><br>
            <button type="submit">Dodaj film</button>
        </form>
    </main>
</body>
</html>