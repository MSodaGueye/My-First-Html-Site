<?php
    // ajouter_traitement_matiere.php
    require "connexion.php";
 
    $nom = $_POST["intituler"];
	$id= $_POST["ide"];
    $semes = $_POST["semestre"];
    $sql = "INSERT INTO matiere (intituler,ide,semestre)
            VALUES ('$nom', '$id','$semes')";
 
    if (mysqli_query($login, $sql)) {
        echo "matière ajoutée avec succès (id " . mysqli_insert_id($login) . ")";
		header("location: modifier_matiere.html");
		exit;
    } else {
        echo "Erreur : " . mysqli_error($login);
    }
?>