<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <fieldset id="fieldset">
        <legend>Moyenne</legend>
        <form action="font.php" method="post">
            <label for="nom">Nom</label>
            <input type="text" name="nom" id="nom"><br><br>
            <label for="prenom">Prenom</label>
            <input type="text" name="prenom" id="prenom" placeholder="Youssouf"><br><br>
            <label for="moyennes">Moyenne</label>
            <input type="number" name="moyenne"><br><br>
            <input type="button" value="Valide" name="ok" id="btnok">
            <input type="reset" value="Annuler" name="annuler" id="btnannuler">
            
        </form>
    </fieldset>
</body>
</html>