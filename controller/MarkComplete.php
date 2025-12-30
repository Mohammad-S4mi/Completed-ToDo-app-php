<?php
session_start();
include '../database/env.php';

$id = $_REQUEST['id'];

$query = "UPDATE `todos` SET `status`='1' WHERE id = $id";
$res = mysqli_query($conn,$query);
if($res){
        $_SESSION['alertMsg'] = [
            "type" => "success",
            "message" => "Congratulations! You have completed a TODO item!"
        ];

        header("Location:../Todo.php");
    }

