<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>page 1</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' media='screen' href='bootstrap/css/bootstrap.min.css'>
    <script src='main.js'></script>
</head>
<body>
    <div class="container border">
    <form action="traitement.php" method="post">
        <label for="moy" class="">Entre votre moyenne</label>
        <input type="number" name="moyenne" id="moy"><br><br>
        <label for="name" style="color: aqua;">Entre votre nom</label>
        <input type="text" name="nom" id="nom"><br><br>
        <label for="prenom" style="color: brown; height: auto; text-decoration: goldenrod;">Entre votre prenom</label>
        <input type="text" name="prenom" id="prenom"><br><br>
        <input type="submit" name="ok" value="valide">
        <input type="reset" value="annulé">
    </form>
    </div>
</body>
</html>
