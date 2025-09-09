<?php

require 'config/function.php';

if (isset($_POST['loginbtn'])) {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        $stmt = $con->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows == 1) {
            $row = $result->fetch_assoc();

            if (password_verify($password, $row['password'])) {

                if ($row['is_ban'] == 1) {
                    $_SESSION['msg'] = "You have been banned";
                    header("Location: login.php");
                    exit();
                }



                if ($row['role'] == 'admin') {
                    $_SESSION['auth'] = true;
                    $_SESSION['role'] = $row['role'];
                    $_SESSION['user'] = [
                        'name'  => $row['name'],
                        'email' => $row['email']
                    ];
                    header("Location: admin/index.php");
                } else {
                    $_SESSION['auth'] = true;
                    $_SESSION['role'] = $row['role'];
                    $_SESSION['user'] = [
                        'name'  => $row['name'],
                        'email' => $row['email']
                    ];
                    header("Location: index.php");
                }
                exit();
            } else {
                $_SESSION['msg'] = "Invalid email or password";
                header("Location: login.php");
                exit();
            }
        } else {
            $_SESSION['msg'] = "Invalid email or password";
            header("Location: login.php");
            exit();
        }
    } else {
        $_SESSION['msg'] = "All fields are required";
        header("Location: login.php");
        exit();
    }
}
