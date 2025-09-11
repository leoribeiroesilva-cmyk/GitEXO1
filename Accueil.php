<?php
$host = $_SERVER['HTTP_HOST'];
$uri = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
header("Location: http://$host$uri/$uri...");
if($prenom =$_POST['prenom']=="admin" && $nom =$_POST['nom']=="azerty"){
    echo "erreur";
}
?>