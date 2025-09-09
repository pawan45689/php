<?php
require('../config/function.php');

// Save User
if (isset($_POST['saveuser'])) {

    $name     = mysqli_real_escape_string($con, $_POST['name']);
    $phone    = mysqli_real_escape_string($con, $_POST['phone']);
    $email    = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);
    $role     = ($_POST['role'] === 'admin') ? 'admin' : 'user'; // only admin/user allowed
    $is_ban   = isset($_POST['is_ban']) ? 1 : 0;

    // ✅ use AND not OR
    if ($name != "" && $phone != "" && $email != "" && $password != "") {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (name, phone, email, password, role, is_ban) 
                VALUES ('$name','$phone','$email','$hashedPassword','$role','$is_ban')";
        $result = mysqli_query($con, $sql);

        if ($result) {
            $_SESSION['msg'] = "User Created Successfully";
            header('location:users.php');
            exit();
        } else {
            $_SESSION['msg'] = "Something went wrong: " . mysqli_error($con);
            header('location:users-create.php');
            exit();
        }
    } else {
        $_SESSION['msg'] = "All fields are required";
        header('location:users-create.php');
        exit();
    }
}

// Update User
if (isset($_POST['updateuser'])) {
    $user_id = (int)$_POST['user_id'];
    $name    = mysqli_real_escape_string($con, $_POST['name']);
    $phone   = mysqli_real_escape_string($con, $_POST['phone']);
    $email   = mysqli_real_escape_string($con, $_POST['email']);
    $role    = ($_POST['role'] === 'admin') ? 'admin' : 'user'; // enforce admin/user only
    $is_ban  = isset($_POST['is_ban']) ? 1 : 0;

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $query = "UPDATE users 
                  SET name='$name', phone='$phone', email='$email', password='$password', role='$role', is_ban=$is_ban 
                  WHERE id=$user_id";
    } else {
        $query = "UPDATE users 
                  SET name='$name', phone='$phone', email='$email', role='$role', is_ban=$is_ban 
                  WHERE id=$user_id";
    }

    if (mysqli_query($con, $query)) {
        $_SESSION['msg'] = "User updated successfully!";
        header("Location: users.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($con);
    }
}


//site setting 


if (isset($_POST['savesettings'])) {
    $title = mysqli_real_escape_string($con, $_POST['title']);
    $slug = mysqli_real_escape_string($con, $_POST['slug']);
    $description = mysqli_real_escape_string($con, $_POST['site_description']);
    $meta_description = mysqli_real_escape_string($con, $_POST['meta_description']);
    $meta_keywords = mysqli_real_escape_string($con, $_POST['meta_keywords']);
    $email1 = mysqli_real_escape_string($con, $_POST['email1']);
    $email2 = mysqli_real_escape_string($con, $_POST['email2']);
    $contact1 = mysqli_real_escape_string($con, $_POST['contact1']);
    $contact2 = mysqli_real_escape_string($con, $_POST['contact2']);
    $address = mysqli_real_escape_string($con, $_POST['address']);
    $settingsId = $_POST['settingsId'];

    if ($settingsId == 'insert') {
        // Insert new row
        $sql = "INSERT INTO settings 
            (title, slug, site_description, meta_description, meta_keywords, email1, email2, contact1, contact2, address)
            VALUES ('$title', '$slug', '$description', '$meta_description', '$meta_keywords', '$email1', '$email2', '$contact1', '$contact2', '$address')";
        $result = mysqli_query($con, $sql);
    } else if (is_numeric($settingsId)) {
        // Update existing row
        $sql = "UPDATE settings SET
            title = '$title',
            slug = '$slug',
            site_description = '$description',
            meta_description = '$meta_description',
            meta_keywords = '$meta_keywords',
            email1 = '$email1',
            email2 = '$email2',
            contact1 = '$contact1',
            contact2 = '$contact2',
            address = '$address'
            WHERE id = $settingsId
            LIMIT 1";
        $result = mysqli_query($con, $sql);
    }

    if ($result) {
        $_SESSION['msg'] = "Settings Saved Successfully";
    } else {
        $_SESSION['msg'] = "Something went wrong: " . mysqli_error($con);
    }

    header("Location: settings.php");
    exit();
}




//social media 
// social media insert
if (isset($_POST['savesocial'])) {
    $name   = mysqli_real_escape_string($con, $_POST['name']);
    $url    = mysqli_real_escape_string($con, $_POST['url']);
    $status = isset($_POST['status']) ? 1 : 0;
    // ✅ 1 = hidden, 0 = show

    if ($name != "" && $url != "") {
        $sql = "INSERT INTO social_media (name, url, status) 
                VALUES ('$name','$url','$status')";
        $result = mysqli_query($con, $sql);

        if ($result) {
            $_SESSION['msg'] = "Social media added successfully!";
            header('location:social-media.php');
            exit();
        } else {
            $_SESSION['msg'] = "Something went wrong: " . mysqli_error($con);
            header('location:social-create.php');
            exit();
        }
    } else {
        $_SESSION['msg'] = "All fields are required";
        header('location:social-create.php');
        exit();
    }
}

// social media update
if (isset($_POST['updatesocial']) && isset($_POST['social_id'])) {
    $social_id = (int)$_POST['social_id'];
    $name      = mysqli_real_escape_string($con, $_POST['name']);
    $url       = mysqli_real_escape_string($con, $_POST['url']);
    $status = isset($_POST['status']) ? 1 : 0;
    // ✅ same logic

    if ($name != "" && $url != "") {
        $query = "UPDATE social_media
                  SET name='$name', url='$url', status='$status'
                  WHERE id=$social_id";

        if (mysqli_query($con, $query)) {
            $_SESSION['msg'] = "Social media updated successfully!";
            header("Location: social-media.php");
            exit;
        } else {
            echo "<div class='alert alert-danger'>Error: " . mysqli_error($con) . "</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Name and URL cannot be empty!</div>";
    }
}
//enquiry status update
if (isset($_POST['updateEnquirystatus'])) {
    $enquiry_id = (int) $_POST['enquiry_id'];
    $status = mysqli_real_escape_string($con, $_POST['status']);

    // Strings must be in quotes in SQL
    $sql = "UPDATE enquiries SET status = '$status' WHERE id = $enquiry_id";
    $result = mysqli_query($con, $sql);

    if ($result) {
        $_SESSION['msg'] = "Status updated successfully!";
        header("Location: enquiries-view.php?id=$enquiry_id");
        exit;
    } else {
        $_SESSION['msg'] = "Something went wrong: " . mysqli_error($con);
        header("Location: enquiries-view.php?id=$enquiry_id");
        exit;
    }
}


//enquiry delete
if (isset($_GET['delete_id']) && is_numeric($_GET['delete_id'])) {
    $delete_id = (int) $_GET['delete_id'];
    $sql = "DELETE FROM enquiries WHERE id = $delete_id";
    if (mysqli_query($con, $sql)) {
        $_SESSION['msg'] = "Enquiry deleted successfully!";
        header("Location: enquiries.php");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($con) . "</div>";
    }
}
