<?php
session_start();
//print_r($_REQUEST);


$title = $_REQUEST['title'];
$description = $_REQUEST['description'];
$deadline = $_REQUEST['deadline'];
$errors =[];




// TITLE VALIDATION
if(empty($title)){
    $errors['title_error'] = "Title is required";
    // exit;
}else if(strlen($title) > 60){
    $errors['title_error'] = "Title should not exceed 60 characters";
    // exit;
}



// Description VALIDATION
if(strlen($description) > 255){
    $errors['description_error'] = "Description should not exceed 255 characters";
    // exit;
}



// DEADLINE VALIDATION
if(empty($deadline)){
    $errors['time_error'] = "Time is required";
    // exit;
}else if(strtotime($deadline) === false){
    $errors['time_error'] = "Invalid deadline format";
    // exit;
}else if(strtotime($deadline) < time()){
    $errors['time_error'] = "Deadline must be a future date and time";
    // exit;
}



// ERROR OCCURRED

if(!empty($errors)){
    // Redirect back to the form with error messages
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $_REQUEST;
    header('Location: ../index.php');
}else{
    include "../database/env.php";
    $query = "INSERT INTO `todos`( `title`, `detail`, `deadline`) VALUES ('$title','$description','$deadline')";
    $res = mysqli_query($conn,$query);
    if($res){
        $_SESSION['alertMsg'] = [
            "type" => "success",
            "message" => "TODO item added successfully!"
        ];

        header("Location:../Todo.php");
    }

}



// TEST OUTPUT
echo "Congratulations! Todo item is valid and can be stored.";

