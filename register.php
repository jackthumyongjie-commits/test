<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
	$username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
	$email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
	$password = isset($_POST["password"]) ? trim($_POST["password"]) : "";
	$confirmPassword = isset($_POST["confirm_password"]) ? trim($_POST["confirm_password"]) : "";

	if ($username === "" || $email === "" || $password === "" || $confirmPassword === "") {
		$message = "所有字段都不能为空";
	} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		$message = "邮箱格式不正确";
	} elseif ($password !== $confirmPassword) {
		$message = "两次输入的密码不一致";
	} else {
		$message = "注册信息已提交";
	}
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>注册</title>
</head>
<body>
	<h1>注册页面</h1>

	<?php if ($message !== ""): ?>
		<p><?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?></p>
	<?php endif; ?>

	<form action="register.php" method="post">
		<p>
			<label for="username">账号：</label>
			<input type="text" id="username" name="username" required>
		</p>

		<p>
			<label for="email">邮箱：</label>
			<input type="email" id="email" name="email" required>
		</p>

		<p>
			<label for="password">密码：</label>
			<input type="password" id="password" name="password" required>
		</p>

		<p>
			<label for="confirm_password">确认密码：</label>
			<input type="password" id="confirm_password" name="confirm_password" required>
		</p>

		<p>
			<button type="submit">注册</button>
		</p>
	</form>
</body>
</html>
