<?php
$databaseName = "todo_app";
$databseHost = "localhost";
$databaseUser = "root";
$databasePassword = "";


$conn = mysqli_connect($databseHost,$databaseUser,$databasePassword,$databaseName);

if(!$conn){
    echo "Database connection failed";
}
?>