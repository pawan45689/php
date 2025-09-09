<?php
require'config/function.php';

//enquiry 

if(isset($_POST['sendenquiry'])) {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $service = mysqli_real_escape_string($con, $_POST['service']);
    $message = mysqli_real_escape_string($con, $_POST['message']);

    $sql = "INSERT INTO enquiries (name, email, phone,service, message) VALUES ('$name', '$email', '$phone','$service', '$message')";
    $result = mysqli_query($con, $sql);
    if($result) {
        $_SESSION['msg'] = "thank you for contacting us!. We will get back to you soon.";
        header('location:thank-you.php');
        exit();
    } else {
        $_SESSION['msg'] = "Something went wrong: " . mysqli_error($con);
        header('location:thank-you.php');
        exit();
    }
}





?>