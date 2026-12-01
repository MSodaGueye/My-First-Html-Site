<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="p.css">
</head>
<?php
    require "connexion.php";
 
    $sql = "SELECT * FROM utilisateur";
    $resultat = mysqli_query($login, $sql);
 
    if (mysqli_num_rows($resultat) > 0) {    
           while ($user = mysqli_fetch_assoc($resultat)) {
		    
		echo $user["nom"] ."***".$user["filiere"]."***";
		echo "***".$user["moyenne"]."***". "<strong>Mot de passe :</strong>--
			  ".$user["passe"]."<br>";
        }
    } else {
        echo "Aucun étudiant enregistré.";
    }
?>
</html>