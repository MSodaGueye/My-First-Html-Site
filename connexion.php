<?php
    $server ="localhost";
    $user = "root";
    $password = "";        // vide par défaut sous WampServer
    $database = "uadb_cours";
 
    $login = mysqli_connect($server, $user, $password, $database);

    if ($login==false) {
        die("Failed to connect to MySQL : " . mysqli_connect_error());
    }else {echo "<h1>Successful Connection</h1>";}
?>
