<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
	$username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
	$password = isset($_POST["password"]) ? trim($_POST["password"]) : "";

	if ($username === "" || $password === "") {
		$message = "账号和密码不能为空";
	} else {
		$message = "登录信息已提交";
	}
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>登录</title>
</head>
<body>
	<h1>登录页面</h1>

	<?php if ($message !== ""): ?>
		<p><?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?></p>
	<?php endif; ?>

	<form action="login.php" method="post">
		<p>
			<label for="username">账号：</label>
			<input type="text" id="username" name="username" required>
		</p>

		<p>
			<label for="password">密码：</label>
			<input type="password" id="password" name="password" required>
		</p>

		<p>
			<label>
				<input type="checkbox" name="remember">
				记住我
			</label>
		</p>

		<p>
			<button type="submit">登录</button>
		</p>
	</form>
</body>
</html>
