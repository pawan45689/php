<?php

if (isset($_SESSION['auth'])) {
    if (isset($_SESSION['role'])) {
        $role = mysqli_real_escape_string($con, $_SESSION['role']);
        $email = mysqli_real_escape_string($con, $_SESSION['user']['email']);
        $sql = "SELECT * FROM users WHERE email='$email' AND role='$role' LIMIT 1";
        $result = mysqli_query($con, $sql);
        if (mysqli_num_rows($result) == 0) {
            $_SESSION['msg'] = "Access Denied";
            session_destroy();
            header("Location: ../login.php");
            exit();
        }

        $row = mysqli_fetch_assoc($result);
        if ($row['role'] != 'admin') {
            $_SESSION['msg'] = "Access Denied";
            session_destroy();
            header("Location: ../login.php");
            exit();
        }
        if ($row['is_ban'] == 1) {
            $_SESSION['msg'] = "You are banned";
            session_destroy();
            header("Location: ../login.php");
            exit();
        }

    } else {
        $_SESSION['msg'] = "You are not authorized";
        session_destroy();
        header("Location: ../login.php");
        exit();
    }
} else {
    $_SESSION['msg'] = "Login to continue";
    header("Location: ../login.php");
    exit();
}
