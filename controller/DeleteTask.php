<?php
session_start();
include "../database/env.php";
$id = $_REQUEST['id'];
$query = "DELETE FROM `todos` WHERE id = $id";
$res = mysqli_query($conn,$query);
if($res){
        $_SESSION['alertMsg'] = [
            "type" => "success",
            "message" => "TODO item deleted successfully!"
        ];

        header("Location:../Todo.php");
    }