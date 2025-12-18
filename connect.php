<?php
$connect = mysqli_connect("localhost","root","","todolist");
if(!$connect){
    echo "erreur de connexion" . mysqli_connect_error();
}
?>