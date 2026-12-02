<?php
$nom = "";
$prenom = "";
$id_permanent = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $id_permanent = $_POST["id_permanent"];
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
        <input type="text" name="nom" required value="<?php echo $nom; ?>"><br><br>
        <label>Prénom :</label>
        <input type="text" name="prenom" required value="<?php echo $prenom; ?>"><br><br>
        <label>ID Permanent :</label>
        <input type="text" name="id_permanent" required value="<?php echo $id_permanent; ?>"><br><br>

        <input type="submit" value="Envoyer">








    </form>
</body>
</html>