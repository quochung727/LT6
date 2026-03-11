<?php

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    // kiểm tra rỗng
    if (empty($email)) {
        $errors["email"] = "Vui lòng nhập email.";
    }

    if (empty($password)) {
        $errors["password"] = "Vui lòng nhập mật khẩu.";
    }

    if (empty($errors)) {

        // lấy cookie đã lưu
        $cookie_email = $_COOKIE["email"] ?? "";
        $cookie_password = $_COOKIE["password"] ?? "";

        // so sánh
        if ($email == $cookie_email && $password == $cookie_password) {

            header("Location: success.php");
            exit();

        } else {
            $errors["login"] = "Email hoặc mật khẩu không đúng.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Login</title>
</head>

<body>

<h2>Đăng nhập</h2>

<?php if(isset($errors["login"])) echo "<p style='color:red'>{$errors["login"]}</p>"; ?>

<form method="POST">

<input type="text" name="email" placeholder="Email">
<?php if(isset($errors["email"])) echo "<p style='color:red'>{$errors["email"]}</p>"; ?>

<input type="password" name="password" placeholder="Mật khẩu">
<?php if(isset($errors["password"])) echo "<p style='color:red'>{$errors["password"]}</p>"; ?>

<input type="submit" value="Đăng nhập">

</form>

</body>
</html>