<?php

$errors = [];
$username = "";
$email = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = htmlspecialchars(trim($_POST["username"]));
    $email = htmlspecialchars(trim($_POST["email"]));
    $password = $_POST["password"];
    $repeat = $_POST["repeat-password"];

    // Kiểm tra họ tên
    if (empty($username)) {
        $errors["username"] = "Vui lòng nhập họ tên.";
    }

    // Kiểm tra email
    if (empty($email)) {
        $errors["email"] = "Vui lòng nhập email.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Email không đúng định dạng.";
    }

    // Kiểm tra mật khẩu
    if (empty($password)) {
        $errors["password"] = "Vui lòng nhập mật khẩu.";
    } elseif (strlen($password) < 6) {
        $errors["password"] = "Mật khẩu phải ít nhất 6 ký tự.";
    }

    // Kiểm tra xác nhận mật khẩu
    if ($repeat != $password) {
        $errors["repeat-password"] = "Mật khẩu xác nhận không khớp.";
    }

    // Nếu không có lỗi
    if (empty($errors)) {

        // Lưu cookie (1 giờ)
        setcookie("username", $username, time() + 3600, "/");
        setcookie("email", $email, time() + 3600, "/");
        setcookie("password", $password, time() + 3600, "/");

        // chuyển sang trang login
        header("Location: login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="./reset.css">
<link rel="stylesheet" href="./style.css">
<title>Register Page</title>
</head>

<body>

<div class="wrapper fade-in-down">
<div id="form-content">

<a href="login.php">
<h2 class="inactive underline-hover">Đăng nhập</h2>
</a>

<a href="/register.php">
<h2 class="active">Đăng ký</h2>
</a>

<div class="fade-in first">
<img src="./imgs/avatar.png" id="avatar" alt="User Icon">
</div>

<form method="POST">

<input type="text"
name="username"
placeholder="Họ tên"
value="<?php echo $username; ?>">

<?php if(isset($errors["username"])) echo "<p style='color:red'>{$errors["username"]}</p>"; ?>


<input type="text"
name="email"
placeholder="Email"
value="<?php echo $email; ?>">

<?php if(isset($errors["email"])) echo "<p style='color:red'>{$errors["email"]}</p>"; ?>


<input type="password"
name="password"
placeholder="Mật khẩu">

<?php if(isset($errors["password"])) echo "<p style='color:red'>{$errors["password"]}</p>"; ?>


<input type="password"
name="repeat-password"
placeholder="Xác nhận mật khẩu">

<?php if(isset($errors["repeat-password"])) echo "<p style='color:red'>{$errors["repeat-password"]}</p>"; ?>


<input type="submit" value="Đăng ký">

</form>

<div id="form-footer">
<a class="underline-hover" href="#">Quên mật khẩu?</a>
</div>

</div>
</div>

</body>
</html>