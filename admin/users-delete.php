<?php
require('../config/function.php'); 
session_start(); 

if(isset($_GET['id'])){
    $user_id = (int)$_GET['id'];

    $query = "DELETE FROM users WHERE id=$user_id";
    if(mysqli_query($con, $query)){
        $_SESSION['msg'] = "User deleted successfully!";
        header("Location: users.php"); 
        exit;
    } else {
        echo "Error deleting user: " . mysqli_error($con);
    }
} else {
    echo "No user ID provided!";
}
