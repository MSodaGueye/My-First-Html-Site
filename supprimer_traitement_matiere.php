<?php
    // supprimer_traitement.php
    require "connexion.php";
 
    $id = $_GET["idMat"];
 
    $sql = "DELETE FROM matiere WHERE idMat = '$id'";
 
    if (mysqli_query($login, $sql)) {
        header("Location: selection_matiere.php");
        exit;
    } else {
        echo "Erreur : " . mysqli_error($login);
    }
?>
