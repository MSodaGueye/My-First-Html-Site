<?php
    // supprimer_traitement_instructeur.php
    require "connexion.php";
 
    $id = $_GET["idProf"];
 
    $sql = "DELETE FROM instructeur WHERE idProf = '$id'";
 
    if (mysqli_query($login, $sql)) {
        header("Location: selection_instructeur.php");
        exit;
    } else {
        echo "Erreur : " . mysqli_error($login);
    }
?>
