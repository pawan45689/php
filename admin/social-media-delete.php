<?php
require('../config/function.php'); 
session_start(); 

if(isset($_GET['id'])){
     $id = (int)$_GET['id'];

    $query = "DELETE FROM social_media WHERE id=$id";
    if(mysqli_query($con, $query)){
        $_SESSION['msg'] = "Social media deleted successfully!";
        header("Location: social-media.php"); 
        exit;
    } else {
        echo "Error deleting social media: " . mysqli_error($con);
    }
} else {
    echo "No Social ID provided!";
}
