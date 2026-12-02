<?php
$nom = "";
$prenom = "";
$id_permanent = "";
$message = "";
$erreur = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $id_permanent = trim($_POST["id_permanent"] ?? "");

    $id_permanent = strtoupper($id_permanent);

    if (!preg_match('/^[A-Z]{4}[0-9]{8}$/', $id_permanent)) {
        $erreur = "Format invalide. L'ID permanent doit contenir 4 lettres suivies de 8 chiffres, par exemple KOUK30072005.";
    } else {
        $message = "Succès ! Nom : " . htmlspecialchars($nom) .
            " - Prénom : " . htmlspecialchars($prenom) .
            " - ID Permanent : " . htmlspecialchars($id_permanent) .
            " - Vous êtes enregistré.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de connexion</title>
</head>
<body>
    <form action="#" method="POST">
        <label>Nom :</label>
        <input type="text" name="nom" required value="<?= htmlspecialchars($nom) ?>"><br><br>
        <label>Prénom :</label>
        <input type="text" name="prenom" required value="<?= htmlspecialchars($prenom) ?>"><br><br>
        <label>ID Permanent :</label>
        <input type="text" name="id_permanent" required pattern="[A-Za-z]{4}[0-9]{8}" maxlength="12" placeholder="KOUK30072005" value="<?= htmlspecialchars($id_permanent) ?>"><br><br>

        <input type="submit" value="Envoyer">
        <?php if ($erreur !== ""): ?>
            <p><?= htmlspecialchars($erreur) ?></p>
        <?php endif; ?>
        <?php if ($message !== ""): ?>
            <p><?= $message ?></p>
        <?php endif; ?>
    </form>
</body>
</html>