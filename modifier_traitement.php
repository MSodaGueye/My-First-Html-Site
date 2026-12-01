<?php
    // modifier_traitement.php
    require "connexion.php";
 
    
    $id = $_POST["idUser"];
    $nouvelleMoyenne = $_POST["moyenne"];
	$nouveauNom = $_POST["nom"];
	
 
     $sql = "UPDATE utilisateur
            SET moyenne = '$nouvelleMoyenne' , nom = '$nouveauNom' 
            WHERE idUser = '$id'";

   
   
 
    if (mysqli_query($login, $sql)) {
        echo "utilisateur modifie avec succès";
		header("Location: supprimer.html");
		exit;
    } else {
        echo "Erreur : " . mysqli_error($login);
    }
?>
