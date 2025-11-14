<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php
     if(isset($_POST['ok'])){
        $h = $_POST['hauteur'];
        $r = $_POST['rayon'];
        function volume_cylindre($h,$r){
          $volume = 3.14*$h*$r*$r;
          return $volume;
        }
       // echo 'Le volume du cylindre est'.volume_cylindre($h,$r);
     }
    ?>
</head>
<body>
    <div class="" style="margin: 100px; text-align: center;">
        <form action="" method="post">
        hauteur <input type="number" name="hauteur"><br><br>
        rayon <input type="number" name="rayon"><br><br>
         <input type="submit" value="Volume" name="ok"><br><br>
         </form>
         <?php
            if(isset($h  ))
             echo 'Le volume du cylindre est '.volume_cylindre($h,$r);
         ?>
    </div>
</body>
</html>