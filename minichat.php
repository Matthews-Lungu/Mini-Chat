 <?php
try {
    $bdd = new PDO(
    "mysql:host=localhost;dbname=tests;charset=utf8",
    "root",
    ""
);
} catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mini Chat</title>
</head>
<body>

<h2>Mini Chat</h2>

<form action="minichat_post.php" method="post">
    <p>
        <label for="pseudo">Pseudo :</label>
        <input type="text" name="pseudo" id="pseudo" required><br><br>

        <label for="message">Message :</label>
        <input type="text" name="message" id="message" required><br><br>

        <input type="submit" value="Envoyer">
    </p>
</form>

<hr>

<h3>Messages récents</h3>

<?php
$response = $bdd->query(
    "SELECT pseudo, message 
     FROM minichat 
     ORDER BY id DESC 
     LIMIT 10"
);

while ($donnees = $response->fetch()) {
    echo "<p>
            <strong>" . htmlspecialchars($donnees['pseudo']) . "</strong> :
            " . htmlspecialchars($donnees['message']) . "
          </p>";
}

$response->closeCursor();
?>

</body>
</html>