<?php
  if (isset($_POST['ok'])){
    $noms=$_POST['nom'];
    $prenoms= $_POST['prenom'];
    $moyenne=$_POST['moyenne'];
    echo "Mr.$nom $prenom votre moyenne est $moyenne";
  }
?>