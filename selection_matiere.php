<!DOCTYPE html>
<html>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="p.css">
<?php
    require "connexion.php";
 
    $sql = "SELECT * FROM matiere";
    $resultat = mysqli_query($login, $sql);
 
    if (mysqli_num_rows($resultat) > 0) {    
           while ($user = mysqli_fetch_assoc($resultat)) {
		    
		echo $user["intituler"] ."***".$user["ide"]."***";
		echo "***".$user["semestre"]."***"."<br>";
        }
    } else {
        echo "Aucun étudiant enregistré.";
    }
?>
</html>
