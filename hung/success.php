<?php
$username = $_COOKIE["username"] ?? "User";
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Success</title>
</head>

<body>

<h1>Đăng nhập thành công 🎉</h1>
<p>Chào mừng <?php echo $username; ?> đến với website.</p>

</body>
</html>