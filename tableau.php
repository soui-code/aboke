<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Les tableaux</title>
</head>
<body>
    <?php
       $i=0;
       $fruit = ["pomme","Mangue","Orange"];
       $personne=["nom" => "Ouattara", "prenom" => "Youssouf"];
       do {
           echo $fruit[$i];
           $i=$i+1;
       } while ($i <3);
       echo $prenom["nom"];

    ?>
</body>
</html>