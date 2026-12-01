<?php
    // ajouter_traitement_enseignant.php
    require "connexion.php";
 
    $nom = $_POST["nom"];
	$grad= $_POST["grade"];
    $spec = $_POST["specialite"];
    $sql = "INSERT INTO instructeur (nom,grade,specialite)
            VALUES ('$nom', '$grad','$spec')";
 
    if (mysqli_query($login, $sql)) {
        echo "matière ajoutée avec succès (id " . mysqli_insert_id($login) . ")";
		header("Location: modifier_instructeur.html");
		exit;
    } else {
        echo "Erreur : " . mysqli_error($login);
    }
?>
