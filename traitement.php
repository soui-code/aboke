<?php 
if(isset($_POST['ok'])){
    $moy=$_POST['moyenne'];
    $nom=$_POST['nom'];
    $prenom=$_POST['prenom'];   
    echo "Mr.$nom $prenom votre moyenne est $moy";
}

?>