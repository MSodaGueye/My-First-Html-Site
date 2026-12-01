<?php
    // supprimer_traitement.php
    require "connexion.php";
 
    $id = $_GET["idUser"];
 
    $sql = "DELETE FROM utilisateur WHERE idUser = '$id'";
 
    if (mysqli_query($login, $sql)) {
        header("Location: selection.php");
        exit;
    } else {
        echo "Erreur : " . mysqli_error($login);
    }
?>
