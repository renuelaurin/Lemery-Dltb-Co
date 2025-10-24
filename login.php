<?php 
include("connection.php");
session_start();

if(isset($_POST['login'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // ---- BUILT-IN ADMIN ----
    if($username === "admin" && $password === "admin123"){
        $_SESSION['username'] = "Admin";
        $_SESSION['role'] = "admin";
        $_SESSION['profile'] = "uploads/default.png";
        header("Location: dltbCo_Admin_Dashboard.php");
        exit();
    }

    // ---- NORMAL USERS ----
    $checkUser = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if(mysqli_num_rows($checkUser) > 0){
        $user = mysqli_fetch_assoc($checkUser);
        if(password_verify($password, $user['password'])){ // if using hashed password
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = "user";
            $_SESSION['email'] = $user['email'];
            $_SESSION['phone'] = $user['phone'];
            $_SESSION['address'] = $user['address'];
            $_SESSION['gender'] = $user['gender'];
            $_SESSION['birthday'] = $user['birthday'];
            $_SESSION['profile'] = !empty($user['profile']) ? $user['profile'] : 'uploads/default.png';
            header("Location: bushome.php");
            exit();
        } else {
            $_SESSION['error'] = "Incorrect password!";
            header("Location: bushome.php");
            exit();
        }
    } else {
        $_SESSION['error'] = "User not found!";
        header("Location: bushome.php");
        exit();
    }
}

// ---- SIGNUP ----
if(isset($_POST['signup'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $confirm = mysqli_real_escape_string($conn, $_POST['confirm_password']);
    $gender = $_POST['gender'] ?? "";
    $birthday = $_POST['birthday'] ?? "";
    $phone = $_POST['phone'] ?? "";
    $address = $_POST['address'] ?? "";

    // check passwords
    if($password !== $confirm){
        $_SESSION['error'] = "Passwords do not match!";
        header("Location: bushome.php");
        exit();
    }

    // check if username exists
    $checkUser = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if(mysqli_num_rows($checkUser) > 0){
        $_SESSION['error'] = "Username already taken!";
        header("Location: bushome.php");
        exit();
    }

    // handle profile upload
    $profile = '';
    if(isset($_FILES['profile']) && $_FILES['profile']['name'] != ''){
        $filename = time().'_'.$_FILES['profile']['name'];
        $target = "uploads/".$filename;
        if(move_uploaded_file($_FILES['profile']['tmp_name'], $target)){
            $profile = $target;
        }
    }

    // hash password before storing
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    // insert user
    $insert = mysqli_query($conn, "INSERT INTO users (username,email,password,gender,birthday,phone,address,profile) VALUES ('$username','$email','$hashed','$gender','$birthday','$phone','$address','$profile')");
    if($insert){
        $_SESSION['success'] = "Account created! You can now login.";
        header("Location: bushome.php");
        exit();
    } else {
        $_SESSION['error'] = "Signup failed!";
        header("Location: bushome.php");
        exit();
    }
}
?>
