<?php
require('../config/function.php');

// 1️⃣ Save new service
if (isset($_POST['saveservice'])) {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $slug = str_replace(' ', '-', strtolower($name));
    $small_description = mysqli_real_escape_string($con, $_POST['small_description']);
    $long_description = mysqli_real_escape_string($con, $_POST['long_description']);

    if ($_FILES['image']['size'] > 0) {
        $image = $_FILES['image']['name'];
        $imageFileTypes = strtolower(pathinfo($image, PATHINFO_EXTENSION));
        if(!in_array($imageFileTypes, ['jpg','jpeg','png','gif'])) {
            $_SESSION['msg'] = "Only jpg, jpeg, png and gif files are allowed!";
            header('location:services-create.php');
            exit();
        }
        $path = "../assets/uploads/services/";
        $imgExt = pathinfo($image, PATHINFO_EXTENSION);
        $fileName = time() . '.' . $imgExt;
    } else {
        $fileName = NULL;
    }

    $meta_title = mysqli_real_escape_string($con, $_POST['meta_title']);
    $meta_description = mysqli_real_escape_string($con, $_POST['meta_description']);
    $meta_keywords = mysqli_real_escape_string($con, $_POST['meta_keywords']);
    $status = isset($_POST['status']) ? 1 : 0;

    $sql = "INSERT INTO services 
        (name,slug, small_description, long_description, image, meta_title, meta_description, meta_keywords, status) 
        VALUES 
        ('$name','$slug','$small_description','$long_description','$fileName','$meta_title','$meta_description','$meta_keywords','$status')";
    $result = mysqli_query($con, $sql);

    if ($result && $fileName) {
        move_uploaded_file($_FILES['image']['tmp_name'], $path . $fileName);
    }

    $_SESSION['msg'] = $result ? "Service added successfully!" : "Something went wrong: " . mysqli_error($con);
    header('location:services.php');
    exit();
}

// 2️⃣ Update service
if (isset($_POST['updateservice'])) {
    $id = (int)$_POST['id'];
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $slug = str_replace(' ', '-', strtolower($name));
    $small_description = mysqli_real_escape_string($con, $_POST['small_description']);
    $long_description = mysqli_real_escape_string($con, $_POST['long_description']);
    $oldImage = $_POST['old_image'];

    if ($_FILES['image']['size'] > 0) {
        $image = $_FILES['image']['name'];
        $imageFileTypes = strtolower(pathinfo($image, PATHINFO_EXTENSION));
        if(!in_array($imageFileTypes, ['jpg','jpeg','png','gif'])) {
            $_SESSION['msg'] = "Only jpg, jpeg, png and gif files are allowed!";
            header('location:services-edit.php?id='.$id);
            exit();
        }

        $path = "../assets/uploads/services/";
        $fileName = time() . '.' . $imageFileTypes;

        if(file_exists($path.$oldImage) && $oldImage != "") {
            unlink($path.$oldImage);
        }

        move_uploaded_file($_FILES['image']['tmp_name'], $path.$fileName);
    } else {
        $fileName = $oldImage;
    }

    $meta_title = mysqli_real_escape_string($con, $_POST['meta_title']);
    $meta_description = mysqli_real_escape_string($con, $_POST['meta_description']);
    $meta_keywords = mysqli_real_escape_string($con, $_POST['meta_keywords']);
    $status = isset($_POST['status']) ? 1 : 0;

    $sql = "UPDATE services SET 
            name='$name',
            slug='$slug',
            small_description='$small_description',
            long_description='$long_description',
            image='$fileName',
            meta_title='$meta_title',
            meta_description='$meta_description',
            meta_keywords='$meta_keywords',
            status='$status'
            WHERE id=$id";

    $result = mysqli_query($con, $sql);

    $_SESSION['msg'] = $result ? "Service updated successfully!" : "Something went wrong: " . mysqli_error($con);
    header('location:services.php');
    exit();
}


// 3️⃣ Status toggle
if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = (int)$_GET['id'];
    $status = (int)$_GET['status'];

    $sql = "UPDATE services SET status=$status WHERE id=$id";
    $result = mysqli_query($con, $sql);

    $_SESSION['msg'] = $result ? "Service status updated successfully!" : "Error updating status: " . mysqli_error($con);
    header('Location: services.php');
    exit();
}
?>
