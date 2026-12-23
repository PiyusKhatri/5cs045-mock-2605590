<?php
require "connect.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $petName = $_POST["petName"] ?? "";
    $species = $_POST["species"] ?? "";

    $stmt = $pdo->prepare("INSERT INTO exam_pets (petName, species) VALUES (:petName, :species)");
    $stmt->execute([
        ":petName" => $petName,
        ":species" => $species
    ]);

    header("Location: index.php");
    exit;
}

$stmt = $pdo->query("SELECT petID, petName, species FROM exam_pets");
$pets = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Exam Pets</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Exam Pets</h1>

    <form method="POST" action="index.php">
        <input type="text" name="petName" required>
        <select name="species">
            <option value="Dog">Dog</option>
            <option value="cat">cat</option>
            <option value="other">other</option>
        </select>
        <button type="submit">Add</button>
    </form>

    <div class="cards">
        <?php foreach ($pets as $pet): ?>
            <div class="card">
                <p>ID: <?php echo htmlspecialchars($pet["petID"]); ?></p>
                <p>Name: <?php echo htmlspecialchars($pet["petName"]); ?></p>
                <p>Species: <?php echo htmlspecialchars($pet["species"]); ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
