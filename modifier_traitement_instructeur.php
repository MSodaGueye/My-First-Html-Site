<?php
    // modifier_traitement_instructeur.php
    require "connexion.php";
 
    
    $id = $_POST["idProf"];
    $nouveauGrade= $_POST["grade"];
	
 
     $sql = "UPDATE instructeur
            SET grade= '$nouveauGrade'
            WHERE idProf = '$id'";

    if (mysqli_query($login, $sql)) {
        echo "utilisateur modifie avec succès";
		header("Location: supprimer_instructeur.html");
		exit;
    } else {
        echo "Erreur : " . mysqli_error($login);
    }
?>
