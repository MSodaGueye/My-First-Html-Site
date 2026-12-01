<?php
    // modifier_traitement_matiere.php
    require "connexion.php";
 
    
    $id = $_POST["idMat"];
    $nouvelleMatiere= $_POST["intituler"];
     $sql = "UPDATE matiere
            SET intituler= '$nouvelleMatiere'
            WHERE idMat = '$id'";
 
    if (mysqli_query($login, $sql)) {
        echo "utilisateur modifie avec succès";
		header("Location: supprimer_matiere.html");
        exit;
    } else {
        echo "Erreur : " . mysqli_error($login);
    }
?>