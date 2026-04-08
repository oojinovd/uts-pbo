<?php if(!isset($_SESSION['login'])){ ?>
<!DOCTYPE html>
<html>
<head>
<title>Login SIAKAD</title>
<style>
body{font-family:Segoe UI;background:#0f172a;display:flex;justify-content:center;align-items:center;height:100vh;color:white}
.login-box{background:#1e293b;padding:30px;border-radius:10px;width:300px}
input{width:100%;padding:10px;margin:10px 0;border:none;border-radius:6px}
button{width:100%;padding:10px;background:#38bdf8;border:none;border-radius:6px}
.error{color:red}
</style>
</head>
<body>
<div class="login-box">
<h2>Login SIAKAD</h2>
<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button name="login">Login</button>
</form>
</div>
</body>
</html>
<?php exit; } ?>
